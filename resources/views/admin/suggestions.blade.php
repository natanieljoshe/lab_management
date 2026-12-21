@extends('layouts.admin')

@section('title', 'Manajemen Kotak Saran')

@section('style')
    <style>
        .dataTables_wrapper .dataTables_filter { display: none; }
        .dataTables_wrapper .dataTables_length select { padding: .3rem 2rem .3rem .75rem; font-size: .875rem; border-radius: .5rem; border-color: #d1d5db; }
        .dataTables_wrapper .dataTables_info { font-size: .875rem; color: #6b7280; padding-top: .5rem; }
        #suggestions-datatable-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        #suggestions-table { min-width: 900px; }
        .dataTables_wrapper .dataTables_paginate { display: flex; align-items: center; gap: .25rem; padding-top: .5rem; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: .375rem .75rem; font-size: .875rem; border-radius: .5rem; border: 1px solid #e5e7eb; background: #fff; color: #374151; cursor: pointer; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #4f46e5 !important; color: #fff !important; border-color: #4f46e5 !important; }
        .ts-dropdown { z-index: 3005; }
        .sugg-backdrop { background: rgba(15, 23, 42, .58); backdrop-filter: blur(3px); }
    </style>
@endsection

@section('body')
    <div class="flex flex-col md:flex-row w-full py-4 shadow-md items-center justify-center mb-5 px-6 md:px-4">
        <h1 class="text-center text-4xl uppercase font-bold mb-2 md:mb-0">Kotak Saran</h1>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl border border-blue-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Diajukan</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['submitted'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Ditinjau</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['under_review'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-indigo-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Diterima</p>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['accepted'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-emerald-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Diterapkan</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['implemented'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Ditolak</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['declined'] }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select id="filter_period">
                    <option value="">Semua Periode</option>
                    @foreach ($periods as $p)
                        <option value="{{ $p->id }}">{{ $p->academic_year }} - {{ $p->semester }}</option>
                    @endforeach
                </select>
                <select id="filter_status">
                    <option value="">Semua Status</option>
                    @foreach ($suggestionStatuses as $st)
                        <option value="{{ $st->value }}">{{ $st->label() }}</option>
                    @endforeach
                </select>
                <select id="filter_category">
                    <option value="">Semua Kategori</option>
                    @foreach ($suggestionCategories as $cat)
                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                    @endforeach
                </select>
                <select id="filter_lab">
                    <option value="">Semua Lab</option>
                    <option value="umum">Umum / Semua Lab</option>
                    @foreach ($labs as $lab)
                        <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 mt-4">
                <input id="datatable-search-input" type="search" class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="Cari kode, judul, uraian, atau pengusul...">
                <button id="reset-filter-btn" type="button" class="px-5 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg">Reset</button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-12">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6">
                <div id="suggestions-datatable-wrapper">
                    <table id="suggestions-table" class="w-full text-sm text-left text-gray-500 display" style="width:100%">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-5 py-4 font-bold">Kode & Kategori</th>
                                <th class="px-5 py-4 font-bold">Usulan</th>
                                <th class="px-5 py-4 font-bold">Pengusul</th>
                                <th class="px-5 py-4 font-bold">Lab</th>
                                <th class="px-5 py-4 font-bold">Status</th>
                                <th class="px-5 py-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($suggestions as $sugg)
                                @php
                                    $statusVal = $sugg->status?->value ?? 'SUBMITTED';
                                    $statusClass = match ($statusVal) {
                                        'SUBMITTED' => 'bg-blue-100 text-blue-800',
                                        'UNDER_REVIEW' => 'bg-amber-100 text-amber-800',
                                        'ACCEPTED' => 'bg-indigo-100 text-indigo-800',
                                        'IMPLEMENTED' => 'bg-emerald-100 text-emerald-800',
                                        'DECLINED' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50"
                                    data-period="{{ $sugg->period_id ?? '' }}"
                                    data-status="{{ $statusVal }}"
                                    data-category="{{ $sugg->category?->value ?? '' }}"
                                    data-lab="{{ $sugg->lab_id ?? 'umum' }}">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="font-mono font-bold text-indigo-700 text-xs">{{ $sugg->ticket_code }}</div>
                                        <div class="text-[11px] text-gray-500 mt-1">{{ $sugg->category?->label() ?? 'Lainnya' }}</div>
                                    </td>
                                    <td class="px-5 py-4 max-w-sm" data-order="{{ $sugg->created_at?->timestamp ?? 0 }}">
                                        <div class="font-bold text-gray-900">{{ $sugg->title }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ Str::limit($sugg->description, 90) }}</div>
                                        <div class="text-[11px] text-gray-400 mt-1">{{ $sugg->created_at?->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-xs">
                                        <div class="font-medium text-gray-900">{{ $sugg->reporter?->name ?? 'User' }}</div>
                                        <div class="text-[11px] text-gray-500">{{ $sugg->reporter?->unit?->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-xs">{{ $sugg->lab?->name ?? 'Semua Lab' }}</td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $statusClass }}">{{ $sugg->status?->label() }}</span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right">
                                        <button type="button" onclick="openSuggestionModal('{{ $sugg->id }}')"
                                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">
                                            Tinjau
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="suggestion-modal" class="hidden fixed inset-0 z-[3000] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="sugg-backdrop absolute inset-0" onclick="closeSuggestionModal()"></div>
        <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-gray-200 max-h-[90vh] flex flex-col overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2">
                    <span id="ms-code" class="text-xs font-mono font-bold px-2.5 py-1 rounded bg-gray-200 text-gray-800"></span>
                    <span id="ms-status" class="text-xs font-bold px-2.5 py-1 rounded-full"></span>
                </div>
                <button type="button" onclick="closeSuggestionModal()" class="text-gray-400 hover:text-gray-900 px-2 py-1 text-xl leading-none">&times;</button>
            </div>
            <div class="p-6 space-y-5 overflow-y-auto">
                <div class="bg-slate-50 p-4 rounded-xl border border-gray-200 space-y-2 text-xs">
                    <div>Pengusul: <strong id="ms-reporter"></strong> (<span id="ms-unit"></span>) | Lab: <strong id="ms-lab"></strong></div>
                    <h4 id="ms-title" class="text-base font-bold text-gray-900 pt-1"></h4>
                    <p id="ms-desc" class="text-sm text-gray-800 whitespace-pre-line bg-white p-3 rounded-lg border border-gray-200"></p>
                    <div id="ms-att-wrap" class="hidden">
                        <a id="ms-att" href="#" target="_blank" rel="noopener" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Foto Lampiran</a>
                    </div>
                </div>

                <form id="suggestion-review-form" class="space-y-4">
                    <div>
                        <label for="ms-status-select" class="block text-xs font-semibold text-gray-700 mb-1">Status Keputusan</label>
                        <select id="ms-status-select" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white"></select>
                    </div>
                    <div>
                        <label for="ms-response" class="block text-xs font-semibold text-gray-700 mb-1">Tanggapan Resmi Lab (Wajib bila Ditolak)</label>
                        <textarea id="ms-response" rows="4" maxlength="3000" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="Tuliskan keputusan atau rencana tindak lanjut..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeSuggestionModal()" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg">Simpan Keputusan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const SUGG_TRANSITIONS = {
            SUBMITTED: ['SUBMITTED', 'UNDER_REVIEW', 'ACCEPTED', 'DECLINED'],
            UNDER_REVIEW: ['UNDER_REVIEW', 'ACCEPTED', 'DECLINED'],
            ACCEPTED: ['ACCEPTED', 'IMPLEMENTED', 'DECLINED'],
            IMPLEMENTED: ['IMPLEMENTED'],
            DECLINED: ['DECLINED'],
        };
        const SUGG_LABELS = {
            SUBMITTED: 'Diajukan',
            UNDER_REVIEW: 'Ditinjau',
            ACCEPTED: 'Diterima',
            IMPLEMENTED: 'Diterapkan',
            DECLINED: 'Ditolak',
        };
        const SUGG_BADGES = {
            SUBMITTED: 'bg-blue-100 text-blue-800',
            UNDER_REVIEW: 'bg-amber-100 text-amber-800',
            ACCEPTED: 'bg-indigo-100 text-indigo-800',
            IMPLEMENTED: 'bg-emerald-100 text-emerald-800',
            DECLINED: 'bg-red-100 text-red-800',
        };

        let table;
        let tomSelects = {};
        let currentSuggestionId = null;

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('suggestions')?.classList.add('bg-slate-100', 'active');

            tomSelects.period = new TomSelect('#filter_period', { plugins: ['clear_button'] });
            tomSelects.status = new TomSelect('#filter_status', { plugins: ['clear_button'] });
            tomSelects.category = new TomSelect('#filter_category', { plugins: ['clear_button'] });
            tomSelects.lab = new TomSelect('#filter_lab', { plugins: ['clear_button'] });

            table = $('#suggestions-table').DataTable({
                responsive: true,
                autoWidth: false,
                dom: 't<"flex flex-col md:flex-row justify-between items-center gap-4 px-6 py-6 border-t border-gray-100"<"flex items-center gap-4"li>p>',
                pageLength: 10,
                order: [[1, 'desc']],
                columnDefs: [{ orderable: false, targets: 5 }],
                language: { emptyTable: 'Belum ada saran yang masuk.', zeroRecords: 'Tidak ada data yang cocok.' },
            });

            $.fn.dataTable.ext.search.push((settings, data, dataIndex) => {
                if (settings.nTable.id !== 'suggestions-table') return true;
                const row = table.row(dataIndex).node();
                if (!row) return true;
                return (!tomSelects.period.getValue() || row.dataset.period === tomSelects.period.getValue())
                    && (!tomSelects.status.getValue() || row.dataset.status === tomSelects.status.getValue())
                    && (!tomSelects.category.getValue() || row.dataset.category === tomSelects.category.getValue())
                    && (!tomSelects.lab.getValue() || row.dataset.lab === tomSelects.lab.getValue());
            });

            Object.values(tomSelects).forEach(ts => ts.on('change', () => table.draw()));
            document.getElementById('datatable-search-input').addEventListener('input', e => table.search(e.target.value).draw());
            document.getElementById('reset-filter-btn').addEventListener('click', () => {
                Object.values(tomSelects).forEach(ts => ts.clear());
                document.getElementById('datatable-search-input').value = '';
                table.search('').draw();
            });

            document.getElementById('suggestion-review-form').addEventListener('submit', async e => {
                e.preventDefault();
                if (!currentSuggestionId) return;

                const status = document.getElementById('ms-status-select').value;
                const adminResponse = document.getElementById('ms-response').value.trim();
                if (status === 'DECLINED' && !adminResponse) {
                    Swal.fire('Perhatian', 'Alasan penolakan wajib diisi.', 'warning');
                    return;
                }

                try {
                    Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    const res = await fetch(`/admin/suggestions/${currentSuggestionId}/review`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ status, admin_response: adminResponse }),
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan keputusan.');

                    Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, timer: 1200, showConfirmButton: false })
                        .then(() => location.reload());
                } catch (err) {
                    Swal.fire('Error', err.message, 'error');
                }
            });
        });

        async function openSuggestionModal(id) {
            currentSuggestionId = id;
            try {
                Swal.fire({ title: 'Memuat...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                const res = await fetch(`/admin/suggestions/${id}/details`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memuat saran.');

                const s = data.suggestion;
                document.getElementById('ms-code').textContent = s.ticket_code;
                const stBadge = document.getElementById('ms-status');
                stBadge.textContent = s.status_label;
                stBadge.className = `text-xs font-bold px-2.5 py-1 rounded-full ${SUGG_BADGES[s.status] || 'bg-gray-100 text-gray-800'}`;
                document.getElementById('ms-reporter').textContent = s.reporter?.name || 'User';
                document.getElementById('ms-unit').textContent = s.reporter?.unit || '-';
                document.getElementById('ms-lab').textContent = s.lab?.name || 'Semua Lab';
                document.getElementById('ms-title').textContent = s.title;
                document.getElementById('ms-desc').textContent = s.description;

                const attWrap = document.getElementById('ms-att-wrap');
                if (s.attachment_url) {
                    attWrap.classList.remove('hidden');
                    document.getElementById('ms-att').href = s.attachment_url;
                } else {
                    attWrap.classList.add('hidden');
                }

                const allowed = SUGG_TRANSITIONS[s.status] || [s.status];
                const select = document.getElementById('ms-status-select');
                select.innerHTML = allowed.map(code => `<option value="${code}">${SUGG_LABELS[code] || code}</option>`).join('');
                select.value = s.status;
                document.getElementById('ms-response').value = s.admin_response || '';

                document.getElementById('suggestion-modal').classList.remove('hidden');
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        }

        function closeSuggestionModal() {
            document.getElementById('suggestion-modal').classList.add('hidden');
            currentSuggestionId = null;
        }
    </script>
@endsection
