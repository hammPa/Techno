<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <title>{{ $subject ?? 'Notifikasi TemuMUA' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3ede2;color:#221a16;font-family:'DM Sans',Arial,Helvetica,sans-serif;-webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3ede2;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background-color:#ffffff;border:1px solid rgba(34,26,22,0.14);">
                    <tr>
                        <td style="padding:26px 32px 20px 32px;border-bottom:1px solid rgba(34,26,22,0.12);">
                            <a href="{{ route('home') }}" style="font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1;letter-spacing:-0.03em;color:#221a16;text-decoration:none;">TemuMUA</a>
                            <span style="display:inline-block;margin-left:8px;font-size:10px;letter-spacing:0.18em;text-transform:uppercase;color:#8c3d26;font-weight:600;">Notifikasi</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 20px 0;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.15;font-weight:400;color:#221a16;letter-spacing:-0.02em;">{{ $heading }}</h1>

                            <p style="margin:0 0 16px 0;font-size:15px;line-height:1.7;color:rgba(34,26,22,0.78);">Halo {{ $name }},</p>

                            @foreach($lines as $line)
                                <p style="margin:0 0 14px 0;font-size:15px;line-height:1.7;color:rgba(34,26,22,0.78);">{{ $line }}</p>
                            @endforeach

                            @if(!empty($details))
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0;border:1px solid rgba(34,26,22,0.12);background-color:#f3ede2;">
                                    @foreach($details as $detailLabel => $detailValue)
                                        <tr>
                                            <td style="padding:10px 14px;border-bottom:1px solid rgba(34,26,22,0.08);font-size:11px;letter-spacing:0.08em;text-transform:uppercase;color:rgba(34,26,22,0.55);width:40%;vertical-align:top;">{{ $detailLabel }}</td>
                                            <td style="padding:10px 14px;border-bottom:1px solid rgba(34,26,22,0.08);font-size:14px;color:#221a16;font-weight:500;vertical-align:top;">{!! nl2br(e((string) $detailValue)) !!}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            @if($actionText && $actionUrl)
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 0 0;">
                                    <tr>
                                        <td style="background-color:#8c3d26;">
                                            <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 22px;font-size:14px;font-weight:600;line-height:1.2;color:#f3ede2;text-decoration:none;">{{ $actionText }}</a>
                                        </td>
                                    </tr>
                                </table>
                                <p style="margin:18px 0 0 0;font-size:12px;line-height:1.6;color:rgba(34,26,22,0.5);">Jika tombol tidak berfungsi, salin tautan berikut ke browser Anda:<br><span style="word-break:break-all;color:#8c3d26;">{{ $actionUrl }}</span></p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px 26px 32px;border-top:1px solid rgba(34,26,22,0.12);">
                            <p style="margin:0;font-size:12px;line-height:1.6;color:rgba(34,26,22,0.5);">Email ini dikirim otomatis oleh TemuMUA karena ada aktivitas pada akun atau pesanan Anda. Mohon tidak membalas email ini.</p>
                        </td>
                    </tr>
                </table>
                <p style="margin:18px 0 0 0;font-size:11px;color:rgba(34,26,22,0.45);">&copy; {{ date('Y') }} TemuMUA</p>
            </td>
        </tr>
    </table>
</body>
</html>
