@extends('layouts.admin')

@section('title', 'Kas & Keuangan Lab')

@section('body')
    {{-- Header Banner (Serasi dengan Items, Repairs, Bookings) --}}
    <div class="flex flex-col md:flex-row w-full py-4 shadow-md items-center justify-between mb-5 px-6 md:px-8 bg-white">
        <h1 class="text-center md:text-left text-3xl md:text-4xl uppercase font-bold text-gray-800">Kas & Keuangan Lab</h1>

        <div class="flex flex-wrap items-center justify-center md:justify-end gap-2.5 mt-3 md:mt-0">
            <button type="button" onclick="openExportModal()"
               class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export CSV
            </button>
            <button type="button" onclick="openOcrModal()"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                + Tambah / Scan Nota
            </button>
        </div>
    </div>

    {{-- Main Container --}}
    <div class="max-w-7xl mx-auto px-6 pb-8 space-y-6">

        {{-- Ringkasan Saldo Kas (Cards) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl border border-gray-200 border-l-4 border-l-indigo-600 shadow-sm">
                <p class="text-xs uppercase tracking-wider font-semibold text-gray-500">Sisa Saldo Kas</p>
                <p id="summary-balance" class="text-2xl font-bold text-gray-900 mt-1.5">{{ $balance_formatted }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 border-l-4 border-l-emerald-600 shadow-sm">
                <p class="text-xs uppercase tracking-wider font-semibold text-gray-500">Total Pemasukan</p>
                <p id="summary-income" class="text-2xl font-bold text-emerald-600 mt-1.5">{{ $total_income_formatted }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 border-l-4 border-l-rose-600 shadow-sm">
                <p class="text-xs uppercase tracking-wider font-semibold text-gray-500">Total Pengeluaran</p>
                <p id="summary-expense" class="text-2xl font-bold text-rose-600 mt-1.5">{{ $total_expense_formatted }}</p>
            </div>
        </div>

        {{-- Filter & Pencarian (Serasi dengan Items & Repairs) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8 space-y-5">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Filter & Pencarian</h2>

            {{-- Full-width Search Bar --}}
            <div>
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="filter-search" oninput="applyFilters()" 
                           placeholder="Cari transaksi berdasarkan keterangan, nomor nota, nama lab, kategori..." 
                           class="w-full pl-12 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:outline-none transition">
                </div>
            </div>

            {{-- Filter Grid (Periode, Tanggal Awal/Akhir, Tipe, Kategori, Lab) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 pt-1">
                {{-- Periode Akademik --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Periode</label>
                    <select id="filter-period" onchange="applyFilters()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Semua Periode</option>
                        @foreach ($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->academic_year }} - {{ $p->semester }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Awal --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                    <input type="date" id="filter-start-date" onchange="applyFilters()" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                {{-- Tanggal Akhir --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                    <input type="date" id="filter-end-date" onchange="applyFilters()" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                {{-- Tipe Transaksi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Transaksi</label>
                    <select id="filter-type" onchange="applyFilters()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Semua Tipe</option>
                        <option value="INCOME">Pemasukan</option>
                        <option value="EXPENSE">Pengeluaran</option>
                    </select>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select id="filter-category" onchange="applyFilters()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Laboratorium & Reset --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-semibold text-gray-700">Lab</label>
                        <button type="button" onclick="resetFilters()" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold underline">Reset</button>
                    </div>
                    <select id="filter-lab" onchange="applyFilters()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Semua Lab</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Tabel Transaksi --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase font-semibold text-gray-700">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Tipe</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Lab</th>
                            <th class="px-5 py-3.5">Keterangan</th>
                            <th class="px-5 py-3.5">Nominal</th>
                            <th class="px-5 py-3.5 text-center">Nota</th>
                            <th class="px-5 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="transaction-tbody" class="divide-y divide-gray-100">
                        @forelse ($transactions as $t)
                            @php
                                $itemType = $t->category->type ?? $t->type;
                            @endphp
                            <tr class="hover:bg-gray-50 transition transaction-row"
                                data-period="{{ $t->period_id }}"
                                data-amount="{{ (float) $t->amount }}"
                                data-type="{{ $itemType }}"
                                data-category="{{ $t->category_id }}"
                                data-lab="{{ $t->lab_id }}"
                                data-date="{{ $t->transaction_date ? \Carbon\Carbon::parse($t->transaction_date)->format('Y-m-d') : '' }}"
                                data-search="{{ strtolower(($t->description ?? '') . ' ' . ($t->receipt_number ?? '') . ' ' . ($t->category->name ?? '') . ' ' . ($t->lab->name ?? '')) }}">
                                
                                {{-- Tanggal --}}
                                <td class="px-5 py-3.5 whitespace-nowrap text-gray-700">
                                    {{ $t->transaction_date ? \Carbon\Carbon::parse($t->transaction_date)->format('d M Y') : '-' }}
                                </td>

                                {{-- Tipe --}}
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($itemType === 'INCOME')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>

                                {{-- Kategori --}}
                                <td class="px-5 py-3.5 font-medium text-gray-800">
                                    {{ $t->category ? $t->category->name : '-' }}
                                </td>

                                {{-- Lab --}}
                                <td class="px-5 py-3.5 text-gray-600 font-medium">
                                    {{ $t->lab ? $t->lab->name : '-' }}
                                </td>

                                {{-- Keterangan --}}
                                <td class="px-5 py-3.5 max-w-xs">
                                    <p class="text-gray-800 truncate" title="{{ $t->description }}">{{ $t->description }}</p>
                                </td>

                                {{-- Nominal --}}
                                <td class="px-5 py-3.5 whitespace-nowrap font-bold {{ $itemType === 'INCOME' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $itemType === 'INCOME' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </td>

                                {{-- Bukti Nota & No Nota (Rapi & Di Tengah) --}}
                                <td class="px-5 py-3.5 whitespace-nowrap text-center text-xs">
                                    <div class="flex flex-col items-center justify-center gap-0.5">
                                        @if ($t->receipt_file)
                                            <a href="{{ route('admin.funding.receipt', $t) }}" target="_blank" 
                                               class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 hover:text-indigo-800 transition">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Lihat Nota
                                            </a>
                                        @endif
                                        @if ($t->receipt_number)
                                            <span class="text-xs text-gray-500 font-mono">
                                                {{ $t->receipt_number }}
                                            </span>
                                        @elseif (!$t->receipt_file)
                                            <span class="text-gray-400 font-semibold">-</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" 
                                                data-transaction='@json($t)'
                                                onclick="openEditModal(JSON.parse(this.dataset.transaction))"
                                                class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold px-2.5 py-1 rounded hover:bg-indigo-50 transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.funding.destroy', $t) }}" method="POST" onsubmit="return confirmDelete(event, this);" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-semibold px-2.5 py-1 rounded hover:bg-rose-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-row">
                                <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                                    Belum ada transaksi kas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="no-filter-match" class="hidden">
                            <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                                Tidak ada data transaksi yang cocok dengan filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL EXPORT CSV (PILIH PERIODE)                         --}}
    {{-- ========================================================= --}}
    <div id="exportModal" class="fixed inset-0 z-[3000] hidden overflow-y-auto" aria-labelledby="export-modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity backdrop-blur-sm" onclick="closeExportModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full p-6 z-10 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 id="export-modal-title" class="text-lg font-bold text-gray-800">Export CSV</h3>
                    </div>
                    <button type="button" onclick="closeExportModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <div class="space-y-3">
                    <p class="text-sm text-gray-500">Pilih periode yang ingin di-export. Data CSV akan langsung ter-download setelah klik tombol Download.</p>

                    <div>
                        <label for="export_period_id" class="block text-sm font-semibold text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                        <select id="export_period_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <option value="all">📋 Semua Periode</option>
                            @foreach ($periods as $p)
                                <option value="{{ $p->id }}">{{ $p->academic_year }} &mdash; {{ $p->semester }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeExportModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="button" onclick="doExport()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download CSV
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL TAMBAH / SCAN NOTA OCR (MULTI-ITEM & MANUAL)        --}}
    {{-- ========================================================= --}}
    <div id="ocrModal" class="fixed inset-0 z-[3000] hidden" aria-labelledby="ocr-modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity backdrop-blur-sm" onclick="closeOcrModal()"></div>

        <div class="flex min-h-full items-center justify-center p-3 sm:p-6">
            <div class="relative bg-white rounded-xl shadow-2xl max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden z-10">
                {{-- Sticky Header --}}
                <div class="shrink-0 flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-white">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="min-w-0">
                            <h3 id="ocr-modal-title" class="text-lg font-bold text-gray-800 truncate">Tambah / Scan Nota (OCR)</h3>
                            <p class="text-xs text-gray-500 truncate">Catat transaksi manual atau scan nota otomatis menjadi beberapa transaksi sekaligus.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeOcrModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none font-bold px-1">&times;</button>
                </div>

                {{-- Scrollable Content Body --}}
                <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
                    {{-- 1. AREA SCAN / UPLOAD NOTA --}}
                    <div class="border border-dashed border-gray-300 rounded-xl p-4 bg-gray-50/70 space-y-3">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <input type="file" id="ocr_receipt_file" accept=".jpg,.jpeg,.png,.pdf" onchange="handleOcrFileChange(event)" class="hidden">
                                <input type="file" id="ocr_camera_fallback" accept="image/*" capture="environment" onchange="handleCameraFallbackChange(event)" class="hidden">

                                <button type="button" onclick="document.getElementById('ocr_receipt_file').click()"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 shadow-sm transition">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    Upload File Nota
                                </button>

                                <button type="button" onclick="openCameraModal()"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Ambil Foto (Kamera)
                                </button>

                                <span class="text-xs text-gray-500">JPG, PNG, PDF &bull; Maks. 2 MB</span>
                            </div>

                            {{-- Compact Preview Thumbnail --}}
                            <div id="ocr-preview-container" class="hidden flex items-center gap-3 px-3 py-2 bg-white border border-gray-200 rounded-lg max-w-full md:max-w-sm">
                                <div class="w-12 h-12 rounded-md overflow-hidden border border-gray-200 bg-gray-100 flex items-center justify-center shrink-0">
                                    <img id="ocr-preview-img" src="" alt="Preview nota" onclick="openOcrPreviewZoom()" title="Klik untuk memperbesar"
                                         class="hidden w-full h-full object-cover cursor-pointer hover:opacity-90 transition">
                                    <div id="ocr-preview-pdf-icon" class="hidden text-rose-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p id="ocr-preview-name" class="text-xs font-semibold text-gray-800 truncate"></p>
                                    <p id="ocr-preview-meta" class="text-[11px] text-gray-500"></p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <button type="button" onclick="rescanCurrentOcrFile()" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">Scan Ulang</button>
                                        <span class="text-gray-300">&bull;</span>
                                        <button type="button" onclick="document.getElementById('ocr_receipt_file').click()" class="text-[11px] font-semibold text-gray-600 hover:text-gray-800 hover:underline">Ganti</button>
                                        <span class="text-gray-300">&bull;</span>
                                        <button type="button" onclick="removeOcrFile()" class="text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:underline">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Loading Indicator --}}
                        <div id="ocr-loading-box" class="hidden p-3 bg-indigo-50 border border-indigo-200 rounded-lg space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <svg class="animate-spin h-4 w-4 text-indigo-600 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span id="ocr-loading-text" class="text-xs font-medium text-indigo-800 truncate">Memindai nota...</span>
                                </div>
                                <span id="ocr-progress-pct" class="text-xs font-semibold text-indigo-700 shrink-0">0%</span>
                            </div>
                            <div class="w-full h-1.5 bg-indigo-100 rounded-full overflow-hidden">
                                <div id="ocr-progress-bar" class="h-full bg-indigo-600 rounded-full transition-all duration-200" style="width: 5%"></div>
                            </div>
                        </div>

                        {{-- Inline Status / Error Banner --}}
                        <div id="ocr-status-banner" class="hidden rounded-lg border px-3.5 py-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-start gap-2 min-w-0">
                                    <span id="ocr-status-icon" class="mt-0.5 shrink-0"></span>
                                    <div class="min-w-0 space-y-1">
                                        <p id="ocr-status-message" class="font-medium leading-snug"></p>
                                        <div id="ocr-status-chips" class="hidden flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <button type="button" onclick="hideOcrBanner()" class="text-current opacity-60 hover:opacity-100 text-base font-bold leading-none shrink-0">&times;</button>
                            </div>
                        </div>

                        {{-- Toggle teks mentah hasil OCR (opsional untuk verifikasi) --}}
                        <details id="ocr-raw-details" class="hidden">
                            <summary class="text-[11px] font-medium text-gray-500 hover:text-indigo-600 cursor-pointer select-none">Lihat teks mentah hasil OCR</summary>
                            <pre id="ocr-raw-text" class="mt-1.5 p-2.5 rounded-lg bg-white border border-gray-200 text-[11px] font-mono text-gray-600 max-h-28 overflow-y-auto whitespace-pre-wrap"></pre>
                        </details>
                    </div>

                    {{-- 2. DATA UMUM NOTA (BERLAKU UNTUK SEMUA ITEM) --}}
                    <div class="bg-gray-50/70 border border-gray-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs uppercase tracking-wider font-bold text-gray-600">Data Umum Nota</h4>
                            <span class="text-[11px] text-gray-500">Berlaku untuk semua item yang dicentang</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div>
                                <label for="ocr_type" class="block text-xs font-semibold text-gray-700 mb-1">Tipe Transaksi <span class="text-red-500">*</span></label>
                                <select id="ocr_type" onchange="filterOcrCategories()" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                    <option value="" selected disabled>-- Pilih Tipe --</option>
                                    <option value="EXPENSE">Pengeluaran (Expense)</option>
                                    <option value="INCOME">Pemasukan (Income)</option>
                                </select>
                            </div>

                            <div>
                                <label for="ocr_category_id" class="block text-xs font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                                <select id="ocr_category_id" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" data-type="{{ $cat->type }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="ocr_period_id" class="block text-xs font-semibold text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                                <select id="ocr_period_id" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                    <option value="" selected disabled>-- Pilih Periode --</option>
                                    @foreach ($periods as $p)
                                        <option value="{{ $p->id }}">{{ $p->academic_year }} ({{ $p->semester }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="ocr_transaction_date" class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Transaksi <span class="text-red-500">*</span></label>
                                <input type="date" id="ocr_transaction_date" value=""
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                            </div>

                            <div>
                                <label for="ocr_receipt_number" class="block text-xs font-semibold text-gray-700 mb-1">Nomor Nota (Opsional)</label>
                                <input type="text" id="ocr_receipt_number" maxlength="100" oninput="validateNoSymbols(this, 'Nomor nota');"
                                       placeholder="Masukkan nomor nota"
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="ocr_default_lab_id" class="block text-xs font-semibold text-gray-700">Laboratorium Default</label>
                                    <button type="button" onclick="applyDefaultLabToAllRows(true)" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">Terapkan semua</button>
                                </div>
                                <select id="ocr_default_lab_id" onchange="applyDefaultLabToAllRows(false)" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                    <option value="">-- Pilih Lab Default --</option>
                                    @foreach ($labs as $l)
                                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 3. LIST ITEM HASIL OCR (SCROLLABLE MINI TABLE) --}}
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-xs uppercase tracking-wider font-bold text-gray-700">Daftar Item Hasil OCR</h4>
                            <span class="text-[11px] text-gray-500">Hanya huruf, angka, dan spasi pada keterangan &bull; Ubah manual jika ada salah baca</span>
                        </div>

                        <div class="border border-gray-200 rounded-xl overflow-hidden bg-white">
                            <div class="max-h-64 overflow-y-auto overflow-x-auto">
                                <table class="w-full text-left text-xs min-w-[680px]">
                                    <thead class="sticky top-0 z-10 bg-gray-50 border-b border-gray-200 text-[11px] uppercase font-semibold text-gray-600">
                                        <tr>
                                            <th class="px-3 py-2.5 w-10 text-center">
                                                <input type="checkbox" id="ocr-check-all" onchange="toggleAllOcrItems(this.checked)"
                                                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            </th>
                                            <th class="px-3 py-2.5">Nama Barang / Keterangan</th>
                                            <th class="px-3 py-2.5 w-48">Laboratorium</th>
                                            <th class="px-3 py-2.5 w-40">Nominal (Rp)</th>
                                            <th class="px-3 py-2.5 w-14 text-center">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ocr-items-tbody" class="divide-y divide-gray-100">
                                        <tr id="ocr-items-empty">
                                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                                Belum ada item. Upload / foto nota untuk scan otomatis, atau klik <strong>+ Tambah Baris</strong>.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Baris Penutup Tabel (Total Nominal & Tambah Baris) --}}
                            <div class="bg-gray-50 border-t border-gray-200 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <button type="button" onclick="addOcrItemRow({ checked: true })"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-indigo-200 bg-white text-indigo-700 hover:bg-indigo-50 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        + Tambah Baris
                                    </button>
                                    <span id="ocr-selected-count" class="text-xs font-medium text-gray-500">0 item terpilih</span>
                                </div>

                                <div class="flex items-baseline gap-3 ml-auto">
                                    <span class="text-[11px] uppercase tracking-wider font-semibold text-gray-500">TOTAL NOMINAL</span>
                                    <span id="ocr-total-nominal" class="text-lg font-bold text-gray-900">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-[11px] text-gray-400 text-right">Biaya tambahan (ongkir/admin/diskon) otomatis tidak dicentang.</p>
                    </div>
                </div>

                {{-- Sticky Footer --}}
                <div class="shrink-0 flex items-center justify-end gap-2.5 px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <button type="button" onclick="closeOcrModal()"
                            class="px-4 py-2 border border-gray-300 bg-white text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="button" id="btn-save-ocr-batch" onclick="submitOcrBatchTransactions()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg shadow-sm transition">
                        Simpan Transaksi Terpilih
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL KAMERA LIVE PREVIEW (UNTUK SCAN NOTA OCR)           --}}
    {{-- ========================================================= --}}
    <div id="cameraModal" class="fixed inset-0 z-[3100] hidden overflow-y-auto" aria-labelledby="camera-modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-70 transition-opacity backdrop-blur-sm" onclick="closeCameraModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-5 z-10 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 id="camera-modal-title" class="text-base font-bold text-gray-800">Ambil Foto Nota</h3>
                    </div>
                    <button type="button" onclick="closeCameraModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <div id="camera-error-box" class="hidden rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-800 space-y-2.5">
                    <p id="camera-error-text" class="leading-relaxed font-medium"></p>
                    <button type="button" onclick="triggerCameraFallback()"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition">
                        Gunakan Kamera Bawaan / Pilih Foto
                    </button>
                </div>

                <div id="camera-viewport" class="relative bg-gray-900 rounded-lg overflow-hidden aspect-[4/3] flex items-center justify-center">
                    <video id="camera-video" autoplay playsinline muted class="w-full h-full object-cover"></video>
                    <img id="camera-snapshot-img" src="" alt="Hasil foto nota" class="hidden w-full h-full object-contain bg-gray-900">
                    <canvas id="camera-canvas" class="hidden"></canvas>

                    <div id="camera-init-loader" class="absolute inset-0 bg-gray-900/80 flex flex-col items-center justify-center gap-2 text-white text-xs">
                        <svg class="animate-spin h-6 w-6 text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span>Membuka kamera...</span>
                    </div>

                    <div id="camera-guide-overlay" class="hidden pointer-events-none absolute inset-4 border-2 border-white/50 rounded-lg flex items-end justify-center pb-2">
                        <span class="px-2.5 py-1 rounded-full bg-black/55 text-white text-[11px] font-medium">Posisikan nota di dalam bingkai</span>
                    </div>
                </div>

                <div class="text-center">
                    <button type="button" onclick="triggerCameraFallback()" class="text-[11px] text-gray-500 hover:text-indigo-600 underline">
                        Kamera bermasalah? Gunakan kamera bawaan / pilih file gambar
                    </button>
                </div>

                <div id="camera-live-actions" class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeCameraModal()" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Tutup/Batal
                    </button>
                    <button type="button" id="btn-capture-photo" onclick="captureCameraPhoto()" disabled
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg shadow-sm transition">
                        Ambil Foto
                    </button>
                </div>

                <div id="camera-capture-actions" class="hidden flex flex-wrap justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeCameraModal()" class="px-3 py-2 border border-gray-300 text-gray-700 text-xs sm:text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Tutup/Batal
                    </button>
                    <button type="button" onclick="retakeCameraPhoto()" class="px-3 py-2 border border-gray-300 bg-white text-gray-700 text-xs sm:text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Ulangi Foto
                    </button>
                    <button type="button" onclick="useCapturedPhotoAndScan()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-medium rounded-lg shadow-sm transition">
                        Gunakan &amp; Scan OCR
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL EDIT TRANSAKSI                                      --}}
    {{-- ========================================================= --}}
    <div id="editModal" class="fixed inset-0 z-[3000] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity backdrop-blur-sm" onclick="closeEditModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full p-6 z-10 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Edit Transaksi Kas</h3>
                    <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return showSubmitLoading(this);">
                    @csrf
                    @method('PUT')

                    {{-- Tipe Transaksi (Filter Kategori) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe Transaksi <span class="text-red-500">*</span></label>
                        <select id="edit_type" required onchange="filterCategoryByType('edit')"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="INCOME">Pemasukan (Income)</option>
                            <option value="EXPENSE">Pengeluaran (Expense)</option>
                        </select>
                    </div>

                    {{-- Kategori (Tanpa label [INCOME] / [EXPENSE]) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" id="edit_category_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" data-type="{{ $cat->type }}">
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Periode & Lab (Laboratorium Required) --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                            <select name="period_id" id="edit_period_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="" disabled>-- Pilih Periode --</option>
                                @foreach ($periods as $p)
                                    <option value="{{ $p->id }}">{{ $p->academic_year }} ({{ $p->semester }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Laboratorium <span class="text-red-500">*</span></label>
                            <select name="lab_id" id="edit_lab_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="" disabled>Pilih Lab</option>
                                @foreach ($labs as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Nominal & Tanggal Transaksi (Maksimal 1 Milyar) --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="amount" id="edit_amount" min="1" max="1000000000" step="any" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Transaksi <span class="text-red-500">*</span></label>
                            <input type="date" name="transaction_date" id="edit_transaction_date" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    {{-- No Nota & File Nota (Maksimal 100 Karakter) --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Nota (Opsional)</label>
                            <input type="text" name="receipt_number" id="edit_receipt_number" maxlength="100" oninput="validateNoSymbols(this, 'Nomor nota'); updateCharCount(this, 'edit_receipt_count', 100);" placeholder="Contoh: NOTA 001"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-[11px] text-gray-500">Maks. 100 karakter</span>
                                <span id="edit_receipt_count" class="text-[11px] text-gray-400">0/100 karakter</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Ganti File Nota (Opsional)</label>
                            <input type="file" name="receipt_file" accept=".jpg,.jpeg,.png,.pdf"
                                   class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded file:border-0 file:text-xs file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        </div>
                    </div>

                    {{-- Keterangan (Maksimal 300 Karakter) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan Transaksi <span class="text-red-500">*</span></label>
                        <textarea name="description" id="edit_description" rows="3" maxlength="300" required oninput="validateNoSymbols(this, 'Keterangan transaksi'); updateCharCount(this, 'edit_desc_count', 300);" placeholder="Tuliskan detail keterangan transaksi..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-[11px] text-gray-500">Maks. 300 karakter</span>
                            <span id="edit_desc_count" class="text-[11px] text-gray-400">0/300 karakter</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" onclick="closeEditModal()" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                            Perbarui Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

{{-- ========================================================= --}}
{{-- JAVASCRIPT LOGIC                                          --}}
{{-- ========================================================= --}}
<script>
    // -------------------------------------------------------------
    // CHARACTER COUNT HELPER
    // -------------------------------------------------------------
    function updateCharCount(inputEl, counterId, maxChars) {
        if (!inputEl) return;
        const count = inputEl.value ? inputEl.value.length : 0;
        const counterEl = document.getElementById(counterId);
        if (counterEl) {
            counterEl.textContent = `${count}/${maxChars} karakter`;
            if (count > maxChars) {
                counterEl.classList.remove('text-gray-400');
                counterEl.classList.add('text-rose-600', 'font-semibold');
            } else {
                counterEl.classList.remove('text-rose-600', 'font-semibold');
                counterEl.classList.add('text-gray-400');
            }
        }
    }

    // -------------------------------------------------------------
    // VALIDASI SIMBOL (HANYA HURUF DAN ANGKA)
    // -------------------------------------------------------------
    function validateNoSymbols(el, fieldLabel) {
        if (!el) return true;
        const regex = /^[a-zA-Z0-9\s]*$/;
        if (el.value && !regex.test(el.value)) {
            el.setCustomValidity(`${fieldLabel} tidak boleh ada simbol, hanya boleh angka dan huruf.`);
            return false;
        } else {
            el.setCustomValidity('');
            return true;
        }
    }

    // -------------------------------------------------------------
    // 1. MODAL CONTROLS
    // -------------------------------------------------------------
    function openEditModal(transaction) {
        const form = document.getElementById('editForm');
        form.action = `/admin/funding/${transaction.id}/edit`;

        // Ambil tipe transaksi dari relasi kategori atau accessor
        const catType = transaction.category ? transaction.category.type : (transaction.type || '');
        document.getElementById('edit_type').value = catType;
        document.getElementById('edit_period_id').value = transaction.period_id;
        document.getElementById('edit_lab_id').value = transaction.lab_id || '';
        document.getElementById('edit_amount').value = parseFloat(transaction.amount) || '';
        
        let tDate = transaction.transaction_date;
        if (tDate && tDate.length > 10) {
            tDate = tDate.substring(0, 10);
        }
        document.getElementById('edit_transaction_date').value = tDate || '';
        
        const receiptInput = document.getElementById('edit_receipt_number');
        const descInput = document.getElementById('edit_description');
        receiptInput.value = transaction.receipt_number || '';
        descInput.value = transaction.description || '';
        receiptInput.setCustomValidity('');
        descInput.setCustomValidity('');

        updateCharCount(descInput, 'edit_desc_count', 300);
        updateCharCount(receiptInput, 'edit_receipt_count', 100);

        // Filter kategori sesuai tipe dan pasang nilainya
        filterCategoryByType('edit');
        document.getElementById('edit_category_id').value = transaction.category_id;

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // -------------------------------------------------------------
    // 2. FILTER KATEGORI SESUAI TIPE (INCOME / EXPENSE) DI MODAL
    // -------------------------------------------------------------
    function filterCategoryByType(mode) {
        const typeSelect = document.getElementById(mode === 'add' ? 'add_type' : 'edit_type');
        const catSelect = document.getElementById(mode === 'add' ? 'add_category_id' : 'edit_category_id');
        const selectedType = typeSelect.value;

        Array.from(catSelect.options).forEach(opt => {
            if (!opt.value) return; // Opsi placeholder tetap ada
            const catType = opt.getAttribute('data-type');
            if (!selectedType || catType === selectedType) {
                opt.style.display = '';
                opt.hidden = false;
                opt.disabled = false;
            } else {
                opt.style.display = 'none';
                opt.hidden = true;
                opt.disabled = true;
            }
        });

        const currentOpt = catSelect.options[catSelect.selectedIndex];
        if (currentOpt && currentOpt.value && currentOpt.getAttribute('data-type') !== selectedType) {
            catSelect.value = '';
        }
    }

    // -------------------------------------------------------------
    // 3. FILTER & SEARCH CLIENT-SIDE PADA TABEL
    // -------------------------------------------------------------
    function formatRupiah(amount) {
        const sign = amount < 0 ? '-' : '';
        return sign + 'Rp ' + Math.abs(Math.round(amount)).toLocaleString('id-ID');
    }

    function applyFilters() {
        const searchVal = (document.getElementById('filter-search').value || '').toLowerCase().trim();
        const periodVal = document.getElementById('filter-period')?.value || '';
        const startDate = document.getElementById('filter-start-date').value;
        const endDate = document.getElementById('filter-end-date').value;
        const typeVal = document.getElementById('filter-type').value;
        const catVal = document.getElementById('filter-category').value;
        const labVal = document.getElementById('filter-lab').value;

        const rows = document.querySelectorAll('.transaction-row');
        let visibleCount = 0;
        let totalIncome = 0;
        let totalExpense = 0;

        rows.forEach(row => {
            const rowPeriod = row.getAttribute('data-period') || '';
            const rowAmount = parseFloat(row.getAttribute('data-amount') || '0') || 0;
            const rowType = row.getAttribute('data-type');
            const rowCat = row.getAttribute('data-category');
            const rowLab = row.getAttribute('data-lab');
            const rowDate = row.getAttribute('data-date') || '';
            const rowSearch = row.getAttribute('data-search') || '';

            const matchSearch = !searchVal || rowSearch.includes(searchVal);
            const matchPeriod = !periodVal || rowPeriod === periodVal;
            const matchType = !typeVal || rowType === typeVal;
            const matchCat = !catVal || rowCat === catVal;
            const matchLab = !labVal || rowLab === labVal;
            const matchStartDate = !startDate || (rowDate && rowDate >= startDate);
            const matchEndDate = !endDate || (rowDate && rowDate <= endDate);

            if (matchSearch && matchPeriod && matchType && matchCat && matchLab && matchStartDate && matchEndDate) {
                row.style.display = '';
                visibleCount++;
                if (rowType === 'INCOME') totalIncome += rowAmount;
                else totalExpense += rowAmount;
            } else {
                row.style.display = 'none';
            }
        });

        const incomeEl = document.getElementById('summary-income');
        const expenseEl = document.getElementById('summary-expense');
        const balanceEl = document.getElementById('summary-balance');
        if (incomeEl) incomeEl.textContent = formatRupiah(totalIncome);
        if (expenseEl) expenseEl.textContent = formatRupiah(totalExpense);
        if (balanceEl) balanceEl.textContent = formatRupiah(totalIncome - totalExpense);

        const noMatchEl = document.getElementById('no-filter-match');
        if (noMatchEl) {
            if (visibleCount === 0 && rows.length > 0) {
                noMatchEl.classList.remove('hidden');
            } else {
                noMatchEl.classList.add('hidden');
            }
        }
    }

    // -------------------------------------------------------------
    // EXPORT MODAL
    // -------------------------------------------------------------
    const EXPORT_URL = '{{ route('admin.funding.export') }}';

    function openExportModal() {
        document.getElementById('exportModal').classList.remove('hidden');
    }

    function closeExportModal() {
        document.getElementById('exportModal').classList.add('hidden');
    }

    function doExport() {
        const periodId = document.getElementById('export_period_id').value;
        let url = EXPORT_URL;
        if (periodId && periodId !== 'all') {
            url += '?period_id=' + encodeURIComponent(periodId);
        }
        closeExportModal();
        window.location.href = url;
    }

    function resetFilters() {
        document.getElementById('filter-search').value = '';
        if (document.getElementById('filter-period')) document.getElementById('filter-period').value = '';
        document.getElementById('filter-start-date').value = '';
        document.getElementById('filter-end-date').value = '';
        document.getElementById('filter-type').value = '';
        document.getElementById('filter-category').value = '';
        document.getElementById('filter-lab').value = '';
        applyFilters();
    }

    // -------------------------------------------------------------
    // 5. MODAL SCAN NOTA OCR (MULTI-ITEM) + KAMERA + BATCH SAVE
    // -------------------------------------------------------------
    const OCR_BATCH_STORE_URL = '{{ route('admin.funding.storeBatch') }}';
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const FUNDING_LABS = @json($labs->map(fn($l) => ['id' => $l->id, 'name' => $l->name])->values());
    const MAX_RECEIPT_BYTES = 2 * 1024 * 1024;
    const TARGET_COMPRESSED_BYTES = 1.8 * 1024 * 1024;
    const TESSERACT_CDN = 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js';
    const PDFJS_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
    const PDFJS_WORKER_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    let ocrCurrentFile = null;
    let ocrPreviewUrl = null;
    let ocrJobId = 0;
    let ocrRowSeq = 0;
    let ocrDetectedGrandTotal = null;
    let cameraStream = null;
    let capturedBlob = null;
    let capturedPreviewUrl = null;
    const loadedScriptPromises = {};

    function loadScriptOnce(src) {
        if (loadedScriptPromises[src]) return loadedScriptPromises[src];
        loadedScriptPromises[src] = new Promise((resolve, reject) => {
            const existing = document.querySelector(`script[src="${src}"]`);
            if (existing) {
                if (existing.getAttribute('data-loaded') === '1') { resolve(); return; }
                existing.addEventListener('load', () => resolve());
                existing.addEventListener('error', () => reject(new Error('Gagal memuat library: ' + src)));
                return;
            }
            const script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.onload = () => { script.setAttribute('data-loaded', '1'); resolve(); };
            script.onerror = () => { delete loadedScriptPromises[src]; reject(new Error('Gagal memuat library dari jaringan.')); };
            document.head.appendChild(script);
        });
        return loadedScriptPromises[src];
    }

    function formatFileSize(bytes) {
        if (!bytes && bytes !== 0) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function showToast(icon, title) {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon,
            title,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast-custom' }
        });
    }

    // -------------------------------------------------------------
    // 5a. OPEN / CLOSE & RESET MODAL OCR
    // -------------------------------------------------------------
    function openOcrModal() {
        resetOcrModalState();
        filterOcrCategories();

        document.getElementById('ocrModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeOcrModal() {
        ocrJobId++;
        closeCameraModal();
        hideOcrLoading();
        document.getElementById('ocrModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function resetOcrModalState() {
        ocrJobId++;
        removeOcrFile();
        hideOcrLoading();
        hideOcrBanner();
        ocrDetectedGrandTotal = null;

        const rawDetails = document.getElementById('ocr-raw-details');
        const rawTextEl = document.getElementById('ocr-raw-text');
        if (rawDetails) { rawDetails.open = false; rawDetails.classList.add('hidden'); }
        if (rawTextEl) rawTextEl.textContent = '';

        const typeEl = document.getElementById('ocr_type');
        if (typeEl) typeEl.value = '';

        const catEl = document.getElementById('ocr_category_id');
        if (catEl) catEl.value = '';

        const periodEl = document.getElementById('ocr_period_id');
        if (periodEl) periodEl.value = '';

        const dateEl = document.getElementById('ocr_transaction_date');
        if (dateEl) dateEl.value = '';

        const receiptEl = document.getElementById('ocr_receipt_number');
        if (receiptEl) { receiptEl.value = ''; receiptEl.setCustomValidity(''); }

        const defaultLabEl = document.getElementById('ocr_default_lab_id');
        if (defaultLabEl) defaultLabEl.value = '';

        clearOcrItemRows();
        updateOcrSelectionSummary();
    }

    function filterOcrCategories() {
        const typeVal = document.getElementById('ocr_type').value;
        const catSelect = document.getElementById('ocr_category_id');

        Array.from(catSelect.options).forEach(opt => {
            if (!opt.value) return;
            const match = !typeVal || opt.getAttribute('data-type') === typeVal;
            opt.style.display = match ? '' : 'none';
            opt.hidden = !match;
            opt.disabled = !match;
        });

        const currentOpt = catSelect.options[catSelect.selectedIndex];
        if (!typeVal || !currentOpt || !currentOpt.value || currentOpt.getAttribute('data-type') !== typeVal) {
            catSelect.value = '';
        }
    }

    // -------------------------------------------------------------
    // 5b. FILE PREVIEW, LOADING & BANNER
    // -------------------------------------------------------------
    function showOcrPreview(file, sourceLabel) {
        clearOcrPreviewOnly();
        ocrCurrentFile = file;

        const container = document.getElementById('ocr-preview-container');
        const img = document.getElementById('ocr-preview-img');
        const pdfIcon = document.getElementById('ocr-preview-pdf-icon');
        document.getElementById('ocr-preview-name').textContent = file.name || 'nota';
        document.getElementById('ocr-preview-meta').textContent = `${sourceLabel} • ${formatFileSize(file.size)}`;

        const isImage = file.type && file.type.startsWith('image/');
        if (isImage) {
            ocrPreviewUrl = URL.createObjectURL(file);
            img.src = ocrPreviewUrl;
            img.classList.remove('hidden');
            pdfIcon.classList.add('hidden');
        } else {
            img.classList.add('hidden');
            pdfIcon.classList.remove('hidden');
        }
        container.classList.remove('hidden');
    }

    function clearOcrPreviewOnly() {
        if (ocrPreviewUrl) {
            URL.revokeObjectURL(ocrPreviewUrl);
            ocrPreviewUrl = null;
        }
        const img = document.getElementById('ocr-preview-img');
        const pdfIcon = document.getElementById('ocr-preview-pdf-icon');
        const container = document.getElementById('ocr-preview-container');
        if (img) { img.src = ''; img.classList.add('hidden'); }
        if (pdfIcon) pdfIcon.classList.add('hidden');
        if (container) container.classList.add('hidden');
    }

    function removeOcrFile() {
        ocrJobId++;
        hideOcrLoading();
        ocrCurrentFile = null;
        clearOcrPreviewOnly();
        const fileInput = document.getElementById('ocr_receipt_file');
        const fallbackInput = document.getElementById('ocr_camera_fallback');
        if (fileInput) fileInput.value = '';
        if (fallbackInput) fallbackInput.value = '';
    }

    function openOcrPreviewZoom() {
        if (!ocrPreviewUrl || typeof Swal === 'undefined') return;
        Swal.fire({
            imageUrl: ocrPreviewUrl,
            imageAlt: 'Preview Foto Nota',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#4f46e5',
            customClass: { image: 'max-h-[75vh] object-contain rounded-lg' }
        });
    }

    function showOcrLoading(text, percent) {
        const box = document.getElementById('ocr-loading-box');
        if (!box) return;
        const pct = Math.max(0, Math.min(100, Math.round(percent || 0)));
        document.getElementById('ocr-loading-text').textContent = text || 'Memindai nota...';
        document.getElementById('ocr-progress-pct').textContent = `${pct}%`;
        document.getElementById('ocr-progress-bar').style.width = `${Math.max(5, pct)}%`;
        box.classList.remove('hidden');
    }

    function hideOcrLoading() {
        const box = document.getElementById('ocr-loading-box');
        if (box) box.classList.add('hidden');
    }

    function showOcrBanner(type, message, chips) {
        const banner = document.getElementById('ocr-status-banner');
        const iconEl = document.getElementById('ocr-status-icon');
        const msgEl = document.getElementById('ocr-status-message');
        const chipsEl = document.getElementById('ocr-status-chips');
        if (!banner || !msgEl) return;

        const styles = {
            success: {
                box: 'bg-emerald-50 border-emerald-200 text-emerald-800',
                chip: 'bg-emerald-100 text-emerald-800',
                svg: '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            },
            warning: {
                box: 'bg-amber-50 border-amber-200 text-amber-800',
                chip: 'bg-amber-100 text-amber-800',
                svg: '<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
            },
            error: {
                box: 'bg-rose-50 border-rose-200 text-rose-800',
                chip: 'bg-rose-100 text-rose-800',
                svg: '<svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            },
            info: {
                box: 'bg-indigo-50 border-indigo-200 text-indigo-800',
                chip: 'bg-indigo-100 text-indigo-800',
                svg: '<svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            }
        };

        const st = styles[type] || styles.info;
        banner.className = `rounded-lg border px-3.5 py-2.5 text-xs ${st.box}`;
        if (iconEl) iconEl.innerHTML = st.svg;
        msgEl.textContent = message;

        chipsEl.innerHTML = '';
        if (Array.isArray(chips) && chips.length > 0) {
            chips.forEach(text => {
                const span = document.createElement('span');
                span.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold ${st.chip}`;
                span.textContent = text;
                chipsEl.appendChild(span);
            });
            chipsEl.classList.remove('hidden');
        } else {
            chipsEl.classList.add('hidden');
        }
    }

    function hideOcrBanner() {
        const banner = document.getElementById('ocr-status-banner');
        if (banner) banner.classList.add('hidden');
    }

    function highlightOcrHeaderField(el) {
        if (!el) return;
        const cls = ['ring-2', 'ring-emerald-400', 'border-emerald-400', 'bg-emerald-50'];
        el.classList.add(...cls);
        setTimeout(() => el.classList.remove(...cls), 2500);
    }

    // -------------------------------------------------------------
    // 5c. MANAJEMEN BARIS ITEM MULTI-TRANSAKSI
    // -------------------------------------------------------------
    function clearOcrItemRows() {
        const tbody = document.getElementById('ocr-items-tbody');
        if (!tbody) return;
        Array.from(tbody.querySelectorAll('.ocr-item-row')).forEach(tr => tr.remove());
        const emptyRow = document.getElementById('ocr-items-empty');
        if (emptyRow) emptyRow.classList.remove('hidden');
        const checkAll = document.getElementById('ocr-check-all');
        if (checkAll) { checkAll.checked = false; checkAll.indeterminate = false; }
    }

    function addOcrItemRow(itemData) {
        const data = itemData || {};
        const tbody = document.getElementById('ocr-items-tbody');
        const emptyRow = document.getElementById('ocr-items-empty');
        if (!tbody) return;
        if (emptyRow) emptyRow.classList.add('hidden');

        const rowId = ++ocrRowSeq;
        const defaultLabId = document.getElementById('ocr_default_lab_id')?.value || '';
        const selectedLabId = data.lab_id || defaultLabId || '';
        const isChecked = data.checked !== undefined ? !!data.checked : true;
        const isExtraFee = !!data.isExtraFee;

        const tr = document.createElement('tr');
        tr.className = `ocr-item-row hover:bg-gray-50 transition ${isChecked ? '' : 'bg-gray-50/60 opacity-75'}`;
        tr.dataset.rowId = String(rowId);
        tr.dataset.labManual = data.lab_id ? '1' : '0';

        // 1. Checkbox
        const tdCheck = document.createElement('td');
        tdCheck.className = 'px-3 py-2 text-center align-middle';
        const cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.className = 'ocr-item-check rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer';
        cb.checked = isChecked;
        cb.onchange = () => {
            tr.classList.toggle('bg-gray-50/60', !cb.checked);
            tr.classList.toggle('opacity-75', !cb.checked);
            updateOcrSelectionSummary();
        };
        tdCheck.appendChild(cb);

        // 2. Nama Barang / Keterangan
        const tdDesc = document.createElement('td');
        tdDesc.className = 'px-3 py-2 align-middle';
        const descWrap = document.createElement('div');
        descWrap.className = 'space-y-1';
        const descInput = document.createElement('input');
        descInput.type = 'text';
        descInput.maxLength = 300;
        descInput.className = 'ocr-item-desc w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none';
        descInput.placeholder = 'Nama barang / keterangan transaksi';
        descInput.value = data.description || '';
        descInput.oninput = () => validateNoSymbols(descInput, 'Keterangan item');
        descWrap.appendChild(descInput);
        if (isExtraFee) {
            const badge = document.createElement('span');
            badge.className = 'inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200';
            badge.textContent = 'Biaya tambahan (opsional)';
            descWrap.appendChild(badge);
        }
        tdDesc.appendChild(descWrap);

        // 3. Dropdown Laboratorium per Baris
        const tdLab = document.createElement('td');
        tdLab.className = 'px-3 py-2 align-middle';
        const labSelect = document.createElement('select');
        labSelect.className = 'ocr-item-lab w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none';
        const placeholderOpt = document.createElement('option');
        placeholderOpt.value = '';
        placeholderOpt.textContent = '-- Pilih Lab --';
        labSelect.appendChild(placeholderOpt);
        FUNDING_LABS.forEach(lab => {
            const opt = document.createElement('option');
            opt.value = lab.id;
            opt.textContent = lab.name;
            labSelect.appendChild(opt);
        });
        labSelect.value = selectedLabId;
        labSelect.onchange = () => {
            tr.dataset.labManual = labSelect.value ? '1' : '0';
        };
        tdLab.appendChild(labSelect);

        // 4. Nominal (Rp)
        const tdAmt = document.createElement('td');
        tdAmt.className = 'px-3 py-2 align-middle';
        const amtInput = document.createElement('input');
        amtInput.type = 'number';
        amtInput.min = '1';
        amtInput.max = '1000000000';
        amtInput.step = 'any';
        amtInput.className = 'ocr-item-amount w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs font-medium text-right focus:ring-2 focus:ring-indigo-500 focus:outline-none';
        amtInput.placeholder = '0';
        amtInput.value = data.amount !== undefined && data.amount !== null ? String(data.amount) : '';
        amtInput.oninput = () => updateOcrSelectionSummary();
        tdAmt.appendChild(amtInput);

        // 5. Tombol Hapus
        const tdDel = document.createElement('td');
        tdDel.className = 'px-3 py-2 text-center align-middle';
        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.title = 'Hapus baris';
        delBtn.className = 'inline-flex items-center justify-center p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition';
        delBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
        delBtn.onclick = () => {
            tr.remove();
            const remaining = tbody.querySelectorAll('.ocr-item-row').length;
            if (remaining === 0 && emptyRow) emptyRow.classList.remove('hidden');
            updateOcrSelectionSummary();
        };
        tdDel.appendChild(delBtn);

        tr.append(tdCheck, tdDesc, tdLab, tdAmt, tdDel);
        tbody.appendChild(tr);
        updateOcrSelectionSummary();
    }

    function applyDefaultLabToAllRows(forceOverride) {
        const defaultLabId = document.getElementById('ocr_default_lab_id')?.value || '';
        const rows = document.querySelectorAll('#ocr-items-tbody .ocr-item-row');
        if (forceOverride && !defaultLabId) {
            showOcrBanner('warning', 'Pilih Laboratorium Default terlebih dahulu sebelum menerapkan ke semua baris.');
            return;
        }
        rows.forEach(tr => {
            const labSelect = tr.querySelector('.ocr-item-lab');
            if (!labSelect) return;
            if (forceOverride || tr.dataset.labManual !== '1' || !labSelect.value) {
                labSelect.value = defaultLabId;
                if (forceOverride) tr.dataset.labManual = '0';
            }
        });
    }

    function toggleAllOcrItems(checked) {
        document.querySelectorAll('#ocr-items-tbody .ocr-item-row').forEach(tr => {
            const cb = tr.querySelector('.ocr-item-check');
            if (!cb) return;
            cb.checked = checked;
            tr.classList.toggle('bg-gray-50/60', !checked);
            tr.classList.toggle('opacity-75', !checked);
        });
        updateOcrSelectionSummary();
    }

    function updateOcrSelectionSummary() {
        const rows = Array.from(document.querySelectorAll('#ocr-items-tbody .ocr-item-row'));
        let checkedCount = 0;
        let totalAmount = 0;

        rows.forEach(tr => {
            const cb = tr.querySelector('.ocr-item-check');
            const amtEl = tr.querySelector('.ocr-item-amount');
            if (cb && cb.checked) {
                checkedCount++;
                const val = parseFloat(amtEl?.value || '0');
                if (Number.isFinite(val) && val > 0) totalAmount += val;
            }
        });

        const checkAll = document.getElementById('ocr-check-all');
        if (checkAll) {
            checkAll.checked = rows.length > 0 && checkedCount === rows.length;
            checkAll.indeterminate = checkedCount > 0 && checkedCount < rows.length;
        }

        const countEl = document.getElementById('ocr-selected-count');
        if (countEl) {
            countEl.textContent = `${checkedCount} item terpilih`;
        }

        const totalEl = document.getElementById('ocr-total-nominal');
        if (totalEl) {
            totalEl.textContent = formatRupiah(totalAmount);
        }
    }

    // -------------------------------------------------------------
    // 5d. KAMERA LIVE PREVIEW (HTML5 MediaDevices API + Fallback)
    // -------------------------------------------------------------
    async function openCameraModal() {
        const modal = document.getElementById('cameraModal');
        const errorBox = document.getElementById('camera-error-box');
        const errorText = document.getElementById('camera-error-text');
        const viewport = document.getElementById('camera-viewport');
        const video = document.getElementById('camera-video');
        const snapshotImg = document.getElementById('camera-snapshot-img');
        const initLoader = document.getElementById('camera-init-loader');
        const guideOverlay = document.getElementById('camera-guide-overlay');
        const captureBtn = document.getElementById('btn-capture-photo');
        const liveActions = document.getElementById('camera-live-actions');
        const captureActions = document.getElementById('camera-capture-actions');

        stopCameraStream();
        clearCapturedSnapshot();
        errorBox.classList.add('hidden');
        viewport.classList.remove('hidden');
        video.classList.remove('hidden');
        snapshotImg.classList.add('hidden');
        guideOverlay.classList.add('hidden');
        initLoader.classList.remove('hidden');
        captureBtn.disabled = true;
        liveActions.classList.remove('hidden');
        captureActions.classList.add('hidden');
        modal.classList.remove('hidden');

        if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
            initLoader.classList.add('hidden');
            viewport.classList.add('hidden');
            errorText.textContent = 'Browser atau koneksi saat ini tidak mendukung live stream kamera (pastikan menggunakan HTTPS atau localhost). Gunakan kamera bawaan perangkat atau pilih file gambar.';
            errorBox.classList.remove('hidden');
            return;
        }

        try {
            let stream;
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1920 }, height: { ideal: 1080 } },
                    audio: false
                });
            } catch (firstErr) {
                if (firstErr.name === 'OverconstrainedError' || firstErr.name === 'ConstraintNotSatisfiedError') {
                    stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                } else {
                    throw firstErr;
                }
            }

            if (modal.classList.contains('hidden')) {
                stream.getTracks().forEach(t => t.stop());
                return;
            }

            cameraStream = stream;
            video.srcObject = stream;
            await video.play();
            initLoader.classList.add('hidden');
            guideOverlay.classList.remove('hidden');
            captureBtn.disabled = false;
        } catch (err) {
            initLoader.classList.add('hidden');
            viewport.classList.add('hidden');
            let msg = 'Gagal membuka kamera. Gunakan opsi kamera bawaan atau pilih file gambar.';
            if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                msg = 'Izin akses kamera ditolak oleh browser. Izinkan kamera di pengaturan browser Anda, atau gunakan tombol di bawah untuk mengambil foto/memilih file.';
            } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                msg = 'Perangkat kamera tidak ditemukan. Gunakan tombol di bawah untuk memilih foto nota dari galeri atau file.';
            } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                msg = 'Kamera sedang digunakan oleh aplikasi lain. Tutup aplikasi tersebut atau pilih foto dari file.';
            } else if (err.name === 'SecurityError') {
                msg = 'Akses kamera diblokir kebijakan keamanan browser (gunakan HTTPS/localhost), atau pilih foto dari file.';
            }
            errorText.textContent = msg;
            errorBox.classList.remove('hidden');
        }
    }

    function stopCameraStream() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(t => { try { t.stop(); } catch (e) {} });
            cameraStream = null;
        }
        const video = document.getElementById('camera-video');
        if (video) video.srcObject = null;
    }

    function clearCapturedSnapshot() {
        capturedBlob = null;
        if (capturedPreviewUrl) {
            URL.revokeObjectURL(capturedPreviewUrl);
            capturedPreviewUrl = null;
        }
        const snapshotImg = document.getElementById('camera-snapshot-img');
        if (snapshotImg) { snapshotImg.src = ''; snapshotImg.classList.add('hidden'); }
    }

    function closeCameraModal() {
        stopCameraStream();
        clearCapturedSnapshot();
        const modal = document.getElementById('cameraModal');
        if (modal) modal.classList.add('hidden');
    }

    function triggerCameraFallback() {
        closeCameraModal();
        const fallback = document.getElementById('ocr_camera_fallback');
        if (fallback) { fallback.value = ''; fallback.click(); }
    }

    async function captureCameraPhoto() {
        const video = document.getElementById('camera-video');
        const canvas = document.getElementById('camera-canvas');
        const snapshotImg = document.getElementById('camera-snapshot-img');
        const guideOverlay = document.getElementById('camera-guide-overlay');
        if (!video || !canvas || !video.videoWidth || !video.videoHeight) return;

        const maxDim = 1800;
        let width = video.videoWidth;
        let height = video.videoHeight;
        if (Math.max(width, height) > maxDim) {
            const ratio = maxDim / Math.max(width, height);
            width = Math.round(width * ratio);
            height = Math.round(height * ratio);
        }

        canvas.width = width;
        canvas.height = height;
        canvas.getContext('2d').drawImage(video, 0, 0, width, height);

        const blob = await compressCanvasToJpegBlob(canvas, TARGET_COMPRESSED_BYTES);
        if (!blob) {
            showOcrBanner('error', 'Gagal memproses hasil foto kamera. Silakan ulangi.');
            return;
        }

        clearCapturedSnapshot();
        capturedBlob = blob;
        capturedPreviewUrl = URL.createObjectURL(blob);

        video.classList.add('hidden');
        guideOverlay.classList.add('hidden');
        snapshotImg.src = capturedPreviewUrl;
        snapshotImg.classList.remove('hidden');

        document.getElementById('camera-live-actions').classList.add('hidden');
        document.getElementById('camera-capture-actions').classList.remove('hidden');
    }

    function retakeCameraPhoto() {
        clearCapturedSnapshot();
        if (cameraStream) {
            document.getElementById('camera-video').classList.remove('hidden');
            document.getElementById('camera-guide-overlay').classList.remove('hidden');
            document.getElementById('camera-live-actions').classList.remove('hidden');
            document.getElementById('camera-capture-actions').classList.add('hidden');
        } else {
            openCameraModal();
        }
    }

    async function useCapturedPhotoAndScan() {
        if (!capturedBlob) return;
        const photoFile = new File([capturedBlob], `nota-kamera-${Date.now()}.jpg`, { type: 'image/jpeg', lastModified: Date.now() });
        closeCameraModal();
        showOcrPreview(photoFile, 'Foto Kamera');
        await runMultiItemOcr(photoFile);
    }

    // -------------------------------------------------------------
    // 5e. FILE HANDLING, KOMPRESI & TESSERACT.JS OCR
    // -------------------------------------------------------------
    function canvasToBlob(canvas, quality) {
        return new Promise(resolve => canvas.toBlob(blob => resolve(blob), 'image/jpeg', quality));
    }

    async function compressCanvasToJpegBlob(canvas, maxBytes) {
        for (const q of [0.85, 0.75, 0.65, 0.55, 0.45]) {
            const blob = await canvasToBlob(canvas, q);
            if (blob && blob.size <= maxBytes) return blob;
        }
        return await canvasToBlob(canvas, 0.4);
    }

    function loadImageFromFile(file) {
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = () => { URL.revokeObjectURL(url); reject(new Error('File gambar tidak dapat dibaca.')); };
            img.src = url;
        });
    }

    async function handleOcrFileChange(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        await processOcrSelectedFile(file, 'Upload File');
        event.target.value = '';
    }

    async function handleCameraFallbackChange(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        await processOcrSelectedFile(file, 'Foto Kamera');
        event.target.value = '';
    }

    async function processOcrSelectedFile(rawFile, sourceLabel) {
        const mime = (rawFile.type || '').toLowerCase();
        const ext = (rawFile.name || '').split('.').pop().toLowerCase();
        const isImage = mime.startsWith('image/') || ['jpg', 'jpeg', 'png', 'webp'].includes(ext);
        const isPdf = mime === 'application/pdf' || ext === 'pdf';

        if (!isImage && !isPdf) {
            showOcrBanner('error', 'Format file tidak didukung. Gunakan file JPG, PNG, atau PDF.');
            return;
        }
        if (isPdf && rawFile.size > MAX_RECEIPT_BYTES) {
            showOcrBanner('error', 'Ukuran file PDF melebihi batas maksimal 2 MB.');
            return;
        }

        let finalFile = rawFile;
        let optimized = false;
        try {
            if (isImage && (rawFile.size > MAX_RECEIPT_BYTES || mime === 'image/webp' || ext === 'webp')) {
                const img = await loadImageFromFile(rawFile);
                const maxDim = 1800;
                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;
                if (Math.max(width, height) > maxDim) {
                    const ratio = maxDim / Math.max(width, height);
                    width = Math.round(width * ratio);
                    height = Math.round(height * ratio);
                }
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, width, height);
                ctx.drawImage(img, 0, 0, width, height);
                const blob = await compressCanvasToJpegBlob(canvas, TARGET_COMPRESSED_BYTES);
                if (blob) {
                    const baseName = (rawFile.name || 'nota').replace(/\.[^.]+$/, '');
                    finalFile = new File([blob], `${baseName}.jpg`, { type: 'image/jpeg', lastModified: Date.now() });
                    optimized = true;
                }
            }
        } catch (err) {
            showOcrBanner('error', 'Gambar nota tidak dapat dibaca. Pastikan file gambar tidak rusak.');
            return;
        }

        showOcrPreview(finalFile, sourceLabel + (optimized ? ' (dioptimalkan)' : ''));
        await runMultiItemOcr(finalFile);
    }

    async function rescanCurrentOcrFile() {
        if (!ocrCurrentFile) return;
        await runMultiItemOcr(ocrCurrentFile);
    }

    async function buildPreprocessedOcrCanvas(file) {
        if (file.type === 'application/pdf') {
            await loadScriptOnce(PDFJS_CDN);
            window.pdfjsLib.GlobalWorkerOptions.workerSrc = PDFJS_WORKER_CDN;
            const buffer = await file.arrayBuffer();
            const pdf = await window.pdfjsLib.getDocument({ data: buffer }).promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 2.2 });
            const canvas = document.createElement('canvas');
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
            enhanceCanvasForOcr(canvas);
            return canvas;
        }

        const img = await loadImageFromFile(file);
        let width = img.naturalWidth || img.width;
        let height = img.naturalHeight || img.height;
        if (width < 1300) {
            const scale = Math.min(2.4, 1600 / Math.max(width, 1));
            width = Math.round(width * scale);
            height = Math.round(height * scale);
        } else if (width > 2200) {
            const scale = 2000 / width;
            width = Math.round(width * scale);
            height = Math.round(height * scale);
        }

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);
        ctx.drawImage(img, 0, 0, width, height);
        enhanceCanvasForOcr(canvas);
        return canvas;
    }

    function enhanceCanvasForOcr(canvas) {
        const ctx = canvas.getContext('2d');
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const data = imgData.data;
        const hist = new Uint32Array(256);
        const total = data.length / 4;

        for (let i = 0; i < data.length; i += 4) {
            const lum = Math.round(0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2]);
            hist[lum]++;
        }

        let cum = 0, low = 0, high = 255;
        for (let v = 0; v < 256; v++) {
            cum += hist[v];
            if (cum <= total * 0.02) low = v;
            if (cum <= total * 0.98) high = v;
        }
        const range = Math.max(high - low, 40);

        for (let i = 0; i < data.length; i += 4) {
            const lum = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
            const stretched = Math.max(0, Math.min(255, ((lum - low) / range) * 255));
            data[i] = data[i + 1] = data[i + 2] = stretched;
        }
        ctx.putImageData(imgData, 0, 0);
    }

    async function runMultiItemOcr(file) {
        const jobId = ++ocrJobId;
        hideOcrBanner();
        showOcrLoading('Memindai nota...', 5);

        try {
            showOcrLoading('Menyiapkan mesin OCR...', 10);
            await loadScriptOnce(TESSERACT_CDN);
            if (jobId !== ocrJobId) return;

            showOcrLoading('Mengoptimalkan gambar nota...', 18);
            const canvas = await buildPreprocessedOcrCanvas(file);
            if (jobId !== ocrJobId) return;

            const logger = (m) => {
                if (jobId !== ocrJobId) return;
                const p = typeof m.progress === 'number' ? m.progress : 0;
                if (m.status === 'loading tesseract core' || m.status === 'initializing tesseract') {
                    showOcrLoading('Memuat mesin OCR...', 20 + p * 15);
                } else if (m.status === 'loading language traineddata' || m.status === 'initializing api') {
                    showOcrLoading('Memuat bahasa nota (ID/EN)...', 35 + p * 20);
                } else if (m.status === 'recognizing text') {
                    showOcrLoading('Memindai teks nota...', 55 + p * 42);
                }
            };

            let result;
            try {
                result = await window.Tesseract.recognize(canvas, 'ind+eng', { logger });
            } catch (langErr) {
                if (jobId !== ocrJobId) return;
                result = await window.Tesseract.recognize(canvas, 'eng', { logger });
            }
            if (jobId !== ocrJobId) return;

            const rawText = (result?.data?.text || '').trim();
            hideOcrLoading();

            const rawDetails = document.getElementById('ocr-raw-details');
            const rawTextEl = document.getElementById('ocr-raw-text');
            if (rawText && rawDetails && rawTextEl) {
                rawTextEl.textContent = rawText;
                rawDetails.classList.remove('hidden');
            }

            if (!rawText || rawText.replace(/[^a-zA-Z0-9]/g, '').length < 4) {
                showOcrBanner('warning', 'Teks nota terlalu buram atau tidak terbaca. Foto ulang di tempat yang terang atau tambahkan baris item secara manual.');
                showToast('warning', 'Teks nota tidak terbaca.');
                return;
            }

            const parsed = parseMultiItemReceipt(rawText);
            applyParsedMultiItemReceipt(parsed);
        } catch (err) {
            if (jobId !== ocrJobId) return;
            hideOcrLoading();
            showOcrBanner('error', 'Gagal memindai nota. Periksa koneksi internet untuk memuat OCR lalu klik "Scan Ulang", atau tambah item secara manual.');
            showToast('error', 'Gagal memindai nota.');
        }
    }

    // -------------------------------------------------------------
    // 5f. PARSER OCR MULTI-ITEM (SHOPEE / E-COMMERCE / STRUK TOKO)
    // -------------------------------------------------------------
    function sanitizeForBackendRegex(str, maxLen) {
        if (!str) return '';
        return String(str)
            .replace(/[^a-zA-Z0-9\s]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim()
            .slice(0, maxLen)
            .trim();
    }

    function parseIndonesianAmount(raw) {
        if (!raw) return null;
        let s = String(raw).trim();
        s = s.replace(/(?<=\d)[Oo](?=\d|[.,\s]|$)/g, '0')
             .replace(/(^|[.,\s]|rp\.?\s?)[Oo](?=\d{2})/gi, '$10')
             .replace(/(?<=\d)[lI](?=\d|[.,]|$)/g, '1');
        s = s.replace(/^(?:rp|idr)\.?\s*/i, '').replace(/[,.\s]*[-–—]+$/, '').trim();
        s = s.replace(/[.,]\d{1,2}$/, (match, offset, full) => {
            const before = full.slice(0, offset);
            if (match.length === 3 && /\d/.test(before)) return '';
            if (match.length === 2 && /\d{3,}$/.test(before.replace(/[.,]/g, ''))) return '';
            return match;
        });
        const digits = s.replace(/[^\d]/g, '');
        if (!digits) return null;
        const num = parseInt(digits, 10);
        if (!Number.isFinite(num) || num < 1 || num > 1000000000) return null;
        return num;
    }

    function extractMoneyTokens(text) {
        const re = /(?:rp\.?\s*)?([\dOo]{1,3}(?:[.,][\dOo]{3})+|[\dOo]{4,10})(?:[.,]\d{2}|,-)?/gi;
        const found = [];
        let m;
        while ((m = re.exec(text)) !== null) {
            const full = m[0];
            const rawDigits = full.replace(/\D/g, '');
            const hasRp = /rp/i.test(full);
            const hasSep = /[.,]/.test(full);
            if (!hasRp && !hasSep) {
                if (/^20\d{2}$/.test(rawDigits)) continue; // tahun
                if (rawDigits.length > 9) continue; // nomor pesanan/telp
            }
            const val = parseIndonesianAmount(full);
            if (val && val >= 100) {
                found.push({ val, hasRp, hasSep, index: m.index, raw: full });
            }
        }
        return found;
    }

    function extractTotalAmount(lines) {
        const strongTotalRe = /\b(grand\s*total|total\s*pembayaran|total\s*bayar|total\s*tagihan|total\s*pesanan|total\s*harga|total\s*akhir|total\s*belanja|total\s*transaksi|jumlah\s*bayar|net\s*total|amount\s*due|tot\.?\s*bayar)\b/i;
        const mediumTotalRe = /\b(total|jumlah|tagihan|jml|bayar)\b/i;
        const excludeRe = /\b(sub\s*total|subtotal|ongkos\s*kirim|ongkir|biaya|diskon|disc|potongan|voucher|hemat|pajak|ppn|tax|service|kembali|kembalian|change|tunai|cash|dibayar|poin|point|saldo|qty|pcs|berat|telp|hp|wa|rek|npwp|tanggal|tgl)\b/i;

        const pickLast = (text) => {
            const tokens = extractMoneyTokens(text);
            if (!tokens.length) return null;
            const preferred = tokens.filter(t => t.hasRp || t.hasSep);
            const pool = preferred.length ? preferred : tokens;
            return pool[pool.length - 1].val;
        };

        const strong = [], medium = [], sub = [];
        for (let i = 0; i < lines.length; i++) {
            const line = lines[i];
            if (/\b(sub\s*total|subtotal)\b/i.test(line)) {
                const v = pickLast(line);
                if (v) sub.push(v);
            } else if (strongTotalRe.test(line)) {
                let v = pickLast(line);
                if (!v && i + 1 < lines.length) v = pickLast(lines[i + 1]);
                if (v) strong.push(v);
            } else if (!excludeRe.test(line) && mediumTotalRe.test(line)) {
                let v = pickLast(line);
                if (!v && i + 1 < lines.length && !excludeRe.test(lines[i + 1])) v = pickLast(lines[i + 1]);
                if (v) medium.push(v);
            }
        }
        if (strong.length) return strong[strong.length - 1];
        if (medium.length) return medium[medium.length - 1];
        if (sub.length) return sub[sub.length - 1];
        return null;
    }

    function isValidDateParts(y, m, d) {
        if (y < 2000 || y > 2099 || m < 1 || m > 12 || d < 1 || d > 31) return false;
        const dt = new Date(y, m - 1, d);
        return dt.getFullYear() === y && dt.getMonth() === m - 1 && dt.getDate() === d;
    }

    function formatIsoDate(y, m, d) {
        return `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
    }

    function extractDateFromText(lines) {
        const monthMap = {
            jan: 1, januari: 1, january: 1,
            feb: 2, februari: 2, february: 2,
            mar: 3, maret: 3, march: 3,
            apr: 4, april: 4,
            mei: 5, may: 5,
            jun: 6, juni: 6, june: 6,
            jul: 7, juli: 7, july: 7,
            agu: 8, agus: 8, agustus: 8, agt: 8, aug: 8, august: 8,
            sep: 9, sept: 9, september: 9,
            okt: 10, oktober: 10, oct: 10, october: 10,
            nov: 11, nop: 11, november: 11,
            des: 12, desember: 12, dec: 12, december: 12
        };

        const parseLine = (line) => {
            let m = line.match(/\b(20\d{2})[\/\-.](0?[1-9]|1[0-2])[\/\-.](0?[1-9]|[12]\d|3[01])\b/);
            if (m && isValidDateParts(+m[1], +m[2], +m[3])) return formatIsoDate(+m[1], +m[2], +m[3]);

            m = line.match(/\b(0?[1-9]|[12]\d|3[01])[\s\-\/.,]+(januari|january|jan|februari|february|feb|maret|march|mar|april|apr|mei|may|juni|june|jun|juli|july|jul|agustus|august|agus|agt|agu|aug|september|sept|sep|oktober|october|okt|oct|november|nov|nop|desember|december|des|dec)[\s\-\/.,]+(20\d{2}|\d{2})\b/i);
            if (m) {
                const y = +m[3] < 100 ? +m[3] + 2000 : +m[3];
                const mo = monthMap[m[2].toLowerCase()];
                if (mo && isValidDateParts(y, mo, +m[1])) return formatIsoDate(y, mo, +m[1]);
            }

            m = line.match(/\b(januari|january|jan|februari|february|feb|maret|march|mar|april|apr|mei|may|juni|june|jun|juli|july|jul|agustus|august|agus|agt|agu|aug|september|sept|sep|oktober|october|okt|oct|november|nov|nop|desember|december|des|dec)[\s\-\/.,]+(0?[1-9]|[12]\d|3[01])[\s\-\/.,]+(20\d{2})\b/i);
            if (m) {
                const mo = monthMap[m[1].toLowerCase()];
                if (mo && isValidDateParts(+m[3], mo, +m[2])) return formatIsoDate(+m[3], mo, +m[2]);
            }

            m = line.match(/\b(0?[1-9]|[12]\d|3[01])[\/\-.](0?[1-9]|1[0-2])[\/\-.](20\d{2}|\d{2})\b/);
            if (m) {
                const y = +m[3] < 100 ? +m[3] + 2000 : +m[3];
                if (isValidDateParts(y, +m[2], +m[1])) return formatIsoDate(y, +m[2], +m[1]);
            }
            return null;
        };

        for (const line of lines) {
            if (/\b(tgl|tanggal|date|waktu|jam|trans|pesanan)\b/i.test(line)) {
                const d = parseLine(line);
                if (d) return d;
            }
        }
        for (const line of lines) {
            const d = parseLine(line);
            if (d) return d;
        }
        return null;
    }

    function extractReceiptNumber(lines) {
        const excludeNoRe = /\b(resi|telp|tlp|phone|hp|wa|whatsapp|npwp|meja|table|antrian|rek|rekening|kartu|kasir|pos|cabang|member|jl\.?|jalan|alamat)\b/i;
        const labelOnlyRe = /\b(?:no\.?|nomor)\s*(?:pesanan|order|nota|struk|faktur|invoice|inv|receipt|transaksi|trx|ref|bon)\b|\b(?:order\s*id|invoice\s*(?:no\.?|number)?|kode\s*pesanan)\b/i;
        const patterns = [
            /(?:no\.?|nomor)\s*(?:pesanan|order|nota|struk|faktur|invoice|inv|receipt|transaksi|trx|ref|bon)\s*[:#\-]?\s*([A-Za-z0-9][A-Za-z0-9\-\/_.\s]{2,45})/i,
            /(?:^|\s)no\.?\s*[:#]\s*([A-Za-z0-9][A-Za-z0-9\-\/_.]{2,40})/i,
            /\b(?:order\s*id|invoice|inv|nota|struk|faktur|receipt|ref|trx|kode\s*transaksi|bon)\s*(?:no\.?|num\.?|#)?\s*[:#\-]?\s*([A-Za-z0-9][A-Za-z0-9\-\/_.]{2,40})/i
        ];

        const validateCandidate = (raw) => {
            if (!raw) return null;
            let candidate = raw.split(/\s{2,}|\s+(?:tgl|tanggal|date|kasir|waktu|jam|metode|status|pembayaran)\b/i)[0].trim();
            candidate = candidate.replace(/\s+(?:rp|total|tgl|date|kasir).*$/i, '').trim();
            if (!/\d/.test(candidate)) return null;
            if (/^\d{1,2}[\/\-.]\d{1,2}[\/\-.]\d{2,4}$/.test(candidate)) return null;
            if (/^rp\.?\s*\d/i.test(candidate) || /^\d{1,3}(?:[.,]\d{3})+$/.test(candidate)) return null;
            const clean = sanitizeForBackendRegex(candidate, 100);
            if (clean.length >= 3 && /\d/.test(clean)) return clean;
            return null;
        };

        for (let i = 0; i < lines.length; i++) {
            const line = lines[i];
            if (excludeNoRe.test(line) && !/\b(pesanan|order|inv|invoice|nota|struk|faktur|receipt|trx)\b/i.test(line)) continue;

            for (const re of patterns) {
                const m = line.match(re);
                if (m && m[1]) {
                    const valid = validateCandidate(m[1]);
                    if (valid) return valid;
                }
            }

            // Jika label seperti "No. Pesanan" atau "Invoice" berdiri sendiri dan nilainya ada 1 baris tepat di bawahnya
            if (labelOnlyRe.test(line) && i + 1 < lines.length) {
                const nextLine = lines[i + 1];
                if (!excludeNoRe.test(nextLine)) {
                    const nextTokenMatch = nextLine.match(/^([A-Za-z0-9][A-Za-z0-9\-\/_.]{2,40})/);
                    if (nextTokenMatch && nextTokenMatch[1]) {
                        const validNext = validateCandidate(nextTokenMatch[1]);
                        if (validNext) return validNext;
                    }
                }
            }
        }
        return null;
    }

    function detectMerchantName(lines) {
        const skipRe = /\b(shopee|tokopedia|lazada|bukalapak|blibli|nota\s*pesanan|rincian\s*pesanan|struk|nota|receipt|invoice|kwitansi|kuitansi|faktur|copy|nama\s*pembeli|nama\s*penerima|pembeli|penerima|alamat|customer|jl\.?|jalan|telp|tlp|phone|hp|wa|www\.|\.com|\.co\.id|@|npwp|tgl|tanggal|date|grand\s*total|sub\s*total|subtotal|total|jumlah|bayar|rp\.?|no\.?\s*(?:pesanan|nota|inv|struk|order|resi))\b/i;
        for (const line of lines.slice(0, 8)) {
            const penjualMatch = line.match(/\b(?:penjual|toko|seller|merchant)\s*[:\-]\s*(.+)/i);
            if (penjualMatch && penjualMatch[1]) {
                const cleanSeller = sanitizeForBackendRegex(penjualMatch[1], 60);
                if (cleanSeller.length >= 3) return cleanSeller;
            }
        }
        for (const line of lines.slice(0, 6)) {
            if (line.length < 3 || line.length > 60 || skipRe.test(line)) continue;
            const letters = (line.match(/[a-zA-Z]/g) || []).length;
            const digits = (line.match(/\d/g) || []).length;
            if (letters >= 3 && digits <= letters) return sanitizeForBackendRegex(line, 60);
        }
        return '';
    }

    function cleanItemDescription(rawText) {
        let s = String(rawText || '');
        // Hapus nomor urut awal (1., 1), atau "1 " / "2 " sebelum nama produk)
        s = s.replace(/^\s*\d{1,2}\s*[.)]\s*/, '');
        s = s.replace(/^\s*\d{1,2}\s+(?=[A-Za-z]{2,})/, '');
        // Hapus token harga Rp..., format ribuan, dan qty+unit yang mungkin menempel/salah baca (1Unit, 1Unt, 1 Unit, 2pcs, 1x)
        s = s.replace(/\brp\.?\s*[\dOo.,]+(?:,-)?/gi, ' ');
        s = s.replace(/\b\d+\s*[xX*]\s*[\dOo.,]+/g, ' ');
        s = s.replace(/\b\d+\s*(?:units?|unts?|pcs|pc|bh|buah|pack|pak|set|kg|gr|ml|ltr|btl|box|lusin|roll|rim|lembar|lbr|x)\b/gi, ' ');
        s = s.replace(/\b(?:qty|jumlah|harga\s*produk|harga\s*satuan|subtotal|variasi|kuantitas)\s*[:\-]?/gi, ' ');
        s = s.replace(/\b[\dOo]{1,3}(?:[.,][\dOo]{3})+(?:[.,]\d{2}|,-)?\b/g, ' ');
        s = s.replace(/\s+\d{1,2}\s*$/, ' ');
        return sanitizeForBackendRegex(s, 300);
    }

    function extractExtraFees(lines) {
        const feeDefs = [
            { re: /\b(?:total\s+|subtotal\s+)?(ongkos\s*kirim|ongkir|biaya\s*kirim)\b/i, label: 'Ongkos Kirim' },
            { re: /\b(biaya\s*penanganan)\b/i, label: 'Biaya Penanganan' },
            { re: /\b(biaya\s*layanan)\b/i, label: 'Biaya Layanan' },
            { re: /\b(biaya\s*jasa\s*aplikasi|biaya\s*aplikasi)\b/i, label: 'Biaya Aplikasi' },
            { re: /\b(biaya\s*admin(?:istrasi)?)\b/i, label: 'Biaya Admin' },
            { re: /\b(biaya\s*proteksi(?:\s*produk)?|asuransi(?:\s*pengiriman)?)\b/i, label: 'Biaya Proteksi Asuransi' },
            { re: /\b(biaya\s*kemas|biaya\s*packing)\b/i, label: 'Biaya Packing' },
            { re: /\b(ppn(?:\s*\d+\s*%)?|pajak)\b/i, label: 'Pajak PPN' },
            { re: /\b(diskon(?:\s*penjual|\s*shopee|\s*ongkir)?|potongan(?:\s*harga)?|voucher(?:\s*shopee)?)\b/i, label: 'Diskon Voucher' },
            { re: /\b(koin\s*shopee|tukar\s*koin|koin)\b/i, label: 'Potongan Koin' }
        ];
        const fees = [];
        const seen = new Set();

        for (const line of lines) {
            if (/\bgratis\b/i.test(line)) continue;
            for (const def of feeDefs) {
                if (!def.re.test(line)) continue;
                const tokens = extractMoneyTokens(line);
                if (!tokens.length) continue;
                const val = tokens[tokens.length - 1].val;
                if (!val || val <= 0 || val > 50000000) continue;
                const key = def.label.toLowerCase();
                if (seen.has(key)) continue;
                seen.add(key);
                fees.push({ description: def.label, amount: val, checked: false, isExtraFee: true });
                break;
            }
        }
        return fees;
    }

    function extractProductItems(lines) {
        const headerStopRe = /\b(nama\s*pembeli|nama\s*penerima|pembeli|penerima|customer|alamat\s*pengiriman|alamat|dikirim\s*ke|no\.?\s*hp|no\.?\s*telp|telepon|no\.?\s*(?:pesanan|nota|struk|inv|invoice|faktur|order|resi|ref|trx)|invoice|penjual|seller|metode\s*pembayaran|jasa\s*kirim|kurir|status\s*pesanan|rincian\s*pesanan|detail\s*pesanan|daftar\s*produk|produk\s*pesanan|harga\s*produk|harga\s*satuan|terima\s*kasih|thank\s*you|npwp|www\.|http)\b/i;
        const footerStopRe = /\b(subtotal\s*untuk\s*produk|subtotal\s*produk|subtotal\s*pesanan|sub\s*total|subtotal|total\s*kuantitas|total\s*qty|total\s*ongkos\s*kirim|total\s*pembayaran|total\s*bayar|total\s*tagihan|total\s*pesanan|total\s*harga|total\s*belanja|grand\s*total|grandtotal|total\b|ongkos\s*kirim|ongkir|biaya\s*penanganan|biaya\s*layanan|biaya\s*admin|biaya\s*aplikasi|biaya\s*jasa|biaya\s*proteksi|asuransi|tunai|cash|kembali|kembalian|diskon|potongan|voucher|koin|pajak|ppn|kasir|terima\s*kasih|thank\s*you|catatan|note)\b/i;
        const tableHeaderRe = /\b(produk\s*pesanan|daftar\s*produk|rincian\s*pesanan|detail\s*pesanan|nama\s*produk|harga\s*produk|harga\s*satuan)\b/i;
        const summaryStartRe = /\b(grand\s*total|grandtotal|total\s*kuantitas|total\s*qty|subtotal\s*(?:untuk\s*)?produk|subtotal\s*pesanan|total\s*pembayaran|total\s*bayar|total\s*belanja|total\s*ongkos\s*kirim|total\s*tagihan|total\s*pesanan|total\s*harga)\b/i;
        const dateOnlyRe = /\b(0?[1-9]|[12]\d|3[01])[\s\-\/.,]+(januari|january|jan|februari|february|feb|maret|march|mar|april|apr|mei|may|juni|june|jun|juli|july|jul|agustus|august|agus|agt|agu|aug|september|sept|sep|oktober|october|okt|oct|november|nov|nop|desember|december|des|dec)[\s\-\/.,]+(20\d{2}|\d{2})\b/i;

        // Tier 0: Ekstraksi area tabel antara header tabel ("Produk Pesanan" / "Harga Produk" / "Subtotal")
        // dan ringkasan bawah ("Grandtotal" / "Total Kuantitas" / "Subtotal Produk")
        let tableStartIdx = -1;
        for (let idx = 0; idx < lines.length; idx++) {
            const l = lines[idx];
            if (tableHeaderRe.test(l) || (/\bproduk\b/i.test(l) && /\b(harga|subtotal|qty|kuantitas)\b/i.test(l))) {
                tableStartIdx = idx + 1;
                break;
            }
        }

        if (tableStartIdx !== -1) {
            const tableItems = [];
            let nameBuffer = [];
            for (let idx = tableStartIdx; idx < lines.length; idx++) {
                const line = lines[idx];
                if (summaryStartRe.test(line)) break;
                if (footerStopRe.test(line)) {
                    if (tableItems.length > 0) break;
                    nameBuffer = [];
                    continue;
                }
                if (headerStopRe.test(line) || dateOnlyRe.test(line)) {
                    nameBuffer = [];
                    continue;
                }

                const hasThousandPrice = /[\dOo]{1,3}(?:[.,][\dOo]{3})+/.test(line);
                const tokens = hasThousandPrice ? extractMoneyTokens(line) : [];

                if (tokens.length > 0) {
                    const preferred = tokens.filter(t => t.hasRp || t.hasSep);
                    const pool = preferred.length ? preferred : tokens;
                    const rightmostNominal = pool[pool.length - 1].val;

                    // Ambil teks di sebelah kiri sebelum kolom harga / qty+unit (mis. "1Unit", "1Unt", "Rp1.298.000")
                    const qtyOrPriceIdx = line.search(/(?:\b\d+\s*(?:units?|unts?|pcs|pc|bh|buah|pack|pak|set|kg|gr|ml|ltr|btl|box|x)\b|\brp\.?\s*[\dOo]|[\dOo]{1,3}(?:[.,][\dOo]{3})+)/i);
                    const leftPart = qtyOrPriceIdx > 0 ? line.slice(0, qtyOrPriceIdx) : line;
                    const combinedText = [...nameBuffer, leftPart].join(' ');
                    const desc = cleanItemDescription(combinedText);

                    if (desc.length >= 2 && /[a-zA-Z]{2,}/.test(desc) && rightmostNominal >= 100) {
                        tableItems.push({ description: desc, amount: rightmostNominal, checked: true, isExtraFee: false });
                    }
                    nameBuffer = [];
                } else if (/[a-zA-Z]{2,}/.test(line) && line.length <= 120) {
                    nameBuffer.push(line);
                    if (nameBuffer.length > 3) nameBuffer.shift();
                }
            }
            if (tableItems.length > 0) return tableItems;
        }

        // Tier 1: Pola item bernomor (1. / 1 / 2. / 2 ) tanpa header tabel eksplisit
        const numberedItems = [];
        const startItemRe = /^\s*(\d{1,2})\s*(?:[.)]\s*|\s+(?=[A-Za-z]{2,}))(.+)/;
        let i = 0;
        while (i < lines.length) {
            const m = lines[i].match(startItemRe);
            if (!m || /^\s*\d+\s*[xX*]\s*[\d.,]+/.test(lines[i])) { i++; continue; }
            const num = parseInt(m[1], 10);
            const firstText = m[2].trim();
            if (num < 1 || num > 50 || /^(jl\.?|jalan|rt|rw|kel|kec|kota|prov|blok)\b/i.test(firstText) || headerStopRe.test(firstText)) {
                i++;
                continue;
            }

            const blockLines = [firstText];
            let j = i + 1;
            while (j < lines.length && blockLines.length < 6) {
                if (startItemRe.test(lines[j])) break;
                if (footerStopRe.test(lines[j])) break;
                if (headerStopRe.test(lines[j])) break;
                blockLines.push(lines[j]);
                j++;
            }

            const blockText = blockLines.join(' ');
            const tokens = extractMoneyTokens(blockText);
            if (tokens.length > 0) {
                const preferred = tokens.filter(t => t.hasRp || t.hasSep);
                const pool = preferred.length ? preferred : tokens;
                const subtotal = pool[pool.length - 1].val;
                const desc = cleanItemDescription(blockText);
                if (desc.length >= 2 && /[a-zA-Z]{2,}/.test(desc) && subtotal >= 100) {
                    numberedItems.push({ description: desc, amount: subtotal, checked: true, isExtraFee: false });
                }
            }
            i = j;
        }
        if (numberedItems.length > 0) return numberedItems;

        // Tier 2: Pola struk kasir/toko (nama barang + harga di kanan, atau 2 baris nama lalu qty x harga)
        const storeItems = [];
        for (let k = 0; k < lines.length; k++) {
            const line = lines[k];
            if (headerStopRe.test(line) || footerStopRe.test(line) || dateOnlyRe.test(line)) continue;
            if (/^\d{1,2}[\/\-.]\d{1,2}[\/\-.]\d{2,4}/.test(line)) continue;

            if (k + 1 < lines.length && !extractMoneyTokens(line).length) {
                const nextLine = lines[k + 1];
                if (/^\s*\d+\s*[xX*]\s*[\d.,]+/.test(nextLine) && !footerStopRe.test(nextLine)) {
                    const nextTokens = extractMoneyTokens(nextLine);
                    if (nextTokens.length > 0) {
                        const val = nextTokens[nextTokens.length - 1].val;
                        const desc = cleanItemDescription(line);
                        if (desc.length >= 3 && /[a-zA-Z]{3,}/.test(desc) && val >= 100) {
                            storeItems.push({ description: desc, amount: val, checked: true, isExtraFee: false });
                            k++;
                            continue;
                        }
                    }
                }
            }

            const lineMatch = line.match(/^(.+?)\s+(?:\d+\s*(?:[xX*]\s*[\d.,]+|units?|unts?|pcs|pc|x)?\s+)?(?:rp\.?\s*)?([\dOo]{1,3}(?:[.,][\dOo]{3})+|[\dOo]{4,8})(?:[.,]\d{2}|,-)?\s*$/i);
            if (!lineMatch) continue;
            const desc = cleanItemDescription(lineMatch[1]);
            const val = parseIndonesianAmount(lineMatch[2]);
            if (desc.length >= 3 && /[a-zA-Z]{3,}/.test(desc) && val && val >= 100) {
                storeItems.push({ description: desc, amount: val, checked: true, isExtraFee: false });
            }
        }
        return storeItems;
    }

    function parseMultiItemReceipt(rawText) {
        const lines = rawText
            .split(/\r?\n/)
            .map(l => l.replace(/\s+/g, ' ').trim())
            .filter(l => l.length > 0);

        const receipt_number = extractReceiptNumber(lines);
        const transaction_date = extractDateFromText(lines);
        const grand_total = extractTotalAmount(lines);
        const merchant = detectMerchantName(lines);
        const productItems = extractProductItems(lines);
        const extraFees = extractExtraFees(lines);

        const items = [...productItems, ...extraFees];
        let usedFallbackSummary = false;

        if (productItems.length === 0 && grand_total) {
            items.unshift({
                description: sanitizeForBackendRegex(merchant ? `Transaksi ${merchant}` : 'Transaksi Nota', 300),
                amount: grand_total,
                checked: true,
                isExtraFee: false
            });
            usedFallbackSummary = true;
        }

        return { receipt_number, transaction_date, grand_total, merchant, items, usedFallbackSummary, productCount: productItems.length, feeCount: extraFees.length };
    }

    function applyParsedMultiItemReceipt(parsed) {
        const chips = [];

        if (parsed.transaction_date) {
            const dateEl = document.getElementById('ocr_transaction_date');
            if (dateEl) { dateEl.value = parsed.transaction_date; highlightOcrHeaderField(dateEl); }
            chips.push(`Tanggal: ${parsed.transaction_date}`);
        }
        if (parsed.receipt_number) {
            const receiptEl = document.getElementById('ocr_receipt_number');
            if (receiptEl) {
                receiptEl.value = parsed.receipt_number;
                receiptEl.setCustomValidity('');
                highlightOcrHeaderField(receiptEl);
            }
            chips.push(`No Nota: ${parsed.receipt_number}`);
        }

        ocrDetectedGrandTotal = parsed.grand_total || null;

        clearOcrItemRows();
        parsed.items.forEach(item => addOcrItemRow(item));

        if (parsed.productCount > 0) {
            chips.push(`${parsed.productCount} barang terdeteksi`);
        }
        if (parsed.feeCount > 0) {
            chips.push(`${parsed.feeCount} biaya tambahan (uncheck)`);
        }

        if (parsed.items.length === 0) {
            showOcrBanner('warning', 'Teks nota terbaca, tetapi daftar barang belum terdeteksi otomatis. Silakan klik "+ Tambah Baris" untuk mengisi item manual.', chips);
            showToast('warning', 'Item belum terdeteksi otomatis.');
        } else if (parsed.usedFallbackSummary) {
            showOcrBanner('warning', 'Rincian per barang belum terpisah otomatis, sehingga total nota dimasukkan sebagai 1 baris. Silakan edit atau pecah item secara manual.', chips);
            showToast('warning', 'Silakan periksa & pecah item manual.');
        } else {
            showOcrBanner('success', 'Data nota berhasil diekstrak! Periksa kembali keterangan, laboratorium, dan nominal setiap baris sebelum menyimpan.', chips);
            showToast('success', `${parsed.productCount} item terdeteksi dari nota!`);
        }
    }

    // -------------------------------------------------------------
    // 5g. SIMPAN BATCH TRANSAKSI TERPILIH
    // -------------------------------------------------------------
    async function submitOcrBatchTransactions() {
        const typeVal = document.getElementById('ocr_type').value;
        const categoryId = document.getElementById('ocr_category_id').value;
        const periodId = document.getElementById('ocr_period_id').value;
        const transactionDate = document.getElementById('ocr_transaction_date').value;
        const receiptNumberEl = document.getElementById('ocr_receipt_number');
        const receiptNumber = (receiptNumberEl.value || '').trim();
        const noSymbolRe = /^[a-zA-Z0-9\s]+$/;

        if (!typeVal) {
            showOcrBanner('error', 'Tipe transaksi wajib dipilih pada bagian Data Umum Nota.');
            document.getElementById('ocr_type').focus();
            return;
        }
        if (!categoryId) {
            showOcrBanner('error', 'Kategori transaksi wajib dipilih pada bagian Data Umum Nota.');
            document.getElementById('ocr_category_id').focus();
            return;
        }
        if (!periodId) {
            showOcrBanner('error', 'Periode akademik wajib dipilih pada bagian Data Umum Nota.');
            document.getElementById('ocr_period_id').focus();
            return;
        }
        if (!transactionDate) {
            showOcrBanner('error', 'Tanggal transaksi wajib diisi.');
            document.getElementById('ocr_transaction_date').focus();
            return;
        }
        if (receiptNumber && !noSymbolRe.test(receiptNumber)) {
            showOcrBanner('error', 'Nomor nota tidak boleh mengandung simbol (hanya huruf, angka, dan spasi).');
            receiptNumberEl.focus();
            return;
        }

        const rows = Array.from(document.querySelectorAll('#ocr-items-tbody .ocr-item-row'));
        const selectedItems = [];

        for (let idx = 0; idx < rows.length; idx++) {
            const tr = rows[idx];
            const cb = tr.querySelector('.ocr-item-check');
            if (!cb || !cb.checked) continue;

            const descEl = tr.querySelector('.ocr-item-desc');
            const labEl = tr.querySelector('.ocr-item-lab');
            const amtEl = tr.querySelector('.ocr-item-amount');

            const desc = (descEl.value || '').trim();
            const labId = labEl.value;
            const amount = parseFloat(amtEl.value || '0');

            if (!desc) {
                showOcrBanner('error', `Baris #${idx + 1}: Nama barang / keterangan wajib diisi.`);
                descEl.focus();
                return;
            }
            if (!noSymbolRe.test(desc)) {
                showOcrBanner('error', `Baris #${idx + 1}: Keterangan hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).`);
                descEl.focus();
                return;
            }
            if (desc.length > 300) {
                showOcrBanner('error', `Baris #${idx + 1}: Keterangan maksimal 300 karakter.`);
                descEl.focus();
                return;
            }
            if (!labId) {
                showOcrBanner('error', `Baris #${idx + 1}: Laboratorium wajib dipilih.`);
                labEl.focus();
                return;
            }
            if (!Number.isFinite(amount) || amount < 1 || amount > 1000000000) {
                showOcrBanner('error', `Baris #${idx + 1}: Nominal harus antara Rp 1 dan Rp 1.000.000.000.`);
                amtEl.focus();
                return;
            }

            selectedItems.push({ description: desc, lab_id: labId, amount });
        }

        if (selectedItems.length === 0) {
            showOcrBanner('error', 'Tidak ada item yang dicentang. Centang minimal 1 item untuk disimpan.');
            return;
        }

        const formData = new FormData();
        formData.append('_token', CSRF_TOKEN);
        formData.append('category_id', categoryId);
        formData.append('period_id', periodId);
        formData.append('transaction_date', transactionDate);
        if (receiptNumber) formData.append('receipt_number', receiptNumber);
        if (ocrCurrentFile) formData.append('receipt_file', ocrCurrentFile);

        selectedItems.forEach((item, i) => {
            formData.append(`items[${i}][description]`, item.description);
            formData.append(`items[${i}][lab_id]`, item.lab_id);
            formData.append(`items[${i}][amount]`, String(item.amount));
        });

        const saveBtn = document.getElementById('btn-save-ocr-batch');
        const originalText = saveBtn.textContent;
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        try {
            const resp = await fetch(OCR_BATCH_STORE_URL, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: formData
            });

            const json = await resp.json().catch(() => ({}));

            if (!resp.ok) {
                let errMsg = json.message || 'Gagal menyimpan transaksi.';
                if (json.errors && typeof json.errors === 'object') {
                    const firstErrors = Object.values(json.errors).flat().slice(0, 3);
                    if (firstErrors.length) errMsg = firstErrors.join(' ');
                }
                showOcrBanner('error', errMsg);
                saveBtn.disabled = false;
                saveBtn.textContent = originalText;
                return;
            }

            closeOcrModal();
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: json.message || `${selectedItems.length} transaksi berhasil disimpan dari nota.`,
                timer: 2200,
                showConfirmButton: false,
                timerProgressBar: true
            });
            window.location.reload();
        } catch (err) {
            showOcrBanner('error', 'Terjadi kesalahan jaringan saat menyimpan transaksi. Silakan coba lagi.');
            saveBtn.disabled = false;
            saveBtn.textContent = originalText;
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const camModal = document.getElementById('cameraModal');
            const ocrModal = document.getElementById('ocrModal');
            if (camModal && !camModal.classList.contains('hidden')) {
                closeCameraModal();
            } else if (ocrModal && !ocrModal.classList.contains('hidden')) {
                closeOcrModal();
            }
        }
    });

    // -------------------------------------------------------------
    // 4. SUBMIT LOADING & CONFIRM DELETE
    // -------------------------------------------------------------
    function showSubmitLoading(form) {
        const receiptInput = form.querySelector('[name="receipt_number"]');
        const descInput = form.querySelector('[name="description"]');
        
        if (receiptInput) validateNoSymbols(receiptInput, 'Nomor nota');
        if (descInput) validateNoSymbols(descInput, 'Keterangan transaksi');

        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }

        Swal.fire({
            title: 'Sedang Menyimpan...',
            text: 'Mohon tunggu, data transaksi sedang diproses.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        return true;
    }

    function confirmDelete(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus Transaksi?',
            text: 'Apakah Anda yakin ingin menghapus transaksi kas ini? Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Sedang Menghapus...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const fundingNav = document.getElementById('funding');
        if (fundingNav) {
            fundingNav.classList.add('bg-slate-100');
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2500,
                showConfirmButton: false,
                timerProgressBar: true
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: '<ul class="text-left text-sm space-y-1">@foreach ($errors->all() as $error)<li>• {{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Tutup'
            });
        @endif
    });
</script>
@endsection
