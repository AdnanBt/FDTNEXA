
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FDTNexa Company Invitation</title>
</head>
<body style="margin:0;padding:30px 15px;background:#0B1220;font-family:Arial,sans-serif;color:#e2e8f0;">

    <div style="max-width:560px;margin:auto;background:#111C2D;border:1px solid #26364b;border-radius:14px;overflow:hidden;">

        <div style="padding:30px;text-align:center;border-bottom:1px solid #26364b;">
            <h1 style="margin:0;color:#06B6D4;font-size:28px;">FDTNexa</h1>
            <p style="color:#94a3b8;font-size:13px;margin-bottom:0;">
                Geotechnical Engineering Software
            </p>
        </div>

        <div style="padding:35px 30px;">

            <h2 style="color:#ffffff;font-size:22px;">
                You're invited!
            </h2>

            <p style="color:#cbd5e1;line-height:1.7;">
                You have been invited to join
                <strong style="color:#06B6D4;">{{ $companyName }}</strong>
                as a company technician on FDTNexa.
            </p>

            <p style="color:#cbd5e1;line-height:1.7;">
                Accept your invitation using the button below.
            </p>

            <div style="text-align:center;margin:35px 0;">
                <a href="{{ $acceptUrl }}"
                   style="display:inline-block;padding:15px 30px;background:#06B6D4;color:#07111f;text-decoration:none;border-radius:8px;font-weight:bold;">
                    Accept Invitation
                </a>
            </div>

            <p style="color:#94a3b8;font-size:13px;line-height:1.6;">
                This invitation expires on:
                <strong>{{ $expiresAt->format('d M Y, h:i A') }}</strong>
            </p>

            <p style="color:#94a3b8;font-size:12px;line-height:1.6;">
                If you were not expecting this invitation, you can safely ignore this email.
            </p>

        </div>

        <div style="padding:20px;text-align:center;border-top:1px solid #26364b;">
            <p style="margin:0;color:#64748b;font-size:12px;">
                © {{ date('Y') }} FDTNexa · Geotechnical Engineering Software
            </p>
        </div>

    </div>

</body>
</html>
