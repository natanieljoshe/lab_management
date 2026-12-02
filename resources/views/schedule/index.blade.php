@extends('layouts.app')

@section('title', 'Jadwal Praktikum & Responsi - ' . $period->name)
@section('page_title', 'Grid Jadwal Praktikum & Responsi')
@section('active_period', $period->name)

@section('content')
<div x-data="scheduleManager()" x-init="init()" class="h-full flex flex-col p-4 space-y-4">
    <!-- Page Header with Active Period -->
    <div class="bg-white dark:bg-slate-900 px-5 py-3.5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Main Schedule — Jadwal Praktikum &amp; Responsi</h2>
            <p class="text-xs text-slate-500">Atur penjadwalan laboratorium otomatis maupun drag-and-drop manual.</p>
        </div>
        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800 text-xs font-semibold text-indigo-700 dark:text-indigo-300 flex-shrink-0">
            <span>Periode Aktif:</span>
            <span class="font-bold">{{ $period->name }}</span>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
        <!-- Left: Day Selector Tabs & Draft Selector -->
        <div class="flex flex-wrap items-center gap-3">
            <!-- Day Selector Tabs -->
            <div class="flex items-center space-x-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
                <button @click="selectDay('all')" 
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition flex items-center space-x-1.5 cursor-pointer"
                        :class="activeDay === 'all' ? 'bg-indigo-600 text-white shadow-sm font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span>Semua Hari</span>
                </button>
                <template x-for="day in days" :key="day">
                    <button @click="selectDay(day)" 
                            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer"
                            :class="activeDay === day ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'"
                            x-text="day">
                    </button>
                </template>
            </div>

            <!-- Draft Version Switcher -->
            <div class="flex items-center space-x-1.5">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:inline">Draft / Versi:</span>
                <select onchange="showLoading('Memuat Jadwal...', 'Sedang beralih versi jadwal...'); window.location.href = this.value" 
                        class="text-xs font-semibold py-1.5 pl-3 pr-8 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer shadow-sm">
                    <option value="{{ route('schedule.index') }}" {{ !$selectedVersion ? 'selected' : '' }}>
                        🌟 Mode Baru / Jadwal Utama (Live)
                    </option>
                    @if($savedVersions->count() > 0)
                        <optgroup label="Draft Jadwal Tersimpan">
                            @foreach($savedVersions as $sv)
                                <option value="{{ route('schedule.index', ['version_id' => $sv->id]) }}" {{ $selectedVersion && $selectedVersion->id === $sv->id ? 'selected' : '' }}>
                                    📄 {{ $sv->name }} ({{ $sv->created_at->format('d/m/Y H:i') }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
                <a href="{{ route('versions.index') }}" 
                   @click="showLoading('Membuka Draft Jadwal...', 'Mohon tunggu sebentar...')"
                   class="p-1.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 transition" 
                   title="Kelola Daftar Draft Jadwal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </a>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center space-x-2">
            <!-- Edit Draft Button (when viewing draft in read-only mode) -->
            @if($isDraftMode && !$isEditMode)
                <a href="{{ route('schedule.index', ['version_id' => $selectedVersion->id, 'mode' => 'edit']) }}" 
                   @click="showLoading('Membuka Mode Edit Draft...', 'Mohon tunggu sebentar...')"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    <span>Edit Draft Ini</span>
                </a>
            @endif

            @if(!$isDraftMode || $isEditMode)
                <button @click="runGenerate()" :disabled="isLoading" 
                        class="inline-flex items-center px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition disabled:opacity-50 cursor-pointer">
                    <svg x-show="!isLoading" class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <svg x-show="isLoading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    <span x-text="isLoading ? 'Menjadwalkan...' : 'Generate Otomatis'"></span>
                </button>

                <button @click="confirmResetSchedule()" 
                        class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 mr-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset
                </button>
            @endif

            <button @click="showSaveVersionModal = true" 
                    class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold shadow-sm transition cursor-pointer">
                <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                <span>Simpan Versi</span>
            </button>

            <button @click="toggleUnscheduledPanel()" 
                    class="inline-flex items-center px-3.5 py-2 rounded-lg border text-xs font-semibold shadow-sm transition cursor-pointer"
                    :class="showUnscheduledPanel ? 'bg-rose-50 border-rose-300 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200'">
                <svg class="w-4 h-4 mr-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>Belum Terjadwal (<span x-text="unscheduledSessions.length"></span>)</span>
            </button>

            <button @click="togglePathPanel()" 
                    class="inline-flex items-center px-3.5 py-2 rounded-lg border text-xs font-semibold shadow-sm transition cursor-pointer"
                    :class="showPathPanel ? 'bg-indigo-50 border-indigo-400 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200'">
                <svg class="w-4 h-4 mr-1.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                Panel Path
            </button>
        </div>
    </div>

    <!-- Draft Status Banner -->
    @if($selectedVersion)
        @if($isEditMode)
            <!-- Mode Edit Draft -->
            <div class="bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-800 p-3.5 rounded-xl flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center space-x-3">
                    <span class="px-2.5 py-1 rounded-md bg-amber-500 text-white font-black text-[11px] tracking-wide uppercase flex items-center space-x-1 shadow-sm">
                        <svg class="w-3.5 h-3.5 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>
                        <span>Mode Edit Draft</span>
                    </span>
                    <div class="text-xs text-amber-950 dark:text-amber-200">
                        Sedang mengedit draft: <strong class="font-bold underline text-amber-900 dark:text-amber-100">{{ $selectedVersion->name }}</strong>. 
                        <span class="text-amber-700 dark:text-amber-300 hidden md:inline">Pergeseran sesi (drag-and-drop) otomatis disimpan ke draft ini.</span>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('schedule.index', ['version_id' => $selectedVersion->id]) }}" 
                       @click="showLoading('Memuat Pratinjau Draft...', 'Mohon tunggu sebentar...')"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 border border-amber-300 dark:border-amber-700 text-amber-900 dark:text-amber-200 hover:bg-amber-100/50 text-xs font-semibold shadow-sm transition">
                        <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <span>Selesai Edit (Pratinjau)</span>
                    </a>
                    <a href="{{ route('schedule.index') }}" 
                       @click="showLoading('Memuat Jadwal Utama...', 'Mohon tunggu sebentar...')"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold transition"
                       title="Beralih ke Jadwal Utama">
                        <span>✕ Mode Baru</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Mode Pratinjau Draft (Hanya Lihat) -->
            <div class="bg-indigo-50/80 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 p-3.5 rounded-xl flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center space-x-3">
                    <span class="px-2.5 py-1 rounded-md bg-indigo-600 text-white font-bold text-[11px] tracking-wide uppercase flex items-center space-x-1 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <span>Pratinjau Draft</span>
                    </span>
                    <div class="text-xs text-indigo-950 dark:text-indigo-200">
                        Menampilkan draft tersimpan: <strong class="font-bold underline text-indigo-900 dark:text-indigo-100">{{ $selectedVersion->name }}</strong> (Hanya Lihat).
                        <span class="text-indigo-700 dark:text-indigo-300 hidden md:inline">Jadwal terkunci. Klik Edit jika ingin memindahkan sesi pada draft ini.</span>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('schedule.index', ['version_id' => $selectedVersion->id, 'mode' => 'edit']) }}" 
                       @click="showLoading('Membuka Mode Edit Draft...', 'Mohon tunggu sebentar...')"
                       class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        <span>Edit Draft Ini</span>
                    </a>
                    <a href="{{ route('schedule.index') }}" 
                       @click="showLoading('Memuat Jadwal Utama...', 'Mohon tunggu sebentar...')"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 text-xs font-semibold transition"
                       title="Beralih ke Jadwal Utama">
                        <span>Mode Baru</span>
                    </a>
                </div>
            </div>
        @endif
    @endif

    <!-- Legend Bar & Excel Resizer Controls -->
    <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-medium px-2 py-1 text-slate-600 dark:text-slate-400">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-slate-200 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 inline-block"></span>
                <span>Kelas (Tetap dari Atasan)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-600 inline-block"></span>
                <span>Kolom Non-Lab (Jadwal Kelas Teori)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-emerald-100 dark:bg-emerald-900/60 border border-emerald-400 inline-block"></span>
                <span>Praktikum</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-amber-100 dark:bg-amber-900/60 border border-amber-400 inline-block"></span>
                <span>Responsi</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-[repeating-linear-gradient(45deg,#e2e8f0,#e2e8f0_5px,#cbd5e1_5px,#cbd5e1_10px)] dark:bg-[repeating-linear-gradient(45deg,#1e293b,#1e293b_5px,#0f172a_5px,#0f172a_10px)] border border-slate-300 inline-block"></span>
                <span>Jam KU / Jam Kemahasiswaan</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3.5 h-3.5 rounded bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 inline-block"></span>
                <span>Manual Saja (Sore / Malam)</span>
            </div>
        </div>

        <div class="flex items-center space-x-2 ml-auto">
            <button x-show="hasCustomDimensions" @click="resetDimensions()" 
                    class="text-[10px] text-indigo-600 dark:text-indigo-400 hover:underline bg-indigo-50 dark:bg-indigo-950/70 px-2 py-0.5 rounded border border-indigo-200 dark:border-indigo-800 transition cursor-pointer">
                Reset Ukuran Grid
            </button>
            <span class="text-slate-400 text-[10px] hidden md:inline">
                Tips: Geser garis batas kolom / baris untuk menyesuaikan ukuran (compact) seperti di Excel.
            </span>
        </div>
    </div>

    <!-- Main Schedule Content Area (Grid + Side Panels) -->
    <div class="flex-1 flex gap-4 min-h-0">
        <!-- Grid Time Table Container (Stacked by Day when 'all' or single day) -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto space-y-6">
            <template x-for="currentDay in displayDays" :key="currentDay">
                <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col min-w-0 overflow-hidden flex-shrink-0">
                    <!-- Day Banner Header -->
                    <div class="bg-slate-100 dark:bg-slate-800/90 px-4 py-2.5 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between sticky top-0 z-20 backdrop-blur-sm">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                            <span class="font-bold text-xs uppercase tracking-wider text-slate-900 dark:text-white" x-text="'HARI ' + currentDay"></span>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400" 
                              x-text="(slotsByDay[currentDay] || []).length + ' Slot Waktu'"></span>
                    </div>

                    <div class="overflow-auto max-h-[calc(100vh-210px)] min-h-[420px] relative border-t border-slate-200 dark:border-slate-700">
                        <table class="w-full border-separate border-spacing-0 text-left table-fixed">
                            <!-- Column Room Headers (Freeze Top Row) -->
                            <thead class="bg-slate-50 dark:bg-slate-800/90">
                                <tr>
                                    <!-- Top-Left Corner: Freeze Top & Freeze Left -->
                                    <th class="w-24 px-3 py-2.5 text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider text-center border-r border-b border-slate-200 dark:border-slate-700 sticky top-0 left-0 z-30 bg-slate-100 dark:bg-slate-800 shadow-[1px_1px_0_0_rgba(203,213,225,0.8)] dark:shadow-[1px_1px_0_0_rgba(51,65,85,0.8)] select-none">
                                        Jam
                                    </th>

                                    <template x-for="room in rooms" :key="room.id">
                                        <!-- Freeze Top Room Header with Excel-Style Column Resizer -->
                                        <th :id="'col-th-' + currentDay + '-' + room.id"
                                            :style="colWidths[room.id] ? `width: ${colWidths[room.id]}px; min-width: ${colWidths[room.id]}px; max-width: ${colWidths[room.id]}px;` : 'width: 192px; min-width: 192px;'"
                                            class="w-48 px-2 py-1.5 text-xs font-bold border-r border-b border-slate-200 dark:border-slate-700 text-center sticky top-0 z-20 shadow-[0_1px_0_0_rgba(203,213,225,0.8)] dark:shadow-[0_1px_0_0_rgba(51,65,85,0.8)] relative select-none overflow-hidden"
                                            :class="room.type === 'internal' ? 'bg-slate-50 dark:bg-slate-800' : 'bg-slate-100 dark:bg-slate-800/95'">
                                            <div :class="colWidths[room.id] && colWidths[room.id] < 50 ? 'hidden' : ''">
                                                <div class="font-bold text-slate-800 dark:text-white leading-tight" x-text="room.code"></div>
                                                <div class="text-[10px] text-slate-500 font-normal truncate leading-tight" x-text="room.name" :class="colWidths[room.id] && colWidths[room.id] < 90 ? 'hidden' : ''"></div>
                                                <div class="flex items-center justify-center space-x-1 mt-0.5" :class="colWidths[room.id] && colWidths[room.id] < 90 ? 'hidden' : ''">
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-semibold"
                                                          :class="room.type === 'internal' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300'"
                                                          x-text="room.type === 'internal' ? 'Internal' : 'Eksternal'">
                                                    </span>
                                                    <span class="text-[10px] text-slate-500" x-text="'Kap: ' + room.capacity"></span>
                                                    <template x-if="room.is_manual_only">
                                                        <span class="px-1 py-0.2 rounded text-[9px] font-semibold bg-rose-100 text-rose-700" title="Manual Saja">M</span>
                                                    </template>
                                                </div>
                                            </div>
                                            <div x-show="colWidths[room.id] && colWidths[room.id] < 50" class="text-[9px] text-slate-400 font-bold truncate" x-text="room.code"></div>

                                            <!-- Draggable Column Resizer handle -->
                                            <div @mousedown="startColResize($event, room.id)"
                                                 @touchstart.passive="startColResize($event, room.id)"
                                                 title="Geser garis kolom untuk memperlebar atau merapatkan"
                                                 class="absolute right-0 top-0 bottom-0 w-2 hover:w-2.5 cursor-col-resize hover:bg-indigo-500/50 active:bg-indigo-600 transition-colors z-30 flex items-center justify-center">
                                            </div>
                                        </th>
                                    </template>

                                    <!-- Column Non-Lab: Freeze Top Header di kolom paling akhir with Sub-Columns -->
                                    <th :id="'col-th-' + currentDay + '-non_lab'"
                                        :style="colWidths['non_lab'] ? `width: ${colWidths['non_lab']}px; min-width: ${colWidths['non_lab']}px; max-width: ${colWidths['non_lab']}px;` : 'width: 440px; min-width: 320px;'"
                                        class="px-2 py-1.5 text-xs font-bold border-r border-b border-slate-200 dark:border-slate-700 text-center bg-slate-100 dark:bg-slate-800 sticky top-0 z-20 shadow-[0_1px_0_0_rgba(203,213,225,0.8)] dark:shadow-[0_1px_0_0_rgba(51,65,85,0.8)] relative select-none overflow-hidden">
                                        <div :class="colWidths['non_lab'] && colWidths['non_lab'] < 50 ? 'hidden' : ''">
                                            <div class="flex items-center justify-between px-1">
                                                <div class="font-bold text-slate-800 dark:text-white leading-tight">NON LAB</div>
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-semibold bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                                    Ruang Kelas Teori (Sub-Kolom)
                                                </span>
                                            </div>
                                            <!-- Sub-Column Header Trackers -->
                                            <div class="grid gap-1 mt-1 pt-1 border-t border-slate-200 dark:border-slate-700 text-[9px] text-slate-500 dark:text-slate-400 font-semibold"
                                                 style="grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));">
                                                <div class="bg-slate-200/70 dark:bg-slate-700/70 rounded px-1 py-0.5 text-center truncate">Sub-Kolom 1</div>
                                                <div class="bg-slate-200/70 dark:bg-slate-700/70 rounded px-1 py-0.5 text-center truncate">Sub-Kolom 2</div>
                                                <div class="bg-slate-200/70 dark:bg-slate-700/70 rounded px-1 py-0.5 text-center truncate">Sub-Kolom 3</div>
                                            </div>
                                        </div>
                                        <div x-show="colWidths['non_lab'] && colWidths['non_lab'] < 50" class="text-[9px] text-slate-400 font-bold truncate">NL</div>

                                        <!-- Draggable Column Resizer handle -->
                                        <div @mousedown="startColResize($event, 'non_lab')"
                                             @touchstart.passive="startColResize($event, 'non_lab')"
                                             title="Geser garis kolom untuk memperlebar atau merapatkan"
                                             class="absolute right-0 top-0 bottom-0 w-2 hover:w-2.5 cursor-col-resize hover:bg-indigo-500/50 active:bg-indigo-600 transition-colors z-30 flex items-center justify-center">
                                        </div>
                                    </th>
                                </tr>
                            </thead>

                            <!-- Time Slots Rows (Resizable Row Heights) -->
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                <template x-for="(slot, slotIndex) in (slotsByDay[currentDay] || [])" :key="slotIndex">
                                    <tr :id="'slot-tr-' + currentDay + '-' + slotIndex"
                                        :style="rowHeights[slotIndex] ? `height: ${rowHeights[slotIndex]}px;` : ''"
                                        class="min-h-[36px] relative" 
                                        :class="{
                                            'bg-[repeating-linear-gradient(45deg,#f8fafc,#f8fafc_6px,#f1f5f9_6px,#f1f5f9_12px)] dark:bg-[repeating-linear-gradient(45deg,#0f172a,#0f172a_6px,#090d16_6px,#090d16_12px)]': slot.forbidden,
                                            'bg-amber-50/40 dark:bg-amber-950/20': slot.manual_only && !slot.forbidden
                                        }">
                                        <!-- Slot Time Label Column (Freeze First Column with Row Resizer) -->
                                        <td class="w-24 px-2 py-1 text-[11px] font-medium text-slate-600 dark:text-slate-300 text-center border-r border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 select-none sticky left-0 z-10 shadow-[1px_0_0_0_rgba(203,213,225,0.8)] dark:shadow-[1px_0_0_0_rgba(51,65,85,0.8)] relative whitespace-nowrap">
                                            <span x-text="slot.label"></span>

                                            <!-- Draggable Row Resizer handle -->
                                            <div @mousedown="startRowResize($event, slotIndex)"
                                                 @touchstart.passive="startRowResize($event, slotIndex)"
                                                 title="Geser garis baris untuk memperlebar atau merapatkan"
                                                 class="absolute left-0 right-0 bottom-0 h-1.5 hover:h-2 cursor-row-resize hover:bg-indigo-500/50 active:bg-indigo-600 transition-colors z-20">
                                            </div>
                                        </td>

                                        <!-- Room Cells for this Slot -->
                                        <template x-for="room in rooms" :key="room.id">
                                            <td :style="colWidths[room.id] ? `width: ${colWidths[room.id]}px; min-width: ${colWidths[room.id]}px; max-width: ${colWidths[room.id]}px;` : 'width: 192px; min-width: 192px;'"
                                                class="p-1 border-r border-b border-slate-200 dark:border-slate-800 relative transition-colors duration-150 align-top bg-white dark:bg-slate-900 overflow-hidden"
                                                :class="getCellBgClass(currentDay, room, slot)"
                                                @dragover.prevent="onCellDragOver($event, currentDay, room, slot)"
                                                @dragleave="onCellDragLeave($event)"
                                                @drop="onCellDrop($event, currentDay, room, slot)">

                                                <!-- Forbidden Window Notice: Jam KU / Jam Kemahasiswaan -->
                                                <template x-if="slot.forbidden">
                                                    <div class="h-full w-full flex items-center justify-center text-[10px] text-slate-400 dark:text-slate-500 font-semibold italic select-none">
                                                        <span :class="colWidths[room.id] && colWidths[room.id] < 60 ? 'hidden' : ''">Jam KU / Jam Kemahasiswaan</span>
                                                    </div>
                                                </template>

                                                <!-- Render Events that occupy this slot for this room -->
                                                <template x-if="!slot.forbidden">
                                                    <div>
                                                        <!-- Placed Lab Session Blocks -->
                                                        <template x-for="session in getSessionsInSlot(currentDay, room.id, slot)" :key="'session-' + session.id">
                                                            <div :draggable="canEdit"
                                                                 @dragstart="canEdit ? onSessionDragStart($event, session) : null"
                                                                 @dblclick="canEdit ? toggleLock(session) : null"
                                                                 class="p-1.5 rounded-lg border text-xs shadow-sm select-none mb-1 transition relative group"
                                                                 :class="[getBlockClass(session), canEdit ? 'cursor-move hover:shadow-md' : 'cursor-default']">
                                                                <div class="flex items-start justify-between">
                                                                    <div class="font-bold truncate text-[11px]" x-text="session.section?.course?.name || session.section?.course?.nama || ''"></div>
                                                                    <div class="flex items-center space-x-1 ml-1 flex-shrink-0" :class="colWidths[room.id] && colWidths[room.id] < 70 ? 'hidden' : ''">
                                                                        <template x-if="session.is_locked">
                                                                            <svg class="w-3.5 h-3.5 text-indigo-700 dark:text-indigo-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                                                        </template>
                                                                        <template x-if="session.is_manual_placed">
                                                                            <span class="text-[9px] px-1 rounded bg-amber-200 text-amber-800 font-bold" title="Ditempatkan Manual/Override">M</span>
                                                                        </template>
                                                                    </div>
                                                                </div>
                                                                <div class="flex items-center justify-between text-[10px] mt-0.5 opacity-90"
                                                                     :class="(colWidths[room.id] && colWidths[room.id] < 85) || (rowHeights[slotIndex] && rowHeights[slotIndex] < 45) ? 'hidden' : ''">
                                                                    <span x-text="((session.type || session.session_type || 'PRAKTIKUM') + ' ' + (session.group_label || session.section?.label || session.section?.name || '')).toUpperCase()"></span>
                                                                    <span x-text="formatTime(session.start_min) + '-' + formatTime(session.end_min)"></span>
                                                                </div>
                                                                <!-- Lock toggle button overlay on hover -->
                                                                <template x-if="canEdit">
                                                                    <button @click.stop="toggleLock(session)" 
                                                                            class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 p-0.5 rounded bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 shadow text-[9px] cursor-pointer">
                                                                        <span x-text="session.is_locked ? 'Buka' : 'Kunci'"></span>
                                                                    </button>
                                                                </template>
                                                            </div>
                                                        </template>

                                                        <!-- Class Meeting Blocks occupying Lab Rooms -->
                                                        <template x-for="meeting in getClassMeetingsInSlot(currentDay, room.id, slot)" :key="'meeting-' + meeting.id">
                                                            <div class="p-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-200 dark:bg-slate-700/80 text-slate-800 dark:text-slate-100 text-xs shadow-sm mb-1">
                                                                <div class="font-bold truncate text-[11px]" x-text="meeting.section?.course?.name || meeting.section?.course?.nama || ''"></div>
                                                                <div class="flex items-center justify-between text-[10px] mt-0.5 text-slate-600 dark:text-slate-300"
                                                                     :class="(colWidths[room.id] && colWidths[room.id] < 85) || (rowHeights[slotIndex] && rowHeights[slotIndex] < 45) ? 'hidden' : ''">
                                                                    <span x-text="'Kelas ' + (meeting.section?.label || meeting.section?.name || '')"></span>
                                                                    <span x-text="formatTime(meeting.start_min) + '-' + formatTime(meeting.end_min)"></span>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </td>
                                        </template>

                                        <!-- Non-Lab Cell for this Slot (Kolom paling akhir dengan Sub-Kolom) -->
                                        <td :style="colWidths['non_lab'] ? `width: ${colWidths['non_lab']}px; min-width: ${colWidths['non_lab']}px; max-width: ${colWidths['non_lab']}px;` : 'width: 440px; min-width: 320px;'"
                                            class="p-1 border-r border-b border-slate-200 dark:border-slate-800 relative transition-colors duration-150 align-top bg-slate-50/60 dark:bg-slate-900/60 overflow-hidden">
                                            <div class="grid gap-1.5 min-h-[36px]"
                                                 style="grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));">
                                                <template x-for="meeting in getClassMeetingsInSlot(currentDay, 'non_lab', slot)" :key="'meeting-nonlab-' + meeting.id">
                                                    <div class="p-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-200 dark:bg-slate-700/80 text-slate-800 dark:text-slate-100 text-xs shadow-sm hover:border-indigo-400 transition h-fit">
                                                        <div class="font-bold truncate text-[11px]" x-text="meeting.section?.course?.name || meeting.section?.course?.nama || ''" :title="meeting.section?.course?.name || meeting.section?.course?.nama || ''"></div>
                                                        <div class="flex items-center justify-between text-[10px] mt-0.5 text-slate-600 dark:text-slate-300"
                                                             :class="(colWidths['non_lab'] && colWidths['non_lab'] < 85) || (rowHeights[slotIndex] && rowHeights[slotIndex] < 45) ? 'hidden' : ''">
                                                            <span class="font-semibold text-indigo-700 dark:text-indigo-300" x-text="'Kelas ' + (meeting.section?.label || meeting.section?.name || '')"></span>
                                                            <span class="font-mono text-[9px]" x-text="formatTime(meeting.start_min) + '-' + formatTime(meeting.end_min)"></span>
                                                        </div>
                                                        <template x-if="meeting.room_label && meeting.room_label !== 'Ruang Kelas'">
                                                            <div class="text-[9px] text-slate-500 dark:text-slate-400 truncate mt-0.5" 
                                                                 :class="(colWidths['non_lab'] && colWidths['non_lab'] < 85) || (rowHeights[slotIndex] && rowHeights[slotIndex] < 45) ? 'hidden' : ''"
                                                                 x-text="meeting.room_label"></div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </div>

        <!-- Right Side Panel: Belum Terjadwal (Droppable to unplace, Collapsible) -->
        <div x-show="showUnscheduledPanel" 
             class="w-80 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col flex-shrink-0 min-w-0 sticky top-4 self-start max-h-[calc(100vh-2rem)]"
             @dragover.prevent="onUnscheduledDragOver($event)"
             @dragleave="onUnscheduledDragLeave($event)"
             @drop="onUnscheduledDrop($event)">
            
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Belum Terjadwal</h2>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300"
                          x-text="unscheduledSessions.length">
                    </span>
                    <!-- Button Tutup Section Belum Terjadwal -->
                    <button @click="toggleUnscheduledPanel()" 
                            class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer"
                            title="Tutup Section Belum Terjadwal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <div class="p-2 text-[11px] text-slate-500 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-center flex-shrink-0">
                Tarik sesi ke grid atau lepas sesi dari grid ke sini untuk membatalkan
            </div>

            <!-- List of Unscheduled Sessions -->
            <div class="flex-1 overflow-y-auto min-h-0 p-3 space-y-2.5"
                 :class="{ 'bg-rose-50/50 dark:bg-rose-950/20 ring-2 ring-rose-400': isUnscheduledDragHover }">
                <template x-for="item in unscheduledSessions" :key="item.id">
                    <div :draggable="canEdit"
                         @dragstart="canEdit ? onSessionDragStart($event, item) : null"
                         class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm select-none transition"
                         :class="canEdit ? 'hover:border-indigo-400 cursor-move' : 'cursor-default'">
                        <div class="flex items-start justify-between">
                            <span class="font-bold text-xs text-slate-900 dark:text-white" x-text="item.section?.course?.name || item.section?.course?.nama || ''"></span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold"
                                  :class="(item.type || item.session_type || '').toLowerCase() === 'praktikum' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'"
                                  x-text="((item.type || item.session_type || 'PRAKTIKUM') + ' ' + (item.group_label || item.section?.label || item.section?.name || '')).toUpperCase()">
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-1 flex items-center justify-between">
                            <span>Durasi: <strong x-text="item.duration_min + ' menit'"></strong></span>
                            <span>Mhs: <strong x-text="item.enrollment || item.section?.enrollment || 0"></strong></span>
                        </div>
                        <template x-if="item.unscheduled_reason">
                            <div class="mt-2 text-[10px] text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 p-1.5 rounded border border-rose-200 dark:border-rose-900/50 flex items-start space-x-1">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <span x-text="item.unscheduled_reason"></span>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="unscheduledSessions.length === 0">
                    <div class="h-40 flex flex-col items-center justify-center text-center text-slate-400">
                        <svg class="w-8 h-8 mb-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Semua Sesi Terjadwal!</p>
                        <p class="text-[11px]">Tidak ada sesi di panel belum terjadwal.</p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Sliding / Collapsible Path Panel -->
        <div x-cloak x-show="showPathPanel" 
             class="w-96 bg-white dark:bg-slate-900 rounded-xl shadow-lg border border-slate-200 dark:border-slate-800 flex flex-col flex-shrink-0 min-w-0 z-20 sticky top-4 self-start max-h-[calc(100vh-2rem)]">
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    <span>Analisis Path Mahasiswa</span>
                </h3>
                <button @click="togglePathPanel()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Path Tabs: Semester & Custom -->
            <div class="flex border-b border-slate-200 dark:border-slate-800 text-xs font-medium flex-shrink-0">
                <button @click="pathTab = 'semesters'; showToast('Tab Path Semester', 'Menampilkan analisis path per semester.', 'info', 1400)" 
                        class="flex-1 py-2.5 text-center border-b-2 transition cursor-pointer"
                        :class="pathTab === 'semesters' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'">
                    Path per Semester
                </button>
                <button @click="pathTab = 'custom'; showToast('Tab Path Kustom', 'Menampilkan simulator kombinasi path kustom.', 'info', 1400)" 
                        class="flex-1 py-2.5 text-center border-b-2 transition cursor-pointer"
                        :class="pathTab === 'custom' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'">
                    Path Kustom
                </button>
            </div>

            <!-- Path Tab Content -->
            <div class="flex-1 overflow-y-auto min-h-0 p-4 space-y-4">
                <!-- Semester Paths Tab -->
                <template x-if="pathTab === 'semesters'">
                    <div class="space-y-4">
                        <div class="grid grid-cols-4 gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-lg">
                            <template x-for="sem in [1, 2, 3, 4, 5, 6, 7, 8]" :key="sem">
                                <button @click="loadPaths(sem, true)" 
                                        class="py-1.5 rounded text-xs font-semibold transition cursor-pointer"
                                        :class="selectedSemester === sem ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                                        x-text="'Sem ' + sem">
                                </button>
                            </template>
                        </div>

                        <div class="text-xs flex items-center justify-between">
                            <span class="text-slate-500">Total Path Valid:</span>
                            <span class="font-bold text-indigo-600" x-text="currentPathsData.is_capped ? '500+ Path' : currentPathsData.total_paths + ' Path'"></span>
                        </div>

                        <!-- Warnings if 0 path -->
                        <template x-if="currentPathsData.warnings && currentPathsData.warnings.length > 0">
                            <div class="p-3 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-300 text-xs space-y-1">
                                <template x-for="w in currentPathsData.warnings" :key="w">
                                    <p class="font-medium" x-text="w"></p>
                                </template>
                            </div>
                        </template>

                        <!-- Paths List -->
                        <div class="space-y-2 max-h-96 overflow-y-auto">
                            <template x-for="(p, idx) in currentPathsData.paths" :key="idx">
                                <div @click="highlightPath(p)" 
                                     class="p-2.5 rounded-lg border text-xs cursor-pointer transition"
                                     :class="isPathHighlighted(p) ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-950/70 shadow' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-indigo-300'">
                                    <div class="flex items-center justify-between font-bold mb-1">
                                        <span x-text="'Path #' + (idx + 1)"></span>
                                        <span class="text-[10px] text-emerald-600 font-semibold">Valid</span>
                                    </div>
                                    <div class="space-y-0.5 text-[11px] text-slate-600 dark:text-slate-300">
                                        <template x-for="sec in p.sections" :key="sec.id">
                                            <div class="truncate" x-text="sec.course_name + ' (' + sec.label + ')'"></div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Custom Path Tab -->
                <template x-if="pathTab === 'custom'">
                    <div class="space-y-4 text-xs">
                        <div>
                            <label class="block font-semibold mb-1">Semester</label>
                            <select x-model.number="customPathSemester" @change="onCustomSemesterChange(true)"
                                    class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                                <option value="3">Semester 3</option>
                                <option value="4">Semester 4</option>
                                <option value="5">Semester 5</option>
                                <option value="6">Semester 6</option>
                                <option value="7">Semester 7</option>
                                <option value="8">Semester 8</option>
                            </select>
                        </div>

                        <!-- Dropdowns for each course in this semester -->
                        <div class="space-y-2">
                            <template x-for="course in customPathCourses" :key="course.id">
                                <div>
                                    <label class="block font-medium truncate mb-1" x-text="course.name"></label>
                                    <select x-model="customSelectedSections[course.id]" @change="evaluateCustomPath()"
                                            class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                        <option value="">-- Pilih Seksi --</option>
                                        <template x-for="sec in course.sections" :key="sec.id">
                                            <option :value="sec.id" x-text="'Seksi ' + sec.label"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                        </div>

                        <!-- Evaluation Result -->
                        <template x-if="customPathEvalResult">
                            <div class="p-3 rounded-lg border"
                                 :class="customPathEvalResult.valid ? 'bg-emerald-50 border-emerald-300 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200' : 'bg-rose-50 border-rose-300 text-rose-800 dark:bg-rose-950/40 dark:text-rose-200'">
                                <div class="font-bold flex items-center space-x-1 mb-1">
                                    <template x-if="customPathEvalResult.valid">
                                        <span>✓ Kombinasi Valid (Tanpa Bentrok)</span>
                                    </template>
                                    <template x-if="!customPathEvalResult.valid">
                                        <span>✗ Kombinasi Bentrok</span>
                                    </template>
                                </div>

                                <template x-if="!customPathEvalResult.valid && customPathEvalResult.clashes">
                                    <div class="space-y-1 mt-2 text-[11px]">
                                        <p class="font-semibold">Detail Bentrok:</p>
                                        <template x-for="(c, cIdx) in customPathEvalResult.clashes" :key="cIdx">
                                            <div class="p-1.5 rounded bg-white/60 dark:bg-slate-900/60 border border-rose-200 dark:border-rose-900">
                                                <div class="font-bold" x-text="c.course1 + ' ' + c.section1 + ' vs ' + c.course2 + ' ' + c.section2"></div>
                                                <div class="text-[10px]" x-text="c.day + ': ' + c.time1 + ' & ' + c.time2"></div>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <template x-if="customPathEvalResult.suggestions && customPathEvalResult.suggestions.length > 0">
                                    <div class="mt-2 text-[11px] p-2 bg-amber-50 dark:bg-amber-950/50 rounded border border-amber-300 text-amber-800 dark:text-amber-200">
                                        <p class="font-semibold mb-1">Saran Alternatif:</p>
                                        <template x-for="sug in customPathEvalResult.suggestions" :key="sug">
                                            <p x-text="sug"></p>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Save Custom Path Form -->
                        <template x-if="customPathEvalResult && customPathEvalResult.valid">
                            <div class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                                <label class="block font-semibold">Beri Nama Path Kustom:</label>
                                <input type="text" x-model="customPathName" placeholder="mis. Jalur Rekomendasi A"
                                       class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                <button @click="saveCustomPath()" 
                                        class="w-full py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                                    Simpan Path Kustom
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Override Confirmation Modal -->
    <div x-cloak x-show="showOverrideModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center space-x-3 text-amber-600">
                <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Peringatan Pelanggaran Aturan</h3>
                    <p class="text-xs text-slate-500">Penempatan melanggar aturan penjadwalan</p>
                </div>
            </div>

            <div class="p-3 rounded-lg bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900 text-xs text-amber-800 dark:text-amber-200 space-y-1">
                <p class="font-semibold">Aturan yang dilanggar:</p>
                <template x-for="v in pendingViolations" :key="v">
                    <p class="list-disc ml-3" x-text="'• ' + v"></p>
                </template>
            </div>

            <p class="text-xs text-slate-600 dark:text-slate-400">
                Apakah Anda ingin memaksakan penempatan ini (override)? Sesi yang dipaksa akan ditandai dengan ikon peringatan.
            </p>

            <div class="flex justify-end space-x-2 pt-2">
                <button @click="cancelOverride()" 
                        class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </button>
                <button @click="confirmOverride()" 
                        class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow">
                    Paksa Simpan (Override)
                </button>
            </div>
        </div>
    </div>

    <!-- Reset Confirmation Modal -->
    <div x-cloak x-show="showResetModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Konfirmasi Reset Jadwal</h3>
            <p class="text-xs text-slate-600 dark:text-slate-400">
                Semua sesi otomatis yang belum dikunci akan dikembalikan ke panel "Belum Terjadwal". Sesi terkunci dan sesi yang ditempatkan secara manual tidak akan terhapus.
            </p>
            <div class="flex justify-end space-x-2 pt-2">
                <button @click="showResetModal = false" 
                        class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100">
                    Batal
                </button>
                <button @click="runReset()" 
                        class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow">
                    Ya, Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Save Version Modal -->
    <div x-cloak x-show="showSaveVersionModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Simpan Versi Draft</h3>
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Versi / Draft</label>
                <input type="text" x-model="versionName" placeholder="mis. Draft Final v1"
                       class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button @click="showSaveVersionModal = false; showToast('Dibatalkan', 'Penyimpanan versi draft dibatalkan.', 'info', 1500)" 
                        class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 cursor-pointer">
                    Batal
                </button>
                <button @click="saveVersion()" 
                        class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow cursor-pointer">
                    Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- Generate Summary Modal -->
    <div x-cloak x-show="showSummaryModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center space-x-3 text-emerald-600">
                <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Hasil Penjadwalan Otomatis</h3>
                    <p class="text-xs text-slate-500">Ringkasan eksekusi generator</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 rounded-xl">
                    <div class="text-xl font-bold text-emerald-700 dark:text-emerald-300" x-text="generateSummary.total_placed"></div>
                    <div class="text-[10px] text-emerald-600 mt-0.5">Sesi Terjadwal</div>
                </div>
                <div class="p-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 rounded-xl">
                    <div class="text-xl font-bold text-rose-700 dark:text-rose-300" x-text="generateSummary.total_unscheduled"></div>
                    <div class="text-[10px] text-rose-600 mt-0.5">Belum Terjadwal</div>
                </div>
                <div class="p-3 bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-900 rounded-xl">
                    <div class="text-xl font-bold text-indigo-700 dark:text-indigo-300" x-text="generateSummary.external_lab_count"></div>
                    <div class="text-[10px] text-indigo-600 mt-0.5">Lab Eksternal</div>
                </div>
            </div>

            <!-- List of Unscheduled with reasons -->
            <template x-if="generateSummary.unscheduled_items && generateSummary.unscheduled_items.length > 0">
                <div class="space-y-1.5 max-h-48 overflow-y-auto border-t border-slate-200 dark:border-slate-800 pt-3">
                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Daftar Belum Terjadwal beserta Alasan:</p>
                    <template x-for="item in generateSummary.unscheduled_items" :key="item.session_id">
                        <div class="p-2 rounded bg-slate-50 dark:bg-slate-800 text-[11px] flex items-center justify-between">
                            <span class="font-medium" x-text="item.course_name + ' (' + item.section_label + ') - ' + item.type"></span>
                            <span class="text-rose-600 dark:text-rose-400 font-semibold" x-text="item.reason"></span>
                        </div>
                    </template>
                </div>
            </template>

            <div class="flex justify-end pt-2">
                <button @click="showSummaryModal = false; showLoading('Memperbarui Grid...', 'Memuat ulang tampilan jadwal...'); window.location.reload()" 
                        class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow cursor-pointer">
                    Tutup & Perbarui Grid
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function scheduleManager() {
    return {
        days: @json($days),
        activeDay: 'all',
        rooms: @json($rooms),
        slotsByDay: @json($slotsByDay),
        placedSessions: @json($placedSessions),
        classMeetings: @json($classMeetings),
        unscheduledSessions: @json($unscheduledSessions),

        // Draft Version States
        selectedVersionId: @json($selectedVersion?->id),
        isDraftMode: @json($isDraftMode),
        isEditMode: @json($isEditMode),
        get canEdit() {
            return !this.isDraftMode || this.isEditMode;
        },

        isLoading: false,
        showResetModal: false,
        showSaveVersionModal: false,
        showOverrideModal: false,
        showSummaryModal: false,
        versionName: '',
        generateSummary: {},

        // Panel Belum Terjadwal
        showUnscheduledPanel: true,

        // Excel-style Resizable Columns & Rows
        colWidths: {},
        rowHeights: {},
        isResizingCol: false,
        resizingColRoomId: null,
        colStartX: 0,
        colStartWidth: 0,
        isResizingRow: false,
        resizingRowIndex: null,
        rowStartY: 0,
        rowStartHeight: 0,

        // Drag and drop state
        draggedSession: null,
        dragOverCell: null,
        isUnscheduledDragHover: false,
        pendingPlacement: null,
        pendingViolations: [],

        // Path Panel
        showPathPanel: false,
        pathTab: 'semesters',
        selectedSemester: 1,
        currentPathsData: { total_paths: 0, paths: [], is_capped: false, warnings: [] },
        highlightedSections: [],

        // Custom Path
        customPathSemester: 1,
        customPathCourses: [],
        customSelectedSections: {},
        customPathEvalResult: null,
        customPathName: '',

        init() {
            const defaultSem = {{ strtoupper($period->semester ?? 'GASAL') === 'GENAP' ? 2 : 1 }};
            this.selectedSemester = defaultSem;
            this.customPathSemester = defaultSem;
            this.loadPaths(defaultSem, false);
            this.onCustomSemesterChange(false);
        },

        selectDay(day) {
            this.activeDay = day;
            showToast(
                'Filter Hari',
                day === 'all' ? 'Menampilkan jadwal seluruh hari (Senin - Jumat).' : 'Menampilkan jadwal hari ' + day + '.',
                'info',
                1500
            );
        },

        toggleUnscheduledPanel() {
            this.showUnscheduledPanel = !this.showUnscheduledPanel;
            showToast(
                this.showUnscheduledPanel ? 'Panel Dibuka' : 'Panel Ditutup',
                this.showUnscheduledPanel ? 'Menampilkan daftar sesi belum terjadwal.' : 'Panel sesi belum terjadwal disembunyikan.',
                'info',
                1500
            );
        },

        get displayDays() {
            if (this.activeDay === 'all') {
                return this.days;
            }
            return [this.activeDay];
        },

        get activeSlots() {
            if (this.activeDay === 'all') {
                return this.slotsByDay['Senin'] || [];
            }
            return this.slotsByDay[this.activeDay] || [];
        },

        formatTime(minutes) {
            if (!minutes) return '';
            const h = Math.floor(minutes / 60);
            const m = minutes % 60;
            return (h < 10 ? '0' : '') + h + '.' + (m < 10 ? '0' : '') + m;
        },

        getDayName(dayOfWeek) {
            const map = {1: 'Senin', 2: 'Selasa', 3: 'Rabu', 4: 'Kamis', 5: 'Jumat', 6: 'Sabtu', 0: 'Minggu'};
            return map[dayOfWeek] || '';
        },

        get hasCustomDimensions() {
            return Object.keys(this.colWidths).length > 0 || Object.keys(this.rowHeights).length > 0;
        },

        resetDimensions() {
            this.colWidths = {};
            this.rowHeights = {};
            showToast('Ukuran Direset', 'Ukuran kolom dan baris dikembalikan ke ukuran semula.', 'success', 2000);
        },

        startColResize(e, roomId) {
            e.preventDefault();
            e.stopPropagation();
            this.isResizingCol = true;
            this.resizingColRoomId = roomId;
            this.colStartX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;

            const firstHeader = document.querySelector(`[id^='col-th-'][id$='-${roomId}']`);
            this.colStartWidth = firstHeader ? firstHeader.offsetWidth : (roomId === 'non_lab' ? 208 : 192);

            const onMove = (ev) => {
                if (!this.isResizingCol) return;
                const currentX = ev.type.includes('touch') ? ev.touches[0].clientX : ev.clientX;
                const diff = currentX - this.colStartX;
                const newWidth = Math.max(36, this.colStartWidth + diff);
                this.colWidths[this.resizingColRoomId] = newWidth;
            };

            const onUp = () => {
                this.isResizingCol = false;
                this.resizingColRoomId = null;
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                window.removeEventListener('touchmove', onMove);
                window.removeEventListener('touchend', onUp);
            };

            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
            window.addEventListener('touchmove', onMove);
            window.addEventListener('touchend', onUp);
        },

        startRowResize(e, slotIndex) {
            e.preventDefault();
            e.stopPropagation();
            this.isResizingRow = true;
            this.resizingRowIndex = slotIndex;
            this.rowStartY = e.type.includes('touch') ? e.touches[0].clientY : e.clientY;

            const firstRow = document.querySelector(`[id^='slot-tr-'][id$='-${slotIndex}']`);
            this.rowStartHeight = firstRow ? firstRow.offsetHeight : 56;

            const onMove = (ev) => {
                if (!this.isResizingRow) return;
                const currentY = ev.type.includes('touch') ? ev.touches[0].clientY : ev.clientY;
                const diff = currentY - this.rowStartY;
                const newHeight = Math.max(26, this.rowStartHeight + diff);
                this.rowHeights[this.resizingRowIndex] = newHeight;
            };

            const onUp = () => {
                this.isResizingRow = false;
                this.resizingRowIndex = null;
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                window.removeEventListener('touchmove', onMove);
                window.removeEventListener('touchend', onUp);
            };

            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
            window.addEventListener('touchmove', onMove);
            window.addEventListener('touchend', onUp);
        },

        // Multi-block occupancy: session spans all overlapping slots (seperti di public)
        getSessionsInSlot(day, roomId, slot) {
            return this.placedSessions.filter(s => {
                const matchesRoom = (s.room_id === roomId || s.lab_id === roomId);
                const matchesDay = (s.day === day || this.getDayName(s.day_of_week) === day);
                if (!matchesRoom || !matchesDay) return false;
                return (s.start_min < slot.end && s.end_min > slot.start);
            });
        },

        // Multi-block occupancy: class meeting spans all overlapping slots (seperti di public)
        getClassMeetingsInSlot(day, roomId, slot) {
            if (roomId === 'non_lab') {
                return this.classMeetings.filter(m => 
                    (!m.room_id && !m.lab_id) && 
                    (m.day === day || this.getDayName(m.day_of_week) === day) && 
                    (m.start_min < slot.end && m.end_min > slot.start)
                );
            }
            return this.classMeetings.filter(m => 
                (m.room_id === roomId || m.lab_id === roomId) && 
                (m.day === day || this.getDayName(m.day_of_week) === day) && 
                (m.start_min < slot.end && m.end_min > slot.start)
            );
        },

        getCellBgClass(day, room, slot) {
            if (this.dragOverCell && 
                this.dragOverCell.day === day && 
                this.dragOverCell.roomId === room.id && 
                this.dragOverCell.slotStart === slot.start) {
                return this.dragOverCell.isValid ? 'bg-emerald-100/80 ring-2 ring-emerald-500' : 'bg-rose-100/80 ring-2 ring-rose-500';
            }
            return '';
        },

        getBlockClass(session) {
            let base = (session.type || session.session_type || '').toLowerCase() === 'praktikum' 
                ? 'bg-emerald-100 dark:bg-emerald-950/60 border-emerald-400 text-emerald-900 dark:text-emerald-100' 
                : 'bg-amber-100 dark:bg-amber-950/60 border-amber-400 text-amber-900 dark:text-amber-100';

            if (this.highlightedSections.includes(session.class_section_id)) {
                base += ' ring-2 ring-indigo-600 scale-[1.02] shadow-md';
            }
            return base;
        },

        // HTML5 Drag and Drop handlers
        onSessionDragStart(event, session) {
            this.draggedSession = session;
            event.dataTransfer.setData('text/plain', session.id);
            event.dataTransfer.effectAllowed = 'move';
        },

        onCellDragOver(event, day, room, slot) {
            if (!this.canEdit || slot.forbidden || !this.draggedSession) {
                event.dataTransfer.dropEffect = 'none';
                return;
            }

            // Quick client-side check
            const duration = this.draggedSession.duration_min;
            const targetEnd = slot.start + duration;
            const isValid = ((this.draggedSession.enrollment || this.draggedSession.section?.enrollment || 0) <= room.capacity);

            this.dragOverCell = {
                day: day,
                roomId: room.id,
                slotStart: slot.start,
                isValid: isValid
            };
            event.dataTransfer.dropEffect = 'move';
        },

        onCellDragLeave(event) {
            this.dragOverCell = null;
        },

        async onCellDrop(event, day, room, slot) {
            this.dragOverCell = null;
            if (!this.canEdit || !this.draggedSession) return;

            const session = this.draggedSession;
            const targetStart = slot.start;
            const targetEnd = slot.start + session.duration_min;

            // Submit placement to server
            this.pendingPlacement = {
                session_id: session.id,
                room_id: room.id,
                day: day,
                start_min: targetStart,
                end_min: targetEnd
            };

            await this.submitPlacement(false);
            this.draggedSession = null;
        },

        async submitPlacement(override = false) {
            if (!this.pendingPlacement) return;

            showLoading('Menempatkan Sesi...', 'Memvalidasi dan menyimpan penempatan jadwal...');

            try {
                const res = await fetch("{{ route('api.schedule.placement') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        ...this.pendingPlacement,
                        version_id: this.selectedVersionId,
                        override: override
                    })
                });

                const data = await res.json();
                Swal.close();

                if (res.ok && data.success) {
                    this.showOverrideModal = false;
                    const msg = data.message || 'Sesi berhasil ditempatkan.';
                    window.queueToastAfterReload('Berhasil!', msg, 'success');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Ditempatkan!',
                        text: msg,
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else if (res.status === 422 && data.can_override) {
                    this.pendingViolations = data.violations || [];
                    this.showOverrideModal = true;
                    showToast('Peringatan Aturan', 'Penempatan melanggar aturan, konfirmasi diperlukan.', 'warning', 2500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menempatkan Sesi',
                        text: data.message || 'Penempatan tidak dapat dilakukan.'
                    });
                }
            } catch (err) {
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat menempatkan sesi.'
                });
            }
        },

        confirmOverride() {
            this.submitPlacement(true);
        },

        cancelOverride() {
            this.showOverrideModal = false;
            this.pendingPlacement = null;
            this.pendingViolations = [];
            showToast('Dibatalkan', 'Penempatan sesi dibatalkan.', 'info', 1800);
        },

        // Drop to Unscheduled Panel
        onUnscheduledDragOver(event) {
            if (!this.canEdit) return;
            const isPlaced = this.draggedSession && (this.draggedSession.status === 'placed' || this.draggedSession.status === 'SCHEDULED');
            if (isPlaced) {
                this.isUnscheduledDragHover = true;
                event.dataTransfer.dropEffect = 'move';
            }
        },

        onUnscheduledDragLeave(event) {
            this.isUnscheduledDragHover = false;
        },

        async onUnscheduledDrop(event) {
            this.isUnscheduledDragHover = false;
            if (!this.canEdit || !this.draggedSession) return;
            const isPlaced = (this.draggedSession.status === 'placed' || this.draggedSession.status === 'SCHEDULED');
            if (!isPlaced) return;

            const sessionId = this.draggedSession.id;
            this.draggedSession = null;

            showLoading('Membatalkan Penempatan...', 'Mengembalikan sesi ke daftar belum terjadwal...');

            try {
                const res = await fetch("{{ route('api.schedule.unplace') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ 
                        session_id: sessionId,
                        version_id: this.selectedVersionId
                    })
                });

                const data = await res.json();
                Swal.close();

                if (res.ok && data.success) {
                    const msg = data.message || 'Sesi dikembalikan ke daftar belum terjadwal.';
                    window.queueToastAfterReload('Berhasil!', msg, 'info');
                    Swal.fire({
                        icon: 'success',
                        title: 'Sesi Dibatalkan',
                        text: msg,
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Membatalkan Sesi',
                        text: data.message || 'Gagal mengembalikan sesi ke daftar belum terjadwal.'
                    });
                }
            } catch (err) {
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat membatalkan penempatan sesi.'
                });
            }
        },

        // Lock Toggle
        async toggleLock(session) {
            if (!this.canEdit) {
                showToast('Mode Pratinjau', 'Klik "Edit Draft Ini" untuk mengunci atau membuka kunci sesi.', 'warning', 2500);
                return;
            }
            try {
                const res = await fetch("{{ route('api.schedule.toggle_lock') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ 
                        session_id: session.id,
                        version_id: this.selectedVersionId
                    })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    session.is_locked = data.is_locked;
                    showToast(
                        data.is_locked ? 'Sesi Dikunci 🔒' : 'Kunci Sesi Dibuka 🔓',
                        data.message || (data.is_locked ? 'Sesi tidak akan bergeser saat generate/reset.' : 'Sesi kini dapat digeser kembali.'),
                        'success',
                        2200
                    );
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mengubah Kunci',
                        text: data.message || 'Gagal mengubah status kunci sesi.'
                    });
                }
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Gagal menghubungi server untuk mengubah kunci sesi.'
                });
            }
        },

        // Generate
        async runGenerate() {
            const confirmResult = await Swal.fire({
                title: 'Generate Jadwal Otomatis?',
                text: 'Sistem akan menyusun penempatan jadwal praktikum & responsi secara otomatis untuk seluruh sesi yang belum terkunci.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Generate Otomatis!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            });

            if (!confirmResult.isConfirmed) {
                showToast('Dibatalkan', 'Proses generate otomatis dibatalkan.', 'info', 1500);
                return;
            }

            this.isLoading = true;
            showLoading('Menjadwalkan Otomatis...', 'Mohon tunggu, sedang menghitung penempatan jadwal terbaik...');

            try {
                const res = await fetch("{{ route('api.schedule.generate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        version_id: this.selectedVersionId
                    })
                });
                const data = await res.json();
                this.isLoading = false;
                Swal.close();

                if (res.ok && data.success) {
                    this.generateSummary = data.summary;
                    this.showSummaryModal = true;
                    showToast('Generate Berhasil!', data.message || 'Jadwal otomatis berhasil disusun.', 'success', 3500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Generate Jadwal',
                        text: data.message || 'Terjadi kesalahan saat men-generate jadwal.'
                    });
                }
            } catch (err) {
                this.isLoading = false;
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat menghubungi server.'
                });
            }
        },

        // Reset Confirmation & Execution
        async confirmResetSchedule() {
            const confirmResult = await Swal.fire({
                title: 'Reset Jadwal?',
                text: 'Semua sesi otomatis yang belum dikunci akan dikembalikan ke panel "Belum Terjadwal". Sesi terkunci dan sesi manual tidak akan terhapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Reset Jadwal!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            });

            if (!confirmResult.isConfirmed) {
                showToast('Dibatalkan', 'Reset jadwal dibatalkan.', 'info', 1500);
                return;
            }

            await this.runReset();
        },

        async runReset() {
            this.showResetModal = false;
            showLoading('Mereset Jadwal...', 'Mengembalikan sesi otomatis ke daftar belum terjadwal...');

            try {
                const res = await fetch("{{ route('api.schedule.reset') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        version_id: this.selectedVersionId
                    })
                });
                const data = await res.json();
                Swal.close();

                if (res.ok && data.success) {
                    const msg = data.message || 'Jadwal berhasil direset.';
                    window.queueToastAfterReload('Berhasil Direset!', msg, 'success');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Direset!',
                        text: msg,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mereset Jadwal',
                        text: data.message || 'Terjadi kesalahan saat mereset jadwal.'
                    });
                }
            } catch (err) {
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat mereset jadwal.'
                });
            }
        },

        // Save Version
        async saveVersion() {
            if (!this.versionName || !this.versionName.trim()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nama Versi Kosong',
                    text: 'Silakan masukkan nama versi / draft terlebih dahulu!'
                });
                return;
            }

            showLoading('Menyimpan Versi Draft...', 'Sedang menyimpan snapshot jadwal...');

            try {
                const res = await fetch("{{ route('versions.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        name: this.versionName.trim(),
                        source_version_id: this.selectedVersionId
                    })
                });
                const data = await res.json();
                Swal.close();

                if (res.ok && data.success) {
                    this.showSaveVersionModal = false;
                    this.versionName = '';
                    const msg = data.message || 'Draft berhasil disimpan.';
                    window.queueToastAfterReload('Draft Tersimpan!', msg, 'success');
                    Swal.fire({
                        icon: 'success',
                        title: 'Draft Tersimpan!',
                        text: msg,
                        timer: 1600,
                        showConfirmButton: true
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan Draft',
                        text: data.message || 'Pastikan nama versi valid dan belum digunakan.'
                    });
                }
            } catch (err) {
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat menyimpan draft.'
                });
            }
        },

        // Path Panel
        togglePathPanel() {
            this.showPathPanel = !this.showPathPanel;
            showToast(
                this.showPathPanel ? 'Panel Path Dibuka' : 'Panel Path Ditutup',
                this.showPathPanel ? 'Menampilkan analisis path mahasiswa.' : 'Panel analisis path mahasiswa disembunyikan.',
                'info',
                1500
            );
        },

        async loadPaths(semester, notifyUser = false) {
            this.selectedSemester = semester;
            try {
                const res = await fetch(`{{ route('api.schedule.paths') }}?semester=${semester}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Gagal memuat data path');
                this.currentPathsData = await res.json();
                if (notifyUser) {
                    showToast(
                        'Path Semester ' + semester,
                        'Ditemukan ' + (this.currentPathsData.is_capped ? '500+' : this.currentPathsData.total_paths) + ' kombinasi path valid.',
                        this.currentPathsData.total_paths > 0 ? 'success' : 'warning',
                        2000
                    );
                }
            } catch (err) {
                console.error(err);
                if (notifyUser) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Path',
                        text: 'Terjadi kesalahan saat menghitung kombinasi path semester ' + semester + '.'
                    });
                }
            }
        },

        highlightPath(path) {
            const secIds = path.sections.map(s => s.id);
            if (JSON.stringify(this.highlightedSections) === JSON.stringify(secIds)) {
                this.highlightedSections = [];
                showToast('Sorotan Dilepas', 'Sorotan kombinasi seksi pada grid telah dilepas.', 'info', 1500);
            } else {
                this.highlightedSections = secIds;
                showToast('Path Disorot', 'Menyorot ' + secIds.length + ' seksi mata kuliah pada grid jadwal.', 'info', 1800);
            }
        },

        isPathHighlighted(path) {
            const secIds = path.sections.map(s => s.id);
            return JSON.stringify(this.highlightedSections) === JSON.stringify(secIds);
        },

        // Custom Path methods
        async onCustomSemesterChange(notifyUser = false) {
            this.customSelectedSections = {};
            this.customPathEvalResult = null;
            try {
                const res = await fetch(`{{ route('api.schedule.paths') }}?semester=${this.customPathSemester}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                this.customPathCourses = (data.courses || []).map(c => {
                    const sections = this.classMeetings
                        .filter(m => m.section && (m.section.course_id === c.id || m.section.matkul_id === c.id))
                        .map(m => m.section);
                    // Deduplicate sections
                    const uniqueSecs = [];
                    const seen = new Set();
                    for (const s of sections) {
                        if (!seen.has(s.id)) {
                            seen.add(s.id);
                            uniqueSecs.push(s);
                        }
                    }
                    return { id: c.id, name: c.name, sections: uniqueSecs };
                });
                if (notifyUser) {
                    showToast('Semester ' + this.customPathSemester, 'Memuat daftar mata kuliah semester ' + this.customPathSemester + '.', 'info', 1500);
                }
            } catch (err) {
                console.error(err);
                if (notifyUser) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Mata Kuliah',
                        text: 'Gagal memuat daftar mata kuliah untuk semester ini.'
                    });
                }
            }
        },

        async evaluateCustomPath() {
            const secIds = Object.values(this.customSelectedSections).filter(id => !!id);
            if (secIds.length === 0) {
                this.customPathEvalResult = null;
                return;
            }

            try {
                const res = await fetch("{{ route('api.schedule.paths.evaluate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        semester: this.customPathSemester,
                        section_ids: secIds
                    })
                });
                this.customPathEvalResult = await res.json();
                if (this.customPathEvalResult.valid) {
                    showToast('Kombinasi Valid ✓', 'Tidak ada bentrok jadwal pada seksi yang dipilih.', 'success', 1800);
                } else {
                    showToast('Kombinasi Bentrok ✗', 'Terdapat bentrok jadwal pada kombinasi seksi yang dipilih.', 'warning', 2200);
                }
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Evaluasi Path',
                    text: 'Terjadi kesalahan saat mengevaluasi kombinasi seksi.'
                });
            }
        },

        async saveCustomPath() {
            if (!this.customPathName || !this.customPathName.trim()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nama Path Kosong',
                    text: 'Silakan beri nama untuk Path Kustom terlebih dahulu!'
                });
                return;
            }
            const secIds = Object.values(this.customSelectedSections).filter(id => !!id);
            if (secIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Seksi Belum Dipilih',
                    text: 'Pilih minimal satu seksi mata kuliah terlebih dahulu!'
                });
                return;
            }

            showLoading('Menyimpan Path Kustom...', 'Mohon tunggu sebentar...');

            try {
                const res = await fetch("{{ route('api.schedule.paths.custom') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        semester: this.customPathSemester,
                        name: this.customPathName.trim(),
                        section_ids: secIds
                    })
                });
                const data = await res.json();
                Swal.close();

                if (res.ok && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Disimpan!',
                        text: data.message || 'Path kustom berhasil disimpan!',
                        timer: 2000,
                        showConfirmButton: true
                    });
                    this.customPathName = '';
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan Path',
                        text: data.message || 'Gagal menyimpan path kustom.'
                    });
                }
            } catch (err) {
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat menyimpan path kustom.'
                });
            }
        }
    }
}
</script>
@endpush
