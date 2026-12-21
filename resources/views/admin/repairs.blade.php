@extends('layouts.admin')

@section('title', 'Manajemen Perbaikan')

@section('style')
    <style>
        .dataTables_wrapper .dataTables_filter { display: none; }
        .dataTables_wrapper .dataTables_length select {
            padding: .3rem .75rem;
            padding-right: 2rem;
            font-size: .875rem;
            border-radius: .5rem;
            border-color: #d1d5db;
            cursor: pointer;
        }
        .dataTables_wrapper .dataTables_info {
            font-size: .875rem;
            color: #6b7280;
            padding-top: .5rem;
        }
        #repairs-datatable-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }
        #repairs-table { min-width: 1180px; }
        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            align-items: center;
            gap: .25rem;
            padding-top: .5rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .375rem .75rem;
            font-size: .875rem;
            font-weight: 500;
            border-radius: .5rem;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #374151;
            cursor: pointer;
            transition: all .2s;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4f46e5 !important;
            color: #fff !important;
            border-color: #4f46e5 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .5;
            cursor: not-allowed;
        }
        table.dataTable.no-footer { border-bottom: 1px solid #e5e7eb !important; }
        .ts-dropdown { z-index: 3005; }
    </style>
@endsection

@section('body')
    <div class="flex flex-col md:flex-row w-full py-4 shadow-md items-center justify-center mb-5 px-6 md:px-4">
        <h1 class="text-center text-4xl uppercase font-bold mb-2 md:mb-0">Daftar Perbaikan</h1>
    </div>

    {{-- KPI Ringkas --}}
    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pending</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">In Progress</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-purple-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-purple-700">Pihak Luar</p>
                <p class="text-2xl font-bold text-purple-700 mt-1">{{ $stats['waiting_external'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-emerald-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Berhasil</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['fixed'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Tidak Bisa Diperbaiki</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['unrepairable'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dibatalkan</p>
                <p class="text-2xl font-bold text-slate-600 mt-1">{{ $stats['cancelled'] }}</p>
            </div>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter & Pencarian</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 filter-select">
                <div>
                    <label for="filter_period" class="block text-sm font-semibold text-gray-700 mb-2">Periode Akademik</label>
                    <select id="filter_period" class="filter-input" placeholder="Semua Periode...">
                        <option value="">Semua Periode</option>
                        @foreach ($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->academic_year }} - {{ $p->semester }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_repair_status" class="block text-sm font-semibold text-gray-700 mb-2">Status Item</label>
                    <select id="filter_repair_status" class="filter-input" placeholder="Semua Status...">
                        <option value="">Semua Status</option>
                        @foreach ($repairStatuses as $st)
                            <option value="{{ $st->value }}">{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_external_target" class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Pihak Luar</label>
                    <select id="filter_external_target" class="filter-input" placeholder="Semua Tujuan...">
                        <option value="">Semua</option>
                        @foreach ($externalTargets as $target)
                            <option value="{{ $target->value }}">{{ $target->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_lab_select" class="block text-sm font-semibold text-gray-700 mb-2">Laboratorium</label>
                    <select id="filter_lab_select" class="filter-input" placeholder="Semua Lab...">
                        <option value="">Semua Laboratorium</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                        @endforeach
                        <option value="null">Belum Terpasang / Gudang</option>
                    </select>
                </div>

                <div>
                    <label for="filter_type_select" class="block text-sm font-semibold text-gray-700 mb-2">Tipe Barang</label>
                    <select id="filter_type_select" class="filter-input" placeholder="Semua Tipe...">
                        <option value="">Semua Tipe</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_pic" class="block text-sm font-semibold text-gray-700 mb-2">PIC Staf Lab</label>
                    <select id="filter_pic" class="filter-input" placeholder="Semua PIC...">
                        <option value="">Semua PIC</option>
                        <option value="unassigned">Belum Ditugaskan</option>
                        @foreach ($staffUsers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_spec_attr" class="block text-sm font-semibold text-gray-700 mb-2">Atribut Spesifikasi</label>
                    <select id="filter_spec_attr" class="filter-input" placeholder="Pilih Atribut...">
                        <option value="">Semua Atribut</option>
                        @foreach ($specification as $spec)
                            <option value="{{ $spec->id }}" data-values='@json($spec->specValues)'>{{ $spec->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_spec_val" class="block text-sm font-semibold text-gray-700 mb-2">Nilai Spesifikasi</label>
                    <select id="filter_spec_val" class="filter-input" placeholder="Pilih Atribut Dulu..." disabled></select>
                </div>

                <div>
                    <label for="filter_reporter" class="block text-sm font-semibold text-gray-700 mb-2">Pelapor</label>
                    <select id="filter_reporter" class="filter-input" placeholder="Semua Pelapor...">
                        <option value="">Semua Pelapor</option>
                        @foreach ($repairs->unique('reported_by') as $r)
                            @if ($r->reporter)
                                <option value="{{ $r->reporter->name }}">{{ $r->reporter->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                <div class="relative flex w-full">
                    <input id="datatable-search-input" type="search"
                        class="relative m-0 -mr-0.5 block w-[1px] min-w-0 flex-auto rounded-l border border-solid border-neutral-300 bg-transparent px-3 py-[0.6rem] text-base text-neutral-700 outline-none focus:border-indigo-500"
                        placeholder="Cari kode tiket, nama barang, SN, pelapor, atau masalah..." aria-label="Search" />
                    <button class="relative z-[2] flex items-center rounded-r bg-indigo-600 px-6 py-2.5 text-xs font-medium uppercase text-white" type="button">
                        Cari
                    </button>
                </div>
                <button id="reset-filter-btn" type="button"
                    class="px-6 py-2 bg-gray-200 w-full sm:w-auto text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Tabel Utama --}}
    <div class="max-w-7xl mx-auto px-6 pb-12 space-y-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Laporan Perbaikan</h2>
                <div class="flex items-center gap-3">
                    <span id="bulk-selection-info" class="text-xs text-gray-500 hidden"></span>
                    <button type="button" id="btn-bulk-update"
                        class="hidden px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors">
                        Update Baris Terpilih
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div id="repairs-datatable-wrapper" class="w-full min-w-0">
                    <table id="repairs-table" class="w-full text-sm pb-3 text-left text-gray-500 display responsive" style="width:100%">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-4 py-4 text-center w-10">Pilih</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Barang & Tipe</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Lokasi</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Keluhan & Catatan</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Tiket, Pelapor & PIC</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Status</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider">Waktu</th>
                                <th scope="col" class="px-5 py-4 font-bold tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($repairs as $repair)
                                @php
                                    $ticketCode = $repair->ticket_code ?: $repair->name;
                                    $mergedItems = $repair->items
                                        ->map(function ($item) {
                                            $item->is_component = false;
                                            return $item;
                                        })
                                        ->concat(
                                            $repair->components->map(function ($comp) {
                                                $comp->is_component = true;
                                                return $comp;
                                            })
                                        );
                                @endphp

                                @foreach ($mergedItems as $item)
                                    @php
                                        $pivot = $item->pivot;
                                        $statusEnum = $pivot->statusEnum();
                                        $itemName = $item->name ?? 'Unknown';
                                        $itemCode = $item->serial_code ?? '-';
                                        $itemTypeId = $item->type_id ?? '';
                                        $itemTypeName = $item->type->name ?? 'N/A';

                                        $labId = 'null';
                                        $fallbackLocation = 'Gudang / Belum Terpasang';
                                        if (!$item->is_component) {
                                            if ($item->desk) {
                                                $labId = $item->desk->lab_id;
                                                $fallbackLocation = ($item->desk->lab->name ?? 'Lab') . ' - Meja ' . $item->desk->location;
                                            } elseif ($item->lab) {
                                                $labId = $item->lab_id;
                                                $fallbackLocation = $item->lab->name . ' - Storage';
                                            }
                                        } else {
                                            if ($item->item && $item->item->desk) {
                                                $labId = $item->item->desk->lab_id;
                                                $fallbackLocation = ($item->item->desk->lab->name ?? 'Lab') . ' - Meja ' . $item->item->desk->location;
                                            } elseif ($item->item && $item->item->lab) {
                                                $labId = $item->item->lab_id;
                                                $fallbackLocation = $item->item->lab->name . ' - Storage';
                                            } elseif ($item->lab) {
                                                $labId = $item->lab_id;
                                                $fallbackLocation = $item->lab->name . ' - Storage';
                                            }
                                        }
                                        $locationName = $pivot->location_snapshot ?: $fallbackLocation;

                                        $specValueIds = $item->specSetValues ? $item->specSetValues->pluck('id')->toArray() : [];
                                        $specJson = json_encode($specValueIds);

                                        $externalTargetVal = $pivot->external_target instanceof \App\Enums\ExternalTarget
                                            ? $pivot->external_target->value
                                            : ($pivot->external_target ?? '');
                                        $externalTargetLabel = $pivot->externalTargetLabel();
                                        $picUser = $pivot->assigned_to ? $staffMap->get($pivot->assigned_to) : null;

                                        $statusClass = match ($statusEnum) {
                                            \App\Enums\RepairStatus::PENDING => 'bg-gray-100 text-gray-700',
                                            \App\Enums\RepairStatus::IN_PROGRESS => 'bg-amber-100 text-amber-800',
                                            \App\Enums\RepairStatus::WAITING_EXTERNAL => 'bg-purple-100 text-purple-800',
                                            \App\Enums\RepairStatus::FIXED => 'bg-emerald-100 text-emerald-800',
                                            \App\Enums\RepairStatus::UNREPAIRABLE => 'bg-red-100 text-red-800',
                                            \App\Enums\RepairStatus::CANCELLED => 'bg-slate-200 text-slate-700',
                                        };
                                        $isTerminalCancelled = $statusEnum === \App\Enums\RepairStatus::CANCELLED;
                                        $orderTime = $repair->created_at ? $repair->created_at->timestamp : 0;
                                    @endphp

                                    <tr class="repair-row"
                                        data-repair-id="{{ $repair->id }}"
                                        data-itemable-id="{{ $item->id }}"
                                        data-repair-status="{{ $statusEnum->value }}"
                                        data-period-id="{{ $repair->period_id ?? '' }}"
                                        data-lab-id="{{ $labId }}"
                                        data-type-id="{{ $itemTypeId }}"
                                        data-pic-id="{{ $pivot->assigned_to ?: 'unassigned' }}"
                                        data-external-target="{{ $externalTargetVal }}"
                                        data-specs="{{ $specJson }}"
                                        data-reporter="{{ $repair->reporter->name ?? '' }}">

                                        <td class="px-4 py-4 text-center">
                                            <input type="checkbox"
                                                class="bulk-row-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                data-repair-id="{{ $repair->id }}"
                                                data-ticket-code="{{ $ticketCode }}"
                                                data-itemable-id="{{ $item->id }}"
                                                data-current-status="{{ $statusEnum->value }}"
                                                {{ $isTerminalCancelled ? 'disabled' : '' }}>
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900">{{ $itemName }}</div>
                                            <div class="text-xs text-gray-500 font-mono">{{ $itemCode }}</div>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700 mt-1">
                                                {{ $item->is_component ? 'Component' : 'Item' }}: {{ $itemTypeName }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="text-sm text-gray-700">{{ $locationName }}</div>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="text-xs font-bold text-gray-800">Keluhan:</div>
                                            <div class="text-xs text-gray-600 max-w-xs whitespace-normal break-words mb-1.5">
                                                {{ Str::limit($pivot->issue_description, 90) }}
                                            </div>
                                            @if ($pivot->attachment_path)
                                                <a href="{{ asset('storage/' . $pivot->attachment_path) }}" target="_blank" rel="noopener"
                                                    class="inline-flex items-center text-[11px] font-semibold text-indigo-600 hover:underline mb-1.5">
                                                    Lihat Foto Lampiran
                                                </a>
                                            @endif
                                            @if ($pivot->repair_notes)
                                                <div class="text-xs font-bold text-gray-800">Catatan Publik:</div>
                                                <div class="text-xs text-gray-600 max-w-xs whitespace-normal break-words mb-1">
                                                    {{ Str::limit($pivot->repair_notes, 70) }}
                                                </div>
                                            @endif
                                            @if ($pivot->internal_notes)
                                                <div class="text-[11px] font-bold text-slate-600">Internal:</div>
                                                <div class="text-[11px] text-slate-500 max-w-xs whitespace-normal break-words mb-1">
                                                    {{ Str::limit($pivot->internal_notes, 70) }}
                                                </div>
                                            @endif
                                            @if ($pivot->resolution_reason)
                                                <div class="text-[11px] font-bold text-red-700">Alasan Batal/Tolak:</div>
                                                <div class="text-[11px] text-red-600 max-w-xs whitespace-normal break-words">
                                                    {{ Str::limit($pivot->resolution_reason, 70) }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <div class="text-xs font-mono font-bold text-indigo-700">{{ $ticketCode }}</div>
                                            <div class="text-xs text-gray-800 mt-1">{{ $repair->reporter->name ?? 'System' }}</div>
                                            <div class="text-[11px] text-gray-500 mt-1">
                                                PIC: <span class="font-semibold text-gray-700">{{ $picUser ? $picUser->name : 'Belum ditugaskan' }}</span>
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full {{ $statusClass }}">
                                                {{ $statusEnum->label() }}
                                            </span>
                                            @if ($externalTargetLabel)
                                                <div class="text-[11px] text-purple-700 font-semibold mt-1">
                                                    Tujuan: {{ $externalTargetLabel }}
                                                </div>
                                            @endif
                                            @if ($pivot->external_note)
                                                <div class="text-[11px] text-gray-500 max-w-[180px] whitespace-normal break-words">
                                                    {{ Str::limit($pivot->external_note, 60) }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap" data-order="{{ $orderTime }}">
                                            <div class="flex flex-col gap-1 text-xs text-gray-600">
                                                <div><span class="font-semibold text-gray-500">Lapor:</span> {{ $repair->created_at ? $repair->created_at->format('d/m H:i') : '-' }}</div>
                                                @if ($pivot->started_at)
                                                    <div><span class="font-semibold text-gray-500">Mulai:</span> {{ \Carbon\Carbon::parse($pivot->started_at)->format('d/m H:i') }}</div>
                                                @endif
                                                @if ($pivot->completed_at)
                                                    <div><span class="font-semibold text-gray-500">Selesai:</span> {{ \Carbon\Carbon::parse($pivot->completed_at)->format('d/m H:i') }}</div>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 whitespace-nowrap text-center">
                                            <button type="button"
                                                class="btn-open-update-status px-3 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 text-xs font-semibold rounded-md shadow-sm transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                                                data-repair-id="{{ $repair->id }}"
                                                data-ticket-code="{{ $ticketCode }}"
                                                data-itemable-id="{{ $item->id }}"
                                                data-current-status="{{ $statusEnum->value }}"
                                                data-current-pic="{{ $pivot->assigned_to ?? '' }}"
                                                data-current-external-target="{{ $externalTargetVal }}"
                                                data-current-external-note="{{ $pivot->external_note ?? '' }}"
                                                data-current-notes="{{ $pivot->repair_notes ?? '' }}"
                                                data-current-internal-notes="{{ $pivot->internal_notes ?? '' }}"
                                                data-current-reason="{{ $pivot->resolution_reason ?? '' }}"
                                                data-item-name="{{ $itemName }}"
                                                data-issue="{{ $pivot->issue_description }}"
                                                {{ $isTerminalCancelled ? 'disabled' : '' }}>
                                                Update
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Update Status (Single & Bulk dalam 1 batch) --}}
    <div id="update-status-modal" class="hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 z-[3000]"></div>
        <div id="update-status-overlay" class="fixed inset-0 flex items-center justify-center p-4 z-[3001]">
            <div class="relative bg-white rounded-lg shadow-xl w-full max-w-lg flex flex-col max-h-[90vh]">
                <div class="flex justify-between items-center p-4 border-b border-gray-200 rounded-t bg-gray-50">
                    <div>
                        <h3 id="modal-heading" class="text-lg font-semibold text-gray-900">Update Status Item</h3>
                        <p id="modal-ticket-code" class="text-xs font-mono text-indigo-700"></p>
                    </div>
                    <button id="close-modal-btn" type="button" class="text-gray-400 hover:text-gray-600 px-2 py-1 text-xl leading-none">&times;</button>
                </div>

                <div class="p-6 space-y-4 overflow-y-auto">
                    <div id="modal-single-info" class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <p class="text-xs text-blue-800 font-semibold mb-1">Barang:</p>
                        <p id="modal-item-name" class="text-sm text-gray-700 font-bold"></p>
                        <p class="text-xs text-blue-800 font-semibold mt-2 mb-1">Masalah:</p>
                        <p id="modal-issue" class="text-xs text-gray-600 whitespace-pre-line"></p>
                    </div>

                    <div id="modal-bulk-info" class="hidden bg-indigo-50 p-3 rounded-lg border border-indigo-100 text-xs text-indigo-900"></div>

                    <form id="update-status-form" class="space-y-4">
                        @csrf
                        <input type="hidden" id="modal-repair-id">

                        <div>
                            <label for="modal-status-select" class="block text-sm font-semibold text-gray-700 mb-1">Status Baru</label>
                            <select id="modal-status-select" class="w-full rounded-lg border-gray-300 text-sm"></select>
                        </div>

                        <div>
                            <label for="modal-assigned-to" class="block text-sm font-semibold text-gray-700 mb-1">PIC Staf Lab</label>
                            <select id="modal-assigned-to" class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Belum ditugaskan --</option>
                                @foreach ($staffUsers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->unit->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="external-fields" class="hidden space-y-3 p-3 bg-purple-50 border border-purple-200 rounded-lg">
                            <div>
                                <label for="modal-external-target" class="block text-xs font-semibold text-purple-900 mb-1">Tujuan Eskalasi <span class="text-red-500">*</span></label>
                                <select id="modal-external-target" class="w-full rounded-lg border-purple-300 text-sm bg-white">
                                    <option value="">-- Pilih Pihak Luar --</option>
                                    @foreach ($externalTargets as $target)
                                        <option value="{{ $target->value }}">{{ $target->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="modal-external-note" class="block text-xs font-semibold text-purple-900 mb-1">Catatan Eskalasi (No. Tiket / Tanggal Disampaikan)</label>
                                <textarea id="modal-external-note" rows="2" maxlength="1000"
                                    class="w-full rounded-lg border-purple-300 text-sm bg-white"
                                    placeholder="Contoh: Disampaikan ke UPPK 22/12 via email..."></textarea>
                            </div>
                        </div>

                        <div id="cancel-reason-field" class="hidden p-3 bg-red-50 border border-red-200 rounded-lg">
                            <label for="modal-resolution-reason" class="block text-xs font-semibold text-red-900 mb-1">Alasan Pembatalan / Penolakan <span class="text-red-500">*</span></label>
                            <textarea id="modal-resolution-reason" rows="2" maxlength="1000"
                                class="w-full rounded-lg border-red-300 text-sm bg-white"
                                placeholder="Contoh: Laporan duplikat / perangkat normal saat dicek..."></textarea>
                        </div>

                        <div>
                            <label for="modal-repair-notes" class="block text-sm font-semibold text-gray-700 mb-1">Catatan Publik (Terlihat Pelapor)</label>
                            <textarea id="modal-repair-notes" rows="2" maxlength="1000"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"
                                placeholder="Contoh: Kabel HDMI diganti baru..."></textarea>
                        </div>

                        <div>
                            <label for="modal-internal-notes" class="block text-sm font-semibold text-gray-700 mb-1">Catatan Internal Teknisi</label>
                            <textarea id="modal-internal-notes" rows="2" maxlength="1000"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-slate-50"
                                placeholder="Hanya terlihat oleh staf Lab..."></textarea>
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" id="cancel-modal-btn"
                                class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                            <button type="submit" id="submit-status-btn"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const STATUS_OPTIONS = {
            PENDING: { label: 'Pending', next: ['PENDING', 'IN_PROGRESS', 'FIXED', 'CANCELLED'] },
            IN_PROGRESS: { label: 'In Progress', next: ['IN_PROGRESS', 'WAITING_EXTERNAL', 'FIXED', 'UNREPAIRABLE'] },
            WAITING_EXTERNAL: { label: 'Menunggu Pihak Luar', next: ['WAITING_EXTERNAL', 'IN_PROGRESS', 'FIXED', 'UNREPAIRABLE'] },
            FIXED: { label: 'Berhasil Diperbaiki', next: ['FIXED', 'UNREPAIRABLE'] },
            UNREPAIRABLE: { label: 'Tidak Dapat Diperbaiki', next: ['UNREPAIRABLE', 'FIXED'] },
            CANCELLED: { label: 'Dibatalkan / Ditolak', next: ['CANCELLED'] },
        };

        let tomSelects = {};
        let dataTableInstance;
        let activeBatchTargets = [];

        function showLoading(title = 'Loading...', text = 'Silakan tunggu...') {
            Swal.fire({ title, text, allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        }

        function syncConditionalFields() {
            const status = document.getElementById('modal-status-select').value;
            document.getElementById('external-fields').classList.toggle('hidden', status !== 'WAITING_EXTERNAL');
            document.getElementById('cancel-reason-field').classList.toggle('hidden', status !== 'CANCELLED');
        }

        function populateStatusOptions(allowedStatuses, selectedValue) {
            const select = document.getElementById('modal-status-select');
            select.innerHTML = '';
            allowedStatuses.forEach(code => {
                const opt = document.createElement('option');
                opt.value = code;
                opt.textContent = STATUS_OPTIONS[code]?.label || code;
                select.appendChild(opt);
            });
            select.value = selectedValue;
            syncConditionalFields();
        }

        function getSelectedCheckboxes() {
            return Array.from(document.querySelectorAll('.bulk-row-checkbox:checked'));
        }

        function refreshBulkBar() {
            const checked = getSelectedCheckboxes();
            const info = document.getElementById('bulk-selection-info');
            const btn = document.getElementById('btn-bulk-update');

            if (checked.length === 0) {
                info.classList.add('hidden');
                btn.classList.add('hidden');
                return;
            }

            const repairIds = [...new Set(checked.map(c => c.dataset.repairId))];
            info.classList.remove('hidden');
            btn.classList.remove('hidden');

            if (repairIds.length > 1) {
                info.textContent = `${checked.length} baris terpilih dari ${repairIds.length} tiket berbeda (pilih dalam 1 tiket untuk bulk update).`;
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                info.textContent = `${checked.length} item terpilih pada tiket ${checked[0].dataset.ticketCode}.`;
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('repairs')?.classList.add('bg-slate-100', 'active');

            tomSelects.period = new TomSelect('#filter_period', { plugins: ['clear_button'] });
            tomSelects.status = new TomSelect('#filter_repair_status', { plugins: ['clear_button'] });
            tomSelects.externalTarget = new TomSelect('#filter_external_target', { plugins: ['clear_button'] });
            tomSelects.lab = new TomSelect('#filter_lab_select', { plugins: ['clear_button'] });
            tomSelects.type = new TomSelect('#filter_type_select', { plugins: ['clear_button'] });
            tomSelects.pic = new TomSelect('#filter_pic', { plugins: ['clear_button'] });
            tomSelects.reporter = new TomSelect('#filter_reporter', { plugins: ['clear_button'] });
            tomSelects.specVal = new TomSelect('#filter_spec_val', { plugins: ['clear_button'] });
            tomSelects.specVal.disable();

            tomSelects.specAttr = new TomSelect('#filter_spec_attr', {
                plugins: ['clear_button'],
                onChange: (value) => {
                    tomSelects.specVal.clear();
                    tomSelects.specVal.clearOptions();
                    if (!value) {
                        tomSelects.specVal.disable();
                    } else {
                        const selectedOption = Array.from(document.querySelectorAll('#filter_spec_attr option'))
                            .find(option => option.value === value);
                        if (selectedOption && selectedOption.dataset.values) {
                            try {
                                const values = JSON.parse(selectedOption.dataset.values);
                                tomSelects.specVal.addOptions(values.map(v => ({ value: v.id, text: v.value })));
                                tomSelects.specVal.enable();
                            } catch (e) {
                                console.error(e);
                            }
                        }
                    }
                    dataTableInstance.draw();
                }
            });

            dataTableInstance = $('#repairs-table').DataTable({
                responsive: true,
                autoWidth: false,
                dom: 't<"flex flex-col md:flex-row justify-between items-center gap-4 px-6 py-6 border-t border-gray-100"<"flex items-center gap-4"li>p>',
                pageLength: 10,
                order: [[6, 'desc']],
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'All']],
                language: {
                    lengthMenu: 'Show _MENU_',
                    emptyTable: 'Belum ada data perbaikan.',
                    zeroRecords: 'Tidak ada data perbaikan yang cocok.',
                },
                columnDefs: [{ orderable: false, targets: [0, 7] }],
            });

            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'repairs-table') return true;
                const row = dataTableInstance.row(dataIndex).node();
                if (!row) return true;

                const periodVal = tomSelects.period.getValue();
                const statusVal = tomSelects.status.getValue();
                const extVal = tomSelects.externalTarget.getValue();
                const labVal = tomSelects.lab.getValue();
                const typeVal = tomSelects.type.getValue();
                const picVal = tomSelects.pic.getValue();
                const reporterVal = tomSelects.reporter.getValue();
                const specValVal = tomSelects.specVal.getValue();
                const rowSpecs = JSON.parse(row.dataset.specs || '[]');

                return (!periodVal || row.dataset.periodId === periodVal)
                    && (!statusVal || row.dataset.repairStatus === statusVal)
                    && (!extVal || row.dataset.externalTarget === extVal)
                    && (!labVal || row.dataset.labId === labVal)
                    && (!typeVal || row.dataset.typeId === typeVal)
                    && (!picVal || row.dataset.picId === picVal)
                    && (!reporterVal || row.dataset.reporter === reporterVal)
                    && (!specValVal || rowSpecs.map(String).includes(String(specValVal)));
            });

            document.getElementById('datatable-search-input').addEventListener('input', (e) => {
                dataTableInstance.search(e.target.value).draw();
            });

            [tomSelects.period, tomSelects.status, tomSelects.externalTarget, tomSelects.lab, tomSelects.type, tomSelects.pic, tomSelects.reporter, tomSelects.specVal]
                .forEach(ts => ts.on('change', () => dataTableInstance.draw()));

            document.getElementById('reset-filter-btn').addEventListener('click', () => {
                Object.values(tomSelects).forEach(ts => ts.clear());
                document.getElementById('datatable-search-input').value = '';
                dataTableInstance.search('').draw();
            });

            document.getElementById('modal-status-select').addEventListener('change', syncConditionalFields);

            const modal = document.getElementById('update-status-modal');
            const closeModal = () => modal.classList.add('hidden');
            document.getElementById('close-modal-btn').addEventListener('click', closeModal);
            document.getElementById('cancel-modal-btn').addEventListener('click', closeModal);
            document.getElementById('update-status-overlay').addEventListener('click', e => {
                if (e.target.id === 'update-status-overlay') closeModal();
            });

            document.body.addEventListener('change', function(e) {
                if (e.target.classList.contains('bulk-row-checkbox')) {
                    refreshBulkBar();
                }
            });

            document.body.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-open-update-status');
                if (!btn) return;

                activeBatchTargets = [btn.dataset.itemableId];
                document.getElementById('modal-heading').textContent = 'Update Status Item';
                document.getElementById('modal-repair-id').value = btn.dataset.repairId;
                document.getElementById('modal-ticket-code').textContent = btn.dataset.ticketCode;
                document.getElementById('modal-single-info').classList.remove('hidden');
                document.getElementById('modal-bulk-info').classList.add('hidden');
                document.getElementById('modal-item-name').textContent = btn.dataset.itemName;
                document.getElementById('modal-issue').textContent = btn.dataset.issue;
                document.getElementById('modal-assigned-to').value = btn.dataset.currentPic || '';
                document.getElementById('modal-external-target').value = btn.dataset.currentExternalTarget || '';
                document.getElementById('modal-external-note').value = btn.dataset.currentExternalNote || '';
                document.getElementById('modal-repair-notes').value = btn.dataset.currentNotes || '';
                document.getElementById('modal-internal-notes').value = btn.dataset.currentInternalNotes || '';
                document.getElementById('modal-resolution-reason').value = btn.dataset.currentReason || '';

                const cur = btn.dataset.currentStatus;
                populateStatusOptions(STATUS_OPTIONS[cur]?.next || [cur], cur);
                modal.classList.remove('hidden');
            });

            document.getElementById('btn-bulk-update').addEventListener('click', function() {
                const checked = getSelectedCheckboxes();
                if (checked.length === 0) return;

                const repairIds = [...new Set(checked.map(c => c.dataset.repairId))];
                if (repairIds.length > 1) return;

                const allowedIntersection = checked.reduce((acc, chk, idx) => {
                    const nexts = STATUS_OPTIONS[chk.dataset.currentStatus]?.next || [];
                    return idx === 0 ? nexts : acc.filter(s => nexts.includes(s));
                }, []);

                if (allowedIntersection.length === 0) {
                    Swal.fire('Tidak Bisa Digabung', 'Status baris yang dipilih tidak memiliki transisi tujuan yang sama.', 'warning');
                    return;
                }

                activeBatchTargets = checked.map(c => c.dataset.itemableId);
                document.getElementById('modal-heading').textContent = `Update ${checked.length} Item Sekaligus`;
                document.getElementById('modal-repair-id').value = repairIds[0];
                document.getElementById('modal-ticket-code').textContent = checked[0].dataset.ticketCode;
                document.getElementById('modal-single-info').classList.add('hidden');
                const bulkInfo = document.getElementById('modal-bulk-info');
                bulkInfo.textContent = `Perubahan status, PIC, dan catatan yang Anda simpan akan diterapkan ke ${checked.length} item terpilih dalam tiket ini.`;
                bulkInfo.classList.remove('hidden');
                document.getElementById('modal-assigned-to').value = '';
                document.getElementById('modal-external-target').value = '';
                document.getElementById('modal-external-note').value = '';
                document.getElementById('modal-repair-notes').value = '';
                document.getElementById('modal-internal-notes').value = '';
                document.getElementById('modal-resolution-reason').value = '';

                populateStatusOptions(allowedIntersection, allowedIntersection[0]);
                modal.classList.remove('hidden');
            });

            document.getElementById('update-status-form').addEventListener('submit', async function(e) {
                e.preventDefault();
                const repairId = document.getElementById('modal-repair-id').value;
                const status = document.getElementById('modal-status-select').value;
                const assignedTo = document.getElementById('modal-assigned-to').value || null;
                const externalTarget = document.getElementById('modal-external-target').value || null;
                const externalNote = document.getElementById('modal-external-note').value.trim();
                const repairNotes = document.getElementById('modal-repair-notes').value.trim();
                const internalNotes = document.getElementById('modal-internal-notes').value.trim();
                const resolutionReason = document.getElementById('modal-resolution-reason').value.trim();

                if (status === 'WAITING_EXTERNAL' && !externalTarget) {
                    Swal.fire('Perhatian', 'Pilih tujuan pihak luar (PTIK/UPPK/Vendor/Lainnya).', 'warning');
                    return;
                }
                if (status === 'CANCELLED' && !resolutionReason) {
                    Swal.fire('Perhatian', 'Alasan pembatalan/penolakan wajib diisi.', 'warning');
                    return;
                }

                const itemsPayload = activeBatchTargets.map(itemableId => {
                    const entry = {
                        itemable_id: itemableId,
                        status: status,
                    };
                    if (assignedTo !== null || activeBatchTargets.length === 1) entry.assigned_to = assignedTo;
                    if (externalTarget !== null) entry.external_target = externalTarget;
                    if (externalNote !== '' || activeBatchTargets.length === 1) entry.external_note = externalNote;
                    if (repairNotes !== '' || activeBatchTargets.length === 1) entry.repair_notes = repairNotes;
                    if (internalNotes !== '' || activeBatchTargets.length === 1) entry.internal_notes = internalNotes;
                    if (resolutionReason !== '' || activeBatchTargets.length === 1) entry.resolution_reason = resolutionReason;
                    return entry;
                });

                try {
                    showLoading('Menyimpan...', 'Memperbarui status perbaikan');
                    const response = await fetch(`/admin/repairs/${repairId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ items: itemsPayload }),
                    });

                    const data = await response.json();
                    if (!response.ok || !data.success) throw new Error(data.message || 'Gagal memperbarui status.');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1400,
                        showConfirmButton: false,
                    }).then(() => location.reload());
                } catch (err) {
                    Swal.fire('Error', err.message, 'error');
                }
            });
        });
    </script>
@endsection
