<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRestricted ? 'Folder Privat' : ($currentFolder->name . ' — Public Repository') }} | Lab Informatika</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-lg font-bold text-slate-900">
                            {{ $isRestricted ? 'Akses Dibatasi' : $currentFolder->name }}
                        </h1>
                        @if(!$isRestricted)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                                Public View
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500">Laboratorium Informatika — Public Repository</p>
                </div>
            </div>

            @if(!$isRestricted)
                <div class="flex items-center space-x-2">
                    <div class="relative">
                        <input type="search" id="public-repo-search" placeholder="Cari folder atau file..."
                               class="pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-56 sm:w-64">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            @endif
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6">
        @if($isRestricted)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-12 text-center max-w-lg mx-auto mt-10">
                <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Folder Ini Bersifat Privat</h2>
                <p class="text-sm text-slate-500 mt-2">
                    Folder yang Anda akses tidak dipublikasikan untuk umum. Hubungi admin laboratorium jika Anda memerlukan akses.
                </p>
            </div>
        @else
            {{-- Breadcrumbs --}}
            @if(count($breadcrumbs) > 0)
                <nav class="mb-5" aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-1.5 text-xs">
                        @foreach($breadcrumbs as $idx => $crumb)
                            @if($idx > 0)
                                <li class="text-slate-400">/</li>
                            @endif
                            <li>
                                @if($loop->last)
                                    <span class="font-bold text-slate-800">{{ $crumb->name }}</span>
                                @else
                                    <a href="{{ route('repository.public.view', $crumb->id) }}"
                                       class="text-indigo-600 hover:text-indigo-800 hover:underline font-medium">
                                        {{ $crumb->name }}
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <p class="text-xs text-slate-500">
                        <strong class="text-slate-700">{{ $folders->count() }}</strong> folder,
                        <strong class="text-slate-700">{{ $files->count() }}</strong> file
                    </p>
                    <p class="text-xs text-slate-400">
                        Tips: Klik ganda (double-click) pada file untuk membuka di tab baru.
                    </p>
                </div>

                @if($folders->isEmpty() && $files->isEmpty())
                    <div class="py-16 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                        <p class="text-sm font-medium">Folder ini masih kosong.</p>
                    </div>
                @else
                    <div id="public-repo-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($folders as $folder)
                            <a href="{{ route('repository.public.view', $folder->id) }}"
                               data-name="{{ strtolower($folder->name) }}"
                               class="repo-entry group flex items-center space-x-3 p-4 rounded-xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/40 hover:shadow-sm transition">
                                <svg class="w-10 h-10 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                </svg>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-800 group-hover:text-indigo-700 truncate" title="{{ $folder->name }}">
                                        {{ $folder->name }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">Folder</p>
                                </div>
                            </a>
                        @endforeach

                        @foreach($files as $file)
                            <div data-name="{{ strtolower($file->original_name) }}"
                                 ondblclick="window.open('{{ route('repository.public.file.view', $file->id) }}', '_blank')"
                                 title="Double-click untuk membuka file di tab baru"
                                 class="repo-entry select-none cursor-pointer flex flex-col justify-between p-4 rounded-xl border border-slate-200 hover:border-indigo-400 hover:shadow-sm transition bg-white">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-10 h-10 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-800 truncate" title="{{ $file->original_name }}">
                                            {{ $file->original_name }}
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            {{ number_format($file->size / 1024, 1) }} KB · {{ $file->updated_at->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-end space-x-2 mt-4 pt-3 border-t border-slate-100">
                                    <a href="{{ route('repository.public.file.view', $file->id) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition">
                                        Lihat
                                    </a>
                                    <a href="{{ route('repository.public.file.download', $file->id) }}"
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition">
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </main>

    <script>
        const searchInput = document.getElementById('public-repo-search');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                document.querySelectorAll('.repo-entry').forEach(el => {
                    const name = el.dataset.name || '';
                    el.classList.toggle('hidden', q !== '' && !name.includes(q));
                });
            });
        }
    </script>
</body>
</html>
