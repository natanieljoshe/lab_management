@php
    $introLine = $lines[0] ?? null;
    $detailLines = array_slice($lines, 1);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $emailSubject }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin:0; padding:0; background-color:#FBFAF5; color:#1A2D4A; font-family:'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background-color:#FBFAF5; border-collapse:collapse;">
        <tr>
            <td align="center" style="padding:36px 16px 48px;">
                {{-- Top orange hairline accent --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; border-collapse:collapse;">
                    <tr>
                        <td style="height:3px; background-color:#F57E21; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>
                </table>

                {{-- Main editorial card --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FEFDFA; border:1px solid #D9D6CC; border-top:0; border-collapse:collapse;">
                    {{-- Header bar --}}
                    <tr>
                        <td style="padding:22px 36px 20px; border-bottom:1px solid #E6E3DA;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td align="left" valign="middle" style="font-family:'Open Sans', Arial, sans-serif; font-size:10px; font-weight:700; letter-spacing:0.26em; text-transform:uppercase; color:#F57E21;">
                                        Helpdesk Laboratorium
                                    </td>
                                    @if (!empty($ticketCode))
                                        <td align="right" valign="middle">
                                            <span style="display:inline-block; background-color:#1A2D4A; color:#FBFAF5; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:11px; font-weight:700; letter-spacing:0.08em; padding:5px 11px;">
                                                {{ $ticketCode }}
                                            </span>
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Hero section --}}
                    <tr>
                        <td style="padding:36px 36px 12px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; margin-bottom:16px;">
                                <tr>
                                    <td valign="middle" style="width:32px; padding-right:12px;">
                                        <div style="width:32px; height:1px; background-color:#F57E21; font-size:0; line-height:0;">&nbsp;</div>
                                    </td>
                                    <td valign="middle" style="font-family:'Open Sans', Arial, sans-serif; font-size:10px; font-weight:700; letter-spacing:0.26em; text-transform:uppercase; color:#F57E21;">
                                        {{ $eyebrow }}
                                    </td>
                                </tr>
                            </table>

                            <h1 style="margin:0; font-family:'Cormorant Garamond', Georgia, 'Times New Roman', serif; font-size:32px; font-weight:600; line-height:1.12; color:#1A2D4A;">
                                {{ $heading }}
                            </h1>
                        </td>
                    </tr>

                    {{-- Body content --}}
                    <tr>
                        <td style="padding:16px 36px 32px;">
                            <p style="margin:0 0 14px; font-size:14px; line-height:1.75; color:#1A2D4A; font-weight:600;">
                                Halo {{ $recipientName }},
                            </p>

                            @if ($introLine)
                                <p style="margin:0 0 22px; font-size:14px; line-height:1.8; color:#505E73;">
                                    {{ $introLine }}
                                </p>
                            @endif

                            @if (!empty($detailLines))
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background-color:#F7F5EE; border-left:3px solid #F57E21; border-top:1px solid #E6E3DA; border-right:1px solid #E6E3DA; border-bottom:1px solid #E6E3DA; border-collapse:collapse; margin:0 0 26px;">
                                    <tr>
                                        <td style="padding:18px 22px;">
                                            @foreach ($detailLines as $line)
                                                @php
                                                    $trimmed = trim((string) $line);
                                                    $isBullet = str_starts_with($trimmed, '- ');
                                                    $isLabeled = !$isBullet && str_contains($trimmed, ': ') && strlen(explode(': ', $trimmed, 2)[0]) <= 28;
                                                @endphp
                                                @if ($trimmed !== '')
                                                    @if ($isLabeled)
                                                        @php
                                                            [$label, $value] = explode(': ', $trimmed, 2);
                                                        @endphp
                                                        <p style="margin:0 0 {{ $loop->last ? '0' : '10px' }}; font-size:13px; line-height:1.65; color:#1A2D4A;">
                                                            <span style="display:inline-block; font-size:10px; font-weight:700; letter-spacing:0.16em; text-transform:uppercase; color:#F57E21; padding-right:6px;">{{ $label }}</span>
                                                            <span style="color:#1A2D4A; white-space:pre-line;">{{ $value }}</span>
                                                        </p>
                                                    @else
                                                        <p style="margin:0 0 {{ $loop->last ? '0' : '10px' }}; font-size:13px; line-height:1.7; color:#1A2D4A; white-space:pre-line;">{{ $trimmed }}</p>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if (!empty($actionText) && !empty($actionUrl))
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; margin:6px 0 26px;">
                                    <tr>
                                        <td align="center" bgcolor="#1A2D4A" style="background-color:#1A2D4A; border:1px solid #1A2D4A;">
                                            <a href="{{ $actionUrl }}" target="_blank" rel="noopener"
                                                style="display:inline-block; padding:14px 28px; font-family:'Open Sans', Arial, sans-serif; font-size:11px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:#FBFAF5; text-decoration:none;">
                                                {{ $actionText }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="margin:0; font-size:13px; line-height:1.75; color:#505E73;">
                                Salam,<br>
                                <strong style="color:#1A2D4A;">Tim Pengelola Laboratorium</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Fallback URL bar --}}
                    @if (!empty($actionText) && !empty($actionUrl))
                        <tr>
                            <td style="padding:18px 36px; border-top:1px solid #E6E3DA; background-color:#FBFAF5;">
                                <p style="margin:0; font-size:11px; line-height:1.6; color:#6A7688; word-break:break-all;">
                                    Jika tombol <strong>{{ $actionText }}</strong> tidak dapat diklik, salin dan buka tautan berikut di browser:<br>
                                    <a href="{{ $actionUrl }}" style="color:#1A2D4A; text-decoration:underline;">{{ $actionUrl }}</a>
                                </p>
                            </td>
                        </tr>
                    @endif

                    {{-- Dark navy footer matching user home --}}
                    <tr>
                        <td style="padding:24px 36px; background-color:#1A2D4A; color:#D5DCE6;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td align="left" style="font-family:'Open Sans', Arial, sans-serif; font-size:10px; font-weight:700; letter-spacing:0.22em; text-transform:uppercase; color:#F57E21;">
                                        Helpdesk Laboratorium
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:10px; font-family:'Open Sans', Arial, sans-serif; font-size:11px; line-height:1.6; color:#A8B4C6;">
                                        Email ini dikirim otomatis oleh sistem helpdesk laboratorium. Mohon tidak membalas langsung ke alamat pengirim ini.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
