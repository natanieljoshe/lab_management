<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Script & CSS Utama --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- TW Elements (hanya 1x) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/dist/css/tw-elements.min.css" />

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>

    {{-- TomSelect (CSS & JS) --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <title>Admin | @if (isset($title))
            {{ $title }}
        @else
            @yield('title', 'Lab Infor')
        @endif
    </title>
    <link rel="icon" href="data:,">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                fontFamily: {
                    sans: ["Open Sans", "sans-serif"],
                    body: ["Open Sans", "sans-serif"],
                    mono: ["ui-monospace", "monospace"],
                },
            },
        };
    </script>

    <style>
        /* ============================================ */
        /* DESIGN TOKENS & NEUMORPHISM (#FBFAF5/#1A2D4A/#F57E21) */
        /* ============================================ */
        :root {
            --clr-bg: #FBFAF5;
            --clr-navy: #1A2D4A;
            --clr-orange: #F57E21;
            --clr-muted: rgba(26, 45, 74, 0.65);
            --clr-line: rgba(26, 45, 74, 0.12);
            --neu-shadow: 6px 6px 14px rgba(26, 45, 74, 0.08), -6px -6px 14px rgba(255, 255, 255, 0.9);
            --neu-shadow-sm: 3px 3px 8px rgba(26, 45, 74, 0.08), -3px -3px 8px rgba(255, 255, 255, 0.9);
            --neu-inset: inset 3px 3px 7px rgba(26, 45, 74, 0.08), inset -3px -3px 7px rgba(255, 255, 255, 0.9);
            --sidebar-width: 248px;
        }

        body {
            background-color: var(--clr-bg);
            color: var(--clr-navy);
            font-family: "Open Sans", sans-serif;
        }

        /* Custom Thin Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--clr-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(26, 45, 74, 0.35);
            border: 2px solid var(--clr-bg);
            border-radius: 6px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--clr-orange);
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(26, 45, 74, 0.35) var(--clr-bg);
        }

        /* ============================================ */
        /* UNIFIED SURFACE, TABLE, POPUP, BADGE & HOVER */
        /* ============================================ */
        #main-content .bg-white,
        #main-content .bg-gray-50,
        #main-content .bg-slate-50,
        #main-content .bg-neutral-50,
        [role="dialog"] .bg-white,
        [role="dialog"] .bg-gray-50,
        [role="dialog"] .bg-slate-50,
        [role="dialog"] .bg-neutral-50,
        [id$="-modal"] .bg-white,
        [id$="-modal"] .bg-gray-50,
        [id$="-modal"] .bg-slate-50,
        [id$="Modal"] .bg-white,
        [id$="Modal"] .bg-gray-50,
        [id$="Modal"] .bg-slate-50,
        #layout-modal-area,
        #layout-modal-area .bg-white {
            background-color: var(--clr-bg) !important;
        }

        #main-content .shadow-sm,
        #main-content .shadow-md,
        #main-content .shadow-lg,
        #main-content .shadow-xl,
        [role="dialog"] .shadow-xl,
        [id$="-modal"] .shadow-xl,
        [id$="Modal"] .shadow-xl {
            box-shadow: var(--neu-shadow-sm) !important;
        }

        /* Rounded tipis & konsisten */
        .neu-card,
        #layout-modal-area,
        #main-content .rounded-xl,
        #main-content .rounded-2xl,
        [role="dialog"] .rounded-xl,
        [role="dialog"] .rounded-2xl,
        [id$="-modal"] .rounded-xl,
        [id$="Modal"] .rounded-xl {
            border-radius: 10px !important;
        }

        #main-content .rounded-lg,
        #main-content .rounded-md,
        #main-content .rounded-full:not(.animate-spin),
        [role="dialog"] .rounded-lg,
        [role="dialog"] .rounded-md,
        [role="dialog"] .rounded-full:not(.animate-spin),
        [id$="-modal"] .rounded-lg,
        [id$="-modal"] .rounded-md,
        [id$="-modal"] .rounded-full:not(.animate-spin),
        [id$="Modal"] .rounded-lg,
        [id$="Modal"] .rounded-md,
        [id$="Modal"] .rounded-full:not(.animate-spin) {
            border-radius: 6px !important;
        }

        /* Tables & DataTables (hilangkan putih di semua baris/kolom/stripe) */
        #main-content table,
        #main-content table.dataTable,
        [role="dialog"] table,
        [id$="-modal"] table,
        [id$="Modal"] table {
            background-color: var(--clr-bg) !important;
            color: var(--clr-navy) !important;
        }

        #main-content thead,
        #main-content thead th,
        #main-content table.dataTable thead th,
        [role="dialog"] thead,
        [role="dialog"] thead th,
        [id$="-modal"] thead,
        [id$="-modal"] thead th,
        [id$="Modal"] thead,
        [id$="Modal"] thead th {
            background-color: rgba(26, 45, 74, 0.05) !important;
            color: var(--clr-navy) !important;
            border-bottom: 1px solid rgba(26, 45, 74, 0.14) !important;
        }

        #main-content tbody,
        #main-content tbody tr,
        #main-content tbody td,
        #main-content table.dataTable tbody tr,
        #main-content table.dataTable.stripe tbody tr.odd,
        #main-content table.dataTable.display tbody tr.odd,
        #main-content table.dataTable tbody tr.even,
        #main-content table.dataTable tbody td,
        #main-content table.dataTable tbody td.sorting_1,
        [role="dialog"] tbody tr,
        [role="dialog"] tbody td,
        [id$="-modal"] tbody tr,
        [id$="-modal"] tbody td,
        [id$="Modal"] tbody tr,
        [id$="Modal"] tbody td {
            background-color: var(--clr-bg) !important;
            border-color: rgba(26, 45, 74, 0.08) !important;
            transition: background-color 0.15s ease;
        }

        #main-content tbody tr:hover,
        #main-content tbody tr:hover td,
        #main-content table.dataTable tbody tr:hover,
        #main-content table.dataTable.hover tbody tr:hover,
        #main-content table.dataTable.display tbody tr:hover,
        #main-content table.dataTable tbody tr:hover td,
        [role="dialog"] tbody tr:hover,
        [id$="-modal"] tbody tr:hover,
        [id$="Modal"] tbody tr:hover {
            background-color: rgba(245, 126, 33, 0.08) !important;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background-color: var(--clr-bg) !important;
            color: var(--clr-navy) !important;
            border: 1px solid rgba(26, 45, 74, 0.2) !important;
            border-radius: 6px !important;
            padding: 0.3rem 0.6rem !important;
        }

        #main-content .dataTables_wrapper .dataTables_paginate .paginate_button,
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: var(--clr-bg) !important;
            border-radius: 6px !important;
            border-color: rgba(26, 45, 74, 0.16) !important;
            color: var(--clr-navy) !important;
        }

        #main-content .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        #main-content .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--clr-navy) !important;
            color: var(--clr-bg) !important;
            border-color: var(--clr-navy) !important;
        }

        #main-content .dataTables_wrapper .dataTables_paginate .paginate_button:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--clr-orange) !important;
            color: var(--clr-bg) !important;
            border-color: var(--clr-orange) !important;
        }

        /* Inputs & Selects */
        #main-content input:not([type="checkbox"]):not([type="radio"]),
        #main-content select,
        #main-content textarea,
        [role="dialog"] input:not([type="checkbox"]):not([type="radio"]),
        [role="dialog"] select,
        [role="dialog"] textarea {
            background-color: var(--clr-bg) !important;
            color: var(--clr-navy) !important;
            border-color: rgba(26, 45, 74, 0.2) !important;
            border-radius: 6px !important;
        }

        #main-content input:not([type="checkbox"]):not([type="radio"]):focus,
        #main-content select:focus,
        #main-content textarea:focus,
        [role="dialog"] input:not([type="checkbox"]):not([type="radio"]):focus,
        [role="dialog"] select:focus,
        [role="dialog"] textarea:focus {
            border-color: var(--clr-orange) !important;
            box-shadow: 0 0 0 2px rgba(245, 126, 33, 0.2) !important;
            outline: none !important;
        }

        /* Status Badges: Konsisten 3 warna (#FBFAF5, #1A2D4A, #F57E21) */
        #main-content .bg-emerald-100,
        #main-content .bg-green-100,
        #main-content .bg-indigo-100,
        #main-content .bg-blue-100,
        #main-content .bg-sky-100,
        #main-content .bg-teal-100,
        #main-content .bg-cyan-100,
        #main-content .bg-gray-100,
        #main-content .bg-slate-100,
        [role="dialog"] .bg-emerald-100,
        [role="dialog"] .bg-green-100,
        [role="dialog"] .bg-indigo-100,
        [role="dialog"] .bg-blue-100,
        [role="dialog"] .bg-gray-100 {
            background-color: rgba(26, 45, 74, 0.08) !important;
            color: var(--clr-navy) !important;
            border: 1px solid rgba(26, 45, 74, 0.14) !important;
        }

        #main-content .bg-amber-100,
        #main-content .bg-yellow-100,
        #main-content .bg-orange-100,
        #main-content .bg-red-100,
        #main-content .bg-rose-100,
        #main-content .bg-purple-100,
        #main-content .bg-pink-100,
        [role="dialog"] .bg-amber-100,
        [role="dialog"] .bg-yellow-100,
        [role="dialog"] .bg-orange-100,
        [role="dialog"] .bg-red-100,
        [role="dialog"] .bg-rose-100 {
            background-color: rgba(245, 126, 33, 0.14) !important;
            color: var(--clr-navy) !important;
            border: 1px solid rgba(245, 126, 33, 0.35) !important;
        }

        #main-content .bg-indigo-50,
        #main-content .bg-blue-50,
        #main-content .bg-emerald-50,
        [role="dialog"] .bg-indigo-50,
        [role="dialog"] .bg-blue-50,
        [role="dialog"] .bg-emerald-50 {
            background-color: rgba(26, 45, 74, 0.04) !important;
            color: var(--clr-navy) !important;
            border-color: rgba(26, 45, 74, 0.14) !important;
        }

        #main-content .bg-amber-50,
        #main-content .bg-yellow-50,
        #main-content .bg-red-50,
        #main-content .bg-rose-50,
        [role="dialog"] .bg-amber-50,
        [role="dialog"] .bg-red-50,
        [role="dialog"] .bg-rose-50 {
            background-color: rgba(245, 126, 33, 0.07) !important;
            color: var(--clr-navy) !important;
            border-color: rgba(245, 126, 33, 0.3) !important;
        }

        /* Buttons & Hover */
        #main-content .bg-indigo-600,
        #main-content .bg-blue-600,
        #main-content .bg-emerald-600,
        #main-content .bg-teal-600,
        #main-content .bg-purple-600,
        [role="dialog"] .bg-indigo-600,
        [role="dialog"] .bg-blue-600,
        [role="dialog"] .bg-emerald-600 {
            background-color: var(--clr-navy) !important;
            color: var(--clr-bg) !important;
            border-radius: 6px !important;
            transition: background-color 0.18s ease !important;
        }

        #main-content .bg-indigo-600:hover,
        #main-content .bg-blue-600:hover,
        #main-content .bg-emerald-600:hover,
        #main-content .bg-teal-600:hover,
        #main-content .bg-purple-600:hover,
        [role="dialog"] .bg-indigo-600:hover,
        [role="dialog"] .bg-blue-600:hover,
        [role="dialog"] .bg-emerald-600:hover {
            background-color: var(--clr-orange) !important;
            color: var(--clr-bg) !important;
        }

        #main-content .bg-amber-600,
        #main-content .bg-orange-600,
        #main-content .bg-red-600,
        #main-content .bg-rose-600,
        [role="dialog"] .bg-amber-600,
        [role="dialog"] .bg-red-600,
        [role="dialog"] .bg-rose-600 {
            background-color: var(--clr-orange) !important;
            color: var(--clr-bg) !important;
            border-radius: 6px !important;
            transition: background-color 0.18s ease !important;
        }

        #main-content .bg-amber-600:hover,
        #main-content .bg-orange-600:hover,
        #main-content .bg-red-600:hover,
        #main-content .bg-rose-600:hover,
        [role="dialog"] .bg-amber-600:hover,
        [role="dialog"] .bg-red-600:hover,
        [role="dialog"] .bg-rose-600:hover {
            background-color: var(--clr-navy) !important;
            color: var(--clr-bg) !important;
        }

        /* Hilangkan warna ungu/indigo/violet & border warna-warni di seluruh halaman & modal admin */
        #main-content .border-l-4,
        [role="dialog"] .border-l-4 {
            border-left-width: 1px !important;
            border-left-color: rgba(26, 45, 74, 0.12) !important;
        }

        #main-content [class*="border-red-"],
        #main-content [class*="border-rose-"],
        #main-content [class*="border-amber-"],
        #main-content [class*="border-yellow-"],
        #main-content [class*="border-orange-"],
        #main-content [class*="border-emerald-"],
        #main-content [class*="border-green-"],
        #main-content [class*="border-teal-"],
        #main-content [class*="border-cyan-"],
        #main-content [class*="border-sky-"],
        #main-content [class*="border-blue-"],
        #main-content [class*="border-pink-"],
        [role="dialog"] [class*="border-red-"],
        [role="dialog"] [class*="border-rose-"],
        [role="dialog"] [class*="border-amber-"],
        [role="dialog"] [class*="border-yellow-"],
        [role="dialog"] [class*="border-orange-"],
        [role="dialog"] [class*="border-emerald-"],
        [role="dialog"] [class*="border-green-"],
        [role="dialog"] [class*="border-teal-"],
        [role="dialog"] [class*="border-cyan-"],
        [role="dialog"] [class*="border-sky-"],
        [role="dialog"] [class*="border-blue-"],
        [role="dialog"] [class*="border-pink-"] {
            border-color: rgba(26, 45, 74, 0.14) !important;
        }

        #main-content [class*="text-blue-"],
        #main-content [class*="text-sky-"],
        #main-content [class*="text-cyan-"],
        #main-content [class*="text-teal-"],
        #main-content [class*="text-emerald-"],
        #main-content [class*="text-green-"],
        #main-content [class*="text-pink-"],
        [role="dialog"] [class*="text-blue-"],
        [role="dialog"] [class*="text-sky-"],
        [role="dialog"] [class*="text-cyan-"],
        [role="dialog"] [class*="text-teal-"],
        [role="dialog"] [class*="text-emerald-"],
        [role="dialog"] [class*="text-green-"],
        [role="dialog"] [class*="text-pink-"] {
            color: var(--clr-navy) !important;
        }

        #main-content [class*="text-amber-"],
        #main-content [class*="text-orange-"],
        #main-content [class*="text-yellow-"],
        [role="dialog"] [class*="text-amber-"],
        [role="dialog"] [class*="text-orange-"],
        [role="dialog"] [class*="text-yellow-"] {
            color: var(--clr-orange) !important;
        }

        #main-content [class*="text-indigo"],
        #main-content [class*="text-purple"],
        #main-content [class*="text-violet"],
        [role="dialog"] [class*="text-indigo"],
        [role="dialog"] [class*="text-purple"],
        [role="dialog"] [class*="text-violet"] {
            color: var(--clr-navy) !important;
        }

        #main-content [class*="hover:text-indigo"]:hover,
        #main-content [class*="hover:text-purple"]:hover,
        #main-content [class*="hover:text-violet"]:hover,
        [role="dialog"] [class*="hover:text-indigo"]:hover,
        [role="dialog"] [class*="hover:text-purple"]:hover,
        [role="dialog"] [class*="hover:text-violet"]:hover {
            color: var(--clr-orange) !important;
        }

        #main-content [class*="border-indigo"],
        #main-content [class*="border-purple"],
        #main-content [class*="border-violet"],
        [role="dialog"] [class*="border-indigo"],
        [role="dialog"] [class*="border-purple"],
        [role="dialog"] [class*="border-violet"] {
            border-color: rgba(26, 45, 74, 0.2) !important;
        }

        #main-content [class*="bg-indigo-500"],
        #main-content [class*="bg-indigo-600"],
        #main-content [class*="bg-indigo-700"],
        #main-content [class*="bg-purple-500"],
        #main-content [class*="bg-purple-600"],
        #main-content [class*="bg-purple-700"],
        #main-content [class*="bg-violet-"],
        [role="dialog"] [class*="bg-indigo-500"],
        [role="dialog"] [class*="bg-indigo-600"],
        [role="dialog"] [class*="bg-indigo-700"],
        [role="dialog"] [class*="bg-purple-500"],
        [role="dialog"] [class*="bg-purple-600"],
        [role="dialog"] [class*="bg-purple-700"],
        [role="dialog"] [class*="bg-violet-"] {
            background-color: var(--clr-navy) !important;
            color: var(--clr-bg) !important;
            border-radius: 6px !important;
        }

        #main-content [class*="bg-indigo-500"]:hover,
        #main-content [class*="bg-indigo-600"]:hover,
        #main-content [class*="bg-indigo-700"]:hover,
        #main-content [class*="bg-purple-500"]:hover,
        #main-content [class*="bg-purple-600"]:hover,
        #main-content [class*="bg-purple-700"]:hover,
        #main-content [class*="bg-violet-"]:hover,
        [role="dialog"] [class*="bg-indigo-500"]:hover,
        [role="dialog"] [class*="bg-indigo-600"]:hover,
        [role="dialog"] [class*="bg-indigo-700"]:hover,
        [role="dialog"] [class*="bg-purple-500"]:hover,
        [role="dialog"] [class*="bg-purple-600"]:hover,
        [role="dialog"] [class*="bg-purple-700"]:hover,
        [role="dialog"] [class*="bg-violet-"]:hover {
            background-color: var(--clr-orange) !important;
            color: var(--clr-bg) !important;
        }

        /* Hilangkan sisa hover biru/ungu/hijau/abu pada tombol sekunder, link & row */
        #main-content .border-l-2,
        #main-content .border-l-8,
        [role="dialog"] .border-l-2,
        [id$="-modal"] .border-l-4,
        [id$="Modal"] .border-l-4 {
            border-left-width: 1px !important;
            border-left-color: rgba(26, 45, 74, 0.12) !important;
        }

        #main-content [class*="hover:bg-blue-"]:hover,
        #main-content [class*="hover:bg-indigo-"]:hover,
        #main-content [class*="hover:bg-purple-"]:hover,
        #main-content [class*="hover:bg-violet-"]:hover,
        #main-content [class*="hover:bg-sky-"]:hover,
        #main-content [class*="hover:bg-emerald-"]:hover,
        #main-content [class*="hover:bg-teal-"]:hover,
        #main-content [class*="hover:bg-green-"]:hover {
            background-color: rgba(245, 126, 33, 0.12) !important;
            color: var(--clr-navy) !important;
        }

        #main-content button[class*="bg-"][class*="hover:bg-"]:hover,
        #main-content a[class*="bg-indigo-"][class*="hover:bg-"]:hover,
        #main-content a[class*="bg-blue-"][class*="hover:bg-"]:hover,
        #main-content a[class*="bg-emerald-"][class*="hover:bg-"]:hover {
            background-color: var(--clr-orange) !important;
            color: var(--clr-bg) !important;
        }

        #main-content [class*="hover:bg-gray-"]:hover,
        #main-content [class*="hover:bg-slate-"]:hover,
        [role="dialog"] [class*="hover:bg-gray-"]:hover,
        [role="dialog"] [class*="hover:bg-slate-"]:hover {
            background-color: rgba(26, 45, 74, 0.05) !important;
        }

        #main-content [class*="hover:text-blue-"]:hover,
        #main-content [class*="hover:text-sky-"]:hover,
        #main-content [class*="hover:text-emerald-"]:hover,
        #main-content [class*="hover:text-green-"]:hover {
            color: var(--clr-orange) !important;
        }

        /* Active sidebar state tetap konsisten meski halaman lain menambah bg-slate-100 */
        #sidenav-8 a[data-te-sidenav-link-ref].active,
        #sidenav-8 a[data-te-sidenav-link-ref].bg-slate-100,
        #sidenav-8 a[data-te-sidenav-link-ref].bg-indigo-50 {
            background: var(--clr-bg) !important;
            color: var(--clr-navy) !important;
            font-weight: 700 !important;
            box-shadow: var(--neu-inset) !important;
        }

        #sidenav-8 a[data-te-sidenav-link-ref].active svg,
        #sidenav-8 a[data-te-sidenav-link-ref].bg-slate-100 svg {
            color: var(--clr-orange) !important;
        }

        .neu-card {
            background: var(--clr-bg);
            border-radius: 10px;
            border: 1px solid rgba(26, 45, 74, 0.08);
            box-shadow: var(--neu-shadow);
        }

        .neu-inset {
            background: var(--clr-bg);
            border-radius: 6px;
            box-shadow: var(--neu-inset);
        }

        .neu-btn-primary {
            background: var(--clr-navy);
            color: var(--clr-bg);
            border-radius: 6px;
            box-shadow: var(--neu-shadow-sm);
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .neu-btn-primary:hover {
            background: var(--clr-orange);
            color: var(--clr-bg);
        }

        /* Accordion Styles */
        .nav-group {
            transition: all 0.3s ease;
        }

        .nav-group-header {
            background: var(--clr-bg);
            border: 1px solid rgba(26, 45, 74, 0.06);
            box-shadow: var(--neu-shadow-sm);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-group-header:hover {
            box-shadow: var(--neu-inset);
        }

        .nav-group-toggle {
            transition: transform 0.3s ease;
        }

        .nav-group-toggle.expanded {
            transform: rotate(90deg);
        }

        .nav-group-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .nav-group-content.expanded {
            max-height: 1000px;
        }

        #sidenav-8 .nav-link-item,
        #sidenav-8 a[data-te-sidenav-link-ref] {
            color: rgba(26, 45, 74, 0.78);
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        #sidenav-8 .nav-link-item:hover,
        #sidenav-8 a[data-te-sidenav-link-ref]:hover {
            background: rgba(26, 45, 74, 0.05);
            color: var(--clr-navy);
        }

        #sidenav-8 a[data-te-sidenav-link-ref].active {
            background: var(--clr-bg);
            color: var(--clr-navy);
            font-weight: 700;
            box-shadow: var(--neu-inset);
        }

        #sidenav-8 a[data-te-sidenav-link-ref].active svg,
        #sidenav-8 a[data-te-sidenav-link-ref]:hover svg {
            color: var(--clr-orange);
        }

        .ts-control {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            line-height: 1.5rem;
            color: var(--clr-navy);
            background-color: var(--clr-bg);
            border: 1px solid rgba(26, 45, 74, 0.2);
            border-radius: 0.5rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .ts-wrapper input {
            width: 100%;
        }

        .ts-wrapper.focus .ts-control {
            border-color: transparent !important;
            box-shadow: 0 0 0 2px var(--clr-orange);
            outline: none;
        }

        .ts-wrapper.dropdown-active .ts-control {
            display: block;
            border-radius: 0.5rem !important;
            border: 1px solid var(--clr-navy) !important;
            box-shadow: 0 0 0 2px var(--clr-orange) !important;
            outline: none !important;
        }

        /* untuk item yang DIPILIH */
        .ts-wrapper.multi .ts-control>div,
        .ts-wrapper.single .ts-control .item {
            background-color: rgba(26, 45, 74, 0.08);
            color: var(--clr-navy);
            border-radius: 0.375rem;
            padding: 0.125rem 0.5rem;
            margin: 0.125rem 0.25rem;
        }

        .ts-wrapper.multi .ts-control {
            padding-right: 2rem !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%231A2D4A' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }

        .ts-dropdown {
            border: 1px solid rgba(26, 45, 74, 0.15);
            background-color: var(--clr-bg);
            border-radius: 0.5rem;
            box-shadow: var(--neu-shadow);
            z-index: 9000 !important;
        }

        .ts-dropdown .option {
            background-color: var(--clr-bg);
            padding: 0.5rem 1rem;
        }

        .ts-dropdown .option.active,
        .ts-dropdown .option:hover {
            background-color: rgba(245, 126, 33, 0.12);
            color: var(--clr-navy);
        }

        .ts-dropdown .create {
            color: var(--clr-orange);
        }

        /* ============================================ */
        /* CSS UNTUK RESIZER SIDEBAR (FIXED VERSION)    */
        /* ============================================ */
        #sidenav-8 {
            width: var(--sidebar-width) !important;
            background-color: var(--clr-bg);
            box-shadow: 6px 0 18px rgba(26, 45, 74, 0.08);
            transition: transform 0.25s ease;
        }

        #main-content {
            transition: margin-left 0s;
        }

        @media (min-width: 768px) {
            #main-content {
                margin-left: var(--sidebar-width) !important;
            }
        }

        #sidenav-resizer {
            position: absolute;
            top: 0;
            right: 0;
            width: 6px;
            height: 100%;
            cursor: ew-resize;
            background: transparent;
            transition: background-color 0.2s;
            z-index: 1040;
        }

        #sidenav-resizer:hover,
        body.is-resizing #sidenav-resizer {
            background: linear-gradient(90deg, transparent, rgba(245, 126, 33, 0.45));
        }

        body.is-resizing {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
        }

        #sidenav-resizer::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 40px;
            background: rgba(245, 126, 33, 0.45);
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        #sidenav-resizer:hover::after,
        body.is-resizing #sidenav-resizer::after {
            opacity: 1;
        }

        /* ============================================ */
        /* AKHIR CSS RESIZER SIDEBAR                    */
        /* ============================================ */

        div[data-te-datatable-pagination-ref] {
            display: flex !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            /* Paksa tetap satu baris */
            width: 100% !important;
            padding: 1rem 1.5rem !important;
            border-top: 1px solid #e5e7eb !important;
            min-height: 60px !important;
            overflow-x: auto !important;
            /* Jika layar sangat kecil, scroll pagination saja */
        }

        /* 2. Target Sisi Kiri (Rows per page + Input) dan Kanan (Navigasi) */
        div[data-te-datatable-pagination-ref]>div {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 15px !important;
            /* Jarak antar elemen */
            margin: 0 !important;
            width: auto !important;
        }

        /* 3. Fix Text Label agar tidak turun baris */
        div[data-te-datatable-pagination-ref] span {
            white-space: nowrap !important;
        }

        /* 4. Fix Wrapper Dropdown Select "Rows per page" */
        div[data-te-datatable-select-wrapper-ref] {
            display: inline-flex !important;
            align-items: center !important;
            margin: 0 !important;
            width: auto !important;
            min-width: 70px !important;
            /* Lebar minimum agar angka tidak terpotong */
        }

        /* 5. Fix Input di dalam Dropdown Select */
        div[data-te-datatable-select-wrapper-ref] input {
            padding-right: 30px !important;
            /* Ruang untuk panah dropdown */
            min-width: 60px !important;
            text-align: center !important;
        }

        /* 6. Pastikan ikon panah dropdown terlihat benar */
        div[data-te-datatable-select-wrapper-ref] span[role="button"] {
            right: 5px !important;
        }
    </style>

    {{-- ========================================================= --}}
    {{-- STYLE UNTUK SWEETALERT & TOAST (MODERN COLORFUL) - FIXED  --}}
    {{-- ========================================================= --}}
    <style>
        /* Base popup style dengan glassmorphism effect */
        .swal2-container {
            z-index: 9997 !important;
        }

        .swal2-popup {
            background: #FBFAF5 !important;
            border-radius: 10px !important;
            border: 1px solid rgba(26, 45, 74, 0.12) !important;
            box-shadow: 10px 10px 28px rgba(26, 45, 74, 0.16),
                -6px -6px 20px rgba(255, 255, 255, 0.75) !important;
            padding: 1.75rem !important;
            color: #1A2D4A !important;
        }

        /* ============================================ */
        /* TOAST STYLING - KONSISTEN PALET PROJEK       */
        /* ============================================ */

        /* Base Toast Style */
        .swal2-toast-custom.swal2-popup {
            max-width: 400px !important;
            background: #1A2D4A !important;
            color: #FBFAF5 !important;
            border-radius: 8px !important;
            padding: 0.9rem 1.2rem !important;
            box-shadow: 6px 6px 18px rgba(26, 45, 74, 0.25) !important;
            border: 1px solid rgba(245, 126, 33, 0.45) !important;
        }

        .swal2-toast-custom.swal2-popup.swal2-icon-success,
        .swal2-toast-custom.swal2-popup.swal2-icon-error,
        .swal2-toast-custom.swal2-popup.swal2-icon-warning,
        .swal2-toast-custom.swal2-popup.swal2-icon-info,
        .swal2-toast-network.swal2-popup {
            background: #1A2D4A !important;
            border-color: rgba(245, 126, 33, 0.55) !important;
        }

        /* Toast Title & Text */
        .swal2-toast-custom .swal2-title {
            color: #FBFAF5 !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
            margin: 0 !important;
        }

        .swal2-toast-custom .swal2-html-container {
            color: rgba(251, 250, 245, 0.85) !important;
            font-size: 0.85rem !important;
            margin: 0.2rem 0 0 0 !important;
        }

        /* Toast Icon */
        .swal2-toast-custom .swal2-icon {
            width: 1.75rem !important;
            height: 1.75rem !important;
            margin: 0 0.75rem 0 0 !important;
            border-width: 2px !important;
            border-color: #F57E21 !important;
        }

        .swal2-toast-custom.swal2-popup .swal2-icon .swal2-icon-content {
            color: #F57E21 !important;
            font-size: 1.25rem !important;
        }

        .swal2-toast-custom.swal2-popup.swal2-icon-success .swal2-success-ring {
            border-color: rgba(245, 126, 33, 0.35) !important;
        }

        .swal2-toast-custom.swal2-popup.swal2-icon-success .swal2-success [class^='swal2-success-line'] {
            background-color: #F57E21 !important;
        }

        .swal2-toast-custom.swal2-popup.swal2-icon-error .swal2-error [class^='swal2-x-mark-line'] {
            background-color: #F57E21 !important;
        }

        /* Timer Progress Bar */
        .swal2-toast-custom .swal2-timer-progress-bar {
            background: #F57E21 !important;
        }

        /* Title styling (untuk Modal) */
        .swal2-title {
            color: #1A2D4A !important;
            font-weight: 700 !important;
            font-size: 1.4rem !important;
            margin-bottom: 0.75rem !important;
        }

        /* HTML container & text (untuk Modal) */
        .swal2-html-container {
            color: rgba(26, 45, 74, 0.78) !important;
            font-size: 0.95rem !important;
            line-height: 1.6 !important;
            margin: 0 !important;
        }

        .swal2-popup:not(.swal2-toast-custom) .swal2-html-container {
            margin: 1em 1.4em 0.3em !important;
        }

        /* Icon Colors (Modal) - Konsisten */
        .swal2-icon.swal2-success {
            border-color: #1A2D4A !important;
        }

        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #1A2D4A !important;
        }

        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(26, 45, 74, 0.2) !important;
        }

        .swal2-icon.swal2-error {
            border-color: #F57E21 !important;
        }

        .swal2-icon.swal2-error [class^='swal2-x-mark-line'] {
            background-color: #F57E21 !important;
        }

        .swal2-icon.swal2-warning,
        .swal2-icon.swal2-info,
        .swal2-icon.swal2-question {
            border-color: #F57E21 !important;
            color: #F57E21 !important;
        }

        /* Confirm button - Navy to Orange */
        .swal2-confirm {
            background: #1A2D4A !important;
            color: #FBFAF5 !important;
            font-weight: 600 !important;
            padding: 0.7rem 1.75rem !important;
            border-radius: 6px !important;
            border: none !important;
            box-shadow: 4px 4px 10px rgba(26, 45, 74, 0.22), -2px -2px 6px rgba(255, 255, 255, 0.7) !important;
            transition: all 0.2s ease !important;
            font-size: 0.95rem !important;
        }

        .swal2-confirm:hover {
            background: #F57E21 !important;
            color: #FBFAF5 !important;
            transform: translateY(-1px);
        }

        /* Cancel button */
        .swal2-cancel {
            background: #FBFAF5 !important;
            color: #1A2D4A !important;
            font-weight: 600 !important;
            padding: 0.7rem 1.75rem !important;
            border-radius: 6px !important;
            border: 1px solid rgba(26, 45, 74, 0.16) !important;
            box-shadow: 3px 3px 8px rgba(26, 45, 74, 0.08), -3px -3px 8px rgba(255, 255, 255, 0.9) !important;
            transition: all 0.2s ease !important;
            font-size: 0.95rem !important;
        }

        .swal2-cancel:hover {
            border-color: #F57E21 !important;
            color: #F57E21 !important;
            transform: translateY(-1px);
        }

        /* Deny button */
        .swal2-deny {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #dc2626 !important;
            font-weight: 600 !important;
            padding: 0.75rem 2rem !important;
            border-radius: 12px !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.1) !important;
            transition: all 0.3s ease !important;
            font-size: 1rem !important;
        }

        .swal2-deny:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
            transform: translateY(-2px);
        }

        /* Actions container */
        .swal2-actions {
            gap: 0.75rem !important;
            margin-top: 1.5rem !important;
        }

        /* Timer progress bar (untuk Modal) */
        .swal2-timer-progress-bar {
            background: linear-gradient(90deg, #1A2D4A, #F57E21) !important;
            height: 4px !important;
        }

        /* Input fields */
        .swal2-input,
        .swal2-textarea {
            border: 1px solid rgba(26, 45, 74, 0.2) !important;
            border-radius: 6px !important;
            padding: 0.75rem 1rem !important;
            font-size: 0.95rem !important;
            transition: all 0.2s ease !important;
            background: #FBFAF5 !important;
            color: #1A2D4A !important;
        }

        .swal2-input:focus,
        .swal2-textarea:focus {
            border-color: #F57E21 !important;
            box-shadow: 0 0 0 3px rgba(245, 126, 33, 0.18) !important;
            outline: none !important;
        }

        .swal2-container.swal2-center {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* Toast animations */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .swal2-toast-custom.swal2-show {
            animation: slideInRight 0.3s ease-out;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {

            /* Target Modal SAJA, bukan toast */
            .swal2-popup:not(.swal2-toast-custom) {
                padding: 1.5rem !important;
                border-radius: 16px !important;
            }

            /* Target Ikon Modal SAJA */
            .swal2-popup:not(.swal2-toast-custom) .swal2-icon {
                width: 4rem !important;
                height: 4rem !important;
                margin: 1rem auto !important;
            }

            /* Target Title Modal SAJA */
            .swal2-popup:not(.swal2-toast-custom) .swal2-title {
                font-size: 1.25rem !important;
            }

            /* Buat TOAST full-width di mobile */
            .swal2-toast-custom.swal2-popup {
                width: auto !important;
                max-width: none !important;
                margin: 0.5em !important;
            }
        }
    </style>

    @yield('style')
</head>
@php
    $header = '';
@endphp

<body>
    {{-- Mobile Backdrop --}}
    <div id="sidenav-backdrop" class="fixed inset-0 z-[1030] bg-[#1A2D4A]/40 backdrop-blur-xs hidden md:hidden"></div>

    {{-- Sidenav (Resizable & Scrollable) --}}
    <nav id="sidenav-8"
        class="fixed left-0 top-0 z-[1035] h-full min-h-[100vh] flex flex-col -translate-x-full md:translate-x-0 overflow-y-auto overflow-x-hidden bg-[#FBFAF5] border-r border-[#1A2D4A]/10">

        <div class="flex items-center justify-between border-b border-[#1A2D4A]/10 px-4 py-4">
            <a class="flex flex-1 flex-col items-center justify-center outline-none"
                href="{{ route('admin.dashboard') }}" data-te-ripple-init data-te-ripple-color="primary">
                <div class="flex items-center justify-center space-x-3 mb-1.5">
                    <img src="{{ asset('assets/logo/logo-piciu.png') }}" class="h-8" alt="pcu" loading="lazy" />
                </div>
                <span class="text-center text-sm font-bold text-[#1A2D4A] tracking-tight">Laboratorium Informatika</span>
            </a>
            <button id="sidenav-mobile-close" type="button" aria-label="Tutup menu"
                class="md:hidden p-1.5 rounded-lg text-[#1A2D4A] hover:bg-[#1A2D4A]/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <ul class="relative m-0 flex-1 list-none px-2 py-3 pb-6 space-y-1" data-te-sidenav-menu-ref>
            <li class="relative">
                <a id="overview"
                    class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                    data-te-sidenav-link-ref href="{{ route('admin.dashboard') }}">
                    <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                        <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9v10.5A1.5 1.5 0 006.75 21h10.5a1.5 1.5 0 001.5-1.5V9" />
                        </svg>
                    </span>
                    <span>Overview</span>
                </a>
            </li>

            {{-- Lab Management --}}
            <li class="relative pt-3 nav-group">
                <div class="nav-group-header flex items-center justify-between px-3.5 py-2.5 rounded-lg cursor-pointer"
                    onclick="toggleNavGroup(this)">
                    <span class="text-[0.65rem] font-bold uppercase text-[#1A2D4A]/80">Lab Management</span>
                    <svg class="nav-group-toggle expanded w-3.5 h-3.5 text-[#1A2D4A]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="nav-group-content expanded pt-1 space-y-0.5">
                    <a id="labs" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.labs') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h6.75v6.75H3.75V4.5zm9.75 0h6.75v6.75H13.5V4.5zM3.75 13.5h6.75v6.75H3.75V13.5zm9.75 0h6.75v6.75H13.5V13.5z" />
                            </svg>
                        </span>
                        <span>Laboratories</span>
                    </a>
                    <a id="items" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.items') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </span>
                        <span>Inventory</span>
                    </a>
                    <a id="sets" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.sets') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25" />
                            </svg>
                        </span>
                        <span>Sets</span>
                    </a>
                    <a id="funding" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.funding') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </span>
                        <span>Funding</span>
                    </a>
                </div>
            </li>

            {{-- Lab Services --}}
            <li class="relative pt-3 nav-group">
                <div class="nav-group-header flex items-center justify-between px-3.5 py-2.5 rounded-lg cursor-pointer"
                    onclick="toggleNavGroup(this)">
                    <span class="text-[0.65rem] font-bold uppercase text-[#1A2D4A]/80">Lab Services</span>
                    <svg class="nav-group-toggle expanded w-3.5 h-3.5 text-[#1A2D4A]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="nav-group-content expanded pt-1 space-y-0.5">
                    <a id="lab-issues" class="flex cursor-pointer items-center justify-between truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.lab-issues.index') }}" data-te-sidenav-link-ref>
                        <span class="flex items-center truncate">
                            <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                                <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                            </span>
                            <span>Lab Issues</span>
                        </span>
                        @if (!empty($helpdeskBadges['open_issues']))
                            <span class="ml-2 inline-flex items-center justify-center rounded-md bg-[#F57E21]/15 px-2 py-0.5 text-[10px] font-bold text-[#F57E21]">{{ $helpdeskBadges['open_issues'] }}</span>
                        @endif
                    </a>
                    <a id="suggestions" class="flex cursor-pointer items-center justify-between truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.suggestions.index') }}" data-te-sidenav-link-ref>
                        <span class="flex items-center truncate">
                            <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                                <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                            </span>
                            <span>Suggestions</span>
                        </span>
                        @if (!empty($helpdeskBadges['submitted_suggestions']))
                            <span class="ml-2 inline-flex items-center justify-center rounded-md bg-[#F57E21]/15 px-2 py-0.5 text-[10px] font-bold text-[#F57E21]">{{ $helpdeskBadges['submitted_suggestions'] }}</span>
                        @endif
                    </a>
                    <a id="bookings" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.bookings') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </span>
                        <span>Bookings</span>
                    </a>
                    <a id="repairs" class="flex cursor-pointer items-center justify-between truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.repairs') }}" data-te-sidenav-link-ref>
                        <span class="flex items-center truncate">
                            <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                                <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                                </svg>
                            </span>
                            <span>Repairs</span>
                        </span>
                        @if (!empty($helpdeskBadges['pending_repairs']))
                            <span class="ml-2 inline-flex items-center justify-center rounded-md bg-[#F57E21]/15 px-2 py-0.5 text-[10px] font-bold text-[#F57E21]">{{ $helpdeskBadges['pending_repairs'] }}</span>
                        @endif
                    </a>
                    <a id="repository" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.repository') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                            </svg>
                        </span>
                        <span>Repository</span>
                    </a>
                </div>
            </li>

            {{-- Academics --}}
            <li class="relative pt-3 nav-group">
                <div class="nav-group-header flex items-center justify-between px-3.5 py-2.5 rounded-lg cursor-pointer"
                    onclick="toggleNavGroup(this)">
                    <span class="text-[0.65rem] font-bold uppercase text-[#1A2D4A]/80">Academics</span>
                    <svg class="nav-group-toggle expanded w-3.5 h-3.5 text-[#1A2D4A]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="nav-group-content expanded pt-1 space-y-0.5">
                    @if (isset($globalPeriods))
                        <div class="px-2 pt-1.5 pb-2">
                            <label for="global-period-selector" class="block text-[10px] font-bold uppercase tracking-wider text-[#1A2D4A]/55 mb-1">
                                Periode Aktif
                            </label>
                            <form id="global-period-form" method="POST" action="">
                                @csrf
                                <select id="global-period-selector"
                                    onchange="handleGlobalPeriodChange(this)"
                                    class="w-full text-xs font-semibold rounded-lg border border-[#1A2D4A]/20 bg-[#FBFAF5] text-[#1A2D4A] py-1.5 px-2.5 focus:ring-2 focus:ring-[#F57E21] focus:border-[#F57E21] cursor-pointer">
                                    @foreach ($globalPeriods as $gp)
                                        <option value="{{ $gp->id }}" {{ $globalActivePeriod && $globalActivePeriod->id === $gp->id ? 'selected' : '' }}>
                                            {{ $gp->name }}{{ $gp->active ? ' (Aktif)' : '' }}
                                        </option>
                                    @endforeach
                                    <option value="__create__">+ Buat Periode Baru...</option>
                                </select>
                            </form>
                        </div>
                        <script>
                            function handleGlobalPeriodChange(selectEl) {
                                const val = selectEl.value;
                                if (val === '__create__') {
                                    window.location.href = "{{ route('settings.index') }}";
                                    return;
                                }
                                const form = document.getElementById('global-period-form');
                                form.action = "{{ url('/admin/academics-schedule/settings/period/active') }}/" + val;
                                if (typeof showLoading === 'function') {
                                    showLoading('Mengganti Periode...', 'Mengaktifkan periode terpilih...');
                                }
                                form.submit();
                            }
                        </script>
                    @endif
                    <a id="schedule-main"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('schedule.*') ? 'active' : '' }}"
                        href="{{ route('schedule.index') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </span>
                        <span>Main Schedule</span>
                    </a>
                    <a id="schedule-versions"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('versions.*') ? 'active' : '' }}"
                        href="{{ route('versions.index') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <span>Draft Jadwal</span>
                    </a>
                    <a id="schedule-classes"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('import.*') || request()->routeIs('config.*') ? 'active' : '' }}"
                        href="{{ route('import.index') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </span>
                        <span>Manage Course</span>
                    </a>
                    <a id="schedule-settings"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                        href="{{ route('settings.index') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                            </svg>
                        </span>
                        <span>Pengaturan Periode</span>
                    </a>
                </div>
            </li>

            {{-- Report and Statistic --}}
            <li class="relative pt-3 nav-group">
                <div class="nav-group-header flex items-center justify-between px-3.5 py-2.5 rounded-lg cursor-pointer"
                    onclick="toggleNavGroup(this)">
                    <span class="text-[0.65rem] font-bold uppercase text-[#1A2D4A]/80">Report &amp; Statistic</span>
                    <svg class="nav-group-toggle expanded w-3.5 h-3.5 text-[#1A2D4A]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="nav-group-content expanded pt-1 space-y-0.5">
                    <a id="historylabs"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('admin.historylabs') ? 'active' : '' }}"
                        href="{{ route('admin.historylabs') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </span>
                        <span>Labs Booking History</span>
                    </a>
                    <a id="report_bookings"
                        class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none {{ request()->routeIs('admin.historyinventaris') ? 'active' : '' }}"
                        href="{{ route('admin.historyinventaris') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span>Item Booking History</span>
                    </a>
                </div>
            </li>

            {{-- Access Controls --}}
            <li class="relative pt-3 nav-group">
                <div class="nav-group-header flex items-center justify-between px-3.5 py-2.5 rounded-lg cursor-pointer"
                    onclick="toggleNavGroup(this)">
                    <span class="text-[0.65rem] font-bold uppercase text-[#1A2D4A]/80">Access Controls</span>
                    <svg class="nav-group-toggle expanded w-3.5 h-3.5 text-[#1A2D4A]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="nav-group-content expanded pt-1 space-y-0.5">
                    <a id="roles" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.roles') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </span>
                        <span>Manage Roles</span>
                    </a>
                    <a id="permissions" class="flex cursor-pointer items-center truncate px-4 py-2 text-[0.85rem] outline-none"
                        href="{{ route('admin.permissions') }}" data-te-sidenav-link-ref>
                        <span class="mr-3 shrink-0 [&>svg]:h-4 [&>svg]:w-4">
                            <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </span>
                        <span>Manage Access</span>
                    </a>
                </div>
            </li>
        </ul>

        {{-- Logout --}}
        <div class="mt-auto border-t border-[#1A2D4A]/10 p-3">
            <a id="admin-logout-link" href="{{ route('user.logout') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-[6px] text-[0.85rem] font-semibold text-[#1A2D4A] hover:bg-[#F57E21] hover:text-[#FBFAF5] transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                <span id="admin-logout-text">Logout</span>
            </a>
        </div>

        {{-- Resizer Handle --}}
        <div id="sidenav-resizer" title="Drag to resize sidebar"></div>
    </nav>

    {{-- Mobile Top Bar --}}
    <header class="flex md:hidden items-center justify-between px-4 py-3 bg-[#FBFAF5] border-b border-[#1A2D4A]/10 sticky top-0 z-[1020]">
        <button id="sidenav-mobile-toggle" type="button" aria-label="Buka menu"
            class="p-2 rounded-lg text-[#1A2D4A] hover:bg-[#1A2D4A]/10 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-bold text-sm text-[#1A2D4A]">
            <img src="{{ asset('assets/logo/logo-piciu.png') }}" class="h-6" alt="pcu" />
            <span>Laboratorium Informatika</span>
        </a>
        <div class="w-10"></div>
    </header>

    {{-- Konten Utama --}}
    <div id="main-content" class="px-3 md:px-8 py-2 md:py-3">
        <div class="mt-3">
            @yield('body')
        </div>
    </div>

    {{-- Custom Modal --}}
    <div id="layout-modal" class="hidden" role="dialog" aria-modal="true" aria-labelledby="layout-modal-title">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 z-[2000]"></div>
        <div id="layout-modal-overlay" class="fixed inset-0 flex items-center justify-center p-4 z-[2001]">
            <div id="layout-modal-area"
                class="relative bg-[#FBFAF5] rounded-xl border border-[#1A2D4A]/10 shadow-xl w-full max-w-3xl flex flex-col max-h-[90vh]">
                <div class="flex justify-between items-center p-4 border-b border-[#1A2D4A]/10 rounded-t">
                    <h3 id="layout-modal-title" class="text-xl font-semibold text-[#1A2D4A]"></h3>
                    <button id="layout-modal-close-button" type="button"
                        class="text-[#1A2D4A]/60 bg-transparent hover:bg-[#1A2D4A]/10 hover:text-[#1A2D4A] rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <div id="layout-modal-body" class="p-6 space-y-6 overflow-y-auto">
                </div>
                <div id="layout-modal-footer" class="flex items-center justify-end p-4 space-x-2 border-t border-[#1A2D4A]/10 rounded-b">
                    <button id="layout-modal-footer-close-button" type="button"
                        class="neu-btn-primary font-medium text-sm px-5 py-2.5 text-center">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/tw-elements.umd.min.js"></script>

    <script>
        // Setup CSRF untuk JQuery AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // =================================================================
        // Fungsi Utility (Loading & Toast)
        // =================================================================
        function showLoading(title = 'Loading...', text = 'silakan tunggu...') {
            Swal.fire({
                title: title,
                text: text,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        function showLoadingToast(message = 'Loading...') {
            const toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 10000
            });

            toast.fire({
                icon: 'info',
                title: message,
                didOpen: () => Swal.showLoading()
            });
        }

        function showToast(title, message = '', type = 'success', autoHideTimeout = 3000) {
            const iconMap = {
                success: 'success',
                error: 'error',
                warning: 'warning',
                info: 'info'
            };

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: autoHideTimeout,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                },
                customClass: {
                    popup: 'swal2-popup swal2-toast-custom'
                }
            });

            Toast.fire({
                icon: iconMap[type] || 'success',
                title: title,
                text: message
            });
        }

        /**
         * -----------------------------------------------------------------
         * CONTOH PENGGUNAAN showToast()
         * -----------------------------------------------------------------
         * showToast('Berhasil!', 'Data telah disimpan', 'success');
         * showToast('Error!', 'Gagal menyimpan data', 'error');
         * showToast('Peringatan', 'Periksa data Anda', 'warning');
         * showToast('Info', 'Proses sedang berjalan', 'info');
         */

        // Event Listener untuk semua fungsionalitas layout
        document.addEventListener('DOMContentLoaded', function() {

            const layoutModal = document.getElementById('layout-modal');
            const layoutModalTitle = document.getElementById('layout-modal-title');
            const layoutModalBody = document.getElementById('layout-modal-body');
            const overlay = document.getElementById('layout-modal-overlay');
            const closeButtonHeader = document.getElementById('layout-modal-close-button');
            const closeButtonFooter = document.getElementById('layout-modal-footer-close-button');

            window.showLayoutModal = (title, bodyHTML) => {
                if (layoutModal && layoutModalTitle && layoutModalBody) {
                    layoutModalTitle.textContent = title;
                    layoutModalBody.innerHTML = bodyHTML;
                    layoutModal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
            };

            window.hideLayoutModal = () => {
                if (layoutModal) {
                    layoutModal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            };

            if (closeButtonHeader) closeButtonHeader.addEventListener('click', window.hideLayoutModal);
            if (closeButtonFooter) closeButtonFooter.addEventListener('click', window.hideLayoutModal);

            if (overlay) {
                overlay.addEventListener('click', function(event) {
                    if (event.target === overlay) {
                        window.hideLayoutModal();
                    }
                });
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && layoutModal && !layoutModal.classList.contains('hidden')) {
                    window.hideLayoutModal();
                }
            });

            // ============================================
            // LOGIKA RESIZE SIDEBAR (FIXED VERSION)
            // ============================================
            const resizer = document.getElementById('sidenav-resizer');
            const sidebar = document.getElementById('sidenav-8');
            const mainContent = document.getElementById('main-content');

            const minWidth = 220; // Lebar minimal sidebar (px)
            const maxWidth = 500; // Lebar maksimal sidebar (px)

            // Load saved width dari localStorage
            const savedWidth = localStorage.getItem('sidebarWidth');
            if (savedWidth !== null) {
                const parsedSaved = parseInt(savedWidth, 10);
                if (Number.isFinite(parsedSaved)) {
                    const newWidth = Math.max(minWidth, Math.min(parsedSaved, maxWidth));
                    document.documentElement.style.setProperty('--sidebar-width', newWidth + 'px');
                } else {
                    localStorage.removeItem('sidebarWidth');
                }
            }

            // Event handler saat drag
            const doResize = (e) => {
                const newWidth = Math.max(minWidth, Math.min(e.clientX, maxWidth));
                document.documentElement.style.setProperty('--sidebar-width', newWidth + 'px');
            };

            // Event handler saat selesai drag
            const stopResize = () => {
                document.removeEventListener('mousemove', doResize);
                document.removeEventListener('mouseup', stopResize);
                document.body.classList.remove('is-resizing');

                const currentWidth = getComputedStyle(document.documentElement).getPropertyValue('--sidebar-width');
                const parsedWidth = parseInt(currentWidth, 10);
                if (Number.isFinite(parsedWidth)) {
                    const clampedWidth = Math.max(minWidth, Math.min(parsedWidth, maxWidth));
                    localStorage.setItem('sidebarWidth', clampedWidth);
                }
            };

            // Event handler saat mulai drag
            if (resizer) {
                resizer.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    document.addEventListener('mousemove', doResize);
                    document.addEventListener('mouseup', stopResize);
                    document.body.classList.add('is-resizing');
                });
            }

            // Toggle Nav Group Function
            window.toggleNavGroup = function(header) {
                const content = header.nextElementSibling;
                const toggle = header.querySelector('.nav-group-toggle');

                if (content.classList.contains('expanded')) {
                    content.classList.remove('expanded');
                    toggle.classList.remove('expanded');
                } else {
                    content.classList.add('expanded');
                    toggle.classList.add('expanded');
                }
            };

            // Mobile Sidenav Drawer Toggle
            const mobileToggle = document.getElementById('sidenav-mobile-toggle');
            const mobileClose = document.getElementById('sidenav-mobile-close');
            const sidenavBackdrop = document.getElementById('sidenav-backdrop');

            function openMobileSidenav() {
                if (!sidebar) return;
                sidebar.classList.remove('-translate-x-full');
                sidenavBackdrop?.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileSidenav() {
                if (!sidebar) return;
                sidebar.classList.add('-translate-x-full');
                sidenavBackdrop?.classList.add('hidden');
                document.body.style.overflow = '';
            }

            mobileToggle?.addEventListener('click', openMobileSidenav);
            mobileClose?.addEventListener('click', closeMobileSidenav);
            sidenavBackdrop?.addEventListener('click', closeMobileSidenav);

            // Prevent double-click on Logout
            const logoutLink = document.getElementById('admin-logout-link');
            const logoutText = document.getElementById('admin-logout-text');
            if (logoutLink) {
                logoutLink.addEventListener('click', function(e) {
                    if (logoutLink.dataset.locked === '1') {
                        e.preventDefault();
                        return;
                    }
                    logoutLink.dataset.locked = '1';
                    logoutLink.classList.add('pointer-events-none', 'opacity-70');
                    if (logoutText) logoutText.textContent = 'Logging out...';
                });
            }

            // ============================================
            // GLOBAL DOUBLE-CLICK / LOADING GUARD
            // ============================================
            let lastActionBtn = null;
            let lastActionTimer = null;

            function setButtonLoading(btn, isLoading) {
                if (!btn) return;
                if (isLoading) {
                    if (btn.disabled || btn.dataset.reqLocked === '1') return false;
                    btn.dataset.reqLocked = '1';
                    btn.disabled = true;
                    btn.classList.add('opacity-70', 'cursor-wait');

                    if (btn.tagName === 'BUTTON' && !btn.querySelector('.animate-spin')) {
                        btn.dataset.origHtml = btn.innerHTML;
                        const hasText = btn.textContent.trim().length > 0;
                        const spinnerSvg = '<svg class="w-4 h-4 animate-spin shrink-0 inline-block" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';
                        btn.innerHTML = hasText
                            ? `<span class="inline-flex items-center justify-center gap-1.5">${spinnerSvg}<span>Memproses...</span></span>`
                            : spinnerSvg;
                    }
                    return true;
                } else {
                    if (btn.dataset.reqLocked !== '1') return;
                    delete btn.dataset.reqLocked;
                    btn.disabled = false;
                    btn.classList.remove('opacity-70', 'cursor-wait');
                    if (btn.dataset.origHtml !== undefined) {
                        btn.innerHTML = btn.dataset.origHtml;
                        delete btn.dataset.origHtml;
                    }
                }
            }

            // 1. Capture-phase cooldown (650ms) untuk semua tombol di admin
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('button, input[type="submit"], input[type="button"]');
                if (!btn) return;
                if (btn.closest('.ts-wrapper') || btn.hasAttribute('data-no-lock')) return;

                if (btn.disabled || btn.dataset.clickLocked === '1' || btn.dataset.reqLocked === '1') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return;
                }

                btn.dataset.clickLocked = '1';
                setTimeout(() => {
                    delete btn.dataset.clickLocked;
                }, 650);

                lastActionBtn = btn;
                clearTimeout(lastActionTimer);
                lastActionTimer = setTimeout(() => {
                    lastActionBtn = null;
                }, 250);
            }, true);

            // 2. Lock + spinner untuk jQuery AJAX mutasi
            if (window.jQuery) {
                $(document).ajaxSend(function(event, jqxhr, settings) {
                    const method = (settings.type || 'GET').toUpperCase();
                    if (method === 'GET') return;

                    if (lastActionBtn && setButtonLoading(lastActionBtn, true)) {
                        jqxhr.__lockedBtn = lastActionBtn;
                    }
                });

                $(document).ajaxComplete(function(event, jqxhr) {
                    if (jqxhr && jqxhr.__lockedBtn) {
                        setButtonLoading(jqxhr.__lockedBtn, false);
                    }
                });
            }

            // 3. Lock + spinner untuk fetch() mutasi
            if (window.fetch) {
                const nativeFetch = window.fetch.bind(window);
                window.fetch = function(input, init = {}) {
                    const method = (init.method || (input && input.method) || 'GET').toUpperCase();
                    let lockedBtn = null;
                    if (method !== 'GET' && lastActionBtn && setButtonLoading(lastActionBtn, true)) {
                        lockedBtn = lastActionBtn;
                    }
                    return nativeFetch(input, init).finally(() => {
                        if (lockedBtn) setButtonLoading(lockedBtn, false);
                    });
                };
            }

            // 4. Lock + spinner untuk form non-AJAX
            document.addEventListener('submit', function(e) {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (!form || form.hasAttribute('data-no-lock')) return;

                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';

                const submitBtn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
                if (submitBtn) setButtonLoading(submitBtn, true);

                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                    btn.disabled = true;
                });
            });
        });
    </script>

    @yield('script')

    {{-- Script untuk Flash Session --}}
    @if (session('error-access'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak',
                text: '{{ session('error-access') }}',
                confirmButtonText: 'OK'
            })
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            showToast('Berhasil!', '{{ session('success') }}', 'success');
        </script>
    @endif
</body>

</html>
