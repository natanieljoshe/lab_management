@extends('layouts.user')

@section('title', 'Riwayat Pengajuan Helpdesk')

@section('style')
    @include('user.partials.helpdesk-theme')
    <style>
        .hx-page::before { height: 100%; }
        .hidden-card { display: none !important; }

        /* ============================================================
           HEADER
           ============================================================ */
        .hx-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 32px; flex-wrap: wrap; position: relative; }
        .hx-head .hx-title { margin-bottom: 22px; }

        /* ============================================================
           RINGKASAN
           ============================================================ */
        .hx-stats { display: grid; grid-template-columns: repeat(4, 1fr); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); margin-bottom: 64px; }
        .hx-stat { padding: 30px 32px; }
        .hx-stat + .hx-stat { border-left: 1px solid var(--line); }
        .hx-stat-label { font-size: .64rem; font-weight: 700; letter-spacing: .26em; text-transform: uppercase; color: var(--clr-muted); }
        .hx-stat-num { margin-top: 14px; font-family: var(--serif); font-weight: 500; font-size: 3.6rem; line-height: 1; color: var(--clr-navy); }
        .hx-stat-num.is-orange { color: var(--clr-orange); }
        .hx-stat-num.is-ok { color: var(--ok); }

        /* ============================================================
           TAB
           ============================================================ */
        .hx-tabs { display: flex; gap: 44px; border-bottom: 1px solid var(--line); margin-bottom: 36px; }
        .hx-tab {
            position: relative; display: inline-flex; align-items: center; gap: 12px; padding: 0 0 18px; background: none; border: 0; cursor: pointer;
            font-family: var(--sans); font-size: .7rem; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--clr-muted);
            transition: color .4s var(--ease);
        }
        .hx-tab::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px; background: var(--clr-orange);
            transform: scaleX(0); transform-origin: right; transition: transform .6s var(--ease-io);
        }
        .hx-tab:hover { color: var(--clr-navy); }
        .hx-tab.is-active { color: var(--clr-navy); }
        .hx-tab.is-active::after { transform: scaleX(1); transform-origin: left; }
        .hx-tab i { color: var(--clr-orange); }
        .hx-tab .count { font-family: var(--serif); font-style: italic; font-size: 1.15rem; letter-spacing: 0; color: var(--clr-orange); font-weight: 600; }

        /* ============================================================
           FILTER
           ============================================================ */
        .hx-filter { display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; margin-bottom: 44px; }
        .hx-search { position: relative; flex: 1; min-width: 260px; max-width: 520px; }
        .hx-search i { position: absolute; left: 0; top: 50%; transform: translateY(-50%); color: var(--clr-orange); font-size: .85rem; }
        .hx-search .form-input { padding-left: 28px; }

        /* ============================================================
           KARTU
           ============================================================ */
        .hx-list { display: grid; gap: 32px; }
        .hx-card { background: var(--panel); border: 1px solid var(--line); box-shadow: 0 40px 80px -64px rgba(26, 45, 74, .5); }
        .hx-card-head { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; padding: 24px 32px; border-bottom: 1px solid var(--line); }
        .hx-card-id { display: flex; align-items: center; gap: 18px; min-width: 0; }
        .hx-card-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid var(--line); color: var(--clr-orange); font-size: 1.05rem; }
        .hx-card-icon.is-bad { color: var(--danger); }
        .hx-card-icon.is-ok { color: var(--ok); }
        .hx-card-title { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 14px; }
        .hx-card-name { font-family: var(--serif); font-weight: 600; font-size: 1.55rem; line-height: 1.1; color: var(--clr-navy); }
        .hx-meta { margin-top: 6px; font-size: .74rem; color: var(--clr-muted); }
        .hx-meta i { margin-right: 6px; color: var(--clr-orange); }
        .hx-period { font-size: .64rem; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--clr-muted); }
        .hx-period strong { margin-left: 8px; font-family: var(--serif); font-size: 1.15rem; letter-spacing: 0; text-transform: none; color: var(--clr-navy); }

        .hx-card-body { padding: 32px; }
        .hx-split { display: grid; grid-template-columns: 1fr 270px; gap: 36px; align-items: start; }
        .hx-rows { display: grid; gap: 16px; min-width: 0; }

        .hx-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; padding: 22px 24px; border: 1px solid var(--line); background: rgba(255, 255, 255, .55); }
        .hx-row-main { flex: 1; min-width: 0; }
        .hx-row-title { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .hx-row-name { font-family: var(--serif); font-weight: 600; font-size: 1.3rem; line-height: 1.15; color: var(--clr-navy); }
        .hx-sn { margin-top: 6px; font-size: .72rem; color: var(--clr-muted); }
        .hx-issue { margin-top: 16px; padding: 12px 16px; border-left: 2px solid var(--clr-orange); background: rgba(245, 126, 33, .07); font-size: .84rem; line-height: 1.7; color: var(--clr-navy); }
        .hx-issue b, .hx-note b { display: block; margin-bottom: 3px; font-size: .6rem; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--clr-orange); }
        .hx-note { margin-top: 10px; padding: 12px 16px; border-left: 2px solid var(--clr-navy); background: rgba(26, 45, 74, .05); font-size: .84rem; line-height: 1.7; color: var(--clr-navy); }
        .hx-note b { color: var(--clr-navy); }
        .hx-row-side { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; flex-shrink: 0; }
        .hx-date { font-size: .7rem; color: var(--clr-muted); }

        .hx-summary { position: relative; overflow: hidden; background: var(--clr-navy); color: var(--clr-bg); padding: 28px 26px; }
        .hx-summary h4 { font-size: .62rem; font-weight: 700; letter-spacing: .28em; text-transform: uppercase; color: var(--clr-orange); margin-bottom: 20px; }
        .hx-summary dl { margin: 0; }
        .hx-summary dt { font-size: .64rem; letter-spacing: .18em; text-transform: uppercase; color: rgba(251, 250, 245, .6); }
        .hx-summary dd { margin: 6px 0 0; font-family: var(--serif); font-size: 1.6rem; line-height: 1.1; font-weight: 500; color: var(--clr-bg); }
        .hx-summary div + div { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--line-light); }

        /* Feedback */
        .hx-subject { font-family: var(--serif); font-weight: 600; font-size: 1.8rem; line-height: 1.1; color: var(--clr-navy); }
        .hx-desc-text { margin-top: 12px; font-size: .92rem; line-height: 1.85; color: var(--clr-muted); white-space: pre-line; }
        .hx-card-foot { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-top: 26px; padding-top: 22px; border-top: 1px solid var(--line); }
        .hx-loc { font-size: .78rem; color: var(--clr-muted); }
        .hx-loc i { margin-right: 8px; color: var(--clr-orange); }
        .hx-loc strong { color: var(--clr-navy); font-weight: 700; }

        /* Kosong */
        .hx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 88px 24px; border: 1px dashed var(--line); background: rgba(255, 255, 255, .4); }
        .hx-empty-icon { font-size: 3.4rem; color: transparent; -webkit-text-stroke: 1px var(--clr-navy); margin-bottom: 26px; }
        .hx-empty-icon i { color: var(--clr-orange); font-size: 2.6rem; -webkit-text-stroke: 0; }
        .hx-empty h3 { font-family: var(--serif); font-weight: 500; font-size: 2.1rem; line-height: 1.1; color: var(--clr-navy); }
        .hx-empty p { margin: 14px auto 32px; max-width: 420px; font-size: .92rem; line-height: 1.8; color: var(--clr-muted); }

        /* ============================================================
           MODAL
           ============================================================ */
        .hx-modal { position: fixed; inset: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; padding: 24px; font-family: var(--sans); }
        .hx-modal *, .hx-modal *::before, .hx-modal *::after { box-sizing: border-box; }
        .hx-modal h3, .hx-modal h4, .hx-modal p { margin: 0; }
        .hx-modal-bg { position: absolute; inset: 0; background: rgba(26, 45, 74, .62); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
        .hx-modal-panel {
            position: relative; width: 100%; max-width: 660px; max-height: 92vh; display: flex; flex-direction: column;
            background: #FBFAF5; border: 1px solid var(--line); box-shadow: 0 60px 100px -40px rgba(0, 0, 0, .55); color: var(--clr-navy);
            animation: hx-clip .85s var(--ease-io) both;
        }
        .hx-modal-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; padding: 28px 32px 24px; border-bottom: 1px solid var(--line); }
        .hx-modal-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        #modal-title { font-family: var(--serif); font-weight: 600; font-size: 1.9rem; line-height: 1.1; color: var(--clr-navy); }
        .hx-modal-meta { margin-top: 10px; font-size: .74rem; color: var(--clr-muted); }
        .hx-modal-meta .sep { margin: 0 8px; color: var(--clr-orange); }
        .hx-close {
            position: relative; width: 42px; height: 42px; flex-shrink: 0; overflow: hidden; isolation: isolate; cursor: pointer;
            border: 1px solid var(--line); background: transparent; color: var(--clr-navy); transition: color .5s var(--ease), border-color .5s var(--ease);
        }
        .hx-close::before { content: ''; position: absolute; inset: 0; z-index: -1; background: var(--clr-navy); transform: translateY(101%); transition: transform .6s var(--ease-io); }
        .hx-close:hover { color: var(--clr-bg); border-color: var(--clr-navy); }
        .hx-close:hover::before { transform: translateY(0); }
        .hx-modal-body { padding: 28px 32px; overflow-y: auto; display: grid; gap: 32px; }
        .hx-box { padding: 20px 22px; border: 1px solid var(--line); background: rgba(26, 45, 74, .03); }
        .hx-box h4 { margin-bottom: 10px; font-size: .62rem; font-weight: 700; letter-spacing: .28em; text-transform: uppercase; color: var(--clr-orange); }
        #modal-description { font-size: .92rem; line-height: 1.85; color: var(--clr-navy); white-space: pre-line; }
        .hx-resp-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 20px; }
        .hx-resp-head h4 { font-family: var(--serif); font-weight: 600; font-size: 1.5rem; line-height: 1.1; }
        .hx-resp-head p { margin-top: 4px; font-size: .76rem; color: var(--clr-muted); }
        #modal-response-count { font-size: .62rem; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--clr-orange); }

        #modal-responses-container { position: relative; display: grid; gap: 14px; padding-left: 24px; }
        #modal-responses-container::before { content: ''; position: absolute; left: 4px; top: 8px; bottom: 8px; width: 1px; background: var(--line); }
        .response-entry { position: relative; padding: 18px 20px; border: 1px solid var(--line); background: #fff; animation: hx-in .7s var(--ease) both; }
        .response-entry::before { content: ''; position: absolute; left: -24px; top: 24px; width: 9px; height: 9px; background: var(--clr-orange); transform: rotate(45deg); box-shadow: 0 0 0 4px #FBFAF5; }
        .response-entry header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 6px 16px; margin-bottom: 10px; }
        .response-entry .who { font-weight: 700; font-size: .82rem; color: var(--clr-navy); }
        .response-entry .who span { margin-left: 8px; font-family: var(--serif); font-style: italic; font-weight: 500; font-size: 1rem; color: var(--clr-orange); }
        .response-entry time { font-size: .7rem; color: var(--clr-muted); }
        .response-entry p { font-size: .9rem; line-height: 1.8; color: var(--clr-navy); white-space: pre-line; }
        .response-empty { padding: 36px 20px; text-align: center; border: 1px dashed var(--line); font-size: .86rem; line-height: 1.8; color: var(--clr-muted); background: rgba(26, 45, 74, .03); }
        .response-empty i { display: block; margin-bottom: 12px; font-size: 1.4rem; color: var(--clr-orange); }
        .hx-modal-foot { display: flex; justify-content: flex-end; padding: 18px 32px; border-top: 1px solid var(--line); }

        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 899px) {
            .hx-split { grid-template-columns: 1fr; }
            .hx-stats { margin-bottom: 48px; }
        }
        @media (max-width: 639px) {
            .hx-stats { grid-template-columns: 1fr; }
            .hx-stat + .hx-stat { border-left: 0; border-top: 1px solid var(--line); }
            .hx-stat { padding: 22px 4px; }
            .hx-stat-num { font-size: 3rem; }
            .hx-tabs { gap: 26px; overflow-x: auto; }
            .hx-tab { white-space: nowrap; }
            .hx-card-head, .hx-card-body { padding: 22px 20px; }
            .hx-row { flex-direction: column; padding: 20px 18px; }
            .hx-row-side { align-items: flex-start; flex-direction: row; flex-wrap: wrap; align-items: center; }
            .hx-subject { font-size: 1.5rem; }
            .hx-modal { padding: 12px; }
            .hx-modal-head, .hx-modal-body, .hx-modal-foot { padding-left: 20px; padding-right: 20px; }
            .hx-hide-sm { display: none; }
        }
    </style>
