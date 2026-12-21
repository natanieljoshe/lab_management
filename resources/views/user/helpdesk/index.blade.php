@extends('layouts.user')

@section('title', 'Formulir Helpdesk & Pengaduan')

@section('style')
    @include('user.partials.helpdesk-theme')
    <style>
        .hx-page::before { height: 100%; }
        /* ============================================================
           SHELL
           ============================================================ */
        .hx-shell {
            background: var(--panel); border: 1px solid var(--line);
            box-shadow: 0 50px 90px -60px rgba(26, 45, 74, .45);
        }
        .hx-shell-head {
            display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap;
            padding: 36px 44px; border-bottom: 1px solid var(--line);
        }
        .hx-shell-body { padding: 56px 44px 52px; }

        /* Langkah */
        .hx-section { margin-bottom: 76px; }
        .hx-section:last-child { margin-bottom: 0; }
        .hx-step { display: flex; align-items: baseline; gap: 18px; margin-bottom: 34px; }
        .hx-step-no { font-family: var(--serif); font-style: italic; font-size: 1.7rem; color: var(--clr-orange); font-weight: 500; }
        .hx-step h3 { font-family: var(--serif); font-weight: 500; font-size: clamp(1.5rem, 2.6vw, 2.1rem); line-height: 1.1; color: var(--clr-navy); }
        .hx-step h3 .req { color: var(--clr-orange); }
        .hx-step::after { content: ''; flex: 1; height: 1px; background: var(--line); align-self: center; }

        /* ============================================================
           OPSI TERPILIH (fill sweep)
           ============================================================ */
        .hx-opt-wrap { display: block; cursor: pointer; }
        .hx-opt {
            position: relative; overflow: hidden; isolation: isolate; cursor: pointer;
            border: 1px solid var(--line); background: transparent; color: var(--clr-navy); height: 100%;
            transition: color .6s var(--ease), border-color .6s var(--ease);
        }
        .hx-opt::before {
            content: ''; position: absolute; inset: 0; z-index: -1; background: var(--clr-navy);
            clip-path: inset(100% 0 0 0); transition: clip-path .85s var(--ease-io);
        }
        .hx-opt:hover { border-color: var(--clr-navy); }
        .hx-opt:hover:not(.active)::before { clip-path: inset(calc(100% - 3px) 0 0 0); }
        .hx-opt.active { color: var(--clr-bg); border-color: var(--clr-navy); }
        .hx-opt.active::before { clip-path: inset(0 0 0 0); }
        .hx-opt p { color: var(--clr-muted); transition: color .6s var(--ease); }
        .hx-opt.active p { color: rgba(251, 250, 245, .72); }
        .hx-opt-icon {
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            border: 1px solid var(--line); color: var(--clr-orange);
            transition: border-color .6s var(--ease), background .6s var(--ease);
        }
        .hx-opt.active .hx-opt-icon { border-color: var(--line-light); }

        /* Besar: pilih jenis pengajuan */
        .hx-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        .hx-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .hx-active-issues {
            padding: 18px 20px; border: 1px solid var(--line); background: rgba(245, 126, 33, .06);
        }
        .hx-active-issues h4 {
            font-size: .64rem; font-weight: 700; letter-spacing: .2em; text-transform: uppercase;
            color: var(--clr-orange); margin: 0 0 10px;
        }
        .hx-active-issue-item {
            display: flex; justify-content: space-between; gap: 12px; padding: 8px 0;
            border-top: 1px solid var(--line); font-size: .8rem; color: var(--clr-navy);
        }
        .hx-active-issue-item:first-of-type { border-top: 0; padding-top: 2px; }
        @media (max-width: 899px) { .hx-grid-3 { grid-template-columns: 1fr; } }
        .hx-opt--lg { display: grid; grid-template-columns: 60px 1fr; gap: 8px 24px; padding: 36px 32px; align-items: start; }
        .hx-opt--lg .hx-opt-icon { width: 60px; height: 60px; font-size: 1.3rem; grid-row: span 2; }
        .hx-opt--lg h4 { font-family: var(--serif); font-weight: 600; font-size: 1.75rem; line-height: 1.05; }
        .hx-opt--lg p { font-size: .86rem; line-height: 1.75; }

        /* Sedang: kategori masukan */
        .hx-opt--md { display: flex; align-items: flex-start; gap: 18px; padding: 24px; }
        .hx-opt--md .hx-opt-icon { width: 46px; height: 46px; font-size: 1rem; }
        .hx-opt--md h5 { font-family: var(--serif); font-weight: 600; font-size: 1.3rem; line-height: 1.1; margin-bottom: 6px; }
        .hx-opt--md p { font-size: .78rem; line-height: 1.7; }

        /* Kecil: penempatan perangkat */
        .hx-opt--sm { padding: 20px 14px; text-align: center; }
        .hx-opt--sm i { display: block; font-size: 1.15rem; margin-bottom: 10px; color: var(--clr-orange); }
        .hx-opt--sm span { font-size: .64rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; }

        /* ============================================================
           FIELDS
           ============================================================ */
        .hx-form { display: block; }
        .hx-field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
        .hx-fields { display: grid; gap: 40px; }
        .hx-fields-sm { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Pilih meja */
        .hx-desk-wrap { margin-top: 38px; padding-top: 30px; border-top: 1px solid var(--line); }
        .hx-desk-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 16px; }
        #desk-buttons-container {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(86px, 1fr)); gap: 8px;
            padding: 16px; max-height: 240px; overflow-y: auto;
            border: 1px solid var(--line); background: rgba(26, 45, 74, .03);
        }
        .desk-card {
            position: relative; overflow: hidden; isolation: isolate; cursor: pointer; user-select: none;
            min-height: 54px; padding: 8px; display: flex; align-items: center; justify-content: center;
            border: 1px solid var(--line); background: transparent; color: var(--clr-navy);
            font-family: var(--sans); font-size: .74rem; font-weight: 700; letter-spacing: .08em;
            transition: color .5s var(--ease), border-color .5s var(--ease);
        }
        .desk-card::before { content: ''; position: absolute; inset: 0; z-index: -1; background: var(--clr-navy); transform: translateY(101%); transition: transform .6s var(--ease-io); }
        .desk-card:hover { border-color: var(--clr-navy); }
        .desk-card.selected { color: var(--clr-bg); border-color: var(--clr-navy); }
        .desk-card.selected::before { transform: translateY(0); }
        .desk-card:focus-visible { outline: 2px solid var(--clr-orange); outline-offset: 2px; }
        .desk-dot {
            position: absolute; top: 6px; right: 6px; width: 7px; height: 7px; border-radius: 999px;
            background: var(--clr-orange);
        }
        .desk-dot.is-bad { background: var(--danger); }
        .hx-cart {
            margin-top: 32px; padding: 24px 26px; border: 1px solid var(--clr-navy); background: rgba(26, 45, 74, .03);
        }
        .hx-cart-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; }
        .hx-cart-list { display: grid; gap: 10px; }
        .hx-cart-item {
            display: flex; justify-content: space-between; align-items: flex-start; gap: 14px;
            padding: 12px 14px; border: 1px solid var(--line); background: #fff; font-size: .82rem;
        }
        .hx-cart-item strong { color: var(--clr-navy); display: block; }
        .hx-cart-item small { color: var(--clr-muted); }
        .hx-file-wrap { margin-top: 14px; }
        .hx-file-wrap input[type="file"] { font-size: .78rem; color: var(--clr-muted); }

        /* Daftar barang */
        #items-list-container { display: grid; gap: 16px; }
        .item-card {
            position: relative; padding: 24px 26px 24px 30px; border: 1px solid var(--line); background: rgba(255, 255, 255, .55);
            transition: border-color .5s var(--ease), background .5s var(--ease);
            animation: hx-in .8s var(--ease) both;
        }
        .item-card::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--clr-orange);
            transform: scaleY(0); transform-origin: top; transition: transform .6s var(--ease-io);
        }
        .item-card.selected { border-color: var(--clr-navy); background: #fff; }
        .item-card.selected::before { transform: scaleY(1); }
        .hx-item-head { display: flex; align-items: flex-start; gap: 18px; }
        .hx-item-head > .hx-check { margin-top: 5px; }
        .hx-item-main { flex: 1; min-width: 0; }
        .hx-item-title { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .hx-item-name { font-family: var(--serif); font-weight: 600; font-size: 1.35rem; line-height: 1.15; cursor: pointer; color: var(--clr-navy); }
        .hx-sn { margin-top: 6px; font-size: .74rem; color: var(--clr-muted); }
        .hx-desc { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--line); }

        .hx-comps { margin-top: 22px; padding-left: 20px; border-left: 1px solid var(--line); display: grid; gap: 10px; }
        .hx-comps-label { font-size: .6rem; font-weight: 700; letter-spacing: .26em; text-transform: uppercase; color: var(--clr-orange); }
        .hx-comp { display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; border: 1px solid var(--line); background: rgba(26, 45, 74, .03); }
        .hx-comp > .hx-check { margin-top: 2px; width: 18px; height: 18px; }
        .hx-comp > .hx-check::after { left: 5px; top: 1px; }
        .hx-comp-name { font-weight: 700; font-size: .84rem; cursor: pointer; color: var(--clr-navy); }
        .hx-comp-type { font-size: .7rem; color: var(--clr-muted); }

        .hx-empty-items { padding: 56px 20px; text-align: center; border: 1px dashed var(--line); font-size: .86rem; color: var(--clr-muted); }

        .hx-submit { display: flex; justify-content: flex-end; margin-top: 56px; padding-top: 32px; border-top: 1px solid var(--line); }

        /* ============================================================
           KONTAK
           ============================================================ */
        .hx-contact { position: relative; margin-top: 56px; overflow: hidden; background: var(--clr-navy); color: var(--clr-bg); padding: 64px 52px; }
        .hx-contact::before {
            content: ''; position: absolute; inset: 0; pointer-events: none; opacity: .5;
            background-image: linear-gradient(var(--line-light) 1px, transparent 1px), linear-gradient(90deg, var(--line-light) 1px, transparent 1px);
            background-size: 80px 80px;
            -webkit-mask-image: radial-gradient(ellipse at 15% 0%, #000 5%, transparent 70%);
                    mask-image: radial-gradient(ellipse at 15% 0%, #000 5%, transparent 70%);
        }
        .hx-contact-inner { position: relative; display: grid; grid-template-columns: 1.1fr .9fr; gap: 56px; align-items: end; }
        .hx-contact .hx-eyebrow { margin-bottom: 22px; }
        .hx-contact h3 { font-family: var(--serif); font-weight: 500; font-size: clamp(2.2rem, 4.4vw, 3.6rem); line-height: 1; color: var(--clr-bg); }
        .hx-contact h3 em { font-style: italic; color: var(--clr-orange); }
        .hx-contact p { margin-top: 18px; font-size: .92rem; line-height: 1.8; color: rgba(251, 250, 245, .7); max-width: 420px; }
        .hx-contact-list { list-style: none; margin: 0; padding: 0; }
        .hx-contact-list li { display: flex; align-items: center; gap: 18px; padding: 20px 0; border-top: 1px solid var(--line-light); font-size: .95rem; color: var(--clr-bg); }
        .hx-contact-list li:last-child { border-bottom: 1px solid var(--line-light); }
        .hx-contact-list i { color: var(--clr-orange); width: 18px; text-align: center; }

        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 899px) {
            .hx-shell-head { padding: 28px 24px; }
            .hx-shell-body { padding: 40px 24px 36px; }
            .hx-grid-2, .hx-field-grid { grid-template-columns: 1fr; gap: 22px; }
            .hx-contact { padding: 44px 26px; }
            .hx-contact-inner { grid-template-columns: 1fr; gap: 36px; }
            .hx-section { margin-bottom: 56px; }
        }
        @media (max-width: 639px) {
            .hx-opt--lg { grid-template-columns: 48px 1fr; padding: 26px 22px; gap: 6px 18px; }
            .hx-opt--lg .hx-opt-icon { width: 48px; height: 48px; }
            .hx-item-name { font-size: 1.15rem; }
            .item-card { padding: 20px 18px 20px 22px; }
            .hx-submit .hx-btn { width: 100%; }
        }
    </style>
@endsection

@section('body')
    @include('user.partials.navbar')

    <div class="hx-page">
        <div class="hx-wrap">

            {{-- Hero Header --}}
            <header class="hx-hero" data-reveal>
                <div class="hx-ghost" aria-hidden="true">Helpdesk</div>
                <div class="hx-eyebrow hx-fade">Pusat bantuan laboratorium</div>
                <h1 class="hx-display hx-title">
                    <span class="hx-mask" style="--d:.05s"><span>Buat</span></span>
                    <span class="hx-mask" style="--d:.17s"><span><em>laporan</em></span></span>
                </h1>
                <p class="hx-lead hx-fade" style="--d:.4s">
                    Laporkan kerusakan fasilitas laboratorium atau sampaikan keluhan dan saran untuk kenyamanan akademik bersama
                </p>
            </header>

            {{-- Main Form Card --}}
            <section class="hx-shell hx-fade" data-reveal style="--d:.1s">

                {{-- Form Header --}}
                <div class="hx-shell-head">
                    <div>
                        <h2 class="hx-h2">Apa yang ingin Anda <em>laporkan?</em></h2>
                        <p class="hx-sub">Pilih jenis laporan, lalu lengkapi detailnya.</p>
                    </div>
                    <a href="{{ route('user.helpdesk.history') }}" class="hx-btn ghost sm">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Riwayat Laporan Saya</span>
                    </a>
                </div>

                {{-- Form Content --}}
                <div class="hx-shell-body">

                    {{-- Step 1: Tipe Pengajuan --}}
                    <div class="hx-section">
                        <div class="hx-step">
                            <span class="hx-step-no">01</span>
                            <h3>Pilih Jenis Pengajuan</h3>
                        </div>

                        <div class="hx-grid-3">
                            <label class="hx-opt-wrap" onclick="switchHelpdeskTab('repair')">
                                <input type="radio" name="helpdesk_service_type" value="repair" id="radio_type_repair" class="sr-only peer" checked>
                                <div id="card_type_repair" class="hx-opt hx-opt--md active">
                                    <div class="hx-opt-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                    <div>
                                        <h5>Kerusakan Perangkat</h5>
                                        <p>PC, monitor, mouse, keyboard, atau komponen terdaftar di meja/storage</p>
                                    </div>
                                </div>
                            </label>

                            <label class="hx-opt-wrap" onclick="switchHelpdeskTab('issue')">
                                <input type="radio" name="helpdesk_service_type" value="issue" id="radio_type_issue" class="sr-only peer">
                                <div id="card_type_issue" class="hx-opt hx-opt--md">
                                    <div class="hx-opt-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                    <div>
                                        <h5>Kendala Lab</h5>
                                        <p>AC, listrik, WiFi/jaringan, software, proyektor non-aset, atau layanan</p>
                                    </div>
                                </div>
                            </label>

                            <label class="hx-opt-wrap" onclick="switchHelpdeskTab('suggestion')">
                                <input type="radio" name="helpdesk_service_type" value="suggestion" id="radio_type_suggestion" class="sr-only peer">
                                <div id="card_type_suggestion" class="hx-opt hx-opt--md">
                                    <div class="hx-opt-icon"><i class="fa-solid fa-lightbulb"></i></div>
                                    <div>
                                        <h5>Kotak Saran</h5>
                                        <p>Usulan software baru, fasilitas, tata ruang, atau aturan praktikum</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ========================================================= --}}
                    {{-- TAB 1: FORM LAPOR KERUSAKAN BARANG                      --}}
                    {{-- ========================================================= --}}
                    <div id="tab-pane-repair">
                        <form id="repair-form" class="hx-form">
                            @csrf

                            {{-- Step 2: Lokasi & Perangkat --}}
                            <div class="hx-section">
                                <div class="hx-step">
                                    <span class="hx-step-no">02</span>
                                    <h3>Lokasi &amp; Perangkat Laboratorium</h3>
                                </div>

                                <div class="hx-field-grid">
                                    <div>
                                        <label for="repair-lab" class="hx-label">
                                            Pilih Laboratorium <span class="req">*</span>
                                        </label>
                                        <select id="repair-lab" required class="form-input">
                                            <option value="">-- Pilih Laboratorium --</option>
                                            @foreach ($labs as $lab)
                                                <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                                            @endforeach
                                        </select>
                                        <p class="hx-hint">Pilih laboratorium tempat barang yang rusak berada.</p>
                                    </div>

                                    <div id="device-source-section" class="hidden">
                                        <label class="hx-label">
                                            Penempatan Perangkat <span class="req">*</span>
                                        </label>
                                        <div class="hx-fields-sm" style="margin-top:10px;">
                                            <label class="hx-opt-wrap" onclick="toggleDeviceSource('desk')">
                                                <input type="radio" name="device_source" value="desk" checked class="sr-only">
                                                <div id="source-desk-card" class="hx-opt hx-opt--sm active">
                                                    <i class="fa-solid fa-desktop"></i>
                                                    <span>Meja Praktikum</span>
                                                </div>
                                            </label>
                                            <label class="hx-opt-wrap" onclick="toggleDeviceSource('storage')">
                                                <input type="radio" name="device_source" value="storage" class="sr-only">
                                                <div id="source-storage-card" class="hx-opt hx-opt--sm">
                                                    <i class="fa-solid fa-box-open"></i>
                                                    <span>Alat Umum / Storage</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Pilihan Meja Grid --}}
                                <div id="desk-selection-wrapper" class="hidden hx-desk-wrap">
                                    <div class="hx-desk-head">
                                        <label class="hx-label" style="margin:0;">Pilih Meja Praktikum:</label>
                                        <span id="current-location-badge" class="hx-tag hx-tag--orange">Pilih meja</span>
                                    </div>
                                    <div id="desk-buttons-container">
                                        {{-- Diisi secara dinamis oleh JavaScript --}}
                                    </div>
                                </div>
                            </div>

                            {{-- Step 3: Daftar Barang & Masalah --}}
                            <div id="items-selection-section" class="hidden hx-section">
                                <div class="hx-step">
                                    <span class="hx-step-no">03</span>
                                    <h3>Centang Barang &amp; Deskripsikan Kerusakan <span class="req">*</span></h3>
                                </div>

                                <div id="items-list-container">
                                    {{-- Render item list oleh JavaScript --}}
                                </div>

                                <div id="repair-cart-section" class="hidden hx-cart">
                                    <div class="hx-cart-head">
                                        <span class="hx-label" style="margin:0;">Perangkat Dipilih (<span id="repair-cart-count">0</span>)</span>
                                        <button type="button" onclick="clearRepairCart()" class="hx-link danger">Kosongkan Pilihan</button>
                                    </div>
                                    <div id="repair-cart-list" class="hx-cart-list"></div>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div id="repair-submit-section" class="hidden hx-submit">
                                <button type="submit" class="hx-btn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Kirim Laporan Kerusakan</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- ========================================================= --}}
                    {{-- TAB 2: FORM KENDALA LAB (NON-ASET)                        --}}
                    {{-- ========================================================= --}}
                    <div id="tab-pane-issue" class="hidden">
                        <form id="issue-form" class="hx-form">
                            @csrf

                            <div class="hx-section">
                                <div class="hx-step">
                                    <span class="hx-step-no">02</span>
                                    <h3>Detail Kendala Lab</h3>
                                </div>

                                <div class="hx-fields">
                                    <div class="hx-field-grid">
                                        <div>
                                            <label for="issue-category" class="hx-label">Kategori Kendala <span class="req">*</span></label>
                                            <select id="issue-category" required class="form-input">
                                                @foreach ($issueCategories as $cat)
                                                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label for="issue-lab" class="hx-label">Laboratorium Terkait (Opsional untuk Layanan Umum)</label>
                                            <select id="issue-lab" class="form-input">
                                                <option value="">Fasilitas Umum / Semua Lab</option>
                                                @foreach ($labs as $lab)
                                                    <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div id="active-issues-panel" class="hidden hx-active-issues">
                                        <h4>Kendala yang Sedang Aktif di Lab Ini</h4>
                                        <p class="hx-hint" style="margin:0 0 8px;">Periksa dulu agar tidak mengirim laporan ganda untuk masalah yang sama.</p>
                                        <div id="active-issues-list"></div>
                                    </div>

                                    <div>
                                        <label for="issue-location-note" class="hx-label">Detail Lokasi (Opsional)</label>
                                        <input type="text" id="issue-location-note" maxlength="255"
                                            placeholder="Contoh: AC bagian belakang dekat pintu masuk"
                                            class="form-input">
                                    </div>

                                    <div>
                                        <label for="issue-subject" class="hx-label">Judul / Subjek <span class="req">*</span></label>
                                        <input type="text" id="issue-subject" required maxlength="255"
                                            placeholder="Contoh: AC Lab P2.04 tidak dingin saat praktikum sore"
                                            class="form-input">
                                    </div>

                                    <div>
                                        <label for="issue-description" class="hx-label">Uraian Lengkap Kendala <span class="req">*</span></label>
                                        <textarea id="issue-description" required rows="5" maxlength="3000"
                                            placeholder="Jelaskan kondisi kendala, waktu kejadian, atau dampaknya..."
                                            class="form-input"></textarea>
                                    </div>

                                    <div class="hx-field-grid">
                                        <div>
                                            <label for="issue-attachment" class="hx-label">Foto Lampiran (Opsional, JPG/PNG maks 2 MB)</label>
                                            <input type="file" id="issue-attachment" accept="image/jpeg,image/png">
                                        </div>
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.84rem;color:var(--clr-navy);padding-top:18px;">
                                            <input type="checkbox" id="issue-anonymous" class="hx-check">
                                            <span>Kirim secara anonim (identitas disembunyikan dari tampilan staf)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="hx-submit">
                                <button type="submit" class="hx-btn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Kirim Kendala Lab</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- ========================================================= --}}
                    {{-- TAB 3: FORM KOTAK SARAN (SUGGESTION)                      --}}
                    {{-- ========================================================= --}}
                    <div id="tab-pane-suggestion" class="hidden">
                        <form id="suggestion-form" class="hx-form">
                            @csrf

                            <div class="hx-section">
                                <div class="hx-step">
                                    <span class="hx-step-no">02</span>
                                    <h3>Detail Usulan / Saran</h3>
                                </div>

                                <div class="hx-fields">
                                    <div class="hx-field-grid">
                                        <div>
                                            <label for="suggestion-category" class="hx-label">Kategori Saran <span class="req">*</span></label>
                                            <select id="suggestion-category" required class="form-input">
                                                @foreach ($suggestionCategories as $cat)
                                                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label for="suggestion-lab" class="hx-label">Terkait Laboratorium (Opsional)</label>
                                            <select id="suggestion-lab" class="form-input">
                                                <option value="">Berlaku untuk Semua Lab</option>
                                                @foreach ($labs as $lab)
                                                    <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="suggestion-title" class="hx-label">Judul Saran <span class="req">*</span></label>
                                        <input type="text" id="suggestion-title" required maxlength="255"
                                            placeholder="Contoh: Usulan instalasi Docker Desktop di Lab P2.04"
                                            class="form-input">
                                    </div>

                                    <div>
                                        <label for="suggestion-description" class="hx-label">Uraian &amp; Manfaat Usulan <span class="req">*</span></label>
                                        <textarea id="suggestion-description" required rows="5" maxlength="3000"
                                            placeholder="Jelaskan saran Anda beserta alasan atau mata kuliah yang membutuhkan..."
                                            class="form-input"></textarea>
                                    </div>

                                    <div>
                                        <label for="suggestion-attachment" class="hx-label">Foto / Referensi (Opsional, JPG/PNG maks 2 MB)</label>
                                        <input type="file" id="suggestion-attachment" accept="image/jpeg,image/png">
                                    </div>
                                </div>
                            </div>

                            <div class="hx-submit">
                                <button type="submit" class="hx-btn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Kirim Saran</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </section>

            {{-- Contact --}}
            <section class="hx-contact hx-fade" data-reveal>
                <div class="hx-contact-inner">
                    <div>
                        <div class="hx-eyebrow">Hubungi kami</div>
                        <h3>Butuh <em>bantuan?</em></h3>
                        <p>Jika kesulitan mengisi formulir, hubungi administrator laboratorium.</p>
                    </div>
                    <ul class="hx-contact-list">
                        <li><i class="fa-solid fa-envelope"></i><span>lab@petra.ac.id</span></li>
                        <li><i class="fa-solid fa-phone"></i><span>(031) 1234-5678</span></li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
    @include('user.partials.footer')
