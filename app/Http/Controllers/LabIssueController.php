<?php

namespace App\Http\Controllers;

use App\Enums\ExternalTarget;
use App\Enums\IssueCategory;
use App\Enums\IssueStatus;
use App\Models\LabIssue;
use App\Models\LabIssueResponse;
use App\Models\Labs;
use App\Models\Period;
use App\Models\User;
use App\Notifications\HelpdeskEmailNotification;
use App\Support\HelpdeskNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class LabIssueController extends Controller
{
    public function index()
    {
        $issues = LabIssue::with([
            'reporter.unit',
            'assignee.unit',
            'lab',
            'period',
            'responses.sender',
        ])
            ->orderByDesc('created_at')
            ->get();

        $labs = Labs::orderBy('name')->get();
        $periods = Period::orderByDesc('academic_year')->orderByDesc('semester')->get();
        $staffUsers = User::with('unit')
            ->whereHas('unit', fn ($q) => $q->whereNotIn('name', ['MAHASISWA', 'PTIK', 'UPPK']))
            ->orderBy('name')
            ->get();

        $statusCounts = LabIssue::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'open' => (int) ($statusCounts[IssueStatus::OPEN->value] ?? 0),
            'in_progress' => (int) ($statusCounts[IssueStatus::IN_PROGRESS->value] ?? 0),
            'waiting_external' => (int) ($statusCounts[IssueStatus::WAITING_EXTERNAL->value] ?? 0),
            'resolved' => (int) ($statusCounts[IssueStatus::RESOLVED->value] ?? 0),
            'closed' => (int) ($statusCounts[IssueStatus::CLOSED->value] ?? 0),
            'rejected' => (int) ($statusCounts[IssueStatus::REJECTED->value] ?? 0),
        ];

        return view('admin.lab-issues', [
            'issues' => $issues,
            'labs' => $labs,
            'periods' => $periods,
            'staffUsers' => $staffUsers,
            'stats' => $stats,
            'issueStatuses' => IssueStatus::cases(),
            'issueCategories' => IssueCategory::cases(),
            'externalTargets' => ExternalTarget::cases(),
        ]);
    }

    public function show(LabIssue $labIssue)
    {
        $labIssue->load(['reporter.unit', 'assignee.unit', 'lab', 'period', 'responses.sender']);

        return response()->json([
            'success' => true,
            'issue' => $this->serializeForAdmin($labIssue),
        ]);
    }

    public function respond(Request $request, LabIssue $labIssue)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:3000',
            'status_change' => ['nullable', Rule::enum(IssueStatus::class)],
            'is_internal' => 'nullable|boolean',
            'external_target' => ['nullable', Rule::enum(ExternalTarget::class)],
            'external_note' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
        ], [
            'message.required' => 'Pesan tanggapan wajib diisi.',
        ]);

        $isInternal = (bool) ($validated['is_internal'] ?? false);
        $currentStatus = $labIssue->status instanceof IssueStatus
            ? $labIssue->status
            : IssueStatus::from((string) $labIssue->status);

        $requestedStatus = !empty($validated['status_change'])
            ? IssueStatus::from((string) $validated['status_change'])
            : null;

        if ($requestedStatus !== null && !$currentStatus->canTransitionTo($requestedStatus)) {
            return response()->json([
                'success' => false,
                'message' => "Transisi status dari {$currentStatus->label()} ke {$requestedStatus->label()} tidak diperbolehkan.",
            ], 422);
        }

        if ($requestedStatus === IssueStatus::WAITING_EXTERNAL) {
            $target = $validated['external_target'] ?? ($labIssue->external_target?->value ?? null);
            if (empty($target)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tujuan pihak luar (PTIK/UPPK/Vendor/Lainnya) wajib dipilih.',
                ], 422);
            }
        }

        DB::beginTransaction();
        try {
            $effectiveStatus = $requestedStatus;
            if (!$effectiveStatus && !$isInternal && $currentStatus === IssueStatus::OPEN) {
                $effectiveStatus = IssueStatus::IN_PROGRESS;
            }

            LabIssueResponse::create([
                'lab_issue_id' => $labIssue->id,
                'sender_id' => Auth::id(),
                'message' => $validated['message'],
                'status_change' => ($effectiveStatus && $effectiveStatus !== $currentStatus) ? $effectiveStatus->value : null,
                'is_internal' => $isInternal,
            ]);

            if ($effectiveStatus) {
                $this->applyStatusFields($labIssue, $effectiveStatus, [
                    'external_target' => $validated['external_target'] ?? null,
                    'external_note' => $validated['external_note'] ?? null,
                    'rejection_reason' => $validated['rejection_reason'] ?? ($effectiveStatus === IssueStatus::REJECTED ? $validated['message'] : null),
                ]);
            }

            $labIssue->save();
            DB::commit();

            $fresh = $labIssue->fresh(['reporter.unit', 'assignee.unit', 'lab', 'period', 'responses.sender']);

            if (!$isInternal) {
                $lines = [
                    'Staf laboratorium membalas laporan kendala lab Anda.',
                    "Kode tiket: {$fresh->ticket_code}",
                    "Subjek: {$fresh->subject}",
                ];
                if ($effectiveStatus && $effectiveStatus !== $currentStatus) {
                    $statusLabel = $effectiveStatus->userLabel();
                    if ($effectiveStatus === IssueStatus::WAITING_EXTERNAL && $fresh->external_target) {
                        $statusLabel = 'Diteruskan ke ' . $fresh->external_target->label();
                    }
                    $lines[] = "Status terbaru: {$statusLabel}";
                }
                if ($effectiveStatus === IssueStatus::REJECTED && $fresh->rejection_reason) {
                    $lines[] = "Alasan penolakan: {$fresh->rejection_reason}";
                }
                $lines[] = 'Balasan: ' . trim($validated['message']);
                if ($effectiveStatus === IssueStatus::RESOLVED) {
                    $lines[] = 'Jika kendala sudah teratasi, silakan konfirmasi tutup tiket di halaman riwayat Helpdesk.';
                }
                HelpdeskNotifier::send(
                    $fresh->reporter,
                    new HelpdeskEmailNotification(
                        event: 'issue.staff_replied',
                        ticketCode: $fresh->ticket_code,
                        emailSubject: "[Helpdesk] Tanggapan Kendala Lab: {$fresh->ticket_code}",
                        lines: $lines,
                        actionText: 'Lihat Percakapan',
                        actionUrl: route('user.helpdesk.history', ['tab' => 'issue']),
                    ),
                    Auth::id() ? (string) Auth::id() : null,
                );
            }

            return response()->json([
                'success' => true,
                'message' => $isInternal ? 'Catatan internal berhasil disimpan.' : 'Tanggapan berhasil dikirim.',
                'issue' => $this->serializeForAdmin($fresh),
            ]);
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error respond LabIssue: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan tanggapan.'], 500);
        }
    }

    public function updateStatus(Request $request, LabIssue $labIssue)
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(IssueStatus::class)],
            'assigned_to' => 'nullable|uuid|exists:users,id',
            'external_target' => ['nullable', Rule::enum(ExternalTarget::class)],
            'external_note' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $currentStatus = $labIssue->status instanceof IssueStatus
            ? $labIssue->status
            : IssueStatus::from((string) $labIssue->status);

        $newStatus = isset($validated['status'])
            ? IssueStatus::from((string) $validated['status'])
            : $currentStatus;

        if (!$currentStatus->canTransitionTo($newStatus)) {
            return response()->json([
                'success' => false,
                'message' => "Transisi status dari {$currentStatus->label()} ke {$newStatus->label()} tidak diperbolehkan.",
            ], 422);
        }

        try {
            if (array_key_exists('assigned_to', $validated)) {
                $labIssue->assigned_to = $validated['assigned_to'] ?: null;
            }

            $this->applyStatusFields($labIssue, $newStatus, $validated);
            $labIssue->save();

            $fresh = $labIssue->fresh(['reporter.unit', 'assignee.unit', 'lab', 'period', 'responses.sender']);

            if ($newStatus !== $currentStatus) {
                $statusLabel = $newStatus->userLabel();
                if ($newStatus === IssueStatus::WAITING_EXTERNAL && $fresh->external_target) {
                    $statusLabel = 'Diteruskan ke ' . $fresh->external_target->label();
                }
                $lines = [
                    'Status laporan kendala lab Anda telah diperbarui.',
                    "Kode tiket: {$fresh->ticket_code}",
                    "Subjek: {$fresh->subject}",
                    "Status terbaru: {$statusLabel}",
                ];
                if ($newStatus === IssueStatus::REJECTED && $fresh->rejection_reason) {
                    $lines[] = "Alasan penolakan: {$fresh->rejection_reason}";
                }
                if ($newStatus === IssueStatus::RESOLVED) {
                    $lines[] = 'Jika kendala sudah teratasi, silakan konfirmasi tutup tiket di halaman riwayat Helpdesk, atau kirim balasan untuk membuka kembali tiket.';
                }
                HelpdeskNotifier::send(
                    $fresh->reporter,
                    new HelpdeskEmailNotification(
                        event: 'issue.status_updated',
                        ticketCode: $fresh->ticket_code,
                        emailSubject: "[Helpdesk] Pembaruan Status Kendala Lab: {$fresh->ticket_code}",
                        lines: $lines,
                        actionText: 'Lihat Status Kendala',
                        actionUrl: route('user.helpdesk.history', ['tab' => 'issue']),
                    ),
                    Auth::id() ? (string) Auth::id() : null,
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Kendala lab berhasil diperbarui.',
                'issue' => $this->serializeForAdmin($fresh),
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            Log::error('Error updateStatus LabIssue: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui kendala lab.'], 500);
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function applyStatusFields(LabIssue $labIssue, IssueStatus $newStatus, array $payload): void
    {
        if ($newStatus === IssueStatus::WAITING_EXTERNAL) {
            $target = $payload['external_target'] ?? ($labIssue->external_target?->value ?? null);
            if (empty($target)) {
                throw new \InvalidArgumentException('Tujuan pihak luar (PTIK/UPPK/Vendor/Lainnya) wajib dipilih.');
            }
            $labIssue->external_target = $target;
        } elseif (array_key_exists('external_target', $payload) && $payload['external_target'] !== null) {
            $labIssue->external_target = $payload['external_target'] ?: null;
        }

        if (array_key_exists('external_note', $payload) && $payload['external_note'] !== null) {
            $labIssue->external_note = trim((string) $payload['external_note']) ?: null;
        }

        if ($newStatus === IssueStatus::REJECTED) {
            $reason = trim((string) ($payload['rejection_reason'] ?? $labIssue->rejection_reason ?? ''));
            if ($reason === '') {
                throw new \InvalidArgumentException('Alasan penolakan wajib diisi saat status Rejected.');
            }
            $labIssue->rejection_reason = $reason;
        } elseif (array_key_exists('rejection_reason', $payload) && $payload['rejection_reason'] !== null) {
            $labIssue->rejection_reason = trim((string) $payload['rejection_reason']) ?: null;
        }

        $labIssue->status = $newStatus;

        if ($newStatus === IssueStatus::RESOLVED) {
            $labIssue->resolved_at = now('Asia/Jakarta');
            $labIssue->closed_at = null;
        } elseif ($newStatus === IssueStatus::CLOSED) {
            $labIssue->closed_at = now('Asia/Jakarta');
            // Preserve resolved_at when closing a resolved issue.
        } elseif (in_array($newStatus, [IssueStatus::OPEN, IssueStatus::IN_PROGRESS, IssueStatus::WAITING_EXTERNAL, IssueStatus::REJECTED], true)) {
            $labIssue->resolved_at = null;
            $labIssue->closed_at = null;
        }
    }

    /**
     * Mask reporter details when a complaint is submitted anonymously.
     *
     * @return array<string, mixed>
     */
    private function serializeForAdmin(LabIssue $issue): array
    {
        $isAnonymous = (bool) $issue->is_anonymous;

        return [
            'id' => $issue->id,
            'ticket_code' => $issue->ticket_code,
            'category' => $issue->category?->value,
            'category_label' => $issue->category?->shortLabel(),
            'subject' => $issue->subject,
            'description' => $issue->description,
            'location_note' => $issue->location_note,
            'attachment_url' => $issue->attachment_path ? asset('storage/' . $issue->attachment_path) : null,
            'status' => $issue->status?->value,
            'status_label' => $issue->status?->label(),
            'assigned_to' => $issue->assigned_to,
            'assignee_name' => $issue->assignee?->name,
            'external_target' => $issue->external_target?->value,
            'external_note' => $issue->external_note,
            'rejection_reason' => $issue->rejection_reason,
            'is_anonymous' => $isAnonymous,
            'lab' => $issue->lab ? ['id' => $issue->lab->id, 'name' => $issue->lab->name] : null,
            'reporter' => $isAnonymous ? [
                'name' => 'Pelapor Anonim',
                'email' => '-',
                'unit' => 'Anonim',
            ] : [
                'name' => $issue->reporter?->name ?? 'User',
                'email' => $issue->reporter?->email ?? '-',
                'unit' => $issue->reporter?->unit?->name ?? '-',
            ],
            'resolved_at' => $issue->resolved_at?->toIso8601String(),
            'closed_at' => $issue->closed_at?->toIso8601String(),
            'created_at' => $issue->created_at?->toIso8601String(),
            'responses' => $issue->responses->map(function (LabIssueResponse $resp) use ($issue, $isAnonymous) {
                $isFromReporter = $resp->sender_id === $issue->reporter_id;

                return [
                    'id' => $resp->id,
                    'message' => $resp->message,
                    'status_change' => $resp->status_change?->value,
                    'status_change_label' => $resp->status_change?->label(),
                    'is_internal' => (bool) $resp->is_internal,
                    'is_from_reporter' => $isFromReporter,
                    'sender_name' => ($isAnonymous && $isFromReporter)
                        ? 'Pelapor Anonim'
                        : ($resp->sender?->name ?? 'Pengguna'),
                    'created_at' => $resp->created_at?->toIso8601String(),
                ];
            })->values()->all(),
        ];
    }
}
