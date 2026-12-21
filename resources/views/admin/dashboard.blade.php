@extends('layouts.admin')

@section('title', 'Dashboard')

@section('body')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-6">
        <div class="neu-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#F57E21]">Admin Overview</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#1A2D4A] mt-1">Welcome, {{ $name }}</h1>
                <p class="text-sm text-[#1A2D4A]/65 mt-0.5">Unit {{ $unit }}</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('admin.bookings') }}"
                    class="neu-btn-primary inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <span>Kelola Bookings</span>
                </a>
                <a href="{{ route('admin.items') }}"
                    class="neu-inset inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span>Inventory</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="{{ route('admin.repairs') }}"
                class="neu-card p-5 hover:-translate-y-0.5 transition-transform">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1A2D4A]/70">Perbaikan Menunggu</p>
                    <svg class="w-5 h-5 text-[#F57E21]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-[#1A2D4A] mt-3">{{ $helpdeskSummary['pending_repairs'] ?? 0 }}</p>
                <p class="text-xs text-[#1A2D4A]/60 mt-2">Lihat antrean perbaikan perangkat</p>
            </a>

            <a href="{{ route('admin.lab-issues.index') }}"
                class="neu-card p-5 hover:-translate-y-0.5 transition-transform">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1A2D4A]/70">Kendala Lab Open</p>
                    <svg class="w-5 h-5 text-[#F57E21]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-[#1A2D4A] mt-3">{{ $helpdeskSummary['open_issues'] ?? 0 }}</p>
                <p class="text-xs text-[#1A2D4A]/60 mt-2">AC, listrik, WiFi, software, layanan</p>
            </a>

            <a href="{{ route('admin.suggestions.index') }}"
                class="neu-card p-5 hover:-translate-y-0.5 transition-transform">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1A2D4A]/70">Saran Baru</p>
                    <svg class="w-5 h-5 text-[#F57E21]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-[#1A2D4A] mt-3">{{ $helpdeskSummary['submitted_suggestions'] ?? 0 }}</p>
                <p class="text-xs text-[#1A2D4A]/60 mt-2">Tinjau usulan fasilitas &amp; praktikum</p>
            </a>
        </div>

        <div class="neu-card p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#1A2D4A]/70 mb-4">Akses Cepat</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="{{ route('admin.labs') }}" class="neu-inset p-4 flex items-center gap-3 text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h6.75v6.75H3.75V4.5zm9.75 0h6.75v6.75H13.5V4.5zM3.75 13.5h6.75v6.75H3.75V13.5zm9.75 0h6.75v6.75H13.5V13.5z" />
                    </svg>
                    <span class="text-xs font-semibold">Laboratories</span>
                </a>
                <a href="{{ route('admin.sets') }}" class="neu-inset p-4 flex items-center gap-3 text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25" />
                    </svg>
                    <span class="text-xs font-semibold">Sets</span>
                </a>
                <a href="{{ route('schedule.index') }}" class="neu-inset p-4 flex items-center gap-3 text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <span class="text-xs font-semibold">Main Schedule</span>
                </a>
                <a href="{{ route('admin.funding') }}" class="neu-inset p-4 flex items-center gap-3 text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span class="text-xs font-semibold">Funding</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    document.getElementById('overview')?.classList.add('active');
</script>
@endsection