@endsection

@section('script')
<script>
    let currentLabData = null;
    let selectedDeskId = null;
    const selectedDevices = new Map(); // key: `${kind}:${id}` -> { kind, id, name, type, location, serial_code, description, file }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function deviceKey(kind, id) {
        return `${kind}:${id}`;
    }

    function updateRepairCartUI() {
        const cartSection = document.getElementById('repair-cart-section');
        const cartList = document.getElementById('repair-cart-list');
        const cartCount = document.getElementById('repair-cart-count');
        const submitSection = document.getElementById('repair-submit-section');

        const entries = Array.from(selectedDevices.values());
        cartCount.textContent = entries.length;

        if (entries.length === 0) {
            cartSection.classList.add('hidden');
            cartList.innerHTML = '';
            return;
        }

        cartSection.classList.remove('hidden');
        submitSection.classList.remove('hidden');
        cartList.innerHTML = entries.map(entry => `
            <div class="hx-cart-item">
                <div>
                    <strong>${escapeHtml(entry.name)} (${escapeHtml(entry.type)})</strong>
                    <small>${escapeHtml(entry.location)}${entry.serial_code ? ' · SN: ' + escapeHtml(entry.serial_code) : ''}</small>
                    <div style="margin-top:4px;color:${entry.description ? 'var(--clr-navy)' : 'var(--danger)'};">
                        ${entry.description ? escapeHtml(entry.description) : 'Deskripsi kendala belum diisi'}
                    </div>
                    ${entry.file ? `<small style="color:var(--clr-orange);display:block;margin-top:2px;">Foto: ${escapeHtml(entry.file.name)}</small>` : ''}
                </div>
                <button type="button" onclick="removeFromCart('${entry.kind}', '${entry.id}')" class="hx-link danger">Hapus</button>
            </div>
        `).join('');
    }

    function removeFromCart(kind, id) {
        selectedDevices.delete(deviceKey(kind, id));
        const chk = document.getElementById(`${kind === 'item' ? 'item' : 'comp'}-chk-${id}`);
        if (chk) {
            chk.checked = false;
            toggleItemDescription(kind === 'item' ? 'item' : 'comp', id);
        }
        updateRepairCartUI();
    }

    function clearRepairCart() {
        selectedDevices.clear();
        document.querySelectorAll('#items-list-container input[type="checkbox"]:checked').forEach(chk => {
            chk.checked = false;
            const prefix = chk.dataset.type === 'item' ? 'item' : 'comp';
            const box = document.getElementById(`desc-box-${prefix}-${chk.value}`);
            const wrapper = document.getElementById(`item-card-wrapper-${chk.value}`);
            if (box) box.classList.add('hidden');
            if (wrapper) wrapper.classList.remove('selected');
        });
        updateRepairCartUI();
    }

    function deskIssueIndicator(desk) {
        let hasActive = false;
        let hasUnrepairable = false;
        (desk.items || []).forEach(item => {
            if (item.is_pending_repair || item.is_under_repair || item.is_waiting_external) hasActive = true;
            if (item.is_unrepairable || item.condition === 0) hasUnrepairable = true;
            (item.components || []).forEach(c => {
                if (c.is_pending_repair || c.is_under_repair || c.is_waiting_external) hasActive = true;
                if (c.is_unrepairable || c.condition === 0) hasUnrepairable = true;
            });
        });
        if (hasUnrepairable) return '<span class="desk-dot is-bad" title="Ada perangkat rusak/afkir"></span>';
        if (hasActive) return '<span class="desk-dot" title="Ada laporan perbaikan aktif"></span>';
        return '';
    }

    function repairStatusTags(device) {
        const isBroken = device.condition === 0;
        let tags = '';
        if (device.is_waiting_external) {
            const label = device.external_target ? `Diteruskan ke ${escapeHtml(device.external_target)}` : 'Menunggu Pihak Luar';
            tags += `<span class="hx-tag hx-tag--orange">${label}</span>`;
        } else if (device.is_under_repair) {
            tags += '<span class="hx-tag hx-tag--orange">Sedang Diperbaiki</span>';
        } else if (device.is_pending_repair) {
            tags += '<span class="hx-tag hx-tag--mute">Menunggu Diproses</span>';
        } else if (device.is_unrepairable) {
            tags += '<span class="hx-tag hx-tag--bad">Rusak Permanen / Menunggu Penggantian</span>';
        } else if (isBroken) {
            tags += '<span class="hx-tag hx-tag--bad">Kondisi Rusak</span>';
        }
        return tags;
    }

    function isDeviceLocked(device) {
        return Boolean(device.is_under_repair || device.is_pending_repair || device.is_waiting_external || device.is_unrepairable);
    }

    function switchHelpdeskTab(type) {
        const tabs = ['repair', 'issue', 'suggestion'];
        tabs.forEach(t => {
            document.getElementById(`card_type_${t}`)?.classList.toggle('active', t === type);
            document.getElementById(`tab-pane-${t}`)?.classList.toggle('hidden', t !== type);
            const radio = document.getElementById(`radio_type_${t}`);
            if (radio) radio.checked = (t === type);
        });
        if (type === 'issue') {
            loadActiveIssues(document.getElementById('issue-lab')?.value || '');
        }
    }

    async function loadActiveIssues(labId) {
        const panel = document.getElementById('active-issues-panel');
        const list = document.getElementById('active-issues-list');
        if (!panel || !list) return;

        try {
            const url = labId ? `/helpdesk/active-issues?lab_id=${encodeURIComponent(labId)}` : '/helpdesk/active-issues';
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!res.ok || !data.success || !data.issues?.length) {
                panel.classList.add('hidden');
                list.innerHTML = '';
                return;
            }
            panel.classList.remove('hidden');
            list.innerHTML = data.issues.map(i => `
                <div class="hx-active-issue-item">
                    <div>
                        <strong>${escapeHtml(i.subject)}</strong>
                        <small style="display:block;color:var(--clr-muted);">${escapeHtml(i.ticket_code)} &middot; ${escapeHtml(i.category_label || '')}</small>
                    </div>
                    <span class="hx-tag hx-tag--orange" style="align-self:center;white-space:nowrap;">${escapeHtml(i.external_target ? 'Diteruskan ke ' + i.external_target : i.status_label)}</span>
                </div>
            `).join('');
        } catch (err) {
            panel.classList.add('hidden');
        }
    }

    document.getElementById('issue-lab')?.addEventListener('change', function() {
        loadActiveIssues(this.value || '');
    });

    // Load data perangkat lab saat lab dipilih
    document.getElementById('repair-lab').addEventListener('change', async function(e, preselectDeskId = null) {
        const labId = this.value;
        const sourceSection = document.getElementById('device-source-section');
        const itemsSection = document.getElementById('items-selection-section');
        const submitSection = document.getElementById('repair-submit-section');

        selectedDevices.clear();
        selectedDeskId = null;
        updateRepairCartUI();

        if (!labId) {
            sourceSection.classList.add('hidden');
            itemsSection.classList.add('hidden');
            submitSection.classList.add('hidden');
            currentLabData = null;
            return;
        }

        try {
            Swal.fire({ title: 'Memuat data lab...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch(`/labs/${labId}/desk-map`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            Swal.close();

            if (!res.ok || !Array.isArray(data.desks)) {
                throw new Error(data.message || 'Gagal memuat data perangkat lab');
            }

            currentLabData = {
                desks: data.desks,
                storage_items: data.storage?.items || [],
                storage_components: data.storage?.components || [],
            };
            sourceSection.classList.remove('hidden');
            renderDeskButtons(currentLabData.desks);

            const targetDesk = preselectDeskId
                ? currentLabData.desks.find(d => d.id === preselectDeskId)
                : null;

            if (targetDesk) {
                toggleDeviceSource('desk');
                selectDesk(targetDesk.id);
            } else if (currentLabData.desks.length > 0) {
                toggleDeviceSource('desk');
                selectDesk(data.desks[0].id);
            } else {
                toggleDeviceSource('storage');
                document.querySelector('input[name="device_source"][value="storage"]').checked = true;
            }
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const tabParam = params.get('tab');
        if (tabParam === 'issue' || tabParam === 'suggestion' || tabParam === 'repair') {
            switchHelpdeskTab(tabParam);
        }
        const labParam = params.get('lab');
        const deskParam = params.get('desk');
        if (labParam) {
            const labSelect = document.getElementById('repair-lab');
            if (labSelect && Array.from(labSelect.options).some(opt => opt.value === labParam)) {
                labSelect.value = labParam;
                labSelect.dispatchEvent(new CustomEvent('change'));
                if (deskParam) {
                    const trySelect = setInterval(() => {
                        if (currentLabData && currentLabData.desks.some(d => d.id === deskParam)) {
                            clearInterval(trySelect);
                            selectDesk(deskParam);
                        }
                    }, 150);
                    setTimeout(() => clearInterval(trySelect), 5000);
                }
            }
        }
    });

    function toggleDeviceSource(source) {
        const deskWrapper = document.getElementById('desk-selection-wrapper');
        const cardDesk = document.getElementById('source-desk-card');
        const cardStorage = document.getElementById('source-storage-card');

        if (source === 'desk') {
            deskWrapper.classList.remove('hidden');
            cardDesk.classList.add('active');
            cardStorage.classList.remove('active');
            if (currentLabData && currentLabData.desks.length > 0) {
                const targetId = selectedDeskId || currentLabData.desks[0].id;
                selectDesk(targetId);
            }
        } else {
            deskWrapper.classList.add('hidden');
            cardStorage.classList.add('active');
            cardDesk.classList.remove('active');
            renderStorageItems();
        }
    }

    function renderDeskButtons(desks) {
        const container = document.getElementById('desk-buttons-container');
        if (!desks || desks.length === 0) {
            container.innerHTML = '<div style="grid-column:1/-1;padding:14px 0;text-align:center;font-size:.78rem;color:rgba(26,45,74,.5);">Tidak ada meja terdaftar di lab ini</div>';
            return;
        }

        container.innerHTML = desks.map(d => `
            <button type="button" onclick="selectDesk('${escapeHtml(d.id)}')" id="btn-desk-${escapeHtml(d.id)}"
                    class="desk-card ${selectedDeskId === d.id ? 'selected' : ''}">
                ${escapeHtml(d.location)}
                ${deskIssueIndicator(d)}
            </button>
        `).join('');
    }

    function selectDesk(deskId) {
        selectedDeskId = deskId;
        document.querySelectorAll('.desk-card').forEach(btn => btn.classList.remove('selected'));
        const activeBtn = document.getElementById(`btn-desk-${deskId}`);
        if (activeBtn) activeBtn.classList.add('selected');

        const desk = currentLabData?.desks.find(d => d.id === deskId);
        if (!desk) return;

        document.getElementById('current-location-badge').textContent = `Meja ${desk.location}`;
        renderItemsList(desk.items, `Meja ${desk.location}`);
    }

    function renderStorageItems() {
        if (!currentLabData) return;
        const allItems = [...(currentLabData.storage_items || [])];
        const allComps = [...(currentLabData.storage_components || [])];
        document.getElementById('current-location-badge').textContent = 'Fasilitas / Storage Lab';
        renderItemsList(allItems, 'Storage Lab', allComps);
    }

    function renderItemsList(items, locationName, extraComponents = []) {
        const container = document.getElementById('items-list-container');
        const itemsSection = document.getElementById('items-selection-section');
        const submitSection = document.getElementById('repair-submit-section');

        itemsSection.classList.remove('hidden');
        submitSection.classList.remove('hidden');

        if ((!items || items.length === 0) && (!extraComponents || extraComponents.length === 0)) {
            container.innerHTML = `<div class="hx-empty-items">Tidak ada perangkat terdaftar di ${escapeHtml(locationName)}.</div>`;
            return;
        }

        let html = '';

        items.forEach(item => {
            const locked = isDeviceLocked(item);
            const saved = selectedDevices.get(deviceKey('item', item.id));
            html += `
                <div class="item-card ${saved ? 'selected' : ''}" id="item-card-wrapper-${escapeHtml(item.id)}">
                    <div class="hx-item-head">
                        <input type="checkbox" id="item-chk-${escapeHtml(item.id)}" value="${escapeHtml(item.id)}" data-type="item"
                               data-name="${escapeHtml(item.name)}" data-device-type="${escapeHtml(item.type || 'Item')}"
                               data-location="${escapeHtml(locationName)}" data-serial="${escapeHtml(item.serial_code || '')}"
                               onchange="toggleItemDescription('item', '${escapeHtml(item.id)}')"
                               class="hx-check" ${locked ? 'disabled' : ''} ${saved ? 'checked' : ''}>
                        <div class="hx-item-main">
                            <div class="hx-item-title">
                                <label for="item-chk-${escapeHtml(item.id)}" class="hx-item-name">${escapeHtml(item.name)}</label>
                                <span class="hx-tag">${escapeHtml(item.type || 'Item')}</span>
                                ${repairStatusTags(item)}
                            </div>
                            <p class="hx-sn hx-mono">SN: ${escapeHtml(item.serial_code || '-')}</p>

                            <div id="desc-box-item-${escapeHtml(item.id)}" class="${saved ? '' : 'hidden'} hx-desc">
                                <label class="hx-label" for="desc-val-item-${escapeHtml(item.id)}">Uraikan kendala/kerusakan pada ${escapeHtml(item.name)} <span class="req">*</span>:</label>
                                <textarea id="desc-val-item-${escapeHtml(item.id)}" rows="2" maxlength="1000"
                                          oninput="syncDeviceDescription('item', '${escapeHtml(item.id)}', this.value)"
                                          placeholder="Contoh: Layar bergaris horizontal dan berkedip saat menyala..."
                                          class="form-input">${escapeHtml(saved?.description || '')}</textarea>
                                <div class="hx-file-wrap">
                                    <label class="hx-label" for="file-val-item-${escapeHtml(item.id)}" style="margin-bottom:4px;">Foto Lampiran (Opsional, JPG/PNG maks 2 MB)</label>
                                    <input type="file" id="file-val-item-${escapeHtml(item.id)}" accept="image/jpeg,image/png"
                                           onchange="syncDeviceFile('item', '${escapeHtml(item.id)}', this)">
                                </div>
                            </div>

                            ${item.components && item.components.length > 0 ? `
                                <div class="hx-comps">
                                    <p class="hx-comps-label">Komponen Internal (Pilih jika spesifik)</p>
                                    ${item.components.map(comp => {
                                        const cLocked = isDeviceLocked(comp);
                                        const cSaved = selectedDevices.get(deviceKey('component', comp.id));
                                        return `
                                            <div class="hx-comp">
                                                <input type="checkbox" id="comp-chk-${escapeHtml(comp.id)}" value="${escapeHtml(comp.id)}" data-type="component"
                                                       data-name="${escapeHtml(comp.name)}" data-device-type="${escapeHtml(comp.type || 'Komponen')}"
                                                       data-location="${escapeHtml(locationName)} (${escapeHtml(item.name)})" data-serial="${escapeHtml(comp.serial_code || '')}"
                                                       onchange="toggleItemDescription('comp', '${escapeHtml(comp.id)}')"
                                                       class="hx-check" ${cLocked ? 'disabled' : ''} ${cSaved ? 'checked' : ''}>
                                                <div class="hx-item-main">
                                                    <div class="hx-item-title" style="gap:8px;">
                                                        <label for="comp-chk-${escapeHtml(comp.id)}" class="hx-comp-name">${escapeHtml(comp.name)}</label>
                                                        <span class="hx-comp-type hx-mono">(${escapeHtml(comp.type || 'Komponen')})</span>
                                                        ${repairStatusTags(comp)}
                                                    </div>
                                                    <p class="hx-sn hx-mono">SN: ${escapeHtml(comp.serial_code || '-')}</p>
                                                    <div id="desc-box-comp-${escapeHtml(comp.id)}" class="${cSaved ? '' : 'hidden'}" style="margin-top:12px;">
                                                        <textarea id="desc-val-comp-${escapeHtml(comp.id)}" rows="2" maxlength="1000"
                                                                  oninput="syncDeviceDescription('component', '${escapeHtml(comp.id)}', this.value)"
                                                                  placeholder="Kendala komponen ini..."
                                                                  class="form-input">${escapeHtml(cSaved?.description || '')}</textarea>
                                                        <div class="hx-file-wrap">
                                                            <input type="file" id="file-val-comp-${escapeHtml(comp.id)}" accept="image/jpeg,image/png"
                                                                   onchange="syncDeviceFile('component', '${escapeHtml(comp.id)}', this)">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
                                    }).join('')}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        extraComponents.forEach(comp => {
            const locked = isDeviceLocked(comp);
            const saved = selectedDevices.get(deviceKey('component', comp.id));
            html += `
                <div class="item-card ${saved ? 'selected' : ''}" id="item-card-wrapper-${escapeHtml(comp.id)}">
                    <div class="hx-item-head">
                        <input type="checkbox" id="comp-chk-${escapeHtml(comp.id)}" value="${escapeHtml(comp.id)}" data-type="component"
                               data-name="${escapeHtml(comp.name)}" data-device-type="${escapeHtml(comp.type || 'Komponen')}"
                               data-location="${escapeHtml(locationName)}" data-serial="${escapeHtml(comp.serial_code || '')}"
                               onchange="toggleItemDescription('comp', '${escapeHtml(comp.id)}')"
                               class="hx-check" ${locked ? 'disabled' : ''} ${saved ? 'checked' : ''}>
                        <div class="hx-item-main">
                            <div class="hx-item-title">
                                <label for="comp-chk-${escapeHtml(comp.id)}" class="hx-item-name">${escapeHtml(comp.name)}</label>
                                <span class="hx-tag">${escapeHtml(comp.type || 'Komponen')}</span>
                                ${repairStatusTags(comp)}
                            </div>
                            <p class="hx-sn hx-mono">SN: ${escapeHtml(comp.serial_code || '-')}</p>
                            <div id="desc-box-comp-${escapeHtml(comp.id)}" class="${saved ? '' : 'hidden'} hx-desc">
                                <textarea id="desc-val-comp-${escapeHtml(comp.id)}" rows="2" maxlength="1000"
                                          oninput="syncDeviceDescription('component', '${escapeHtml(comp.id)}', this.value)"
                                          placeholder="Uraikan kendala komponen..."
                                          class="form-input">${escapeHtml(saved?.description || '')}</textarea>
                                <div class="hx-file-wrap">
                                    <label class="hx-label" for="file-val-comp-${escapeHtml(comp.id)}" style="margin-bottom:4px;">Foto Lampiran (Opsional, JPG/PNG maks 2 MB)</label>
                                    <input type="file" id="file-val-comp-${escapeHtml(comp.id)}" accept="image/jpeg,image/png"
                                           onchange="syncDeviceFile('component', '${escapeHtml(comp.id)}', this)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    function toggleItemDescription(prefix, id) {
        const chk = document.getElementById(`${prefix}-chk-${id}`);
        const box = document.getElementById(`desc-box-${prefix}-${id}`);
        const textarea = document.getElementById(`desc-val-${prefix}-${id}`);
        const wrapper = document.getElementById(`item-card-wrapper-${id}`);
        const kind = prefix === 'item' ? 'item' : 'component';

        if (chk && chk.checked) {
            box.classList.remove('hidden');
            if (wrapper) wrapper.classList.add('selected');
            selectedDevices.set(deviceKey(kind, id), {
                kind,
                id,
                name: chk.dataset.name,
                type: chk.dataset.deviceType,
                location: chk.dataset.location,
                serial_code: chk.dataset.serial,
                description: textarea?.value.trim() || '',
                file: null,
            });
            textarea?.focus();
        } else {
            box?.classList.add('hidden');
            if (wrapper) wrapper.classList.remove('selected');
            selectedDevices.delete(deviceKey(kind, id));
        }
        updateRepairCartUI();
    }

    function syncDeviceDescription(kind, id, val) {
        const entry = selectedDevices.get(deviceKey(kind, id));
        if (!entry) return;
        entry.description = val.trim();
        updateRepairCartUI();
    }

    function syncDeviceFile(kind, id, input) {
        const entry = selectedDevices.get(deviceKey(kind, id));
        if (!entry) return;
        const file = input.files?.[0] || null;
        if (file && file.size > 2 * 1024 * 1024) {
            Swal.fire('File Terlalu Besar', 'Ukuran foto maksimal 2 MB.', 'warning');
            input.value = '';
            entry.file = null;
        } else {
            entry.file = file;
        }
        updateRepairCartUI();
    }

    // Submit Laporan Perbaikan (Repair)
    document.getElementById('repair-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const labId = document.getElementById('repair-lab').value;
        if (!labId) {
            Swal.fire('Perhatian', 'Pilih laboratorium terlebih dahulu.', 'warning');
            return;
        }

        const entries = Array.from(selectedDevices.values());
        if (entries.length === 0) {
            Swal.fire('Perhatian', 'Centang minimal satu barang atau komponen yang rusak.', 'warning');
            return;
        }

        const missingDesc = entries.find(item => !item.description);
        if (missingDesc) {
            Swal.fire('Deskripsi Wajib Diisi', `Mohon uraikan kerusakan pada ${missingDesc.name} sebelum mengirim laporan.`, 'warning');
            return;
        }

        const confirm = await Swal.fire({
            title: 'Kirim Laporan Kerusakan?',
            text: `Anda akan melaporkan ${entries.length} barang/komponen rusak untuk ditindaklanjuti staf lab.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1A2D4A',
            confirmButtonText: 'Ya, Kirim Laporan',
            cancelButtonText: 'Batal'
        });

        if (!confirm.isConfirmed) return;

        const formData = new FormData();
        formData.append('lab_id', labId);

        let itemIdx = 0;
        let compIdx = 0;
        entries.forEach(entry => {
            if (entry.kind === 'item') {
                formData.append(`items[${itemIdx}][id]`, entry.id);
                formData.append(`items[${itemIdx}][issue_description]`, entry.description);
                if (entry.file) formData.append(`items[${itemIdx}][attachment]`, entry.file);
                itemIdx++;
            } else {
                formData.append(`components[${compIdx}][id]`, entry.id);
                formData.append(`components[${compIdx}][issue_description]`, entry.description);
                if (entry.file) formData.append(`components[${compIdx}][attachment]`, entry.file);
                compIdx++;
            }
        });

        try {
            Swal.fire({ title: 'Mengirim laporan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch('/helpdesk/repair', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();
            Swal.close();

            if (res.ok && data.success) {
                Swal.fire({
                    title: 'Laporan Berhasil Terkirim!',
                    text: data.message,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#1A2D4A',
                    confirmButtonText: 'Lihat Riwayat Laporan',
                    cancelButtonText: 'Tutup'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('user.helpdesk.history') }}";
                    } else {
                        location.reload();
                    }
                });
            } else {
                throw new Error(data.message || 'Gagal mengirim laporan perbaikan.');
            }
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    });

    // Submit Kendala Lab (Non-Aset)
    document.getElementById('issue-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const category = document.getElementById('issue-category').value;
        const labId = document.getElementById('issue-lab').value;
        const locationNote = document.getElementById('issue-location-note').value.trim();
        const subject = document.getElementById('issue-subject').value.trim();
        const description = document.getElementById('issue-description').value.trim();
        const isAnonymous = document.getElementById('issue-anonymous').checked;
        const fileInput = document.getElementById('issue-attachment');
        const file = fileInput.files?.[0] || null;

        if (!subject || !description) {
            Swal.fire('Perhatian', 'Mohon isi subjek dan uraian kendala.', 'warning');
            return;
        }
        if (file && file.size > 2 * 1024 * 1024) {
            Swal.fire('File Terlalu Besar', 'Ukuran foto maksimal 2 MB.', 'warning');
            return;
        }

        const formData = new FormData();
        formData.append('category', category);
        if (labId) formData.append('lab_id', labId);
        if (locationNote) formData.append('location_note', locationNote);
        formData.append('subject', subject);
        formData.append('description', description);
        formData.append('is_anonymous', isAnonymous ? '1' : '0');
        if (file) formData.append('attachment', file);

        try {
            Swal.fire({ title: 'Mengirim kendala lab...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch('/helpdesk/issue', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();
            Swal.close();

            if (res.ok && data.success) {
                Swal.fire({
                    title: 'Kendala Berhasil Dikirim!',
                    text: data.message,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#1A2D4A',
                    confirmButtonText: 'Lihat Riwayat Tiket',
                    cancelButtonText: 'Selesai'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('user.helpdesk.history') }}?tab=issue";
                    } else {
                        document.getElementById('issue-form').reset();
                        loadActiveIssues('');
                    }
                });
            } else {
                throw new Error(data.message || 'Gagal mengirim kendala lab.');
            }
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    });

    // Submit Kotak Saran
    document.getElementById('suggestion-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const category = document.getElementById('suggestion-category').value;
        const labId = document.getElementById('suggestion-lab').value;
        const title = document.getElementById('suggestion-title').value.trim();
        const description = document.getElementById('suggestion-description').value.trim();
        const fileInput = document.getElementById('suggestion-attachment');
        const file = fileInput.files?.[0] || null;

        if (!title || !description) {
            Swal.fire('Perhatian', 'Mohon isi judul dan uraian saran.', 'warning');
            return;
        }
        if (file && file.size > 2 * 1024 * 1024) {
            Swal.fire('File Terlalu Besar', 'Ukuran foto maksimal 2 MB.', 'warning');
            return;
        }

        const formData = new FormData();
        formData.append('category', category);
        if (labId) formData.append('lab_id', labId);
        formData.append('title', title);
        formData.append('description', description);
        if (file) formData.append('attachment', file);

        try {
            Swal.fire({ title: 'Mengirim saran...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            const res = await fetch('/helpdesk/suggestion', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();
            Swal.close();

            if (res.ok && data.success) {
                Swal.fire({
                    title: 'Terima Kasih!',
                    text: data.message,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#1A2D4A',
                    confirmButtonText: 'Lihat Riwayat Saran',
                    cancelButtonText: 'Selesai'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('user.helpdesk.history') }}?tab=suggestion";
                    } else {
                        document.getElementById('suggestion-form').reset();
                    }
                });
            } else {
                throw new Error(data.message || 'Gagal mengirim saran.');
            }
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    });
</script>
@endsection
