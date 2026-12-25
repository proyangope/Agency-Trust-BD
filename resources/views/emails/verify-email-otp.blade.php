<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email — AgencyTrust BD</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background-color:#ffffff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;">
                    <tr>
                        <td style="background-color:#0f172a;padding:24px 28px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background-color:#059669;color:#ffffff;font-weight:700;font-size:15px;border-radius:10px;width:36px;height:36px;text-align:center;vertical-align:middle;">
                                        AT
                                    </td>
                                    <td style="padding-left:12px;">
                                        <span style="display:block;font-size:18px;font-weight:700;color:#ffffff;letter-spacing:-0.01em;">
                                            AgencyTrust <span style="color:#34d399;">BD</span>
                                        </span>
                                        <span style="display:block;font-size:11px;color:#94a3b8;">
                                            Verified Study Abroad &amp; Migration Directory
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 12px;font-size:20px;font-weight:700;color:#0f172a;">
                                Verify your email address
                            </h1>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                                Hello <strong>{{ $user->full_name }}</strong>,<br>
                                Use the 6-digit verification code below to activate your AgencyTrust BD account.
                            </p>

                            <div style="background-color:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:20px 16px;text-align:center;margin:0 0 20px;">
                                <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#047857;margin-bottom:8px;">
                                    Your Verification Code
                                </span>
                                <span style="display:inline-block;font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:800;letter-spacing:0.32em;color:#064e3b;padding-left:0.32em;">
                                    {{ $otpCode }}
                                </span>
                            </div>

                            <p style="margin:0 0 16px;font-size:13px;line-height:1.5;color:#334155;">
                                <strong>Expires in {{ $expiresInMinutes }} minutes.</strong> Never share this code with anyone, including agency representatives.
                            </p>

                            <hr style="border:none;border-top:1px solid #e2e8f0;margin:22px 0;">

                            <p style="margin:0;font-size:12px;line-height:1.5;color:#64748b;">
                                Security notice: If you did not create an account or request this code on AgencyTrust BD, please ignore this email—no further action is required.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
