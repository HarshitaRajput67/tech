<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Quote Request</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f8f9fa; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                
                <table width="600" cellpadding="20" cellspacing="0" style="background:#ffffff; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">

                    <tr>
                        <td align="center" style="background:#6d28d9; color:#fff; border-radius:10px 10px 0 0;">
                            <h2 style="margin:0; padding:10px;">New Project Quote Request</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="color:#333; font-size:16px;">
                            <p><strong>Name:</strong> {{ $name }}</p>
                            <p><strong>Email:</strong> {{ $email }}</p>
                            <p><strong>Project Type:</strong> {{ $type }}</p>

                            <p style="margin-top:20px;"><strong>Details:</strong></p>
                            <p>{{ $details }}</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
