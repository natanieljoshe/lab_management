@extends('layouts.app')

@section('title', 'Manage Course - ' . $period->name)
@section('page_title', 'Manage Course')
@section('active_period', $period->name)

@section('content')
<div x-data="importManager()" class="p-6 max-w-7xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Manage Course</h2>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
                Kelola pengaturan umum mata kuliah serta jadwal kelas, praktikum, responsi, dan kapasitas mahasiswa dalam satu halaman.
            </p>
        </div>
        <div class="inline-flex items-center space-x-2 px-3.5 py-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800 text-xs font-semibold text-indigo-700 dark:text-indigo-300 flex-shrink-0">
            <span>Periode Aktif:</span>
            <span class="font-bold">{{ $period->name }}</span>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- SECTION 1: PENGATURAN UMUM MATA KULIAH (GLOBAL, BUKAN PER PERIODE)     -->
    <!-- ===================================================================== -->
    <section id="section-general-courses" class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-200 dark:border-slate-800">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Pengaturan Umum Mata Kuliah</h3>
                <p class="text-xs text-amber-600 dark:text-amber-400 font-medium mt-0.5">
                    Catatan: Ini konfigurasi umum, bukan per periode. (Total: {{ $courses->count() }} mata kuliah)
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                <button type="button" @click="openCopyConfigModal()"
                        class="inline-flex items-center px-4 py-2 rounded-xl border border-indigo-300 bg-white hover:bg-indigo-50 text-indigo-700 text-xs font-semibold shadow-sm transition cursor-pointer">
                    Salin Konfigurasi
                </button>
                <button type="button" @click="openAddMatkulModal()"
                        class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Matkul
                </button>
            </div>
        </div>

        <!-- Search & SKS filter for master courses -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <input type="search" x-model="courseSearch" placeholder="Cari kode atau nama matkul..."
                           class="pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-slate-800 dark:text-slate-200 w-60">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <select x-model="courseSksFilter"
                        class="py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                    <option value="">Semua SKS</option>
                    <option value="2">2 SKS</option>
                    <option value="3">3 SKS</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto max-h-[380px] overflow-y-auto border rounded-xl border-slate-200 dark:border-slate-800">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 sticky top-0 z-10">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Mata Kuliah</th>
                        <th class="p-3 text-center">SKS</th>
                        <th class="p-3 text-center">Semester</th>
                        <th class="p-3 text-center">Jenis</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($courses as $matkul)
                        <tr x-show="matchesCourseFilter('{{ addslashes(strtolower($matkul->kode . ' ' . $matkul->nama)) }}', '{{ $matkul->sks }}')"
                            class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="p-3 font-bold text-slate-900 dark:text-white whitespace-nowrap">{{ $matkul->kode }}</td>
                            <td class="p-3 text-slate-800 dark:text-slate-200">{{ $matkul->nama }}</td>
                            <td class="p-3 text-center whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-semibold text-[11px]">{{ $matkul->sks }} SKS</span>
                            </td>
                            <td class="p-3 text-center text-slate-600 dark:text-slate-300">{{ $matkul->curriculum_semester ?? '-' }}</td>
                            <td class="p-3 text-center whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full font-semibold text-[11px] {{ $matkul->is_required ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $matkul->is_required ? 'Wajib' : 'Pilihan' }}
                                </span>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap space-x-1.5">
                                <button type="button"
                                        @click="openEditMatkulModal({ id: '{{ $matkul->id }}', kode: '{{ addslashes($matkul->kode) }}', nama: '{{ addslashes($matkul->nama) }}', sks: '{{ $matkul->sks }}', semester: '{{ $matkul->curriculum_semester ?? '' }}', is_required: {{ $matkul->is_required ? 'true' : 'false' }} })"
                                        class="px-2.5 py-1 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold text-[11px] cursor-pointer">
                                    Edit
                                </button>
                                <button type="button"
                                        @click="deleteMatkul('{{ $matkul->id }}', '{{ addslashes($matkul->kode) }}')"
                                        class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-[11px] cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada mata kuliah terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 2: PENGATURAN KELAS, PRAKTIKUM DAN RESPONSI (PER PERIODE)      -->
    <!-- ===================================================================== -->
    <section id="section-period-courses" class="space-y-6">
        <!-- Section 2 Header Banner -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white p-6 rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold">Pengaturan Kelas, Praktikum dan Responsi</h2>
                <p class="text-xs text-indigo-100 mt-1">
                    Seluruh pengaturan pada bagian ini terikat pada periode aktif yang sedang dipilih di sidebar Academics.
                </p>
            </div>
            <div class="px-4 py-2 rounded-xl bg-white/15 backdrop-blur-xs border border-white/25 text-xs font-bold whitespace-nowrap">
                Periode: {{ $period->name }}
            </div>
        </div>

        <!-- SUB-SECTION 2.1: PENGATURAN KELAS -->
        <div id="section-classes" class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Pengaturan Kelas</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar seksi &amp; jadwal pertemuan kuliah teori periode {{ $period->name }}
                        (Total: {{ $sections->total() }} {{ $uniqueOnly ? 'mata kuliah unik' : 'seksi kelas' }})
                    </p>
                </div>
                <button type="button" @click="openManualModal()"
                        class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer flex-shrink-0">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Kelas Manual
                </button>
            </div>

            <!-- Search and Filters Form -->
            <form method="GET" action="{{ route('import.index') }}" onsubmit="showLoadingToast('Memfilter data kelas...')" class="flex flex-wrap items-center gap-2">
                <div class="relative flex items-center">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari matakuliah / seksi..." 
                           class="pl-8 pr-3 py-1.5 text-xs rounded-l-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:ring-2 focus:ring-indigo-500 w-44 sm:w-56">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-r-xl border border-indigo-600 transition cursor-pointer">
                        Cari
                    </button>
                </div>

                <select name="semester" onchange="showLoadingToast('Memfilter semester...'); this.form.submit()" class="py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                    <option value="">Semua Sem</option>
                    @foreach([1, 2, 3, 4, 5, 6, 7, 8] as $s)
                        <option value="{{ $s }}" {{ $semester == $s ? 'selected' : '' }}>Sem {{ $s }}</option>
                    @endforeach
                </select>

                <select name="day" onchange="showLoadingToast('Memfilter hari...'); this.form.submit()" class="py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                    <option value="">Semua Hari</option>
                    @foreach($days as $d)
                        <option value="{{ $d }}" {{ $selectedDay == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>

                <label class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-xl border text-xs font-semibold cursor-pointer transition {{ $uniqueOnly ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    <input type="checkbox" name="unique" value="1" {{ $uniqueOnly ? 'checked' : '' }}
                           onchange="showLoadingToast('Memfilter mata kuliah unik...'); this.form.submit()"
                           class="rounded text-indigo-600 focus:ring-indigo-500">
                    <span>Unique per Matkul</span>
                </label>

                @if($search || $semester || $selectedDay || $uniqueOnly)
                    <a href="{{ route('import.index') }}" onclick="showLoadingToast('Mereset filter...')" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition" title="Reset Filter">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Class Sections Table -->
            <div class="overflow-x-auto border rounded-xl border-slate-200 dark:border-slate-800">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                        <tr>
                            <th class="p-3">Mata Kuliah</th>
                            <th class="p-3 text-center">Semester</th>
                            <th class="p-3 text-center">Seksi</th>
                            <th class="p-3 text-center">Mahasiswa</th>
                            <th class="p-3">Jadwal Pertemuan Kelas</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($sections as $sec)
                            @php
                                $meta = $filteredSectionMeta->get($sec->matkul_id) ?? [
                                    'count' => 1,
                                    'labels' => [$sec->label],
                                    'total_enrollment' => (int) $sec->enrollment,
                                ];
                                $primaryMeeting = $sec->meetings->first();
                                $meetingData = $primaryMeeting ? [
                                    'day' => $primaryMeeting->day,
                                    'start_time' => sprintf('%02d:%02d', floor($primaryMeeting->start_min / 60), $primaryMeeting->start_min % 60),
                                    'end_time' => sprintf('%02d:%02d', floor($primaryMeeting->end_min / 60), $primaryMeeting->end_min % 60),
                                    'room_id' => $primaryMeeting->room_id,
                                ] : [
                                    'day' => 'Senin',
                                    'start_time' => '07:30',
                                    'end_time' => '09:30',
                                    'room_id' => null,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                                <td class="p-3">
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $sec->course->name }}</span>
                                    <span class="block text-[10px] text-slate-400 font-mono">{{ $sec->course->code }}</span>
                                </td>
                                <td class="p-3 text-center font-semibold text-slate-600 dark:text-slate-300">
                                    Sem {{ $sec->course->curriculum_semester }}
                                </td>
                                <td class="p-3 text-center">
                                    @if($uniqueOnly)
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1">
                                            @foreach($meta['labels'] as $lbl)
                                                <span class="px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 font-bold">
                                                    {{ $lbl }}
                                                </span>
                                            @endforeach
                                        </div>
                                        @if($meta['count'] > 1)
                                            <span class="block text-[10px] text-slate-500 mt-0.5">{{ $meta['count'] }} seksi</span>
                                        @endif
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 font-bold">
                                            {{ $sec->label }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    @if($uniqueOnly && $meta['count'] > 1)
                                        <span class="font-semibold">{{ $meta['total_enrollment'] }} mhs</span>
                                        <span class="block text-[10px] text-slate-500">total {{ $meta['count'] }} kelas</span>
                                    @else
                                        {{ $sec->enrollment }} mhs
                                    @endif
                                </td>
                                <td class="p-3 space-y-1">
                                    @forelse($sec->meetings as $m)
                                        <div class="text-[11px] flex items-center space-x-2">
                                            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $m->day }}</span>
                                            <span class="font-mono text-slate-600 dark:text-slate-400">{{ sprintf('%02d:%02d - %02d:%02d', floor($m->start_min / 60), $m->start_min % 60, floor($m->end_min / 60), $m->end_min % 60) }}</span>
                                            <span class="text-slate-500">({{ $m->room ? $m->room->name : ($m->room_label ?: 'Ruang Kelas') }})</span>
                                        </div>
                                    @empty
                                        <span class="text-slate-400 italic">Belum ada pertemuan</span>
                                    @endforelse
                                    @if($uniqueOnly && $meta['count'] > 1)
                                        <div class="text-[10px] text-slate-500 italic">+ {{ $meta['count'] - 1 }} jadwal seksi lainnya</div>
                                    @endif
                                </td>
                                <td class="p-3 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button type="button"
                                                @click="openMatkulConfigModal({ id: '{{ $sec->matkul_id ?? $sec->course_id }}', kode: '{{ addslashes($sec->course->code ?? $sec->course->kode ?? '') }}', nama: '{{ addslashes($sec->course->name ?? $sec->course->nama ?? '') }}', semester: '{{ $sec->course->curriculum_semester ?? '' }}' })"
                                                class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-purple-600 text-white hover:bg-purple-700 transition cursor-pointer">
                                            Konfigurasi
                                        </button>
                                        @if(!$uniqueOnly)
                                            <button type="button" @click="openEditModal({{ json_encode([
                                                'id' => $sec->id,
                                                'course_id' => $sec->matkul_id ?? $sec->course_id,
                                                'matkul_id' => $sec->matkul_id ?? $sec->course_id,
                                                'label' => $sec->label,
                                                'enrollment' => (int)$sec->enrollment,
                                                'day' => $meetingData['day'],
                                                'start_time' => $meetingData['start_time'],
                                                'end_time' => $meetingData['end_time'],
                                                'room_id' => $meetingData['room_id'] ?: '',
                                            ]) }})" 
                                                    class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300 transition cursor-pointer">
                                                Edit
                                            </button>
                                            <form action="{{ route('import.section.destroy', $sec) }}" method="POST" onsubmit="return confirmFormSwal(event, 'Hapus Seksi Kelas?', 'Hapus seksi kelas {{ addslashes($sec->course->name) }} ({{ addslashes($sec->label) }}) beserta jadwal pertemuannya?', 'Ya, Hapus!', 'warning', 'Menghapus Seksi...')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-xs font-semibold transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400">
                                    Tidak ada data seksi kelas yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $sections->links() }}
            </div>

            <!-- Pengaturan Kelas Otomatis (Impor Excel & Unduh Template) -->
            <div class="pt-5 border-t border-slate-200 dark:border-slate-800 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pengaturan Kelas Otomatis (Impor Excel)</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Unggah berkas Excel (.xlsx / .xls) untuk mengisi seluruh jadwal kelas secara otomatis.</p>
                    </div>
                    <a href="{{ route('import.template') }}" 
                       onclick="showToast('Mengunduh Template', 'File Template_Jadwal_Kelas.xlsx sedang diunduh...', 'info', 2500)"
                       class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold shadow-sm transition flex-shrink-0">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Unduh Template Excel
                    </a>
                </div>

                <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-xl p-6 text-center hover:border-indigo-500 transition cursor-pointer relative"
                     @dragover.prevent="isDragging = true"
                     @dragleave.prevent="isDragging = false"
                     @drop.prevent="handleFileDrop($event)"
                     :class="{ 'border-indigo-500 bg-indigo-50/50 dark:bg-indigo-950/20': isDragging }">
                    
                    <input type="file" @change="handleFileSelect($event)" accept=".xlsx, .xls" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">

                    <div class="flex flex-col items-center justify-center space-y-2 pointer-events-none">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">Klik untuk memilih file Excel</span>
                            <span class="text-xs text-slate-500"> atau seret file ke area ini</span>
                        </div>
                        <span class="text-[11px] text-slate-400" x-text="fileName ? 'File terpilih: ' + fileName : 'Format didukung: Sheet JADWAL atau format kolom datar'"></span>
                    </div>
                </div>

                <div class="flex items-center justify-between" x-show="selectedFile">
                    <span class="text-xs font-medium text-slate-600 dark:text-slate-300" x-text="'File terpilih: ' + fileName"></span>
                    <button type="button" @click="uploadAndPreview()" :disabled="isLoading"
                            class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition disabled:opacity-50 inline-flex items-center cursor-pointer">
                        <svg x-show="isLoading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span x-text="isLoading ? 'Membaca File...' : 'Pratinjau Hasil Parsing'"></span>
                    </button>
                </div>

                <!-- Preview Section -->
                <template x-if="previewData">
                    <div class="p-5 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-700">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pratinjau Hasil Pembacaan Excel</h4>
                                <p class="text-xs text-slate-500 mt-0.5" x-text="'Ditemukan ' + previewData.total_meetings + ' data jadwal pertemuan kelas.'"></p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <label class="flex items-center space-x-2 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                                    <input type="checkbox" x-model="overwriteExisting" class="rounded text-indigo-600 focus:ring-indigo-500">
                                    <span>Timpa data kelas periode ini</span>
                                </label>
                                <button type="button" @click="cancelPreview()"
                                        class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold transition cursor-pointer">
                                    Batal Pratinjau
                                </button>
                                <button type="button" @click="commitImport()" :disabled="isCommitting"
                                        class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition disabled:opacity-50 inline-flex items-center cursor-pointer">
                                    <svg x-show="isCommitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span x-text="isCommitting ? 'Menyimpan...' : 'Konfirmasi & Simpan ke Database'"></span>
                                </button>
                            </div>
                        </div>

                        <template x-if="previewData.warnings && previewData.warnings.length > 0">
                            <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900 text-xs text-amber-800 dark:text-amber-200 space-y-1">
                                <div class="font-bold flex items-center space-x-1.5">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <span>Peringatan Pembacaan Baris (Dilewati / Butuh Perhatian):</span>
                                </div>
                                <template x-for="w in previewData.warnings" :key="w">
                                    <p class="ml-5" x-text="'• ' + w"></p>
                                </template>
                            </div>
                        </template>

                        <div class="overflow-x-auto max-h-80 border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 sticky top-0">
                                    <tr>
                                        <th class="p-3">No</th>
                                        <th class="p-3">Mata Kuliah</th>
                                        <th class="p-3">Seksi</th>
                                        <th class="p-3">Hari</th>
                                        <th class="p-3">Jam Pertemuan</th>
                                        <th class="p-3">Ruangan</th>
                                        <th class="p-3">Teks Asli</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    <template x-for="(m, i) in previewData.preview_meetings" :key="i">
                                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50" :class="m.is_saturday ? 'bg-amber-50/30' : ''">
                                            <td class="p-3 font-semibold text-slate-400" x-text="i + 1"></td>
                                            <td class="p-3 font-bold text-slate-800 dark:text-slate-200" x-text="m.course_name"></td>
                                            <td class="p-3 font-semibold" x-text="m.section_label"></td>
                                            <td class="p-3">
                                                <span x-text="m.day" :class="m.is_saturday ? 'text-amber-600 font-bold' : ''"></span>
                                                <template x-if="m.is_saturday">
                                                    <span class="ml-1 text-[9px] bg-amber-100 text-amber-800 px-1 rounded">Sabtu</span>
                                                </template>
                                            </td>
                                            <td class="p-3" x-text="formatMin(m.start_min) + ' - ' + formatMin(m.end_min)"></td>
                                            <td class="p-3">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold"
                                                      :class="m.room_code ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'"
                                                      x-text="m.room_code ? 'Lab ' + m.room_code : (m.room_label || 'Ruang Kelas')">
                                                </span>
                                            </td>
                                            <td class="p-3 text-[11px] text-slate-400 truncate max-w-xs" x-text="m.raw_text"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- SUB-SECTION 2.2: PENGATURAN PRAKTIKUM DAN RESPONSI -->
        <div id="section-practicum" class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Pengaturan Praktikum dan Responsi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ count($configs) }} Mata Kuliah Dikonfigurasi untuk periode {{ $period->name }}</p>
                </div>
                <button type="button" @click="openPracticumAddModal()"
                        class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer flex-shrink-0">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Konfigurasi Praktikum
                </button>
            </div>

            <div class="overflow-x-auto border rounded-xl border-slate-200 dark:border-slate-800">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                        <tr>
                            <th class="p-3">Mata Kuliah</th>
                            <th class="p-3 text-center">Semester Kurikulum</th>
                            <th class="p-3 text-center">Semester Penjadwalan</th>
                            <th class="p-3 text-center">Praktikum (Jam)</th>
                            <th class="p-3 text-center">Responsi (Jam)</th>
                            <th class="p-3 text-center">Mode</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($configs as $cfg)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                                <td class="p-3 font-bold text-slate-900 dark:text-white">
                                    {{ $cfg->course->name }}
                                    @if($cfg->course->curriculum_semester != $cfg->schedule_semester)
                                        <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold" title="Semester jadwal berbeda dari kurikulum">
                                            Mengulang (Sem {{ $cfg->schedule_semester }})
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">{{ $cfg->course->curriculum_semester }}</td>
                                <td class="p-3 text-center font-bold text-indigo-600 dark:text-indigo-400">{{ $cfg->schedule_semester }}</td>
                                <td class="p-3 text-center">
                                    @if($cfg->practicum_hours > 0)
                                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-semibold">
                                            {{ $cfg->practicum_hours }} Jam ({{ $cfg->practicum_hours * 60 }} min)
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    @if($cfg->responsi_hours > 0)
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 font-semibold">
                                            {{ $cfg->responsi_hours }} Jam ({{ $cfg->responsi_hours * 60 }} min)
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    @if($cfg->is_manual)
                                        <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-semibold">Manual</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300 font-semibold">Otomatis</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right space-x-2 whitespace-nowrap">
                                    <button type="button" @click="editPracticumConfig({{ json_encode([
                                        'id' => $cfg->id,
                                        'course_id' => $cfg->matkul_id,
                                        'matkul_id' => $cfg->matkul_id,
                                        'schedule_semester' => (int)$cfg->scheduling_semester,
                                        'scheduling_semester' => (int)$cfg->scheduling_semester,
                                        'practicum_hours' => (int)$cfg->practicum_hours,
                                        'responsi_hours' => (int)$cfg->responsi_hours,
                                        'is_manual' => (bool)$cfg->is_manual,
                                    ]) }})" class="text-indigo-600 hover:text-indigo-800 font-semibold cursor-pointer">Ubah</button>
                                    <form action="{{ route('config.destroy', $cfg) }}" method="POST" class="inline" onsubmit="return confirmFormSwal(event, 'Hapus Konfigurasi Matkul?', 'Konfigurasi praktikum/responsi serta sesi praktikum {{ addslashes($cfg->course->name) }} pada periode aktif akan dihapus.', 'Ya, Hapus!', 'warning', 'Menghapus Konfigurasi...')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-400">Belum ada mata kuliah yang dikonfigurasi praktikum/responsi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SUB-SECTION 2.3: JUMLAH MAHASISWA PER PRAKTIKUM ATAU RESPONSI -->
        <div id="section-enrollment" class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Jumlah Mahasiswa per Praktikum atau Responsi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Untuk menentukan kapasitas ruangan saat generate otomatis jadwal praktikum/responsi.</p>
                </div>
                <button type="button" @click="saveEnrollments()" :disabled="isSavingEnrollments"
                        class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition disabled:opacity-50 inline-flex items-center cursor-pointer flex-shrink-0">
                    <svg x-show="isSavingEnrollments" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    <span x-text="isSavingEnrollments ? 'Menyimpan...' : 'Simpan Perubahan Enrollment'"></span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[420px] overflow-y-auto p-1">
                <template x-for="sec in enrollmentSections" :key="sec.id">
                    <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0 pr-1">
                                <div class="font-bold text-xs text-slate-900 dark:text-white truncate" x-text="sec.course ? sec.course.name : 'Mata Kuliah'"></div>
                                <div class="text-[10px] text-slate-500 font-semibold" x-text="'Seksi ' + sec.label"></div>
                            </div>
                            <div class="flex items-center space-x-1.5 flex-shrink-0">
                                <input type="number" min="1" max="100" x-model.number="enrollmentMap[sec.id]"
                                       class="w-16 px-2 py-1 text-xs text-center font-bold rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                <span class="text-[10px] text-slate-400">mhs</span>
                            </div>
                        </div>

                        <!-- Current split summary + Bagi Kelompok button -->
                        <template x-if="sec.practicum_hours > 0 || sec.responsi_hours > 0">
                            <div class="pt-2 border-t border-slate-200/70 dark:border-slate-700/60 flex items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1 min-w-0">
                                    <template x-if="sec.practicum_groups && sec.practicum_groups.length > 1">
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-semibold"
                                              x-text="'P: ' + sec.practicum_groups.map(g => g.label + '(' + g.enrollment + ')').join(', ')"></span>
                                    </template>
                                    <template x-if="sec.responsi_groups && sec.responsi_groups.length > 1">
                                        <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold"
                                              x-text="'R: ' + sec.responsi_groups.map(g => g.label + '(' + g.enrollment + ')').join(', ')"></span>
                                    </template>
                                    <template x-if="(!sec.practicum_groups || sec.practicum_groups.length <= 1) && (!sec.responsi_groups || sec.responsi_groups.length <= 1)">
                                        <span class="text-[10px] text-slate-400">1 kelompok utuh</span>
                                    </template>
                                </div>
                                <button type="button" @click="openSplitModal(sec)"
                                        class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-bold transition cursor-pointer flex-shrink-0">
                                    Bagi Kelompok
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- Manual Create Meeting Modal -->
    <div x-cloak x-show="showManualModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4"
             @click.outside="showManualModal = false">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Tambah Jadwal Kelas Manual</h3>
                <button @click="showManualModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('import.meeting.store') }}" method="POST" @submit="submitManualForm($event)" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Mata Kuliah</label>
                    <select name="course_id" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} (Sem {{ $c->curriculum_semester }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Seksi (Label)</label>
                        <input type="text" name="label" required placeholder="mis. A" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jumlah Mahasiswa (Enrollment)</label>
                        <input type="number" name="enrollment" value="30" min="1" max="100" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Hari</label>
                        <select name="day" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            @foreach($days as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jam Mulai (HH:MM)</label>
                        <input type="text" name="start_time" placeholder="07:30" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jam Selesai (HH:MM)</label>
                        <input type="text" name="end_time" placeholder="09:30" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Ruangan Lab (Opsional)</label>
                    <select name="room_id" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="">-- Ruang Kelas Non-Lab --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->code }} - {{ $r->name }} (Kap: {{ $r->capacity }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showManualModal = false; showToast('Dibatalkan', 'Penambahan kelas manual dibatalkan.', 'info', 1500)" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">
                        Simpan Pertemuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Section Modal -->
    <div x-cloak x-show="showEditModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4"
             @click.outside="showEditModal = false">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Edit Seksi & Jadwal Kelas</h3>
                <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form :action="'{{ url('/admin/academics-schedule/import/section') }}/' + editForm.id" method="POST" @submit="submitEditForm($event)" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold mb-1">Mata Kuliah</label>
                    <select name="course_id" x-model="editForm.course_id" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} (Sem {{ $c->curriculum_semester }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Seksi (Label)</label>
                        <input type="text" name="label" x-model="editForm.label" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jumlah Mahasiswa (Enrollment)</label>
                        <input type="number" name="enrollment" x-model="editForm.enrollment" min="1" max="100" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Hari</label>
                        <select name="day" x-model="editForm.day" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            @foreach($days as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jam Mulai (HH:MM)</label>
                        <input type="text" name="start_time" x-model="editForm.start_time" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jam Selesai (HH:MM)</label>
                        <input type="text" name="end_time" x-model="editForm.end_time" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Ruangan Lab (Opsional)</label>
                    <select name="room_id" x-model="editForm.room_id" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="">-- Ruang Kelas Non-Lab --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->code }} - {{ $r->name }} (Kap: {{ $r->capacity }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showEditModal = false; showToast('Dibatalkan', 'Perubahan data seksi kelas dibatalkan.', 'info', 1500)" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Add/Edit Matkul -->
    <div x-show="showMatkulModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="showMatkulModal = false" class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white" x-text="matkulForm.id ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah'"></h3>
                <button type="button" @click="showMatkulModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="saveMatkul()" class="space-y-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Kode Matkul</label>
                    <input type="text" x-model="matkulForm.kode" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nama Mata Kuliah</label>
                    <input type="text" x-model="matkulForm.nama" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">SKS</label>
                        <select x-model="matkulForm.sks" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            <option value="2">2 SKS</option>
                            <option value="3">3 SKS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Semester Kurikulum</label>
                        <select x-model="matkulForm.curriculum_semester" class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            <option value="">- Tidak diatur -</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" x-model="matkulForm.is_required" class="rounded text-indigo-600">
                    <span>Mata Kuliah Wajib (bukan pilihan)</span>
                </label>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showMatkulModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfigurasi Jadwal Matkul -->
    <div x-show="showMatkulConfigModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="showMatkulConfigModal = false" class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Konfigurasi Jadwal ({{ $period->name }})</h3>
                <button type="button" @click="showMatkulConfigModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="saveMatkulConfig()" class="space-y-4 text-xs">
                <div>
                    <p class="font-bold text-slate-800 dark:text-slate-100" x-text="matkulConfigForm.label"></p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Perubahan konfigurasi ini berlaku untuk semua seksi/kelas mata kuliah ini pada periode aktif.</p>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Semester Penjadwalan</label>
                    <select x-model="matkulConfigForm.semester" class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="">- Tidak diatur -</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}">Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Jam Praktikum / minggu</label>
                        <input type="number" x-model.number="matkulConfigForm.practicum_hours" min="0" max="12" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jam Responsi / minggu</label>
                        <input type="number" x-model.number="matkulConfigForm.responsi_hours" min="0" max="12" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    </div>
                </div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" x-model="matkulConfigForm.is_manual" class="rounded text-indigo-600">
                    <span>Jadwalkan manual saja (dikecualikan dari auto-generate)</span>
                </label>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showMatkulConfigModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Salin Konfigurasi Antar Periode -->
    <div x-show="showCopyConfigModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="showCopyConfigModal = false" class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Salin Konfigurasi Antar Periode</h3>
                <button type="button" @click="showCopyConfigModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form @submit.prevent="submitCopyConfig()" class="space-y-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Dari Periode</label>
                    <select x-model="copyConfigForm.source_period_id" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        @foreach ($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}{{ $p->active ? ' (Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Ke Periode</label>
                    <select x-model="copyConfigForm.target_period_id" required class="w-full text-xs rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        @foreach ($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}{{ $p->active ? ' (Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showCopyConfigModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">Salin</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Add / Edit Practicum Config -->
    <div x-cloak x-show="showPracticumModal"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="showPracticumModal = false; editingPracticumConfig = null" class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <h3 class="font-bold text-base text-slate-900 dark:text-white" x-text="editingPracticumConfig ? 'Ubah Konfigurasi Praktikum' : 'Tambah Konfigurasi Praktikum'"></h3>
                <button type="button" @click="showPracticumModal = false; editingPracticumConfig = null" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('config.store') }}" method="POST" @submit="submitPracticumConfigForm($event)" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Mata Kuliah</label>
                    <select name="course_id" x-model="pracFormCourseId" required class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} (Kurikulum Sem {{ $c->curriculum_semester }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Semester Penjadwalan</label>
                    <input type="number" name="schedule_semester" x-model.number="pracFormScheduleSemester" min="1" max="8" required
                           class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    <span class="text-[10px] text-slate-400 mt-0.5 block">Contoh: PBO semester kurikulum 2, tapi di gasal diset semester jadwal 3 untuk mahasiswa mengulang.</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Praktikum (Jam)</label>
                        <select name="practicum_hours" x-model.number="pracFormPracticumHours" required class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            <option value="0">0 (Tidak ada)</option>
                            <option value="1">1 Jam (60 menit)</option>
                            <option value="2">2 Jam (120 menit)</option>
                            <option value="3">3 Jam (180 menit)</option>
                            <option value="4">4 Jam (240 menit)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Responsi (Jam)</label>
                        <select name="responsi_hours" x-model.number="pracFormResponsiHours" required class="w-full text-xs rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                            <option value="0">0 (Tidak ada)</option>
                            <option value="1">1 Jam (60 menit)</option>
                            <option value="2">2 Jam (120 menit)</option>
                            <option value="3">3 Jam (180 menit)</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_manual" value="1" x-model="pracFormIsManual" class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="font-semibold text-slate-800 dark:text-slate-200">Mode Manual (Jangan Dijadwalkan Otomatis)</span>
                    </label>
                    <span class="text-[10px] text-slate-400 block mt-1">Sesi akan langsung masuk ke panel Belum Terjadwal dengan alasan "Dijadwalkan manual oleh admin".</span>
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showPracticumModal = false; editingPracticumConfig = null; showToast('Dibatalkan', 'Perubahan konfigurasi mata kuliah dibatalkan.', 'info', 1500)" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold cursor-pointer">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Bagi Kelompok Praktikum / Responsi -->
    <div x-cloak x-show="showSplitModal"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="showSplitModal = false" class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-5">
            <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Bagi Kelompok Praktikum / Responsi</h3>
                    <p class="text-xs text-slate-500 mt-0.5" x-text="splitSection ? ((splitSection.course?.name || 'Mata Kuliah') + ' — Seksi ' + splitSection.label + ' (Total: ' + splitTotalEnrollment + ' mhs)') : ''"></p>
                </div>
                <button type="button" @click="showSplitModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 text-xs">
                <!-- Praktikum Split -->
                <template x-if="splitSection && splitSection.practicum_hours > 0">
                    <div class="p-4 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/40 dark:bg-emerald-950/20 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-bold text-emerald-800 dark:text-emerald-300">Praktikum</span>
                                <span class="text-[11px] text-slate-500 ml-1" x-text="'(' + splitSection.practicum_hours + ' jam)'"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <label class="text-[11px] font-semibold text-slate-600">Jumlah Kelompok:</label>
                                <select x-model.number="splitPracticumCount" @change="rebuildSplitGroups('practicum')"
                                        class="text-xs px-2.5 py-1 rounded-lg border-emerald-300 bg-white dark:bg-slate-800 font-semibold">
                                    <option value="1">1 (Utuh)</option>
                                    @for ($g = 2; $g <= 10; $g++)
                                        <option value="{{ $g }}">{{ $g }} Kelompok</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(g, idx) in splitPracticumGroups" :key="idx">
                                <div class="flex items-center justify-between gap-2 bg-white dark:bg-slate-900 p-2 rounded-lg border border-emerald-200/70">
                                    <div class="flex items-center space-x-2 flex-1">
                                        <span class="text-[11px] text-slate-400 font-semibold w-14">Label:</span>
                                        <input type="text" x-model="g.label" :readonly="splitPracticumCount === 1"
                                               class="w-24 px-2 py-1 text-xs font-bold rounded-lg border-slate-300 dark:bg-slate-800"
                                               :class="splitPracticumCount === 1 ? 'bg-slate-100 text-slate-500' : ''">
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <input type="number" min="1" max="100" x-model.number="g.enrollment"
                                               class="w-16 px-2 py-1 text-xs text-center font-bold rounded-lg border-slate-300 dark:bg-slate-800">
                                        <span class="text-[11px] text-slate-500">mhs</span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Kelompok dapat dijadwalkan paralel di ruangan berbeda.</span>
                            <span class="font-bold"
                                  :class="sumGroupEnrollment(splitPracticumGroups) === splitTotalEnrollment ? 'text-emerald-700' : 'text-amber-600'"
                                  x-text="'Total: ' + sumGroupEnrollment(splitPracticumGroups) + ' / ' + splitTotalEnrollment + ' mhs'"></span>
                        </div>
                    </div>
                </template>

                <!-- Responsi Split -->
                <template x-if="splitSection && splitSection.responsi_hours > 0">
                    <div class="p-4 rounded-xl border border-amber-200 dark:border-amber-900/60 bg-amber-50/40 dark:bg-amber-950/20 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-bold text-amber-800 dark:text-amber-300">Responsi</span>
                                <span class="text-[11px] text-slate-500 ml-1" x-text="'(' + splitSection.responsi_hours + ' jam)'"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <label class="text-[11px] font-semibold text-slate-600">Jumlah Kelompok:</label>
                                <select x-model.number="splitResponsiCount" @change="rebuildSplitGroups('responsi')"
                                        class="text-xs px-2.5 py-1 rounded-lg border-amber-300 bg-white dark:bg-slate-800 font-semibold">
                                    <option value="1">1 (Utuh)</option>
                                    @for ($g = 2; $g <= 10; $g++)
                                        <option value="{{ $g }}">{{ $g }} Kelompok</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(g, idx) in splitResponsiGroups" :key="idx">
                                <div class="flex items-center justify-between gap-2 bg-white dark:bg-slate-900 p-2 rounded-lg border border-amber-200/70">
                                    <div class="flex items-center space-x-2 flex-1">
                                        <span class="text-[11px] text-slate-400 font-semibold w-14">Label:</span>
                                        <input type="text" x-model="g.label" :readonly="splitResponsiCount === 1"
                                               class="w-24 px-2 py-1 text-xs font-bold rounded-lg border-slate-300 dark:bg-slate-800"
                                               :class="splitResponsiCount === 1 ? 'bg-slate-100 text-slate-500' : ''">
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <input type="number" min="1" max="100" x-model.number="g.enrollment"
                                               class="w-16 px-2 py-1 text-xs text-center font-bold rounded-lg border-slate-300 dark:bg-slate-800">
                                        <span class="text-[11px] text-slate-500">mhs</span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Kelompok dapat dijadwalkan paralel di ruangan berbeda.</span>
                            <span class="font-bold"
                                  :class="sumGroupEnrollment(splitResponsiGroups) === splitTotalEnrollment ? 'text-emerald-700' : 'text-amber-600'"
                                  x-text="'Total: ' + sumGroupEnrollment(splitResponsiGroups) + ' / ' + splitTotalEnrollment + ' mhs'"></span>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-end space-x-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                <button type="button" @click="showSplitModal = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="button" @click="saveSplitGroups()" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold cursor-pointer">
                    Simpan Pembagian Kelompok
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function importManager() {
    const initialTabParam = new URLSearchParams(window.location.search).get('tab');
    const validTabs = ['classes', 'courses', 'practicum'];
    const rawEnrollmentSections = @json($allPeriodSections);
    const initialEnrollmentMap = {};
    rawEnrollmentSections.forEach(s => { initialEnrollmentMap[s.id] = s.enrollment; });

    return {
        activeTab: validTabs.includes(initialTabParam) ? initialTabParam : 'classes',
        activePeriodId: '{{ $period->id }}',
        enrollmentSections: rawEnrollmentSections,
        enrollmentMap: initialEnrollmentMap,
        isSavingEnrollments: false,
        showSplitModal: false,
        splitSection: null,
        splitTotalEnrollment: 30,
        splitPracticumCount: 1,
        splitPracticumGroups: [],
        splitResponsiCount: 1,
        splitResponsiGroups: [],
        showPracticumModal: false,
        editingPracticumConfig: null,
        pracFormCourseId: '',
        pracFormScheduleSemester: 1,
        pracFormPracticumHours: 2,
        pracFormResponsiHours: 2,
        pracFormIsManual: false,
        courseSearch: '',
        courseSksFilter: '',
        showMatkulModal: false,
        matkulForm: {
            id: null,
            kode: '',
            nama: '',
            sks: '3',
            curriculum_semester: '',
            is_required: true,
        },
        showMatkulConfigModal: false,
        matkulConfigForm: {
            matkul_id: null,
            config_id: null,
            label: '',
            semester: '',
            practicum_hours: 0,
            responsi_hours: 0,
            is_manual: false,
        },
        showCopyConfigModal: false,
        copyConfigForm: {
            source_period_id: '{{ $periods->first()?->id ?? $period->id }}',
            target_period_id: '{{ $period->id }}',
        },
        isDragging: false,
        selectedFile: null,
        fileName: '',
        isLoading: false,
        isCommitting: false,
        overwriteExisting: true,
        previewData: null,
        showManualModal: false,
        showEditModal: false,
        editForm: {
            id: null,
            course_id: '',
            label: '',
            enrollment: 30,
            day: 'Senin',
            start_time: '07:30',
            end_time: '09:30',
            room_id: ''
        },

        matchesCourseFilter(searchText, sks) {
            const q = (this.courseSearch || '').trim().toLowerCase();
            if (q && !searchText.includes(q)) return false;
            if (this.courseSksFilter && String(sks) !== String(this.courseSksFilter)) return false;
            return true;
        },

        openAddMatkulModal() {
            this.matkulForm = { id: null, kode: '', nama: '', sks: '3', curriculum_semester: '', is_required: true };
            this.showMatkulModal = true;
        },

        openEditMatkulModal(data) {
            this.matkulForm = {
                id: data.id,
                kode: data.kode,
                nama: data.nama,
                sks: String(data.sks),
                curriculum_semester: data.semester ? String(data.semester) : '',
                is_required: !!data.is_required,
            };
            this.showMatkulModal = true;
        },

        async saveMatkul() {
            const isEdit = !!this.matkulForm.id;
            const url = isEdit ? `/admin/matkul/${this.matkulForm.id}` : '/admin/matkul';
            showLoading(isEdit ? 'Menyimpan Perubahan...' : 'Menambahkan Mata Kuliah...');
            try {
                const res = await fetch(url, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        kode: this.matkulForm.kode,
                        nama: this.matkulForm.nama,
                        sks: this.matkulForm.sks,
                        curriculum_semester: this.matkulForm.curriculum_semester || null,
                        is_required: this.matkulForm.is_required ? 1 : 0,
                        open_file_access: 0,
                    })
                });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan mata kuliah.');
                }
                window.queueToastAfterReload('Berhasil!', isEdit ? 'Mata kuliah berhasil diperbarui.' : 'Mata kuliah berhasil ditambahkan.', 'success', 2500);
                window.location.href = '{{ route("import.index") }}';
            } catch (err) {
                Swal.close();
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan jaringan.', 'error');
            }
        },

        async deleteMatkul(id, kode) {
            const confirmRes = await Swal.fire({
                icon: 'warning',
                title: 'Hapus Mata Kuliah?',
                text: `Mata kuliah ${kode} akan dihapus dari sistem.`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            });
            if (!confirmRes.isConfirmed) return;

            showLoading('Menghapus Mata Kuliah...');
            try {
                const res = await fetch(`/admin/matkul/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menghapus mata kuliah.');
                }
                window.queueToastAfterReload('Terhapus!', `Mata kuliah ${kode} berhasil dihapus.`, 'success', 2500);
                window.location.href = '{{ route("import.index") }}';
            } catch (err) {
                Swal.close();
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan jaringan.', 'error');
            }
        },

        async openMatkulConfigModal(data) {
            this.matkulConfigForm = {
                matkul_id: data.id,
                config_id: null,
                label: `${data.kode} — ${data.nama}`,
                semester: data.semester ? String(data.semester) : '',
                practicum_hours: 0,
                responsi_hours: 0,
                is_manual: false,
            };
            this.showMatkulConfigModal = true;
            try {
                const res = await fetch(`/admin/matkul/${data.id}/configs/${this.activePeriodId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const cfg = await res.json();
                    if (cfg && cfg.config) {
                        this.matkulConfigForm.config_id = cfg.config.id;
                        if (cfg.config.scheduling_semester) {
                            this.matkulConfigForm.semester = String(cfg.config.scheduling_semester);
                        }
                        this.matkulConfigForm.practicum_hours = Number(cfg.config.practicum_hours || 0);
                        this.matkulConfigForm.responsi_hours = Number(cfg.config.responsi_hours || 0);
                        this.matkulConfigForm.is_manual = !!cfg.config.is_manual;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },

        async saveMatkulConfig() {
            const isEdit = !!this.matkulConfigForm.config_id;
            const url = isEdit
                ? `/admin/matkul/${this.matkulConfigForm.matkul_id}/configs/${this.matkulConfigForm.config_id}`
                : `/admin/matkul/${this.matkulConfigForm.matkul_id}/configs`;
            showLoading('Menyimpan Konfigurasi...');
            try {
                const res = await fetch(url, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        period_id: this.activePeriodId,
                        scheduling_semester: this.matkulConfigForm.semester ? parseInt(this.matkulConfigForm.semester, 10) : null,
                        practicum_hours: this.matkulConfigForm.practicum_hours,
                        responsi_hours: this.matkulConfigForm.responsi_hours,
                        is_manual: this.matkulConfigForm.is_manual ? 1 : 0,
                    })
                });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan konfigurasi.');
                }
                window.queueToastAfterReload('Berhasil!', 'Konfigurasi jadwal berhasil disimpan.', 'success', 2500);
                window.location.href = '{{ route("import.index") }}';
            } catch (err) {
                Swal.close();
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan jaringan.', 'error');
            }
        },

        openCopyConfigModal() {
            this.showCopyConfigModal = true;
        },

        openPracticumAddModal() {
            this.editingPracticumConfig = null;
            this.pracFormCourseId = '';
            this.pracFormScheduleSemester = 1;
            this.pracFormPracticumHours = 2;
            this.pracFormResponsiHours = 2;
            this.pracFormIsManual = false;
            this.showPracticumModal = true;
        },

        buildEvenGroups(baseLabel, total, count) {
            if (count <= 1) {
                return [{ label: baseLabel, enrollment: total }];
            }
            const baseSize = Math.floor(total / count);
            const remainder = total % count;
            const groups = [];
            for (let i = 0; i < count; i++) {
                groups.push({
                    label: `${baseLabel}${i + 1}`,
                    enrollment: baseSize + (i < remainder ? 1 : 0),
                });
            }
            return groups;
        },

        sumGroupEnrollment(groups) {
            return (groups || []).reduce((sum, g) => sum + (parseInt(g.enrollment, 10) || 0), 0);
        },

        openSplitModal(sec) {
            this.splitSection = sec;
            this.splitTotalEnrollment = parseInt(this.enrollmentMap[sec.id] ?? sec.enrollment, 10) || 30;

            if (sec.practicum_hours > 0) {
                if (sec.practicum_groups && sec.practicum_groups.length > 0) {
                    this.splitPracticumCount = sec.practicum_groups.length;
                    this.splitPracticumGroups = sec.practicum_groups.map(g => ({ label: g.label, enrollment: Number(g.enrollment) }));
                } else {
                    this.splitPracticumCount = 1;
                    this.splitPracticumGroups = this.buildEvenGroups(sec.label, this.splitTotalEnrollment, 1);
                }
            } else {
                this.splitPracticumCount = 1;
                this.splitPracticumGroups = [];
            }

            if (sec.responsi_hours > 0) {
                if (sec.responsi_groups && sec.responsi_groups.length > 0) {
                    this.splitResponsiCount = sec.responsi_groups.length;
                    this.splitResponsiGroups = sec.responsi_groups.map(g => ({ label: g.label, enrollment: Number(g.enrollment) }));
                } else {
                    this.splitResponsiCount = 1;
                    this.splitResponsiGroups = this.buildEvenGroups(sec.label, this.splitTotalEnrollment, 1);
                }
            } else {
                this.splitResponsiCount = 1;
                this.splitResponsiGroups = [];
            }

            this.showSplitModal = true;
        },

        rebuildSplitGroups(type) {
            if (!this.splitSection) return;
            if (type === 'practicum') {
                this.splitPracticumGroups = this.buildEvenGroups(this.splitSection.label, this.splitTotalEnrollment, this.splitPracticumCount);
            } else {
                this.splitResponsiGroups = this.buildEvenGroups(this.splitSection.label, this.splitTotalEnrollment, this.splitResponsiCount);
            }
        },

        async saveSplitGroups() {
            if (!this.splitSection) return;

            const payload = {};
            if (this.splitSection.practicum_hours > 0) {
                payload.practicum_groups = this.splitPracticumGroups;
            }
            if (this.splitSection.responsi_hours > 0) {
                payload.responsi_groups = this.splitResponsiGroups;
            }

            showLoading('Menyimpan Pembagian Kelompok...', 'Mohon tunggu sebentar...');
            try {
                const res = await fetch(`/admin/academics-schedule/config/section/${this.splitSection.id}/split`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan pembagian kelompok.');
                }
                window.queueToastAfterReload('Berhasil!', data.message, 'success', 3000);
                window.location.href = '{{ route("import.index") }}#section-enrollment';
                window.location.reload();
            } catch (err) {
                Swal.close();
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan jaringan.', 'error');
            }
        },

        editPracticumConfig(cfg) {
            this.editingPracticumConfig = cfg;
            this.pracFormCourseId = cfg.course_id || cfg.matkul_id || '';
            this.pracFormScheduleSemester = Number(cfg.schedule_semester ?? cfg.scheduling_semester ?? 1);
            this.pracFormPracticumHours = Math.round(Number(cfg.practicum_hours ?? 0));
            this.pracFormResponsiHours = Math.round(Number(cfg.responsi_hours ?? 0));
            this.pracFormIsManual = Boolean(cfg.is_manual);
            this.showPracticumModal = true;
        },

        submitPracticumConfigForm(event) {
            if (!this.pracFormCourseId) {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Mata Kuliah',
                    text: 'Silakan pilih mata kuliah terlebih dahulu.',
                    confirmButtonText: 'OK',
                });
                return;
            }
            if (Number(this.pracFormPracticumHours) === 0 && Number(this.pracFormResponsiHours) === 0) {
                const form = event.target;
                if (form.dataset.swalConfirmed === 'true') return;
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Durasi Praktikum & Responsi 0 Jam?',
                    text: 'Anda mengatur jam praktikum dan responsi keduanya 0 jam. Mata kuliah ini tidak akan memiliki sesi praktikum maupun responsi.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Tetap Simpan',
                    cancelButtonText: 'Periksa Kembali',
                    reverseButtons: true,
                }).then((res) => {
                    if (res.isConfirmed) {
                        form.dataset.swalConfirmed = 'true';
                        showLoading('Menyimpan Konfigurasi...', 'Mohon tunggu sebentar');
                        form.submit();
                    }
                });
                return;
            }
            showLoading('Menyimpan Konfigurasi...', 'Mohon tunggu sebentar');
        },

        async saveEnrollments() {
            if (!this.enrollmentSections || this.enrollmentSections.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Belum Ada Seksi Kelas',
                    text: 'Belum ada data seksi kelas pada periode ini untuk disimpan.',
                    confirmButtonText: 'OK',
                });
                return;
            }

            const payload = [];
            for (const sec of this.enrollmentSections) {
                const val = parseInt(this.enrollmentMap[sec.id], 10);
                if (isNaN(val) || val < 1 || val > 100) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jumlah Mahasiswa Tidak Valid',
                        text: `Jumlah mahasiswa pada ${sec.course?.name || 'Mata Kuliah'} (Seksi ${sec.label}) harus berupa angka antara 1 sampai 100.`,
                        confirmButtonText: 'Perbaiki',
                    });
                    return;
                }
                payload.push({ id: sec.id, enrollment: val });
            }

            this.isSavingEnrollments = true;
            showLoading('Menyimpan Enrollment...', 'Sedang memperbarui kapasitas mahasiswa per seksi...');

            try {
                const res = await fetch("{{ route('config.enrollments') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ enrollments: payload })
                });
                const data = await res.json();
                this.isSavingEnrollments = false;
                Swal.close();
                if (data.success) {
                    showToast('Enrollment Tersimpan!', data.message || 'Data jumlah mahasiswa per seksi berhasil diperbarui.', 'success', 3000);
                } else {
                    Swal.fire('Gagal Menyimpan Enrollment', data.message || 'Gagal memperbarui data jumlah mahasiswa.', 'error');
                }
            } catch (err) {
                this.isSavingEnrollments = false;
                Swal.close();
                console.error(err);
                Swal.fire('Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menyimpan perubahan enrollment.', 'error');
            }
        },

        async submitCopyConfig() {
            if (this.copyConfigForm.source_period_id === this.copyConfigForm.target_period_id) {
                Swal.fire('Peringatan', 'Periode sumber dan tujuan tidak boleh sama.', 'warning');
                return;
            }
            showLoading('Menyalin Konfigurasi...');
            try {
                const res = await fetch('/admin/matkul-configs/copy', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.copyConfigForm)
                });
                const data = await res.json();
                Swal.close();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyalin konfigurasi.');
                }
                window.queueToastAfterReload('Berhasil!', data.message || 'Konfigurasi berhasil disalin.', 'success', 2500);
                window.location.href = '{{ route("import.index") }}';
            } catch (err) {
                Swal.close();
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan jaringan.', 'error');
            }
        },

        openManualModal() {
            this.showManualModal = true;
            showToast('Tambah Kelas Manual', 'Silakan lengkapi formulir jadwal pertemuan kelas.', 'info', 2000);
        },

        openEditModal(data) {
            this.editForm = {
                id: data.id,
                course_id: data.course_id || data.matkul_id || '',
                label: data.label || '',
                enrollment: data.enrollment || 30,
                day: data.day || 'Senin',
                start_time: data.start_time || '07:30',
                end_time: data.end_time || '09:30',
                room_id: data.room_id || ''
            };
            this.showEditModal = true;
        },

        validateTimeRange(startTime, endTime) {
            const timeRegex = /^(\d{1,2}):(\d{2})$/;
            const mStart = (startTime || '').trim().match(timeRegex);
            const mEnd = (endTime || '').trim().match(timeRegex);
            if (!mStart || !mEnd) {
                return { valid: false, message: 'Format jam harus HH:MM (contoh: 07:30).' };
            }
            const startMin = parseInt(mStart[1], 10) * 60 + parseInt(mStart[2], 10);
            const endMin = parseInt(mEnd[1], 10) * 60 + parseInt(mEnd[2], 10);
            if (endMin <= startMin) {
                return { valid: false, message: 'Jam selesai harus lebih besar dari jam mulai.' };
            }
            return { valid: true };
        },

        submitManualForm(event) {
            const form = event.target;
            const startTime = form.querySelector('[name="start_time"]')?.value || '';
            const endTime = form.querySelector('[name="end_time"]')?.value || '';
            const check = this.validateTimeRange(startTime, endTime);
            if (!check.valid) {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Format Waktu Tidak Valid',
                    text: check.message,
                    confirmButtonText: 'Perbaiki',
                    customClass: { confirmButton: 'swal2-confirm bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
                return;
            }
            showLoading('Menyimpan Pertemuan Kelas...', 'Mohon tunggu sebentar');
        },

        submitEditForm(event) {
            const check = this.validateTimeRange(this.editForm.start_time, this.editForm.end_time);
            if (!check.valid) {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Format Waktu Tidak Valid',
                    text: check.message,
                    confirmButtonText: 'Perbaiki',
                    customClass: { confirmButton: 'swal2-confirm bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
                return;
            }
            showLoading('Menyimpan Perubahan...', 'Mohon tunggu sebentar');
        },

        validateExcelFile(file) {
            if (!file) return false;
            const ext = file.name.split('.').pop().toLowerCase();
            if (!['xlsx', 'xls'].includes(ext)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format File Tidak Didukung',
                    text: 'Silakan pilih file Excel dengan ekstensi .xlsx atau .xls.',
                    confirmButtonText: 'Mengerti',
                    customClass: { confirmButton: 'swal2-confirm bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
                return false;
            }
            return true;
        },

        handleFileSelect(event) {
            const files = event.target.files;
            if (files.length > 0) {
                if (!this.validateExcelFile(files[0])) {
                    event.target.value = '';
                    return;
                }
                this.selectedFile = files[0];
                this.fileName = this.selectedFile.name;
                showToast('File Dipilih', `File "${this.fileName}" siap dipratinjau.`, 'info', 2500);
            }
        },

        handleFileDrop(event) {
            this.isDragging = false;
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                if (!this.validateExcelFile(files[0])) return;
                this.selectedFile = files[0];
                this.fileName = this.selectedFile.name;
                showToast('File Dipilih', `File "${this.fileName}" siap dipratinjau.`, 'info', 2500);
            }
        },

        cancelPreview() {
            this.previewData = null;
            this.selectedFile = null;
            this.fileName = '';
            showToast('Pratinjau Ditutup', 'Data pratinjau Excel telah dibersihkan.', 'info', 2000);
        },

        formatMin(min) {
            const h = Math.floor(min / 60);
            const m = min % 60;
            return (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m;
        },

        async uploadAndPreview() {
            if (!this.selectedFile) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih File Terlebih Dahulu',
                    text: 'Silakan pilih atau seret file Excel (.xlsx / .xls) sebelum melakukan pratinjau.',
                    confirmButtonText: 'OK',
                    customClass: { confirmButton: 'swal2-confirm bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
                return;
            }
            this.isLoading = true;
            this.previewData = null;
            showLoading('Membaca File Excel...', 'Sedang melakukan parsing jadwal pertemuan kelas...');

            const formData = new FormData();
            formData.append('file', this.selectedFile);

            try {
                const res = await fetch("{{ route('import.preview') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                const data = await res.json();
                this.isLoading = false;
                Swal.close();
                if (data.success) {
                    this.previewData = data;
                    if (data.total_meetings === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Tidak Ada Data Pertemuan',
                            text: 'File Excel berhasil dibaca tetapi tidak ditemukan baris jadwal yang valid.',
                            confirmButtonText: 'Periksa',
                            customClass: { confirmButton: 'swal2-confirm bg-amber-600 text-white px-5 py-2 rounded-lg font-semibold' }
                        });
                    } else {
                        showToast('Pratinjau Berhasil!', `Ditemukan ${data.total_meetings} data jadwal pertemuan kelas.`, 'success', 3000);
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memproses File',
                        text: data.message || 'File Excel tidak dapat diproses.',
                        confirmButtonText: 'Tutup',
                        customClass: { confirmButton: 'swal2-confirm bg-rose-600 text-white px-5 py-2 rounded-lg font-semibold' }
                    });
                }
            } catch (err) {
                this.isLoading = false;
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan saat mengunggah atau membaca file Excel.',
                    confirmButtonText: 'Tutup',
                    customClass: { confirmButton: 'swal2-confirm bg-rose-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
            }
        },

        async commitImport() {
            if (!this.previewData) return;

            const confirmRes = await Swal.fire({
                icon: this.overwriteExisting ? 'warning' : 'question',
                title: 'Konfirmasi Impor ke Database?',
                text: this.overwriteExisting
                    ? `Data kelas periode ini akan ditimpa dengan ${this.previewData.total_meetings} pertemuan dari file Excel.`
                    : `Sebanyak ${this.previewData.total_meetings} pertemuan akan digabungkan ke periode ini.`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan Sekarang!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'swal2-confirm bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold ml-2',
                    cancelButton: 'swal2-cancel bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2 rounded-lg font-semibold'
                }
            });

            if (!confirmRes.isConfirmed) return;

            this.isCommitting = true;
            showLoading('Menyimpan ke Database...', 'Sedang menyimpan seksi kelas dan jadwal pertemuan...');
            try {
                const res = await fetch("{{ route('import.commit') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ overwrite: this.overwriteExisting })
                });
                const data = await res.json();
                this.isCommitting = false;
                Swal.close();
                if (data.success) {
                    window.queueToastAfterReload('Impor Berhasil!', data.message, 'success', 3500);
                    await Swal.fire({
                        icon: 'success',
                        title: 'Impor Berhasil!',
                        text: data.message,
                        confirmButtonText: 'Muat Ulang Data',
                        customClass: { confirmButton: 'swal2-confirm bg-emerald-600 text-white px-5 py-2 rounded-lg font-semibold' }
                    });
                    window.location.reload();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan Impor',
                        text: data.message || 'Gagal menyimpan data ke database.',
                        confirmButtonText: 'Tutup',
                        customClass: { confirmButton: 'swal2-confirm bg-rose-600 text-white px-5 py-2 rounded-lg font-semibold' }
                    });
                }
            } catch (err) {
                this.isCommitting = false;
                Swal.close();
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan saat menyimpan hasil impor.',
                    confirmButtonText: 'Tutup',
                    customClass: { confirmButton: 'swal2-confirm bg-rose-600 text-white px-5 py-2 rounded-lg font-semibold' }
                });
            }
        }
    }
}
</script>
@endpush
