<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="margin:0; padding:0; background:#f4f6f9; font-family:Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" 
       style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

    <!-- HEADER -->
    <tr>
        <td style="background:#0d6efd; padding:20px; color:#ffffff; text-align:center;">
            <h2 style="margin:0;">🏠 New Property Lead Received</h2>
        </td>
    </tr>

    <!-- BODY -->
    <tr>
        <td style="padding:25px;">

            <p style="font-size:15px; color:#555;">
                Good News! 🎉 You have received a new inquiry for your property listing.
            </p>

            <table width="100%" cellpadding="8" cellspacing="0" 
                   style="border-collapse:collapse; margin-top:15px;">

                <tr style="background:#f8f9fa;">
                    <td><strong>Property Title:</strong></td>
                    <td>{{ $property->title }}</td>
                </tr>

                <tr>
                    <td><strong>Price:</strong></td>
                    <td>₹{{ number_format($property->price) }}</td>
                </tr>

                <tr style="background:#f8f9fa;">
                    <td><strong>Location:</strong></td>
                    <td>{{ $property->address }}</td>
                </tr>

            </table>

            <hr style="margin:25px 0; border:none; border-top:1px solid #eee;">

            <h4 style="margin-bottom:10px; color:#333;">👤 Buyer Details</h4>

            <table width="100%" cellpadding="8" cellspacing="0" 
                   style="border-collapse:collapse;">

                <tr style="background:#f8f9fa;">
                    <td><strong>Name:</strong></td>
                    <td>{{ $lead->name }}</td>
                </tr>

                <tr>
                    <td><strong>Phone:</strong></td>
                    <td>{{ $lead->phone }}</td>
                </tr>

                <tr style="background:#f8f9fa;">
                    <td><strong>Email:</strong></td>
                    <td>{{ $lead->email }}</td>
                </tr>

            </table>

            <p style="margin-top:25px; font-size:14px; color:#777;">
                Please contact the buyer as soon as possible to close the deal faster.
            </p>

        </td>
    </tr>

    <!-- FOOTER -->
    <tr>
        <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#888;">
            © {{ date('Y') }} Real Estate Portal. All rights reserved.
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>