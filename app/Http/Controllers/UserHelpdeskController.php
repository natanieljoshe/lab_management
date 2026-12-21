<?php

namespace App\Http\Controllers;

use App\Enums\IssueCategory;
use App\Enums\IssueStatus;
use App\Enums\RepairStatus;
use App\Enums\SuggestionCategory;
use App\Enums\SuggestionStatus;
use App\Models\Labs;
use App\Models\Items;
use App\Models\Components;
use App\Models\Period;
use App\Models\Repair;
use App\Models\Repairs_item;
use App\Models\LabIssue;
use App\Models\LabIssueResponse;
use App\Models\Suggestion;
use App\Notifications\HelpdeskEmailNotification;
use App\Support\HelpdeskNotifier;
use App\Support\TicketCodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserHelpdeskController extends Controller
{
    public function index()
    {
        $labs = Labs::orderBy('name')->get();
        $activePeriod = Period::getCurrentPeriod();
        $issueCategories = IssueCategory::cases();
        $suggestionCategories = SuggestionCategory::cases();

        return view('user.helpdesk.index', compact('labs', 'activePeriod', 'issueCategories', 'suggestionCategories'));
    }

    public function storeRepair(Request $request)
    {
        $validated = $request->validate([
            'lab_id' => 'required|uuid|exists:labs,id',
            'items' => 'nullable|array',
            'items.*.id' => 'required|uuid|exists:items,id',
            'items.*.issue_description' => 'required|string|max:1000',
            'items.*.attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'components' => 'nullable|array',
            'components.*.id' => 'required|uuid|exists:components,id',
            'components.*.issue_description' => 'required|string|max:1000',
            'components.*.attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'lab_id.required' => 'Laboratorium wajib dipilih.',
            'items.*.issue_description.required' => 'Deskripsi kerusakan item wajib diisi.',
            'items.*.attachment.image' => 'Lampiran item harus berupa gambar.',
            'items.*.attachment.mimes' => 'Format foto item harus JPG atau PNG.',
            'items.*.attachment.max' => 'Ukuran foto item maksimal 2 MB.',
            'components.*.issue_description.required' => 'Deskripsi kerusakan komponen wajib diisi.',
            'components.*.attachment.image' => 'Lampiran komponen harus berupa gambar.',
            'components.*.attachment.mimes' => 'Format foto komponen harus JPG atau PNG.',
            'components.*.attachment.max' => 'Ukuran foto komponen maksimal 2 MB.',
        ]);

        if (empty($validated['items']) && empty($validated['components'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu barang atau komponen yang ingin dilaporkan rusak.',
            ], 422);
        }

        $activePeriod = Period::getCurrentPeriod();
        $itemIds = collect($validated['items'] ?? [])->pluck('id');
        $compIds = collect($validated['components'] ?? [])->pluck('id');
        $labId = $validated['lab_id'];

        $itemModels = collect();
        if ($itemIds->isNotEmpty()) {
            $itemModels = Items::whereIn('id', $itemIds)
                ->with(['desk.lab', 'lab'])
                ->where(function ($query) use ($labId) {
                    $query->where('lab_id', $labId)
                        ->orWhereHas('desk', fn ($deskQuery) => $deskQuery->where('lab_id', $labId));
                })
                ->get()
                ->keyBy('id');

            if ($itemModels->count() !== $itemIds->unique()->count()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salah satu barang tidak berada di laboratorium yang dipilih.',
                ], 422);
            }
        }

        $compModels = collect();
        if ($compIds->isNotEmpty()) {
            $compModels = Components::whereIn('id', $compIds)
                ->with(['item.desk.lab', 'item.lab', 'lab'])
                ->where(function ($query) use ($labId) {
                    $query->where('lab_id', $labId)
                        ->orWhereHas('item', function ($itemQuery) use ($labId) {
                            $itemQuery->where('lab_id', $labId)
                                ->orWhereHas('desk', fn ($deskQuery) => $deskQuery->where('lab_id', $labId));
                        });
                })
                ->get()
                ->keyBy('id');

            if ($compModels->count() !== $compIds->unique()->count()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salah satu komponen tidak berada di laboratorium yang dipilih.',
                ], 422);
            }
        }

        $allIds = $itemIds->concat($compIds);

        $blockedActive = Repairs_item::whereIn('itemable_id', $allIds)
            ->whereIn('status', RepairStatus::activeValues())
            ->exists();

        if ($blockedActive) {
            return response()->json([
                'success' => false,
                'message' => 'Salah satu barang yang Anda pilih sudah terdaftar dalam proses perbaikan aktif.',
            ], 422);
        }

        $brokenUnrepairableItemIds = $itemModels->filter(fn (Items $item) => (int) $item->condition === 0)->keys();
        $brokenUnrepairableCompIds = $compModels->filter(fn (Components $comp) => (int) $comp->condition === 0)->keys();
        $brokenIds = $brokenUnrepairableItemIds->concat($brokenUnrepairableCompIds);

        if ($brokenIds->isNotEmpty()) {
            $hasUnrepairable = Repairs_item::whereIn('itemable_id', $brokenIds)
                ->where('status', RepairStatus::UNREPAIRABLE->value)
                ->exists();

            if ($hasUnrepairable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salah satu perangkat ditandai rusak permanen / menunggu penggantian oleh lab.',
                ], 422);
            }
        }

        $uploadedPaths = [];
        DB::beginTransaction();
        try {
            $reportedTime = now('Asia/Jakarta');
            $user = Auth::user();
            $totalCount = count($validated['items'] ?? []) + count($validated['components'] ?? []);
            $ticketCode = TicketCodeGenerator::generate('repairs', 'RP');

            $repair = Repair::create([
                'ticket_code' => $ticketCode,
                'name' => $user->name . '-' . $ticketCode . '-BATCH-' . $totalCount,
                'reported_by' => $user->id,
                'period_id' => $activePeriod?->id,
            ]);

            if (!empty($validated['items'])) {
                $itemAttachments = [];
                foreach ($validated['items'] as $index => $itemData) {
                    $attachmentPath = null;
                    if ($request->hasFile("items.{$index}.attachment")) {
                        $attachmentPath = $request->file("items.{$index}.attachment")->store('helpdesk/repairs', 'public');
                        $uploadedPaths[] = $attachmentPath;
                    }

                    $model = $itemModels->get($itemData['id']);
                    $itemAttachments[$itemData['id']] = [
                        'id' => (string) Str::uuid(),
                        'location_snapshot' => $model ? Repair::resolveLocationSnapshot($model) : null,
                        'issue_description' => $itemData['issue_description'],
                        'attachment_path' => $attachmentPath,
                        'started_at' => null,
                        'status' => RepairStatus::PENDING->value,
                    ];
                    Items::where('id', $itemData['id'])->update(['condition' => 0]);
                }
                $repair->items()->attach($itemAttachments);
            }

            if (!empty($validated['components'])) {
                $compAttachments = [];
                foreach ($validated['components'] as $index => $compData) {
                    $attachmentPath = null;
                    if ($request->hasFile("components.{$index}.attachment")) {
                        $attachmentPath = $request->file("components.{$index}.attachment")->store('helpdesk/repairs', 'public');
                        $uploadedPaths[] = $attachmentPath;
                    }

                    $model = $compModels->get($compData['id']);
                    $compAttachments[$compData['id']] = [
                        'id' => (string) Str::uuid(),
                        'location_snapshot' => $model ? Repair::resolveLocationSnapshot($model) : null,
                        'issue_description' => $compData['issue_description'],
                        'attachment_path' => $attachmentPath,
                        'started_at' => null,
                        'status' => RepairStatus::PENDING->value,
                    ];
                    Components::where('id', $compData['id'])->update(['condition' => 0]);
                }
                $repair->components()->attach($compAttachments);
            }

            DB::commit();

            $deviceSummaries = [];
            foreach ($validated['items'] ?? [] as $itemData) {
                $model = $itemModels->get($itemData['id']);
                $loc = $model ? Repair::resolveLocationSnapshot($model) : '-';
                $deviceSummaries[] = '- ' . ($model?->name ?? 'Item') . " ({$loc})";
            }
            foreach ($validated['components'] ?? [] as $compData) {
                $model = $compModels->get($compData['id']);
                $loc = $model ? Repair::resolveLocationSnapshot($model) : '-';
                $deviceSummaries[] = '- ' . ($model?->name ?? 'Komponen') . " ({$loc})";
            }
            $lines = [
                "Tiket perbaikan baru telah diajukan oleh {$user->name}.",
                "Kode tiket: {$ticketCode}",
                "Jumlah perangkat: {$totalCount}",
            ];
            foreach (array_slice($deviceSummaries, 0, 5) as $summary) {
                $lines[] = $summary;
            }
            if (count($deviceSummaries) > 5) {
                $lines[] = '... dan ' . (count($deviceSummaries) - 5) . ' perangkat lainnya.';
            }
            HelpdeskNotifier::send(
                HelpdeskNotifier::adminRecipients(),
                new HelpdeskEmailNotification(
                    event: 'repair.created',
                    ticketCode: $ticketCode,
                    emailSubject: "[Helpdesk] Tiket Perbaikan Baru: {$ticketCode}",
                    lines: $lines,
                    actionText: 'Kelola Perbaikan',
                    actionUrl: route('admin.repairs'),
                ),
                Auth::id() ? (string) Auth::id() : null,
            );

            return response()->json([
                'success' => true,
                'message' => 'Laporan perbaikan berhasil dikirim dengan kode ' . $ticketCode . '.',
                'repair_id' => $repair->id,
                'ticket_code' => $ticketCode,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            Log::error('Error storeRepair UserHelpdesk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menyimpan laporan.',
            ], 500);
        }
    }

    public function cancelRepairItem(Request $request, Repair $repair, Repairs_item $repairItem)
    {
        if ($repair->reported_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk membatalkan laporan ini.',
            ], 403);
        }

        if ($repairItem->repair_id !== $repair->id) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan pada laporan ini.',
            ], 404);
        }

        if ($repairItem->statusEnum() !== RepairStatus::PENDING) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan hanya dapat dibatalkan saat masih berstatus Menunggu diproses.',
            ], 422);
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $reason = trim((string) ($validated['reason'] ?? ''));
            if ($reason === '') {
                $reason = 'Dibatalkan oleh pelapor.';
            }

            Repairs_item::where('id', $repairItem->id)->update([
                'status' => RepairStatus::CANCELLED->value,
                'resolution_reason' => $reason,
                'completed_at' => now('Asia/Jakarta'),
            ]);

            $repairItem->loadMissing('itemable');
            if ($repairItem->itemable && !Repairs_item::hasOtherActiveRepair($repairItem->itemable_type, $repairItem->itemable_id, $repairItem->id)) {
                $repairItem->itemable->update(['condition' => 1]);
            }

            DB::commit();

            $repairItem->loadMissing('assignee', 'repair');
            $ticketCode = $repairItem->repair?->ticket_code ?: ($repair->ticket_code ?: $repair->name);
            $deviceName = $repairItem->itemable?->name ?? 'Perangkat';
            $reporterName = Auth::user()?->name ?? 'Pelapor';
            $recipients = $repairItem->assignee ?: HelpdeskNotifier::adminRecipients();
            HelpdeskNotifier::send(
                $recipients,
                new HelpdeskEmailNotification(
                    event: 'repair.item_cancelled',
                    ticketCode: $ticketCode,
                    emailSubject: "[Helpdesk] Laporan Perbaikan Dibatalkan: {$ticketCode}",
                    lines: [
                        "{$reporterName} membatalkan laporan perbaikan perangkat {$deviceName}.",
                        "Kode tiket: {$ticketCode}",
                        "Alasan: {$reason}",
                    ],
                    actionText: 'Lihat Daftar Perbaikan',
                    actionUrl: route('admin.repairs'),
                ),
                Auth::id() ? (string) Auth::id() : null,
            );

            return response()->json([
                'success' => true,
                'message' => 'Laporan perangkat berhasil dibatalkan.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error cancelRepairItem UserHelpdesk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan laporan.',
            ], 500);
        }
    }

    public function activeIssues(Request $request)
    {
        $labId = $request->query('lab_id');

        $query = LabIssue::whereIn('status', IssueStatus::activeValues())
            ->orderByDesc('created_at')
            ->limit(10);

        if ($labId) {
            $query->where('lab_id', $labId);
        } else {
            $query->whereNull('lab_id');
        }

        $issues = $query->get()->map(fn (LabIssue $issue) => [
            'ticket_code' => $issue->ticket_code,
            'category_label' => $issue->category?->shortLabel(),
            'subject' => $issue->subject,
            'status_label' => $issue->status?->userLabel(),
            'external_target' => $issue->external_target?->label(),
            'created_at' => $issue->created_at?->toIso8601String(),
        ]);

        return response()->json([
            'success' => true,
            'issues' => $issues,
        ]);
    }

    public function storeIssue(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::enum(IssueCategory::class)],
            'lab_id' => 'nullable|uuid|exists:labs,id',
            'location_note' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'is_anonymous' => 'nullable|boolean',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'category.required' => 'Pilih kategori kendala lab.',
            'subject.required' => 'Subjek kendala wajib diisi.',
            'description.required' => 'Uraian kendala wajib diisi.',
            'attachment.image' => 'Lampiran harus berupa gambar.',
            'attachment.mimes' => 'Format foto harus JPG atau PNG.',
            'attachment.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $attachmentPath = null;
        DB::beginTransaction();
        try {
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('helpdesk/issues', 'public');
            }

            $ticketCode = TicketCodeGenerator::generate('lab_issues', 'IS');
            $issue = LabIssue::create([
                'ticket_code' => $ticketCode,
                'reporter_id' => Auth::id(),
                'period_id' => Period::getCurrentPeriod()?->id,
                'category' => $validated['category'],
                'lab_id' => !empty($validated['lab_id']) ? $validated['lab_id'] : null,
                'location_note' => isset($validated['location_note']) ? (trim($validated['location_note']) ?: null) : null,
                'subject' => trim($validated['subject']),
                'description' => trim($validated['description']),
                'attachment_path' => $attachmentPath,
                'status' => IssueStatus::OPEN->value,
                'is_anonymous' => (bool) ($validated['is_anonymous'] ?? false),
            ]);

            DB::commit();

            $issue->loadMissing('lab');
            $reporterLabel = $issue->is_anonymous ? 'Pelapor Anonim' : (Auth::user()?->name ?? 'Pengguna');
            $locationLabel = ($issue->lab?->name ?? 'Fasilitas Umum / Semua Lab')
                . ($issue->location_note ? " - {$issue->location_note}" : '');
            HelpdeskNotifier::send(
                HelpdeskNotifier::adminRecipients(),
                new HelpdeskEmailNotification(
                    event: 'issue.created',
                    ticketCode: $issue->ticket_code,
                    emailSubject: "[Helpdesk] Kendala Lab Baru: {$issue->ticket_code}",
                    lines: [
                        "Laporan kendala lab baru telah dikirim oleh {$reporterLabel}.",
                        "Kode tiket: {$issue->ticket_code}",
                        'Kategori: ' . ($issue->category?->shortLabel() ?? 'Lainnya'),
                        "Lokasi: {$locationLabel}",
                        "Subjek: {$issue->subject}",
                    ],
                    actionText: 'Kelola Kendala Lab',
                    actionUrl: route('admin.lab-issues.index'),
                ),
                Auth::id() ? (string) Auth::id() : null,
            );

            return response()->json([
                'success' => true,
                'message' => 'Kendala lab berhasil dikirim dengan tiket ' . $issue->ticket_code . '.',
                'issue_id' => $issue->id,
                'ticket_code' => $issue->ticket_code,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            Log::error('Error storeIssue UserHelpdesk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan kendala lab.',
            ], 500);
        }
    }

    public function issueDetail(LabIssue $labIssue)
    {
        if ($labIssue->reporter_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk melihat tiket ini.',
            ], 403);
        }

        $labIssue->load(['lab', 'publicResponses.sender', 'period']);
        $status = $labIssue->status instanceof IssueStatus ? $labIssue->status : IssueStatus::from((string) $labIssue->status);

        return response()->json([
            'success' => true,
            'issue' => [
                'id' => $labIssue->id,
                'ticket_code' => $labIssue->ticket_code,
                'category' => $labIssue->category?->value,
                'category_label' => $labIssue->category?->shortLabel(),
                'subject' => $labIssue->subject,
                'description' => $labIssue->description,
                'location_note' => $labIssue->location_note,
                'attachment_url' => $labIssue->attachment_path ? asset('storage/' . $labIssue->attachment_path) : null,
                'lab_name' => $labIssue->lab?->name ?? 'Fasilitas Umum / Semua Lab',
                'status' => $status->value,
                'status_label' => $status->userLabel(),
                'external_target' => $labIssue->external_target?->label(),
                'rejection_reason' => $labIssue->rejection_reason,
                'is_anonymous' => (bool) $labIssue->is_anonymous,
                'can_reply' => !$status->isFinal(),
                'can_close' => $status === IssueStatus::RESOLVED,
                'created_at' => $labIssue->created_at?->toIso8601String(),
                'resolved_at' => $labIssue->resolved_at?->toIso8601String(),
                'closed_at' => $labIssue->closed_at?->toIso8601String(),
                'responses' => $labIssue->publicResponses->map(fn (LabIssueResponse $resp) => [
                    'id' => $resp->id,
                    'message' => $resp->message,
                    'is_from_me' => $resp->sender_id === Auth::id(),
                    'sender_name' => $resp->sender_id === Auth::id() ? 'Anda' : ($resp->sender?->name ?? 'Staf Lab'),
                    'status_change_label' => $resp->status_change?->userLabel(),
                    'created_at' => $resp->created_at?->toIso8601String(),
                ])->values()->all(),
            ],
        ]);
    }

    public function replyIssue(Request $request, LabIssue $labIssue)
    {
        if ($labIssue->reporter_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk membalas tiket ini.',
            ], 403);
        }

        $status = $labIssue->status instanceof IssueStatus ? $labIssue->status : IssueStatus::from((string) $labIssue->status);
        if ($status->isFinal()) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket yang sudah ditutup atau ditolak tidak dapat dibalas.',
            ], 422);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:3000',
        ], [
            'message.required' => 'Pesan balasan wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            $reopened = $status === IssueStatus::RESOLVED;

            LabIssueResponse::create([
                'lab_issue_id' => $labIssue->id,
                'sender_id' => Auth::id(),
                'message' => trim($validated['message']),
                'status_change' => $reopened ? IssueStatus::IN_PROGRESS->value : null,
                'is_internal' => false,
            ]);

            if ($reopened) {
                $labIssue->status = IssueStatus::IN_PROGRESS;
                $labIssue->resolved_at = null;
                $labIssue->save();
            }

            DB::commit();

            $labIssue->loadMissing('assignee');
            $reporterLabel = $labIssue->is_anonymous ? 'Pelapor Anonim' : (Auth::user()?->name ?? 'Pelapor');
            $recipients = $labIssue->assignee ?: HelpdeskNotifier::adminRecipients();
            $lines = [
                "{$reporterLabel} mengirim balasan baru pada kendala lab.",
                "Kode tiket: {$labIssue->ticket_code}",
                "Subjek: {$labIssue->subject}",
            ];
            if ($reopened) {
                $lines[] = 'Status tiket otomatis dibuka kembali dari Resolved menjadi In Progress.';
            }
            $lines[] = 'Pesan: ' . trim($validated['message']);
            HelpdeskNotifier::send(
                $recipients,
                new HelpdeskEmailNotification(
                    event: 'issue.reporter_replied',
                    ticketCode: $labIssue->ticket_code,
                    emailSubject: $reopened
                        ? "[Helpdesk] Tiket Dibuka Kembali: {$labIssue->ticket_code}"
                        : "[Helpdesk] Balasan Baru Pelapor: {$labIssue->ticket_code}",
                    lines: $lines,
                    actionText: 'Buka Kendala Lab',
                    actionUrl: route('admin.lab-issues.index'),
                ),
                Auth::id() ? (string) Auth::id() : null,
            );

            return response()->json([
                'success' => true,
                'message' => $reopened
                    ? 'Balasan terkirim dan tiket dibuka kembali untuk ditindaklanjuti.'
                    : 'Balasan berhasil dikirim.',
                'reopened' => $reopened,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error replyIssue UserHelpdesk: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengirim balasan.'], 500);
        }
    }

    public function closeIssue(LabIssue $labIssue)
    {
        if ($labIssue->reporter_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk menutup tiket ini.',
            ], 403);
        }

        $status = $labIssue->status instanceof IssueStatus ? $labIssue->status : IssueStatus::from((string) $labIssue->status);
        if ($status !== IssueStatus::RESOLVED) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya tiket berstatus Selesai yang dapat dikonfirmasi tutup.',
            ], 422);
        }

        $labIssue->status = IssueStatus::CLOSED;
        $labIssue->closed_at = now('Asia/Jakarta');
        $labIssue->save();

        $labIssue->loadMissing('assignee');
        $reporterLabel = $labIssue->is_anonymous ? 'Pelapor Anonim' : (Auth::user()?->name ?? 'Pelapor');
        $recipients = $labIssue->assignee ?: HelpdeskNotifier::adminRecipients();
        HelpdeskNotifier::send(
            $recipients,
            new HelpdeskEmailNotification(
                event: 'issue.closed',
                ticketCode: $labIssue->ticket_code,
                emailSubject: "[Helpdesk] Kendala Lab Ditutup Pelapor: {$labIssue->ticket_code}",
                lines: [
                    "{$reporterLabel} mengonfirmasi kendala telah selesai dan menutup tiket.",
                    "Kode tiket: {$labIssue->ticket_code}",
                    "Subjek: {$labIssue->subject}",
                ],
                actionText: 'Lihat Kendala Lab',
                actionUrl: route('admin.lab-issues.index'),
            ),
            Auth::id() ? (string) Auth::id() : null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih, tiket kendala lab telah ditutup.',
        ]);
    }

    public function storeSuggestion(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::enum(SuggestionCategory::class)],
            'lab_id' => 'nullable|uuid|exists:labs,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'category.required' => 'Pilih kategori saran.',
            'title.required' => 'Judul saran wajib diisi.',
            'description.required' => 'Uraian saran wajib diisi.',
            'attachment.image' => 'Lampiran harus berupa gambar.',
            'attachment.mimes' => 'Format foto harus JPG atau PNG.',
            'attachment.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $attachmentPath = null;
        DB::beginTransaction();
        try {
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('helpdesk/suggestions', 'public');
            }

            $ticketCode = TicketCodeGenerator::generate('suggestions', 'SG');
            $suggestion = Suggestion::create([
                'ticket_code' => $ticketCode,
                'reporter_id' => Auth::id(),
                'period_id' => Period::getCurrentPeriod()?->id,
                'category' => $validated['category'],
                'lab_id' => !empty($validated['lab_id']) ? $validated['lab_id'] : null,
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'attachment_path' => $attachmentPath,
                'status' => SuggestionStatus::SUBMITTED->value,
            ]);

            DB::commit();

            $suggestion->loadMissing('lab');
            $reporterName = Auth::user()?->name ?? 'Pengguna';
            HelpdeskNotifier::send(
                HelpdeskNotifier::adminRecipients(),
                new HelpdeskEmailNotification(
                    event: 'suggestion.created',
                    ticketCode: $suggestion->ticket_code,
                    emailSubject: "[Helpdesk] Saran Baru: {$suggestion->ticket_code}",
                    lines: [
                        "Saran baru telah dikirim oleh {$reporterName}.",
                        "Kode tiket: {$suggestion->ticket_code}",
                        'Kategori: ' . ($suggestion->category?->label() ?? 'Lainnya'),
                        'Lab: ' . ($suggestion->lab?->name ?? 'Semua Lab'),
                        "Judul: {$suggestion->title}",
                    ],
                    actionText: 'Tinjau Saran',
                    actionUrl: route('admin.suggestions.index'),
                ),
                Auth::id() ? (string) Auth::id() : null,
            );

            return response()->json([
                'success' => true,
                'message' => 'Saran Anda berhasil dikirim dengan kode ' . $suggestion->ticket_code . '.',
                'suggestion_id' => $suggestion->id,
                'ticket_code' => $suggestion->ticket_code,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            Log::error('Error storeSuggestion UserHelpdesk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan saran.',
            ], 500);
        }
    }

    public function history()
    {
        $userId = Auth::id();

        $repairs = Repair::where('reported_by', $userId)
            ->with([
                'items' => fn ($q) => $q->with(['type', 'desk.lab', 'lab']),
                'components' => fn ($q) => $q->with(['type', 'item.desk.lab', 'lab']),
                'period',
            ])
            ->orderByDesc('created_at')
            ->get();

        $labIssues = LabIssue::where('reporter_id', $userId)
            ->with(['lab', 'publicResponses.sender', 'period'])
            ->orderByDesc('created_at')
            ->get();

        $suggestions = Suggestion::where('reporter_id', $userId)
            ->with(['lab', 'reviewer', 'period'])
            ->orderByDesc('created_at')
            ->get();

        return view('user.helpdesk.history', compact('repairs', 'labIssues', 'suggestions'));
    }
}
