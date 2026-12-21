@extends('layouts.admin')

@section('title', 'Manajemen Kendala Lab')

@section('style')
    <style>
        .dataTables_wrapper .dataTables_filter { display: none; }
        .dataTables_wrapper .dataTables_length select { padding: .3rem 2rem .3rem .75rem; font-size: .875rem; border-radius: .5rem; border-color: #d1d5db; }
        .dataTables_wrapper .dataTables_info { font-size: .875rem; color: #6b7280; padding-top: .5rem; }
        #issues-datatable-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        #issues-table { min-width: 1020px; }
        .dataTables_wrapper .dataTables_paginate { display: flex; align-items: center; gap: .25rem; padding-top: .5rem; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: .375rem .75rem; font-size: .875rem; border-radius: .5rem; border: 1px solid #e5e7eb; background: #fff; color: #374151; cursor: pointer; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #4f46e5 !important; color: #fff !important; border-color: #4f46e5 !important; }
        .ts-dropdown { z-index: 3005; }
        .issue-modal-backdrop { background: rgba(15, 23, 42, .58); backdrop-filter: blur(3px); }
    </style>
@endsection

@section('body')
    <div class="flex flex-col md:flex-row w-full py-4 shadow-md items-center justify-center mb-5 px-6 md:px-4">
        <h1 class="text-center text-4xl uppercase font-bold mb-2 md:mb-0">Daftar Kendala Lab</h1>
    </div>

    {{-- KPI Ringkas --}}
    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-xl border border-blue-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Open</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['open'] }}</p>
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
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Resolved</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['resolved'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Closed</p>
                <p class="text-2xl font-bold text-gray-700 mt-1">{{ $stats['closed'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-red-200 p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Rejected</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['rejected'] }}</p>
            </div>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="max-w-7xl mx-auto px-6 pb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter & Pencarian</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="filter_period" class="block text-sm font-semibold text-gray-700 mb-2">Periode</label>
                    <select id="filter_period">
                        <option value="">Semua Periode</option>
                        @foreach ($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->academic_year }} - {{ $p->semester }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter_status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select id="filter_status">
                        <option value="">Semua Status</option>
                        @foreach ($issueStatuses as $st)
                            <option value="{{ $st->value }}">{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter_category" class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select id="filter_category">
                        <option value="">Semua Kategori</option>
                        @foreach ($issueCategories as $cat)
                            <option value="{{ $cat->value }}">{{ $cat->shortLabel() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter_lab" class="block text-sm font-semibold text-gray-700 mb-2">Laboratorium</label>
                    <select id="filter_lab">
                        <option value="">Semua Laboratorium</option>
                        <option value="umum">Umum / Tanpa Lab</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter_external" class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Pihak Luar</label>
                    <select id="filter_external">
                        <option value="">Semua</option>
                        @foreach ($externalTargets as $target)
                            <option value="{{ $target->value }}">{{ $target->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter_pic" class="block text-sm font-semibold text-gray-700 mb-2">PIC Staf Lab</label>
                    <select id="filter_pic">
                        <option value="">Semua PIC</option>
                        <option value="unassigned">Belum Ditugaskan</option>
                        @foreach ($staffUsers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                <input id="datatable-search-input" type="search"
                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"
                    placeholder="Cari kode tiket, subjek, pesan, pelapor, atau lab..." />
                <button id="reset-filter-btn" type="button"
                    class="px-6 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300">
                    Reset
                </button>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="max-w-7xl mx-auto px-6 pb-12">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Tiket Kendala Lab</h2>
            </div>
            <div class="p-6">
                <div id="issues-datatable-wrapper">
                    <table id="issues-table" class="w-full text-sm pb-3 text-left text-gray-500 display" style="width:100%">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-5 py-4 font-bold tracking-wider">Tiket & Kategori</th>
                                <th class="px-5 py-4 font-bold tracking-wider">Subjek & Lokasi</th>
                                <th class="px-5 py-4 font-bold tracking-wider">Pelapor</th>
                                <th class="px-5 py-4 font-bold tracking-wider">PIC</th>
                                <th class="px-5 py-4 font-bold tracking-wider">Status</th>
                                <th class="px-5 py-4 font-bold tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($issues as $issue)
                                @php
                                    $statusVal = $issue->status?->value ?? 'OPEN';
                                    $statusClass = match ($statusVal) {
                                        'OPEN' => 'bg-blue-100 text-blue-800',
                                        'IN_PROGRESS' => 'bg-amber-100 text-amber-800',
                                        'WAITING_EXTERNAL' => 'bg-purple-100 text-purple-800',
                                        'RESOLVED' => 'bg-emerald-100 text-emerald-800',
                                        'CLOSED' => 'bg-gray-100 text-gray-800',
                                        'REJECTED' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                    $extVal = $issue->external_target?->value ?? '';
                                @endphp
                                <tr class="issue-row hover:bg-gray-50"
                                    data-period="{{ $issue->period_id ?? '' }}"
                                    data-status="{{ $statusVal }}"
                                    data-category="{{ $issue->category?->value ?? '' }}"
                                    data-lab="{{ $issue->lab_id ?? 'umum' }}"
                                    data-external="{{ $extVal }}"
                                    data-pic="{{ $issue->assigned_to ?: 'unassigned' }}">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="font-mono font-bold text-indigo-700 text-xs">{{ $issue->ticket_code }}</div>
                                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-slate-700">
                                            {{ $issue->category?->shortLabel() ?? 'Lainnya' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 max-w-sm" data-order="{{ $issue->created_at?->timestamp ?? 0 }}">
                                        <div class="font-bold text-gray-900">{{ $issue->subject }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ Str::limit($issue->description, 90) }}</div>
                                        <div class="text-[11px] text-indigo-600 mt-1">
                                            {{ $issue->lab?->name ?? 'Umum' }}
                                            @if ($issue->location_note)
                                                - {{ $issue->location_note }}
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $issue->created_at?->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-xs">
                                        @if ($issue->is_anonymous)
                                            <div class="font-semibold text-gray-600 italic">Pelapor Anonim</div>
                                        @else
                                            <div class="font-medium text-gray-900">{{ $issue->reporter?->name ?? 'User' }}</div>
                                            <div class="text-[11px] text-gray-500 font-mono">{{ $issue->reporter?->email ?? '-' }}</div>
                                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-700 mt-0.5">{{ $issue->reporter?->unit?->name ?? '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-700">
                                        {{ $issue->assignee?->name ?? 'Belum ditugaskan' }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $statusClass }}">{{ $issue->status?->label() }}</span>
                                        @if ($issue->external_target)
                                            <div class="text-[11px] text-purple-700 font-semibold mt-1">Tujuan: {{ $issue->external_target->label() }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right">
                                        <button type="button" onclick="openIssueModal('{{ $issue->id }}')"
                                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                                            Kelola ({{ $issue->responses->count() }})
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

    {{-- Modal Kelola Kendala Lab --}}
    <div id="admin-issue-modal" class="hidden fixed inset-0 z-[3000] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="issue-modal-backdrop absolute inset-0" onclick="closeIssueModal()"></div>
        <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full max-w-3xl border border-gray-200 flex flex-col max-h-[92vh] overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-slate-50">
                <div class="flex flex-wrap items-center gap-2">
                    <span id="m-issue-code" class="text-xs font-mono font-bold px-2.5 py-1 rounded bg-gray-200 text-gray-800"></span>
                    <span id="m-issue-category" class="text-xs font-bold px-2.5 py-1 rounded bg-slate-200 text-slate-700"></span>
                    <span id="m-issue-status" class="text-xs font-bold px-2.5 py-1 rounded-full"></span>
                </div>
                <button type="button" onclick="closeIssueModal()" class="text-gray-400 hover:text-gray-900 px-2 py-1 text-xl leading-none">&times;</button>
            </div>

            <div class="p-6 space-y-6 overflow-y-auto flex-1">
                {{-- Info Laporan --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-gray-200 space-y-2 text-xs">
                    <div class="flex flex-wrap justify-between gap-2 border-b border-gray-200 pb-2">
                        <div>
                            Pelapor: <strong id="m-issue-reporter" class="text-gray-900"></strong>
                            <span id="m-issue-email" class="font-mono text-gray-500"></span>
                            <span id="m-issue-unit" class="ml-1 px-1.5 py-0.5 rounded bg-gray-200 text-gray-700 text-[10px]"></span>
                        </div>
                        <span id="m-issue-date" class="text-gray-500"></span>
                    </div>
                    <div>Lokasi: <strong id="m-issue-lab" class="text-gray-800"></strong></div>
                    <h4 id="m-issue-subject" class="text-base font-bold text-gray-900 pt-1"></h4>
                    <p id="m-issue-desc" class="text-sm text-gray-800 whitespace-pre-line bg-white p-3 rounded-lg border border-gray-200"></p>
                    <div id="m-issue-attachment-wrap" class="hidden pt-1">
                        <a id="m-issue-attachment" href="#" target="_blank" rel="noopener" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Foto Lampiran</a>
                    </div>
                    <div id="m-issue-rejection-wrap" class="hidden p-2.5 rounded-lg bg-red-50 border border-red-200 text-red-800">
                        <strong>Alasan Penolakan:</strong> <span id="m-issue-rejection"></span>
                    </div>
                </div>

                {{-- Kontrol Status & PIC (Satu Sumber Kontrol) --}}
                <form id="issue-status-form" class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-3">
                    <div>
                        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Status &amp; PIC Tiket</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5">Perubahan status atau PIC disimpan langsung tanpa menambah pesan percakapan.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label for="m-status-select" class="block text-xs font-semibold text-gray-700 mb-1">Status</label>
                            <select id="m-status-select" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg bg-white"></select>
                        </div>
                        <div>
                            <label for="m-pic-select" class="block text-xs font-semibold text-gray-700 mb-1">PIC Staf Lab</label>
                            <select id="m-pic-select" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg bg-white">
                                <option value="">-- Belum ditugaskan --</option>
                                @foreach ($staffUsers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="m-external-wrap" class="hidden grid grid-cols-1 md:grid-cols-2 gap-3 p-3 rounded-lg bg-purple-50 border border-purple-200">
                        <div>
                            <label for="m-external-target" class="block text-xs font-semibold text-purple-900 mb-1">Tujuan Eskalasi <span class="text-red-500">*</span></label>
                            <select id="m-external-target" class="w-full px-3 py-2 text-xs border border-purple-300 rounded-lg bg-white">
                                <option value="">-- Pilih Pihak Luar --</option>
                                @foreach ($externalTargets as $target)
                                    <option value="{{ $target->value }}">{{ $target->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="m-external-note" class="block text-xs font-semibold text-purple-900 mb-1">Catatan Eskalasi</label>
                            <input type="text" id="m-external-note" maxlength="1000" class="w-full px-3 py-2 text-xs border border-purple-300 rounded-lg bg-white" placeholder="No. tiket/tanggal disampaikan...">
                        </div>
                    </div>

                    <div id="m-reject-wrap" class="hidden p-3 rounded-lg bg-red-50 border border-red-200">
                        <label for="m-reject-reason" class="block text-xs font-semibold text-red-900 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <input type="text" id="m-reject-reason" maxlength="1000" class="w-full px-3 py-2 text-xs border border-red-300 rounded-lg bg-white" placeholder="Alasan wajib diisi...">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg">Simpan Status / PIC</button>
                    </div>
                </form>

                {{-- Riwayat Tanggapan --}}
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Riwayat Percakapan &amp; Catatan</h4>
                    <div id="m-issue-responses" class="space-y-2.5"></div>
                </div>

                {{-- Form Balas --}}
                <form id="issue-reply-form" class="bg-indigo-50/40 p-4 rounded-xl border border-indigo-100 space-y-3">
                    <h4 class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Balasan / Catatan Internal</h4>
                    <textarea id="r-message" required rows="3" maxlength="3000"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white"
                        placeholder="Tuliskan tanggapan ke pelapor atau catatan internal..."></textarea>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <input type="checkbox" id="r-is-internal" class="rounded border-gray-300 text-indigo-600">
                        <span>Catatan internal (tidak terlihat dan tidak dikirim ke pelapor)</span>
                    </label>
                    <p id="r-status-hint" class="hidden text-[11px] text-slate-600 bg-white/80 border border-slate-200 rounded-lg px-3 py-2"></p>
                    <div class="flex flex-wrap justify-end gap-2">
                        <button type="button" id="r-send-resolve-btn"
                            class="hidden px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg">
                            Kirim &amp; Tandai Resolved
                        </button>
                        <button type="submit" id="r-send-btn"
                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg">
                            Kirim Balasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const ISSUE_TRANSITIONS = {
            OPEN: ['OPEN', 'IN_PROGRESS', 'WAITING_EXTERNAL', 'RESOLVED', 'REJECTED'],
            IN_PROGRESS: ['IN_PROGRESS', 'WAITING_EXTERNAL', 'RESOLVED', 'REJECTED'],
            WAITING_EXTERNAL: ['WAITING_EXTERNAL', 'IN_PROGRESS', 'RESOLVED'],
            RESOLVED: ['RESOLVED', 'IN_PROGRESS', 'CLOSED'],
            CLOSED: ['CLOSED'],
            REJECTED: ['REJECTED'],
        };
        const ISSUE_LABELS = {
            OPEN: 'Open',
            IN_PROGRESS: 'In Progress',
            WAITING_EXTERNAL: 'Menunggu Pihak Luar',
            RESOLVED: 'Resolved',
            CLOSED: 'Closed',
            REJECTED: 'Rejected',
        };
        const ISSUE_BADGES = {
            OPEN: 'bg-blue-100 text-blue-800',
            IN_PROGRESS: 'bg-amber-100 text-amber-800',
            WAITING_EXTERNAL: 'bg-purple-100 text-purple-800',
            RESOLVED: 'bg-emerald-100 text-emerald-800',
            CLOSED: 'bg-gray-100 text-gray-800',
            REJECTED: 'bg-red-100 text-red-800',
        };

        let table;
        let tomSelects = {};
        let currentIssueId = null;
        let currentIssueStatus = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function syncModalStatusFields() {
            const st = document.getElementById('m-status-select').value;
            document.getElementById('m-external-wrap').classList.toggle('hidden', st !== 'WAITING_EXTERNAL');
            document.getElementById('m-reject-wrap').classList.toggle('hidden', st !== 'REJECTED');
        }

        function syncReplyControls() {
            const isInternal = document.getElementById('r-is-internal').checked;
            const sendBtn = document.getElementById('r-send-btn');
            const resolveBtn = document.getElementById('r-send-resolve-btn');
            const hint = document.getElementById('r-status-hint');
            const canQuickResolve = ['OPEN', 'IN_PROGRESS', 'WAITING_EXTERNAL'].includes(currentIssueStatus);

            sendBtn.textContent = isInternal ? 'Simpan Catatan Internal' : 'Kirim Balasan';
            resolveBtn.classList.toggle('hidden', isInternal || !canQuickResolve);

            if (isInternal) {
                hint.textContent = 'Catatan internal hanya terlihat oleh staf Lab dan tidak mengubah status maupun mengirim email ke pelapor.';
                hint.classList.remove('hidden');
            } else if (currentIssueStatus === 'OPEN') {
                hint.textContent = 'Mengirim balasan publik pada status Open akan otomatis mengubah status menjadi In Progress.';
                hint.classList.remove('hidden');
            } else if (currentIssueStatus === 'RESOLVED') {
                hint.textContent = 'Tiket berstatus Resolved. Pelapor dapat mengonfirmasi tutup tiket atau membalas jika kendala belum selesai.';
                hint.classList.remove('hidden');
            } else if (currentIssueStatus === 'CLOSED' || currentIssueStatus === 'REJECTED') {
                hint.textContent = 'Tiket sudah final. Gunakan centang Catatan internal jika hanya ingin mencatat informasi untuk staf Lab.';
                hint.classList.remove('hidden');
            } else {
                hint.classList.add('hidden');
            }
        }

        async function submitIssueReply(statusChange = null) {
            if (!currentIssueId) return;

            const message = document.getElementById('r-message').value.trim();
            if (!message) {
                Swal.fire('Peringatan', 'Pesan tanggapan wajib diisi.', 'warning');
                return;
            }
            const isInternal = document.getElementById('r-is-internal').checked;

            try {
                Swal.fire({ title: 'Mengirim...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                const res = await fetch(`/admin/lab-issues/${currentIssueId}/respond`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        message,
                        status_change: isInternal ? null : statusChange,
                        is_internal: isInternal,
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal mengirim tanggapan.');

                Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, timer: 1200, showConfirmButton: false })
                    .then(() => location.reload());
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('lab-issues')?.classList.add('bg-slate-100', 'active');

            tomSelects.period = new TomSelect('#filter_period', { plugins: ['clear_button'] });
            tomSelects.status = new TomSelect('#filter_status', { plugins: ['clear_button'] });
            tomSelects.category = new TomSelect('#filter_category', { plugins: ['clear_button'] });
            tomSelects.lab = new TomSelect('#filter_lab', { plugins: ['clear_button'] });
            tomSelects.external = new TomSelect('#filter_external', { plugins: ['clear_button'] });
            tomSelects.pic = new TomSelect('#filter_pic', { plugins: ['clear_button'] });

            table = $('#issues-table').DataTable({
                responsive: true,
                autoWidth: false,
                dom: 't<"flex flex-col md:flex-row justify-between items-center gap-4 px-6 py-6 border-t border-gray-100"<"flex items-center gap-4"li>p>',
                pageLength: 10,
                order: [[1, 'desc']],
                columnDefs: [{ orderable: false, targets: 5 }],
                language: { emptyTable: 'Belum ada kendala lab.', zeroRecords: 'Tidak ada data yang cocok.' },
            });

            $.fn.dataTable.ext.search.push((settings, data, dataIndex) => {
                if (settings.nTable.id !== 'issues-table') return true;
                const row = table.row(dataIndex).node();
                if (!row) return true;

                return (!tomSelects.period.getValue() || row.dataset.period === tomSelects.period.getValue())
                    && (!tomSelects.status.getValue() || row.dataset.status === tomSelects.status.getValue())
                    && (!tomSelects.category.getValue() || row.dataset.category === tomSelects.category.getValue())
                    && (!tomSelects.lab.getValue() || row.dataset.lab === tomSelects.lab.getValue())
                    && (!tomSelects.external.getValue() || row.dataset.external === tomSelects.external.getValue())
                    && (!tomSelects.pic.getValue() || row.dataset.pic === tomSelects.pic.getValue());
            });

            Object.values(tomSelects).forEach(ts => ts.on('change', () => table.draw()));
            document.getElementById('datatable-search-input').addEventListener('input', e => table.search(e.target.value).draw());
            document.getElementById('reset-filter-btn').addEventListener('click', () => {
                Object.values(tomSelects).forEach(ts => ts.clear());
                document.getElementById('datatable-search-input').value = '';
                table.search('').draw();
            });

            document.getElementById('m-status-select').addEventListener('change', syncModalStatusFields);
            document.getElementById('r-is-internal').addEventListener('change', syncReplyControls);
            document.getElementById('r-send-resolve-btn').addEventListener('click', () => submitIssueReply('RESOLVED'));

            document.getElementById('issue-status-form').addEventListener('submit', async e => {
                e.preventDefault();
                if (!currentIssueId) return;

                const status = document.getElementById('m-status-select').value;
                const assignedTo = document.getElementById('m-pic-select').value || null;
                const externalTarget = document.getElementById('m-external-target').value || null;
                const externalNote = document.getElementById('m-external-note').value.trim();
                const rejectionReason = document.getElementById('m-reject-reason').value.trim();

                try {
                    Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    const res = await fetch(`/admin/lab-issues/${currentIssueId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            status,
                            assigned_to: assignedTo,
                            external_target: externalTarget,
                            external_note: externalNote,
                            rejection_reason: rejectionReason,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memperbarui status.');

                    Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, timer: 1200, showConfirmButton: false })
                        .then(() => location.reload());
                } catch (err) {
                    Swal.fire('Error', err.message, 'error');
                }
            });

            document.getElementById('issue-reply-form').addEventListener('submit', e => {
                e.preventDefault();
                submitIssueReply(null);
            });
        });

        async function openIssueModal(issueId) {
            currentIssueId = issueId;
            try {
                Swal.fire({ title: 'Memuat detail...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                const res = await fetch(`/admin/lab-issues/${issueId}/details`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memuat detail.');

                const issue = data.issue;
                document.getElementById('m-issue-code').textContent = issue.ticket_code;
                document.getElementById('m-issue-category').textContent = issue.category_label || 'Lainnya';
                const statusBadge = document.getElementById('m-issue-status');
                statusBadge.textContent = issue.status_label;
                statusBadge.className = `text-xs font-bold px-2.5 py-1 rounded-full ${ISSUE_BADGES[issue.status] || 'bg-gray-100 text-gray-800'}`;

                document.getElementById('m-issue-reporter').textContent = issue.reporter?.name || 'User';
                document.getElementById('m-issue-email').textContent = issue.is_anonymous ? '' : ` (${issue.reporter?.email || '-'})`;
                document.getElementById('m-issue-unit').textContent = issue.reporter?.unit || '-';
                document.getElementById('m-issue-date').textContent = new Date(issue.created_at).toLocaleString('id-ID');
                document.getElementById('m-issue-lab').textContent = (issue.lab?.name || 'Umum') + (issue.location_note ? ` - ${issue.location_note}` : '');
                document.getElementById('m-issue-subject').textContent = issue.subject;
                document.getElementById('m-issue-desc').textContent = issue.description;

                const attWrap = document.getElementById('m-issue-attachment-wrap');
                if (issue.attachment_url) {
                    attWrap.classList.remove('hidden');
                    document.getElementById('m-issue-attachment').href = issue.attachment_url;
                } else {
                    attWrap.classList.add('hidden');
                }

                const rejWrap = document.getElementById('m-issue-rejection-wrap');
                if (issue.rejection_reason) {
                    rejWrap.classList.remove('hidden');
                    document.getElementById('m-issue-rejection').textContent = issue.rejection_reason;
                } else {
                    rejWrap.classList.add('hidden');
                }

                currentIssueStatus = issue.status;
                const allowed = ISSUE_TRANSITIONS[issue.status] || [issue.status];
                const mStatus = document.getElementById('m-status-select');
                mStatus.innerHTML = allowed.map(s => `<option value="${s}">${ISSUE_LABELS[s] || s}</option>`).join('');
                mStatus.value = issue.status;
                document.getElementById('m-pic-select').value = issue.assigned_to || '';
                document.getElementById('m-external-target').value = issue.external_target || '';
                document.getElementById('m-external-note').value = issue.external_note || '';
                document.getElementById('m-reject-reason').value = issue.rejection_reason || '';
                syncModalStatusFields();

                document.getElementById('r-message').value = '';
                document.getElementById('r-is-internal').checked = false;
                syncReplyControls();

                const respBox = document.getElementById('m-issue-responses');
                if (!issue.responses || issue.responses.length === 0) {
                    respBox.innerHTML = '<div class="p-3 bg-gray-50 border border-dashed rounded-lg text-xs text-gray-400 text-center">Belum ada tanggapan.</div>';
                } else {
                    respBox.innerHTML = issue.responses.map(r => `
                        <div class="p-3 rounded-xl border ${r.is_internal ? 'bg-slate-50 border-slate-300' : (r.is_from_reporter ? 'bg-amber-50/50 border-amber-200' : 'bg-white border-gray-200')} space-y-1">
                            <div class="flex flex-wrap justify-between gap-2 text-xs">
                                <span class="font-bold text-gray-900">
                                    ${escapeHtml(r.sender_name)}
                                    ${r.is_internal ? '<span class="ml-1 px-1.5 py-0.5 text-[10px] rounded bg-slate-200 text-slate-700">Internal</span>' : ''}
                                    ${r.is_from_reporter ? '<span class="ml-1 px-1.5 py-0.5 text-[10px] rounded bg-amber-100 text-amber-800">Pelapor</span>' : ''}
                                    ${r.status_change_label ? `<span class="ml-1 px-1.5 py-0.5 text-[10px] rounded bg-indigo-50 text-indigo-700">Status -> ${escapeHtml(r.status_change_label)}</span>` : ''}
                                </span>
                                <span class="text-gray-400 font-mono">${new Date(r.created_at).toLocaleString('id-ID')}</span>
                            </div>
                            <p class="text-xs text-gray-700 whitespace-pre-line">${escapeHtml(r.message)}</p>
                        </div>
                    `).join('');
                }

                document.getElementById('admin-issue-modal').classList.remove('hidden');
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        }

        function closeIssueModal() {
            document.getElementById('admin-issue-modal').classList.add('hidden');
            currentIssueId = null;
            currentIssueStatus = null;
        }
    </script>
@endsection
