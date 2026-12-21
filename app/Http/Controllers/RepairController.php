<?php

namespace App\Http\Controllers;

use App\Enums\ExternalTarget;
use App\Enums\RepairStatus;
use App\Models\Components;
use App\Models\Items;
use App\Models\Labs;
use App\Models\Period;
use App\Models\Repair;
use App\Models\Repairs_item;
use App\Models\SpecAttributes;
use App\Models\Type;
use App\Models\User;
use App\Notifications\HelpdeskEmailNotification;
use App\Support\HelpdeskNotifier;
use App\Support\TicketCodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    public function viewRepairs()
    {
        $repairs = Repair::with([
            'reporter',
            'period',
            'items.type',
            'items.desk.lab',
            'items.lab',
            'items.specSetValues.specAttributes',
            'components.type',
            'components.lab',
            'components.item.desk.lab',
            'components.item.lab',
            'components.specSetValues.specAttributes',
        ])
            ->orderBy('created_at', 'desc')
            ->get();

        $labs = Labs::orderBy('name')->get();
        $types = Type::orderBy('name')->get();
        $specification = SpecAttributes::with('specValues')->get();
        $periods = Period::orderByDesc('academic_year')->orderByDesc('semester')->get();
        $staffUsers = User::with('unit')
            ->whereHas('unit', fn ($q) => $q->whereNotIn('name', ['MAHASISWA', 'PTIK', 'UPPK']))
            ->orderBy('name')
            ->get();
        $staffMap = $staffUsers->keyBy('id');

        $statusCounts = Repairs_item::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'pending' => (int) ($statusCounts[RepairStatus::PENDING->value] ?? 0),
            'in_progress' => (int) ($statusCounts[RepairStatus::IN_PROGRESS->value] ?? 0),
            'waiting_external' => (int) ($statusCounts[RepairStatus::WAITING_EXTERNAL->value] ?? 0),
            'fixed' => (int) ($statusCounts[RepairStatus::FIXED->value] ?? 0),
            'unrepairable' => (int) ($statusCounts[RepairStatus::UNREPAIRABLE->value] ?? 0),
            'cancelled' => (int) ($statusCounts[RepairStatus::CANCELLED->value] ?? 0),
        ];

        return view('admin.repairs', [
            'repairs' => $repairs,
            'labs' => $labs,
            'types' => $types,
            'specification' => $specification,
            'periods' => $periods,
            'staffUsers' => $staffUsers,
            'staffMap' => $staffMap,
            'stats' => $stats,
            'repairStatuses' => RepairStatus::cases(),
            'externalTargets' => ExternalTarget::cases(),
        ]);
    }

    public function applyRepair(Request $request)
    {
        if (!Auth::check()) {
            $message = 'Anda harus login terlebih dahulu untuk melaporkan kerusakan.';
            if ($request->wantsJson()) {
                return response()->json(['message' => $message], 401);
            }
            return redirect()->route('user.login')->with('error', $message);
        }

        $validated = $request->only(['items', 'components']);
        $valid = Validator::make($request->all(), [
            'items' => 'nullable|array',
            'items.*.id' => 'required|uuid|exists:items,id',
            'items.*.issue_description' => 'required|string|max:1000',

            'components' => 'nullable|array',
            'components.*.id' => 'required|uuid|exists:components,id',
            'components.*.issue_description' => 'required|string|max:1000',
        ], [
            'items.array' => 'Format data item tidak valid.',
            'items.*.id.exists' => 'Salah satu item tidak ditemukan di database.',
            'items.*.issue_description.required' => 'Deskripsi masalah item wajib diisi.',

            'components.array' => 'Format data komponen tidak valid.',
            'components.*.id.exists' => 'Salah satu komponen tidak ditemukan di database.',
            'components.*.issue_description.required' => 'Deskripsi masalah komponen wajib diisi.',
        ]);

        if ($valid->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $valid->errors()->first(),
                ], 422);
            }
            return redirect()->back()->withErrors($valid)->withInput();
        }

        if (empty($validated['items']) && empty($validated['components'])) {
            $msg = 'Mohon pilih minimal satu Item atau Component untuk diperbaiki.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        $reportedTime = now('Asia/Jakarta');
        $reporter = Auth::user();
        $periodId = Period::getCurrentPeriod()?->id;

        $itemIds = collect($validated['items'] ?? [])->pluck('id');
        $compIds = collect($validated['components'] ?? [])->pluck('id');
        $allIds = $itemIds->concat($compIds);

        $blocked = Repairs_item::whereIn('itemable_id', $allIds)
            ->whereIn('status', RepairStatus::activeValues())
            ->exists();

        if ($blocked) {
            $msg = 'Salah satu item atau komponen masih dalam proses perbaikan aktif dan tidak bisa diajukan lagi.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        DB::beginTransaction();
        try {
            $totalCount = $itemIds->count() + $compIds->count();
            $ticketCode = TicketCodeGenerator::generate('repairs', 'RP');

            $repair = Repair::create([
                'ticket_code' => $ticketCode,
                'name' => $reporter->name . '-' . $ticketCode . '-BATCH-' . $totalCount,
                'reported_by' => $reporter->id,
                'period_id' => $periodId,
            ]);

            $deviceSummaries = [];
            if (!empty($validated['items'])) {
                $itemModels = Items::whereIn('id', $itemIds)->with(['desk.lab', 'lab'])->get()->keyBy('id');
                $itemAttachments = [];
                foreach ($validated['items'] as $itemData) {
                    $itemModel = $itemModels->get($itemData['id']);
                    $loc = $itemModel ? Repair::resolveLocationSnapshot($itemModel) : '-';
                    $deviceSummaries[] = '- ' . ($itemModel?->name ?? 'Item') . " ({$loc})";
                    $itemAttachments[$itemData['id']] = [
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'location_snapshot' => $itemModel ? Repair::resolveLocationSnapshot($itemModel) : null,
                        'issue_description' => $itemData['issue_description'],
                        'started_at' => null,
                        'status' => RepairStatus::PENDING->value,
                    ];
                    Items::where('id', $itemData['id'])->update(['condition' => 0]);
                }
                $repair->items()->attach($itemAttachments);
            }

            if (!empty($validated['components'])) {
                $compModels = Components::whereIn('id', $compIds)->with(['item.desk.lab', 'item.lab', 'lab'])->get()->keyBy('id');
                $compAttachments = [];
                foreach ($validated['components'] as $compData) {
                    $compModel = $compModels->get($compData['id']);
                    $loc = $compModel ? Repair::resolveLocationSnapshot($compModel) : '-';
                    $deviceSummaries[] = '- ' . ($compModel?->name ?? 'Komponen') . " ({$loc})";
                    $compAttachments[$compData['id']] = [
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'location_snapshot' => $compModel ? Repair::resolveLocationSnapshot($compModel) : null,
                        'issue_description' => $compData['issue_description'],
                        'started_at' => null,
                        'status' => RepairStatus::PENDING->value,
                    ];
                    Components::where('id', $compData['id'])->update(['condition' => 0]);
                }
                $repair->components()->attach($compAttachments);
            }

            DB::commit();

            $lines = [
                "Tiket perbaikan baru telah diajukan oleh {$reporter->name}.",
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

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan perbaikan berhasil diajukan dengan kode ' . $ticketCode . '.',
                    'ticket_code' => $ticketCode,
                ], 201);
            }

            return redirect()->back()->with('success', 'Laporan perbaikan berhasil diajukan dengan kode ' . $ticketCode . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan repair : ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan laporan.',
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan laporan.');
        }
    }

    public function updateRepairStatus(Request $request, Repair $repair)
    {
        $isPartialUpdate = $request->has('items') && is_array($request->items);

        $rules = [
            'status' => [$isPartialUpdate ? 'nullable' : 'required', Rule::enum(RepairStatus::class)],
            'assigned_to' => 'nullable|uuid|exists:users,id',
            'external_target' => ['nullable', Rule::enum(ExternalTarget::class)],
            'external_note' => 'nullable|string|max:1000',
            'repair_notes' => 'nullable|string|max:1000',
            'internal_notes' => 'nullable|string|max:1000',
            'resolution_reason' => 'nullable|string|max:1000',

            'items' => 'nullable|array|min:1',
            'items.*.itemable_id' => 'required|uuid',
            'items.*.status' => ['nullable', Rule::enum(RepairStatus::class)],
            'items.*.assigned_to' => 'nullable|uuid|exists:users,id',
            'items.*.external_target' => ['nullable', Rule::enum(ExternalTarget::class)],
            'items.*.external_note' => 'nullable|string|max:1000',
            'items.*.repair_notes' => 'nullable|string|max:1000',
            'items.*.internal_notes' => 'nullable|string|max:1000',
            'items.*.resolution_reason' => 'nullable|string|max:1000',
        ];

        $validated = $request->validate($rules);
        $currentTime = now('Asia/Jakarta');

        DB::beginTransaction();
        try {
            $changedLines = [];
            if ($isPartialUpdate) {
                foreach ($validated['items'] as $itemData) {
                    $currentItem = Repairs_item::where('repair_id', $repair->id)
                        ->where('itemable_id', $itemData['itemable_id'])
                        ->first();

                    if (!$currentItem) {
                        throw new \InvalidArgumentException('ID barang tidak ditemukan dalam tiket perbaikan ini.');
                    }

                    $changeLine = $this->applyPivotUpdate($currentItem, $itemData, $currentTime);
                    if ($changeLine !== null) {
                        $changedLines[] = $changeLine;
                    }
                }
            } else {
                $repairItems = Repairs_item::where('repair_id', $repair->id)->get();
                foreach ($repairItems as $currentItem) {
                    $changeLine = $this->applyPivotUpdate($currentItem, $validated, $currentTime);
                    if ($changeLine !== null) {
                        $changedLines[] = $changeLine;
                    }
                }
            }

            DB::commit();

            if (!empty($changedLines)) {
                $repair->loadMissing('reporter');
                $ticketCode = $repair->ticket_code ?: $repair->name;
                $lines = array_merge(
                    ["Terdapat pembaruan status pada tiket perbaikan {$ticketCode}:"],
                    $changedLines,
                );
                HelpdeskNotifier::send(
                    $repair->reporter,
                    new HelpdeskEmailNotification(
                        event: 'repair.status_updated',
                        ticketCode: $ticketCode,
                        emailSubject: "[Helpdesk] Pembaruan Status Perbaikan: {$ticketCode}",
                        lines: $lines,
                        actionText: 'Lihat Riwayat Perbaikan',
                        actionUrl: route('user.helpdesk.history', ['tab' => 'repair']),
                    ),
                    Auth::id() ? (string) Auth::id() : null,
                );
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status perbaikan berhasil diperbarui.',
                    'data' => $repair->load('repairs_item'),
                ], 200);
            }

            return redirect()->back()->with('success', 'Status perbaikan berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update status repair: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan pada server.',
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan pada server.');
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function applyPivotUpdate(Repairs_item $currentItem, array $payload, \Illuminate\Support\Carbon $currentTime): ?string
    {
        $currentStatus = $currentItem->statusEnum();
        $targetStatus = isset($payload['status'])
            ? RepairStatus::from((string) $payload['status'])
            : $currentStatus;

        if (!$currentStatus->canTransitionTo($targetStatus)) {
            throw new \InvalidArgumentException(
                "Transisi status dari {$currentStatus->label()} ke {$targetStatus->label()} tidak diperbolehkan."
            );
        }

        $effectiveExternalTarget = array_key_exists('external_target', $payload)
            ? $payload['external_target']
            : ($currentItem->external_target instanceof ExternalTarget
                ? $currentItem->external_target->value
                : $currentItem->external_target);

        if ($targetStatus === RepairStatus::WAITING_EXTERNAL && empty($effectiveExternalTarget)) {
            throw new \InvalidArgumentException('Tujuan pihak luar (PTIK/UPPK/Vendor/Lainnya) wajib dipilih saat status Menunggu Pihak Luar.');
        }

        $effectiveResolutionReason = array_key_exists('resolution_reason', $payload)
            ? trim((string) ($payload['resolution_reason'] ?? ''))
            : trim((string) ($currentItem->resolution_reason ?? ''));

        if ($targetStatus === RepairStatus::CANCELLED && $effectiveResolutionReason === '') {
            throw new \InvalidArgumentException('Alasan pembatalan/penolakan wajib diisi.');
        }

        $updateData = [
            'status' => $targetStatus->value,
        ];

        if ($targetStatus === RepairStatus::IN_PROGRESS && !$currentItem->started_at) {
            $updateData['started_at'] = $currentTime;
        }

        if (in_array($targetStatus, [RepairStatus::FIXED, RepairStatus::UNREPAIRABLE, RepairStatus::CANCELLED], true)) {
            $updateData['completed_at'] = $currentTime;
        }

        foreach (['assigned_to', 'external_target', 'external_note', 'repair_notes', 'internal_notes', 'resolution_reason'] as $field) {
            if (array_key_exists($field, $payload)) {
                $updateData[$field] = $payload[$field] === '' ? null : $payload[$field];
            }
        }

        Repairs_item::where('id', $currentItem->id)->update($updateData);

        $currentItem->loadMissing('itemable');
        if ($currentItem->itemable) {
            if ($targetStatus === RepairStatus::FIXED) {
                $currentItem->itemable->update(['condition' => 1]);
            } elseif ($targetStatus === RepairStatus::UNREPAIRABLE) {
                $currentItem->itemable->update(['condition' => 0]);
            } elseif ($targetStatus === RepairStatus::CANCELLED) {
                $hasOtherActive = Repairs_item::hasOtherActiveRepair(
                    $currentItem->itemable_type,
                    $currentItem->itemable_id,
                    $currentItem->id
                );
                if (!$hasOtherActive) {
                    $currentItem->itemable->update(['condition' => 1]);
                }
            }
        }

        if ($targetStatus === $currentStatus) {
            return null;
        }

        $deviceName = $currentItem->itemable?->name ?? 'Perangkat';
        $statusText = $targetStatus->userLabel();
        if ($targetStatus === RepairStatus::WAITING_EXTERNAL && !empty($effectiveExternalTarget)) {
            $extLabel = ExternalTarget::tryFrom((string) $effectiveExternalTarget)?->label() ?? (string) $effectiveExternalTarget;
            $statusText = "Diteruskan ke {$extLabel}";
        }

        $summary = "- {$deviceName}: {$statusText}";
        $publicNotes = array_key_exists('repair_notes', $updateData)
            ? trim((string) ($updateData['repair_notes'] ?? ''))
            : trim((string) ($currentItem->repair_notes ?? ''));
        if ($publicNotes !== '') {
            $summary .= " | Catatan teknisi: {$publicNotes}";
        }
        if ($targetStatus === RepairStatus::CANCELLED && $effectiveResolutionReason !== '') {
            $summary .= " | Alasan: {$effectiveResolutionReason}";
        }

        return $summary;
    }
}