@endsection

@section('body')
    @include('user.partials.navbar')

    <div class="hx-page">
      <div class="hx-wrap">

        {{-- Page Header --}}
        <header class="hx-hero hx-head" data-reveal>
            <div class="hx-ghost" aria-hidden="true">Riwayat</div>
            <div style="position:relative;">
                <div class="hx-eyebrow hx-fade">Pusat bantuan laboratorium</div>
                <h1 class="hx-display hx-title">
                    <span class="hx-mask" style="--d:.05s"><span>Riwayat</span></span>
                    <span class="hx-mask" style="--d:.17s"><span><em>laporan</em></span></span>
                </h1>
                <p class="hx-lead hx-fade" style="--d:.4s">Pantau status laporan dan tanggapan tim laboratorium.</p>
            </div>
            <a href="{{ route('user.helpdesk.index') }}" class="hx-btn hx-fade" style="--d:.55s;position:relative;">
                <i class="fa-solid fa-plus"></i>
                <span class="hx-hide-sm">Buat Laporan Baru</span>
                <span class="hx-show-sm" style="display:none;">Lapor</span>
            </a>
        </header>

        @php
            $allRepairPivots = $repairs->flatMap(fn ($r) => $r->items->concat($r->components)->map(fn ($d) => $d->pivot));
            $pendingCount = $allRepairPivots->filter(fn ($p) => $p->statusEnum() === \App\Enums\RepairStatus::PENDING)->count()
                + $labIssues->filter(fn ($i) => $i->status === \App\Enums\IssueStatus::OPEN)->count()
                + $suggestions->filter(fn ($s) => $s->status === \App\Enums\SuggestionStatus::SUBMITTED)->count();
            $inProgressCount = $allRepairPivots->filter(fn ($p) => in_array($p->statusEnum(), [\App\Enums\RepairStatus::IN_PROGRESS, \App\Enums\RepairStatus::WAITING_EXTERNAL], true))->count()
                + $labIssues->filter(fn ($i) => in_array($i->status, [\App\Enums\IssueStatus::IN_PROGRESS, \App\Enums\IssueStatus::WAITING_EXTERNAL], true))->count()
                + $suggestions->filter(fn ($s) => $s->status === \App\Enums\SuggestionStatus::UNDER_REVIEW)->count();
            $resolvedCount = $allRepairPivots->filter(fn ($p) => $p->statusEnum() === \App\Enums\RepairStatus::FIXED)->count()
                + $labIssues->filter(fn ($i) => in_array($i->status, [\App\Enums\IssueStatus::RESOLVED, \App\Enums\IssueStatus::CLOSED], true))->count()
                + $suggestions->filter(fn ($s) => in_array($s->status, [\App\Enums\SuggestionStatus::ACCEPTED, \App\Enums\SuggestionStatus::IMPLEMENTED], true))->count();
            $totalReports = $repairs->count() + $labIssues->count() + $suggestions->count();
        @endphp

        {{-- Summary --}}
        <div class="hx-stats hx-fade" data-reveal>
            <div class="hx-stat"><p class="hx-stat-label">Total tiket</p><p class="hx-stat-num">{{ $totalReports }}</p></div>
            <div class="hx-stat"><p class="hx-stat-label">Menunggu</p><p class="hx-stat-num">{{ $pendingCount }}</p></div>
            <div class="hx-stat"><p class="hx-stat-label">Sedang diproses</p><p class="hx-stat-num is-orange">{{ $inProgressCount }}</p></div>
            <div class="hx-stat"><p class="hx-stat-label">Selesai / Diterima</p><p class="hx-stat-num is-ok">{{ $resolvedCount }}</p></div>
        </div>

        {{-- Tab Selector --}}
        <div class="hx-tabs hx-fade" data-reveal>
            <button type="button" onclick="switchHistTab('repair')" id="tab-btn-repair-hist" class="hx-tab is-active">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <span>Perbaikan Perangkat</span>
                <span class="count">{{ $repairs->count() }}</span>
            </button>
            <button type="button" onclick="switchHistTab('issue')" id="tab-btn-issue-hist" class="hx-tab">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Kendala Lab</span>
                <span class="count">{{ $labIssues->count() }}</span>
            </button>
            <button type="button" onclick="switchHistTab('suggestion')" id="tab-btn-suggestion-hist" class="hx-tab">
                <i class="fa-solid fa-lightbulb"></i>
                <span>Kotak Saran</span>
                <span class="count">{{ $suggestions->count() }}</span>
            </button>
        </div>

        {{-- Filter Bar --}}
        <div class="hx-filter hx-fade" data-reveal>
            <div class="hx-search">
                <i class="fa-solid fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari tiket, nama barang, atau uraian..."
                    class="form-input" onkeyup="applyFilters()">
            </div>
            <button type="button" onclick="resetFilters()" class="hx-link danger">Reset Filter</button>
        </div>

        {{-- ========================================================= --}}
        {{-- PANE 1: RIWAYAT PERBAIKAN BARANG (REPAIR)               --}}
        {{-- ========================================================= --}}
        <div id="tab-pane-repair-hist">
            @if ($repairs->isEmpty())
                <div class="hx-empty hx-fade" data-reveal>
                    <div class="hx-empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                    <h3>Belum ada riwayat perbaikan</h3>
                    <p>Anda belum pernah mengajukan laporan perbaikan perangkat lab.</p>
                    <a href="{{ route('user.helpdesk.index') }}" class="hx-btn">
                        <span>Laporkan Kerusakan Sekarang</span>
                        <i class="fa-solid fa-arrow-right-long arrow"></i>
                    </a>
                </div>
            @else
                <div class="hx-list" id="repairList">
                    @foreach ($repairs as $repair)
                        @php
                            $allItems = $repair->items;
                            $allComps = $repair->components;
                            $allDevices = $allItems->map(fn ($i) => ['device' => $i, 'is_component' => false])
                                ->concat($allComps->map(fn ($c) => ['device' => $c, 'is_component' => true]));
                            $totalCount = $allDevices->count();
                            $doneCount = $allDevices->filter(fn ($entry) => in_array($entry['device']->pivot->statusEnum(), [\App\Enums\RepairStatus::FIXED, \App\Enums\RepairStatus::UNREPAIRABLE, \App\Enums\RepairStatus::CANCELLED], true))->count();
                            $ticketCode = $repair->ticket_code ?: $repair->name;
                            $searchTerms = strtolower($ticketCode . ' ' . $repair->name . ' ' . $allItems->pluck('name')->join(' ') . ' ' . $allComps->pluck('name')->join(' ') . ' ' . $allItems->pluck('serial_code')->join(' ') . ' ' . $allComps->pluck('serial_code')->join(' '));
                        @endphp
                        <div class="hx-card repair-card hx-fade" data-reveal style="--d: {{ min($loop->index, 5) * 0.08 }}s"
                            data-search="{{ $searchTerms }}">
                            {{-- Card Header --}}
                            <div class="hx-card-head">
                                <div class="hx-card-id">
                                    <div class="hx-card-icon">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </div>
                                    <div>
                                        <div class="hx-card-title">
                                            <span class="hx-card-name hx-mono">{{ $ticketCode }}</span>
                                            <span class="hx-tag hx-tag--orange">{{ $totalCount }} Perangkat</span>
                                            <span class="hx-tag {{ $doneCount === $totalCount && $totalCount > 0 ? 'hx-tag--ok' : 'hx-tag--mute' }}">{{ $doneCount }}/{{ $totalCount }} selesai</span>
                                        </div>
                                        <p class="hx-meta">
                                            <i class="fa-regular fa-clock"></i>{{ $repair->created_at->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="hx-period">
                                    Periode <strong>{{ $repair->period->academic_year ?? '-' }}</strong>
                                </div>
                            </div>

                            {{-- Card Body: Device List --}}
                            <div class="hx-card-body">
                                <div class="hx-split">
                                    <div class="hx-rows">
                                @foreach ($allDevices as $entry)
                                    @php
                                        $device = $entry['device'];
                                        $isComp = $entry['is_component'];
                                        $pivot = $device->pivot;
                                        $statusEnum = $pivot->statusEnum();
                                        $fallbackLoc = $isComp
                                            ? ($device->item?->desk ? 'Meja ' . $device->item->desk->location : ($device->item?->lab?->name ?? $device->lab?->name ?? 'Storage Lab'))
                                            : ($device->desk ? 'Meja ' . $device->desk->location : ($device->lab?->name ?? 'Storage Lab'));
                                        $locationText = $pivot->location_snapshot ?: $fallbackLoc;
                                        $externalTarget = $pivot->externalTargetLabel();
                                        $badgeClass = match ($statusEnum) {
                                            \App\Enums\RepairStatus::FIXED => 'hx-tag--ok',
                                            \App\Enums\RepairStatus::UNREPAIRABLE => 'hx-tag--bad',
                                            \App\Enums\RepairStatus::IN_PROGRESS, \App\Enums\RepairStatus::WAITING_EXTERNAL => 'hx-tag--orange',
                                            default => 'hx-tag--mute',
                                        };
                                        $badgeLabel = $statusEnum === \App\Enums\RepairStatus::WAITING_EXTERNAL && $externalTarget
                                            ? 'Diteruskan ke ' . $externalTarget
                                            : $statusEnum->userLabel();
                                    @endphp
                                    <div class="hx-row">
                                        <div class="hx-row-main">
                                            <div class="hx-row-title">
                                                <span class="hx-row-name">{{ $device->name }}</span>
                                                <span class="hx-tag {{ $isComp ? 'hx-tag--orange' : '' }}">
                                                    {{ $isComp ? 'Komponen: ' : '' }}{{ $device->type->name ?? ($isComp ? 'Komponen' : 'Item') }}
                                                </span>
                                                <span class="hx-tag hx-tag--mute">{{ $locationText }}</span>
                                            </div>
                                            <p class="hx-sn hx-mono">SN: {{ $device->serial_code ?? '-' }}</p>
                                            <div class="hx-issue">
                                                <b>Kendala</b>{{ $pivot->issue_description }}
                                            </div>
                                            @if ($pivot->attachment_path)
                                                <div style="margin-top:8px;">
                                                    <a href="{{ asset('storage/' . $pivot->attachment_path) }}" target="_blank" rel="noopener" class="hx-link">
                                                        Lihat Foto Lampiran
                                                    </a>
                                                </div>
                                            @endif
                                            @if ($pivot->repair_notes)
                                                <div class="hx-note">
                                                    <b><i class="fa-solid fa-wrench" style="margin-right:6px;color:var(--clr-orange);"></i>Catatan Teknisi</b>{{ $pivot->repair_notes }}
                                                </div>
                                            @endif
                                            @if ($pivot->resolution_reason)
                                                <div class="hx-note">
                                                    <b>Alasan Pembatalan / Penolakan</b>{{ $pivot->resolution_reason }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="hx-row-side">
                                            <span class="hx-tag {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                            @if ($pivot->started_at)
                                                <span class="hx-date">Mulai: {{ \Carbon\Carbon::parse($pivot->started_at)->translatedFormat('d M Y, H:i') }}</span>
                                            @endif
                                            @if ($pivot->completed_at)
                                                <span class="hx-date">Selesai: {{ \Carbon\Carbon::parse($pivot->completed_at)->translatedFormat('d M Y, H:i') }}</span>
                                            @endif
                                            @if ($statusEnum === \App\Enums\RepairStatus::PENDING)
                                                <button type="button"
                                                    onclick="cancelRepairItem('{{ $repair->id }}', '{{ $pivot->id }}', '{{ addslashes($device->name) }}')"
                                                    class="hx-link danger" style="margin-top:6px;">
                                                    Batalkan Laporan
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                    </div>

                                    <aside class="hx-summary">
                                        <h4>Ringkasan Laporan</h4>
                                        <dl>
                                            <div>
                                                <dt>Perangkat dilaporkan</dt>
                                                <dd>{{ $totalCount }} perangkat</dd>
                                            </div>
                                            <div>
                                                <dt>Progres</dt>
                                                <dd>{{ $doneCount }}/{{ $totalCount }} selesai</dd>
                                            </div>
                                            <div>
                                                <dt>Periode</dt>
                                                <dd>{{ $repair->period->academic_year ?? '-' }}</dd>
                                            </div>
                                        </dl>
                                    </aside>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ========================================================= --}}
        {{-- PANE 2: RIWAYAT KENDALA LAB (NON-ASET)                    --}}
        {{-- ========================================================= --}}
        <div id="tab-pane-issue-hist" class="hidden">
            @if ($labIssues->isEmpty())
                <div class="hx-empty hx-fade" data-reveal>
                    <div class="hx-empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                    <h3>Belum ada laporan kendala lab</h3>
                    <p>Laporkan kendala AC, listrik, WiFi, software, atau layanan lab di sini.</p>
                    <a href="{{ route('user.helpdesk.index') }}?tab=issue" class="hx-btn">
                        <span>Laporkan Kendala Lab</span>
                        <i class="fa-solid fa-arrow-right-long arrow"></i>
                    </a>
                </div>
            @else
                <div class="hx-list" id="issueList">
                    @foreach ($labIssues as $issue)
                        @php
                            $badgeClass = match ($issue->status) {
                                \App\Enums\IssueStatus::RESOLVED, \App\Enums\IssueStatus::CLOSED => 'hx-tag--ok',
                                \App\Enums\IssueStatus::IN_PROGRESS, \App\Enums\IssueStatus::WAITING_EXTERNAL => 'hx-tag--orange',
                                \App\Enums\IssueStatus::REJECTED => 'hx-tag--bad',
                                default => 'hx-tag--mute',
                            };
                            $badgeText = ($issue->status === \App\Enums\IssueStatus::WAITING_EXTERNAL && $issue->external_target)
                                ? 'Diteruskan ke ' . $issue->external_target->label()
                                : ($issue->status?->userLabel() ?? '-');
                            $searchTerms = strtolower($issue->ticket_code . ' ' . $issue->subject . ' ' . $issue->description . ' ' . ($issue->lab?->name ?? 'umum'));
                        @endphp
                        <div class="hx-card issue-card hx-fade" data-reveal style="--d: {{ min($loop->index, 5) * 0.08 }}s"
                            data-search="{{ $searchTerms }}">
                            <div class="hx-card-head">
                                <div class="hx-card-id">
                                    <div class="hx-card-icon is-bad">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                    <div>
                                        <div class="hx-card-title">
                                            <span class="hx-tag hx-tag--solid hx-mono">{{ $issue->ticket_code }}</span>
                                            <span class="hx-tag">{{ $issue->category?->shortLabel() ?? 'Lainnya' }}</span>
                                            @if ($issue->is_anonymous)
                                                <span class="hx-tag hx-tag--mute">Anonim</span>
                                            @endif
                                        </div>
                                        <p class="hx-meta">
                                            <i class="fa-regular fa-clock"></i>{{ $issue->created_at?->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <span class="hx-tag {{ $badgeClass }}">{{ $badgeText }}</span>
                            </div>

                            <div class="hx-card-body">
                                <h4 class="hx-subject">{{ $issue->subject }}</h4>
                                <p class="hx-desc-text">{{ $issue->description }}</p>
                                @if ($issue->rejection_reason)
                                    <div class="hx-note"><b>Alasan Penolakan</b>{{ $issue->rejection_reason }}</div>
                                @endif
                                @if ($issue->attachment_path)
                                    <div style="margin-top:12px;">
                                        <a href="{{ asset('storage/' . $issue->attachment_path) }}" target="_blank" rel="noopener" class="hx-link">Lihat Foto Lampiran</a>
                                    </div>
                                @endif

                                <div class="hx-card-foot">
                                    <div class="hx-loc">
                                        <i class="fa-solid fa-location-dot"></i>
                                        Lokasi: <strong>{{ $issue->lab?->name ?? 'Fasilitas Umum' }}{{ $issue->location_note ? ' - ' . $issue->location_note : '' }}</strong>
                                    </div>

                                    <button type="button" onclick="openIssueDetail('{{ $issue->id }}')" class="hx-btn sm">
                                        <i class="fa-solid fa-comments"></i>
                                        <span>Detail &amp; Balasan ({{ $issue->publicResponses->count() }})</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ========================================================= --}}
        {{-- PANE 3: RIWAYAT KOTAK SARAN (SUGGESTIONS)                 --}}
        {{-- ========================================================= --}}
        <div id="tab-pane-suggestion-hist" class="hidden">
            @if ($suggestions->isEmpty())
                <div class="hx-empty hx-fade" data-reveal>
                    <div class="hx-empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                    <h3>Belum ada saran yang dikirim</h3>
                    <p>Punya usulan software baru, fasilitas, atau aturan praktikum?</p>
                    <a href="{{ route('user.helpdesk.index') }}?tab=suggestion" class="hx-btn">
                        <span>Kirim Saran Sekarang</span>
                        <i class="fa-solid fa-arrow-right-long arrow"></i>
                    </a>
                </div>
            @else
                <div class="hx-list" id="suggestionList">
                    @foreach ($suggestions as $sugg)
                        @php
                            $sBadge = match ($sugg->status) {
                                \App\Enums\SuggestionStatus::ACCEPTED, \App\Enums\SuggestionStatus::IMPLEMENTED => 'hx-tag--ok',
                                \App\Enums\SuggestionStatus::UNDER_REVIEW => 'hx-tag--orange',
                                \App\Enums\SuggestionStatus::DECLINED => 'hx-tag--bad',
                                default => 'hx-tag--mute',
                            };
                            $searchTerms = strtolower($sugg->ticket_code . ' ' . $sugg->title . ' ' . $sugg->description . ' ' . ($sugg->lab?->name ?? 'semua lab'));
                        @endphp
                        <div class="hx-card suggestion-card hx-fade" data-reveal style="--d: {{ min($loop->index, 5) * 0.08 }}s"
                            data-search="{{ $searchTerms }}">
                            <div class="hx-card-head">
                                <div class="hx-card-id">
                                    <div class="hx-card-icon is-ok">
                                        <i class="fa-solid fa-lightbulb"></i>
                                    </div>
                                    <div>
                                        <div class="hx-card-title">
                                            <span class="hx-tag hx-tag--solid hx-mono">{{ $sugg->ticket_code }}</span>
                                            <span class="hx-tag">{{ $sugg->category?->label() ?? 'Lainnya' }}</span>
                                        </div>
                                        <p class="hx-meta">
                                            <i class="fa-regular fa-clock"></i>{{ $sugg->created_at?->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <span class="hx-tag {{ $sBadge }}">{{ $sugg->status?->label() }}</span>
                            </div>

                            <div class="hx-card-body">
                                <h4 class="hx-subject">{{ $sugg->title }}</h4>
                                <p class="hx-desc-text">{{ $sugg->description }}</p>
                                @if ($sugg->attachment_path)
                                    <div style="margin-top:12px;">
                                        <a href="{{ asset('storage/' . $sugg->attachment_path) }}" target="_blank" rel="noopener" class="hx-link">Lihat Foto Lampiran</a>
                                    </div>
                                @endif
                                @if ($sugg->admin_response)
                                    <div class="hx-note">
                                        <b>Tanggapan Resmi Lab {{ $sugg->reviewer ? '(' . $sugg->reviewer->name . ')' : '' }}</b>
                                        {{ $sugg->admin_response }}
                                    </div>
                                @endif
                                <div class="hx-card-foot">
                                    <div class="hx-loc">
                                        <i class="fa-solid fa-location-dot"></i>
                                        Lab: <strong>{{ $sugg->lab?->name ?? 'Semua Lab' }}</strong>
                                    </div>
                                    @if ($sugg->reviewed_at)
                                        <span class="hx-date">Ditinjau: {{ $sugg->reviewed_at->translatedFormat('d M Y, H:i') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

      </div>
    </div>

    {{-- MODAL DETAIL & BALASAN DUA ARAH KENDALA LAB --}}
    <div id="issueDetailModal" class="hx-modal hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="hx-modal-bg" onclick="closeIssueDetail()"></div>

        <div class="hx-modal-panel">
            <div class="hx-modal-head">
                <div style="min-width:0;">
                    <div class="hx-modal-tags">
                        <span id="modal-ticket-badge" class="hx-tag hx-tag--solid hx-mono">IS-000000</span>
                        <span id="modal-type-badge" class="hx-tag">Kategori</span>
                        <span id="modal-status-badge" class="hx-tag">Open</span>
                    </div>
                    <h3 id="modal-title">Subjek Kendala</h3>
                    <p class="hx-modal-meta">
                        <span id="modal-lab-info">Lab</span>
                        <span class="sep">◆</span>
                        <span id="modal-created-at">Tanggal</span>
                    </p>
                </div>
                <button type="button" onclick="closeIssueDetail()" aria-label="Tutup detail kendala" class="hx-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="hx-modal-body">
                <section class="hx-box">
                    <h4>Uraian kendala</h4>
                    <p id="modal-description"></p>
                    <div id="modal-rejection-box" class="hidden" style="margin-top:12px;padding-top:12px;border-top:1px solid var(--line);font-size:.84rem;color:var(--danger);">
                        <strong>Alasan penolakan:</strong> <span id="modal-rejection-text"></span>
                    </div>
                </section>

                <section>
                    <div class="hx-resp-head">
                        <div>
                            <h4>Percakapan</h4>
                            <p>Balasan dua arah antara Anda dan staf laboratorium.</p>
                        </div>
                        <span id="modal-response-count">0 balasan</span>
                    </div>
                    <div id="modal-responses-container"></div>
                </section>

                <div id="modal-resolved-callout" class="hidden hx-note" style="margin-top:0;">
                    <b>Tindak lanjut diperlukan</b>
                    Staf lab menandai kendala ini sudah selesai. Klik <strong>Konfirmasi Selesai &amp; Tutup</strong> jika masalah sudah teratasi, atau kirim balasan di bawah untuk membuka kembali tiket.
                </div>

                <form id="user-issue-reply-form" class="hidden" style="display:grid;gap:12px;padding-top:16px;border-top:1px solid var(--line);">
                    <label for="user-reply-message" class="hx-label" style="margin:0;">Kirim Balasan Lanjutan</label>
                    <textarea id="user-reply-message" rows="3" maxlength="3000" required class="form-input"
                        placeholder="Tambahkan informasi atau beri tahu jika kendala belum teratasi..."></textarea>
                    <div style="display:flex;justify-content:flex-end;">
                        <button type="submit" class="hx-btn sm"><span>Kirim Balasan</span></button>
                    </div>
                </form>
            </div>

            <div class="hx-modal-foot" style="justify-content:flex-end;gap:12px;flex-wrap:wrap;">
                <button type="button" id="btn-confirm-close-issue" onclick="confirmCloseIssue()" class="hidden hx-btn sm">
                    <span>Konfirmasi Selesai &amp; Tutup</span>
                </button>
                <button type="button" onclick="closeIssueDetail()" class="hx-btn ghost sm"><span>Tutup</span></button>
            </div>
        </div>
    </div>
    @include('user.partials.footer')
@endsection

@section('script')
<script>
    let currentTab = 'repair';
    let currentIssueId = null;
    let issueModalPreviousOverflow = '';

    // Tombol "Lapor" versi mobile
    (function () {
        if (window.matchMedia('(max-width: 639px)').matches) {
            const s = document.querySelector('.hx-show-sm');
            if (s) s.style.display = 'inline';
        }
    })();

    function switchHistTab(tab) {
        currentTab = tab;
        ['repair', 'issue', 'suggestion'].forEach(t => {
            document.getElementById(`tab-btn-${t}-hist`)?.classList.toggle('is-active', t === tab);
            document.getElementById(`tab-pane-${t}-hist`)?.classList.toggle('hidden', t !== tab);
        });
        applyFilters();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const tabParam = new URLSearchParams(window.location.search).get('tab');
        if (tabParam === 'issue' || tabParam === 'suggestion' || tabParam === 'repair') {
            switchHistTab(tabParam);
        }

        document.getElementById('user-issue-reply-form')?.addEventListener('submit', async e => {
            e.preventDefault();
            if (!currentIssueId) return;
            const message = document.getElementById('user-reply-message').value.trim();
            if (!message) return;

            try {
                Swal.fire({ title: 'Mengirim balasan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                const res = await fetch(`/helpdesk/issue/${currentIssueId}/reply`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message }),
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal mengirim balasan.');

                Swal.fire({ icon: 'success', title: 'Terkirim', text: data.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        });
    });

    function applyFilters() {
        const query = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
        const selector = currentTab === 'repair'
            ? '.repair-card'
            : (currentTab === 'issue' ? '.issue-card' : '.suggestion-card');
        document.querySelectorAll(selector).forEach(card => {
            const text = (card.getAttribute('data-search') || '').toLowerCase();
            card.classList.toggle('hidden-card', Boolean(query && !text.includes(query)));
        });
    }

    function resetFilters() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        applyFilters();
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    async function cancelRepairItem(repairId, repairItemId, deviceName) {
        const result = await Swal.fire({
            title: 'Batalkan Laporan?',
            text: `Laporan untuk ${deviceName} akan dibatalkan.`,
            input: 'text',
            inputLabel: 'Alasan pembatalan (opsional)',
            inputPlaceholder: 'Contoh: Salah pilih meja',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b3362a',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak'
        });

        if (!result.isConfirmed) return;

        try {
            Swal.fire({ title: 'Membatalkan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch(`/helpdesk/repair/${repairId}/items/${repairItemId}/cancel`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ reason: result.value || '' }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal membatalkan laporan.');

            Swal.fire({ icon: 'success', title: 'Dibatalkan', text: data.message, timer: 1400, showConfirmButton: false })
                .then(() => location.reload());
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    async function openIssueDetail(issueId) {
        currentIssueId = issueId;
        try {
            Swal.fire({ title: 'Memuat detail...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch(`/helpdesk/issue/${issueId}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            Swal.close();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memuat detail kendala.');

            const issue = data.issue;
            document.getElementById('modal-ticket-badge').textContent = issue.ticket_code;
            document.getElementById('modal-title').textContent = issue.subject;
            document.getElementById('modal-type-badge').textContent = issue.category_label || 'Lainnya';
            document.getElementById('modal-lab-info').textContent = issue.lab_name + (issue.location_note ? ` - ${issue.location_note}` : '');
            document.getElementById('modal-created-at').textContent = new Date(issue.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
            document.getElementById('modal-description').textContent = issue.description;

            const badgeMap = {
                OPEN: 'hx-tag--mute',
                IN_PROGRESS: 'hx-tag--orange',
                WAITING_EXTERNAL: 'hx-tag--orange',
                RESOLVED: 'hx-tag--ok',
                CLOSED: 'hx-tag--ok',
                REJECTED: 'hx-tag--bad',
            };
            const stBadge = document.getElementById('modal-status-badge');
            stBadge.textContent = issue.external_target && issue.status === 'WAITING_EXTERNAL'
                ? `Diteruskan ke ${issue.external_target}`
                : issue.status_label;
            stBadge.className = `hx-tag ${badgeMap[issue.status] || 'hx-tag--mute'}`;

            const rejBox = document.getElementById('modal-rejection-box');
            if (issue.rejection_reason) {
                rejBox.classList.remove('hidden');
                document.getElementById('modal-rejection-text').textContent = issue.rejection_reason;
            } else {
                rejBox.classList.add('hidden');
            }

            const respContainer = document.getElementById('modal-responses-container');
            const count = issue.responses?.length || 0;
            document.getElementById('modal-response-count').textContent = `${count} balasan`;
            if (count === 0) {
                respContainer.innerHTML = `<div class="response-empty"><i class="fa-regular fa-clock"></i>Belum ada balasan dari staf laboratorium.</div>`;
            } else {
                respContainer.innerHTML = issue.responses.map((r, index) => `
                    <article class="response-entry" style="animation-delay:${index * 0.05}s">
                        <header>
                            <span class="who">
                                ${escapeHtml(r.sender_name)}
                                ${r.status_change_label ? `<span>${escapeHtml(r.status_change_label)}</span>` : ''}
                            </span>
                            <time>${new Date(r.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })}</time>
                        </header>
                        <p>${escapeHtml(r.message)}</p>
                    </article>
                `).join('');
            }

            const replyForm = document.getElementById('user-issue-reply-form');
            replyForm.classList.toggle('hidden', !issue.can_reply);
            document.getElementById('modal-resolved-callout').classList.toggle('hidden', issue.status !== 'RESOLVED');
            document.getElementById('user-reply-message').value = '';
            document.getElementById('btn-confirm-close-issue').classList.toggle('hidden', !issue.can_close);

            const modal = document.getElementById('issueDetailModal');
            issueModalPreviousOverflow = document.body.style.overflow;
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    async function confirmCloseIssue() {
        if (!currentIssueId) return;
        const ok = await Swal.fire({
            title: 'Konfirmasi Selesai?',
            text: 'Tiket kendala lab akan ditandai selesai dan ditutup.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1A2D4A',
            confirmButtonText: 'Ya, Tutup Tiket',
            cancelButtonText: 'Batal',
        });
        if (!ok.isConfirmed) return;

        try {
            Swal.fire({ title: 'Menutup tiket...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch(`/helpdesk/issue/${currentIssueId}/close`, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menutup tiket.');

            Swal.fire({ icon: 'success', title: 'Ditutup', text: data.message, timer: 1300, showConfirmButton: false })
                .then(() => location.reload());
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    function closeIssueDetail() {
        const modal = document.getElementById('issueDetailModal');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = issueModalPreviousOverflow;
        currentIssueId = null;
    }

    document.addEventListener('keydown', event => {
        const modal = document.getElementById('issueDetailModal');
        if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeIssueDetail();
        }
    });
</script>
@endsection
