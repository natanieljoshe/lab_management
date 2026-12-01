<?php

namespace App\Http\Controllers;

use App\Models\Desks;
use App\Models\Labs;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DesksController extends Controller
{
    public function updateLocation(Request $request, Labs $lab, Desks $desk)
    {
        $request->validate([
            'location' => 'required|string|max:10',
            'swap_desk_id' => 'nullable|string|exists:desks,id',
            'swap_location' => 'nullable|string|max:10',
        ]);

        if (!$desk) {
            return response()->json([
                'success' => false,
                'message' => 'Meja tidak ditemukan.'
            ], 404);
        }

        if ($desk->lab_id != $lab->id) {
            return response()->json([
                'success' => false,
                'message' => 'Meja ini bukan milik laboratorium tersebut. Mohon muat ulang halaman ini.'
            ], 403);
        }

        $oldLocation = $desk->location;
        $newLocation = $request->input('location');

        DB::transaction(function () use ($request, $lab, $desk, $oldLocation, $newLocation) {
            $desk->location = $newLocation;
            $desk->save();

            if ($request->filled('swap_desk_id')) {
                Desks::where('id', $request->input('swap_desk_id'))
                    ->where('lab_id', $lab->id)
                    ->update(['location' => $request->input('swap_location', $oldLocation)]);
            }
        });

        $message = 'Posisi meja berhasil diperbarui dari ' . $oldLocation . ' ke ' . $newLocation;

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function batchCreate(Request $request, Labs $lab)
    {
        $validated = $request->validate([
            'desks' => 'required|array',
            'desks.*.location' => 'required|string|max:10',
        ]);

        $createdDesks = [];

        foreach ($validated['desks'] as $deskData) {
            // Logika disesuaikan dengan model Anda
            $newDesk = Desks::create([
                'location' => $deskData['location'],
                'lab_id' => $lab->id,
                'serial_code' => 'TEMP-' . Str::random(8),
                'condition' => 1,
            ]);

            $createdDesks[] = $newDesk->load(['items.components', 'items.spec']);
        }

        return response()->json([
            'success' => true,
            'message' => count($createdDesks) . ' meja baru berhasil ditambahkan.',
            'created_desks' => $createdDesks,
        ]);
    }


    public function batchDelete(Request $request, $labId)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'ids'         => 'required|array',
            'ids.*'       => 'string|exists:desks,id',
            'delete_mode' => [ // Validasi mode pilihan
                'required',
                'string',
                Rule::in(['delete_items_only', 'delete_all']), // Harus salah satu
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Input tidak valid.', 'errors' => $validator->errors()], 422);
        }

        $idsOfDesks = $request->input('ids'); // Ini adalah ID Meja
        $deleteMode = $request->input('delete_mode');

        DB::beginTransaction();

        try {
            $message = '';

            // 3. Jalankan logika berdasarkan mode
            if ($deleteMode === 'delete_all') {
                // OPSI 1: Hapus MEJA DAN ITEM

                // Hapus item dulu
                Items::whereIn('desk_id', $idsOfDesks)->delete();

                // Hapus meja
                $deletedCount = Desks::where('lab_id', $labId)
                    ->whereIn('id', $idsOfDesks)
                    ->delete();

                if ($deletedCount == 0) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Tidak ada meja yang ditemukan untuk dihapus.'], 404);
                }

                $message = $deletedCount . ' meja dan item terkait berhasil dihapus permanen.';
            } else {
                // OPSI 2: Hapus ITEM SAJA

                $itemCount = Items::whereIn('desk_id', $idsOfDesks)->delete();

                // Kita tidak menghapus meja, jadi $deletedCount = 0
                // tapi kita perlu tahu berapa banyak item yang dihapus
                if ($itemCount == 0) {
                    DB::rollBack(); // Rollback jika tidak ada item sama sekali
                    return response()->json(['success' => false, 'message' => 'Tidak ada item yang ditemukan di meja tersebut.'], 404);
                }

                // Asumsi: Jika item dihapus, kondisi meja kembali 'bagus'
                Desks::where('lab_id', $labId)
                    ->whereIn('id', $idsOfDesks)
                    ->update(['condition' => 1]);

                $message = $itemCount . ' item dari ' . count($idsOfDesks) . ' berhasil dihapus. Meja tetap ada.';
            }

            // 5. Commit Transaksi
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error batch action: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan pada server. ' . $e->getMessage()], 500);
        }
    }

    public function storeItems(Request $request, $deskId)
    {
        $data = $request->only(['item_ids']);
        $data['desk_id'] = $deskId;

        $validator = Validator::make($data, [
            'desk_id' => 'required|exists:desks,id',
            'item_ids' => 'required|array|min:1',
            'item_ids.*' => [
                'required',
                'string',
                // item exists dan 'desk_id' masih NULL
                Rule::exists('items', 'id')->whereNull('desk_id'),
            ],
        ], [
            'desk_id.exists' => 'Meja yang dipilih tidak valid.',
            'item_ids.required' => 'Tidak ada item yang dipilih.',
            'item_ids.min' => 'Pilih minimal satu item.',
            'item_ids.*.exists' => 'Satu atau lebih item yang dipilih tidak valid atau sudah digunakan di meja lain.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            DB::beginTransaction();

            Items::whereIn('id', $data['item_ids'])
                ->update(['desk_id' => $deskId]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($data['item_ids']) . ' item berhasil ditambahkan ke meja ini.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storeItems: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server saat menyimpan data.',
            ], 500);
        }
    }
}
