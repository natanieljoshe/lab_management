@extends('layouts.user')

@section('title', 'Login — Laboratorium Informatika')

@section('style')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Open+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        .login-page {
            min-height: 100vh;
            background-color: #FBFAF5;
            background-image:
                radial-gradient(560px circle at 82% 18%, rgba(245, 126, 33, 0.12), transparent 60%),
                radial-gradient(620px circle at 14% 85%, rgba(26, 45, 74, 0.08), transparent 62%);
            color: #1A2D4A;
            font-family: 'Open Sans', sans-serif;
        }

        .login-serif {
            font-family: 'Cormorant Garamond', 'Times New Roman', serif;
        }

        .neu-card {
            background: #FBFAF5;
            border-radius: 10px;
            border: 1px solid rgba(26, 45, 74, 0.08);
            box-shadow:
                10px 10px 24px rgba(26, 45, 74, 0.10),
                -10px -10px 24px rgba(255, 255, 255, 0.92);
        }

        .neu-inset-badge {
            background: #FBFAF5;
            border-radius: 6px;
            box-shadow:
                inset 3px 3px 7px rgba(26, 45, 74, 0.08),
                inset -3px -3px 7px rgba(255, 255, 255, 0.9);
        }

        .neu-btn-primary {
            background: #1A2D4A;
            color: #FBFAF5;
            border-radius: 6px;
            box-shadow:
                5px 5px 12px rgba(26, 45, 74, 0.22),
                -4px -4px 10px rgba(255, 255, 255, 0.85);
            transition: transform 0.18s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .neu-btn-primary:hover:not(:disabled) {
            background: #F57E21;
            color: #FBFAF5;
            transform: translateY(-1px);
        }

        .neu-btn-primary:active:not(:disabled) {
            transform: translateY(0);
            box-shadow:
                inset 3px 3px 8px rgba(26, 45, 74, 0.28),
                inset -2px -2px 6px rgba(255, 255, 255, 0.2);
        }

        .neu-btn-primary:disabled {
            opacity: 0.75;
            cursor: wait;
        }
    </style>
@endsection

@section('body')
    <section class="login-page relative flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <div class="neu-card p-8 sm:p-10">
                <div class="text-center mb-8">
                    <div class="flex justify-center gap-2 mb-5">
                        <div class="h-1.5 w-14 bg-[#F57E21] rounded-sm"></div>
                        <div class="h-1.5 w-7 bg-[#1A2D4A] rounded-sm"></div>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 neu-inset-badge">
                        <svg class="w-4 h-4 text-[#F57E21]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                        </svg>
                        <span class="text-xs font-semibold tracking-wider uppercase text-[#1A2D4A]">Lab Gedung P</span>
                    </div>

                    <h1 class="login-serif text-4xl font-bold text-[#1A2D4A] tracking-tight mb-2">
                        Laboratorium Informatika
                    </h1>
                    <p class="text-sm text-[#1A2D4A]/70">
                        Sistem Manajemen &amp; Reservasi Laboratorium
                    </p>
                </div>

                @if (session('error') || session('error-access'))
                    <div class="mb-6 p-3.5 rounded-lg border border-red-300/70 bg-red-50/80 text-red-800 text-xs flex items-start gap-2.5">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ session('error') ?? session('error-access') }}</span>
                    </div>
                @endif

                <button id="login-btn" type="button"
                    class="neu-btn-primary w-full flex items-center justify-center gap-3 px-6 py-3.5 font-semibold text-sm">
                    <svg id="login-google-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z" />
                    </svg>
                    <svg id="login-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span id="login-btn-text">Masuk dengan Google</span>
                </button>

                <div class="mt-6 pt-5 border-t border-[#1A2D4A]/10 flex items-center justify-between text-xs text-[#1A2D4A]/65">
                    <span>Gunakan akun Google Petra</span>
                    <a href="{{ route('user.landing') }}" class="font-semibold text-[#1A2D4A] hover:text-[#F57E21] transition-colors">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginBtn = document.getElementById('login-btn');
            const loginIcon = document.getElementById('login-google-icon');
            const loginSpinner = document.getElementById('login-spinner');
            const loginText = document.getElementById('login-btn-text');

            if (loginBtn) {
                loginBtn.addEventListener('click', function () {
                    loginBtn.disabled = true;
                    loginIcon?.classList.add('hidden');
                    loginSpinner?.classList.remove('hidden');
                    if (loginText) loginText.textContent = 'Mengalihkan ke Google...';
                    window.location.href = "{{ route('user.processLogin') }}";
                });
            }
        });
    </script>
@endsection
