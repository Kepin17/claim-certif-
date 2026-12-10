<!DOCTYPE html>
<html lang="@yield('lang', 'en')">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>@yield('title')</title>
    <style>
        @media (max-width: 600px) {
            .shell { padding: 24px 12px !important; }
            .card  { padding: 28px 22px !important; }
            .h1    { font-size: 23px !important; }
            .otp   { font-size: 28px !important; letter-spacing: 8px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#F4F3EF;-webkit-text-size-adjust:100%;">
    {{-- Inbox preview text --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">@yield('preheader')</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F4F3EF;">
        <tr>
            <td class="shell" align="center" style="padding:40px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:560px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Helvetica,Arial,sans-serif;">

                    {{-- Wordmark --}}
                    <tr>
                        <td style="padding:0 4px 18px;">
                            <span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#3478F6;vertical-align:middle;"></span>
                            <span style="font-family:Georgia,'Times New Roman',serif;font-size:17px;color:#1C1B18;vertical-align:middle;margin-left:6px;">Certificate Claim</span>
                        </td>
                    </tr>

                    {{-- Card --}}
                    <tr>
                        <td class="card" style="background:#FFFFFF;border:1px solid #E6E4DE;border-radius:12px;padding:40px;">
                            <p style="margin:0 0 10px;font-size:12px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:@yield('eyebrowColor', '#3478F6');">@yield('eyebrow')</p>
                            <h1 class="h1" style="margin:0 0 20px;font-family:Georgia,'Times New Roman',serif;font-size:26px;font-weight:normal;line-height:1.25;color:#1C1B18;">@yield('heading')</h1>
                            <div style="font-size:15px;line-height:1.65;color:#4A4843;">
                                @yield('content')
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:22px 4px 0;font-size:12px;line-height:1.6;color:#8C8980;">
                            @yield('footnote', 'This is an automated message from Certificate Claim.')<br>
                            &copy; {{ date('Y') }} Certificate Claim &middot; HMPTI
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
