@extends('layouts.admin')

@section('body')
    <div class="flex flex-col w-full py-4 shadow-md items-center justify-center mb-5">
        <h1 class="text-center text-4xl uppercase font-bold mb-2">Dashboard</h1>
    </div>

    <div class="max-w-7xl mx-auto px-6 space-y-6">
        <div>
            <div class="flex">
                <h1 class="font-bold text-xl">Welcome, {{ $name }}</h1>
            </div>
            <div>
                <h1 class="text-gray-400 font-bold text-sm">Dari Unit {{ $unit }}</h1>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.repairs') }}" class="block bg-white rounded-xl border border-red-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Perbaikan Menunggu</p>
                <p class="text-3xl font-bold text-red-700 mt-2">{{ $helpdeskSummary['pending_repairs'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Lihat antrean perbaikan perangkat</p>
            </a>

            <a href="{{ route('admin.lab-issues.index') }}" class="block bg-white rounded-xl border border-amber-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Kendala Lab Open</p>
                <p class="text-3xl font-bold text-amber-700 mt-2">{{ $helpdeskSummary['open_issues'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">AC, listrik, WiFi, software, layanan</p>
            </a>

            <a href="{{ route('admin.suggestions.index') }}" class="block bg-white rounded-xl border border-emerald-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Saran Baru</p>
                <p class="text-3xl font-bold text-emerald-700 mt-2">{{ $helpdeskSummary['submitted_suggestions'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Tinjau usulan fasilitas & praktikum</p>
            </a>
        </div>
    </div>
@endsection

@section('script')
<script>
    document.getElementById('overview')?.classList.add('bg-slate-100', 'active');
</script>
@endsection
