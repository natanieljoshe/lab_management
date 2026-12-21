<?php

namespace App\Http\Controllers;

use App\Enums\SuggestionCategory;
use App\Enums\SuggestionStatus;
use App\Models\Labs;
use App\Models\Period;
use App\Models\Suggestion;
use App\Notifications\HelpdeskEmailNotification;
use App\Support\HelpdeskNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SuggestionController extends Controller
{
    public function index()
    {
        $suggestions = Suggestion::with(['reporter.unit', 'reviewer', 'lab', 'period'])
            ->orderByDesc('created_at')
            ->get();

        $labs = Labs::orderBy('name')->get();
        $periods = Period::orderByDesc('academic_year')->orderByDesc('semester')->get();

        $statusCounts = Suggestion::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'submitted' => (int) ($statusCounts[SuggestionStatus::SUBMITTED->value] ?? 0),
            'under_review' => (int) ($statusCounts[SuggestionStatus::UNDER_REVIEW->value] ?? 0),
            'accepted' => (int) ($statusCounts[SuggestionStatus::ACCEPTED->value] ?? 0),
            'implemented' => (int) ($statusCounts[SuggestionStatus::IMPLEMENTED->value] ?? 0),
            'declined' => (int) ($statusCounts[SuggestionStatus::DECLINED->value] ?? 0),
        ];

        return view('admin.suggestions', [
            'suggestions' => $suggestions,
            'labs' => $labs,
            'periods' => $periods,
            'stats' => $stats,
            'suggestionStatuses' => SuggestionStatus::cases(),
            'suggestionCategories' => SuggestionCategory::cases(),
        ]);
    }

    public function show(Suggestion $suggestion)
    {
        $suggestion->load(['reporter.unit', 'reviewer', 'lab', 'period']);

        return response()->json([
            'success' => true,
            'suggestion' => [
                'id' => $suggestion->id,
                'ticket_code' => $suggestion->ticket_code,
                'category' => $suggestion->category?->value,
                'category_label' => $suggestion->category?->label(),
                'title' => $suggestion->title,
                'description' => $suggestion->description,
                'attachment_url' => $suggestion->attachment_path ? asset('storage/' . $suggestion->attachment_path) : null,
                'status' => $suggestion->status?->value,
                'status_label' => $suggestion->status?->label(),
                'admin_response' => $suggestion->admin_response,
                'reviewer_name' => $suggestion->reviewer?->name,
                'reviewed_at' => $suggestion->reviewed_at?->toIso8601String(),
                'lab' => $suggestion->lab ? ['id' => $suggestion->lab->id, 'name' => $suggestion->lab->name] : null,
                'reporter' => [
                    'name' => $suggestion->reporter?->name ?? 'User',
                    'email' => $suggestion->reporter?->email ?? '-',
                    'unit' => $suggestion->reporter?->unit?->name ?? '-',
                ],
                'created_at' => $suggestion->created_at?->toIso8601String(),
            ],
        ]);
    }

    public function review(Request $request, Suggestion $suggestion)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(SuggestionStatus::class)],
            'admin_response' => 'nullable|string|max:3000',
        ]);

        $currentStatus = $suggestion->status instanceof SuggestionStatus
            ? $suggestion->status
            : SuggestionStatus::from((string) $suggestion->status);
        $newStatus = SuggestionStatus::from((string) $validated['status']);

        if (!$currentStatus->canTransitionTo($newStatus)) {
            return response()->json([
                'success' => false,
                'message' => "Transisi status dari {$currentStatus->label()} ke {$newStatus->label()} tidak diperbolehkan.",
            ], 422);
        }

        $responseText = array_key_exists('admin_response', $validated)
            ? trim((string) ($validated['admin_response'] ?? ''))
            : trim((string) ($suggestion->admin_response ?? ''));

        if ($newStatus === SuggestionStatus::DECLINED && $responseText === '') {
            return response()->json([
                'success' => false,
                'message' => 'Alasan penolakan wajib diisi saat status Ditolak.',
            ], 422);
        }

        try {
            $oldResponse = $suggestion->admin_response;
            $suggestion->status = $newStatus;
            $suggestion->admin_response = $responseText !== '' ? $responseText : null;
            $suggestion->reviewed_by = Auth::id();
            $suggestion->reviewed_at = now('Asia/Jakarta');
            $suggestion->save();

            $isDecisionStatus = in_array($newStatus, [
                SuggestionStatus::ACCEPTED,
                SuggestionStatus::IMPLEMENTED,
                SuggestionStatus::DECLINED,
            ], true);
            if ($isDecisionStatus && ($currentStatus !== $newStatus || $oldResponse !== $suggestion->admin_response)) {
                $suggestion->loadMissing('reporter');
                $lines = [
                    'Terdapat keputusan terbaru untuk saran yang Anda kirimkan.',
                    "Kode tiket: {$suggestion->ticket_code}",
                    "Judul: {$suggestion->title}",
                    "Status: {$newStatus->label()}",
                ];
                if ($suggestion->admin_response) {
                    $lines[] = "Tanggapan lab: {$suggestion->admin_response}";
                }
                HelpdeskNotifier::send(
                    $suggestion->reporter,
                    new HelpdeskEmailNotification(
                        event: 'suggestion.reviewed',
                        ticketCode: $suggestion->ticket_code,
                        emailSubject: "[Helpdesk] Keputusan Saran: {$suggestion->ticket_code}",
                        lines: $lines,
                        actionText: 'Lihat Status Saran',
                        actionUrl: route('user.helpdesk.history', ['tab' => 'suggestion']),
                    ),
                    Auth::id() ? (string) Auth::id() : null,
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Keputusan saran berhasil disimpan.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error review Suggestion: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan keputusan saran.',
            ], 500);
        }
    }
}
