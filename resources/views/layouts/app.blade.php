@extends('layouts.admin')

@section('title')
@yield('title', 'Academics Schedule - Sistem Penjadwalan Praktikum')
@endsection

@section('style')
<style>
    [x-cloak] { display: none !important; }
</style>
@stack('styles')
@endsection

@section('body')
<div class="relative w-full">
    <!-- Content Area -->
    <div class="w-full">
        @yield('content')
    </div>
</div>
@endsection

@section('script')
<script>
    /**
     * Simpan toast ke sessionStorage agar tampil otomatis setelah window.location.reload()
     */
    window.queueToastAfterReload = function(title, message = '', type = 'success', timeout = 3500) {
        try {
            sessionStorage.setItem('swal_pending_toast', JSON.stringify({
                title: title,
                message: message,
                type: type,
                timeout: timeout
            }));
        } catch (e) {
            console.error(e);
        }
    };

    /**
     * Helper Konfirmasi Form dengan SweetAlert2 + Loading State
     */
    window.confirmFormSwal = function(event, title, text, confirmButtonText = 'Ya, Lanjutkan!', icon = 'warning', loadingTitle = 'Memproses...') {
        event.preventDefault();
        const form = event.target.closest('form') || event.target;

        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                showLoading(loadingTitle, 'Mohon tunggu sebentar...');
                form.submit();
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                showToast('Dibatalkan', 'Aksi telah dibatalkan.', 'info', 1800);
            }
        });
        return false;
    };

    document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah ada pending toast dari aksi AJAX sebelum reload
        try {
            const rawToast = sessionStorage.getItem('swal_pending_toast');
            if (rawToast) {
                sessionStorage.removeItem('swal_pending_toast');
                const t = JSON.parse(rawToast);
                if (t && t.title) {
                    setTimeout(() => {
                        showToast(t.title, t.message || '', t.type || 'success', t.timeout || 3500);
                    }, 150);
                }
            }
        } catch (e) {
            console.error(e);
        }

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: @json(session('warning')),
                confirmButtonText: 'OK'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: `<div class="text-left text-sm space-y-1">{!! implode('', $errors->all('<p>• :message</p>')) !!}</div>`,
                confirmButtonText: 'OK'
            });
        @endif
    });
</script>
@stack('scripts')
@endsection
