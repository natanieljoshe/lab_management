HELPDESK LABORATORIUM — {{ strtoupper($eyebrow) }}
@if (!empty($ticketCode))Kode Tiket: {{ $ticketCode }}
@endif
{{ $heading }}

Halo {{ $recipientName }},

@foreach ($lines as $line)
@if (trim((string) $line) !== '')
{{ trim((string) $line) }}
@endif
@endforeach

@if (!empty($actionText) && !empty($actionUrl))
{{ $actionText }}: {{ $actionUrl }}
@endif

Salam,
Tim Pengelola Laboratorium

--
Email ini dikirim otomatis oleh sistem helpdesk laboratorium. Mohon tidak membalas langsung ke alamat pengirim ini.
