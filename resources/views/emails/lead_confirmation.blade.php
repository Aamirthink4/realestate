<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Property Inquiry Confirmation</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:30px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#0d6efd; padding:20px; text-align:center; color:#ffffff;">
                            <h2 style="margin:0;">Enquiry Submitted Successfully 🎉</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333333;">

                            <p style="font-size:16px;">Hello <strong>{{ $lead->name }}</strong>,</p>

                            <p style="font-size:15px; line-height:1.6;">
                                Thank you for showing interest in the following property:
                            </p>

                            <div style="background:#f8f9fa; padding:15px; border-radius:6px; margin:15px 0;">
                                <strong>{{ $property->title }}</strong>
                            </div>

                            <hr style="border:none; border-top:1px solid #eeeeee; margin:25px 0;">

                            <h3 style="margin-bottom:15px;">📞 Owner Contact Details</h3>

                            <p style="margin:8px 0;">
                                <strong>Name:</strong> {{ $property->user->name }}
                            </p>

                            <p style="margin:8px 0;">
                                <strong>Phone:</strong>
                                <a href="tel:{{ $ownerPhone }}" style="color:#0d6efd; text-decoration:none;">
                                    {{ $ownerPhone }}
                                </a>
                            </p>

                            <p style="margin:8px 0;">
                                <strong>Website:</strong><br>
                                <a href="{{ $websiteUrl }}" target="_blank"
                                    style="display:inline-block; margin-top:8px; background:#0d6efd; color:#ffffff; padding:10px 18px; border-radius:4px; text-decoration:none; font-size:14px;">
                                    Visit Website
                                </a>
                            </p>

                            <hr style="border:none; border-top:1px solid #eeeeee; margin:25px 0;">

                            <p style="font-size:14px; color:#666;">
                                The owner may also contact you shortly regarding your inquiry.
                            </p>

                            <p style="margin-top:30px;">
                                Regards,<br>
                                <strong>Delicious4u Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f8f9fa; padding:15px; text-align:center; font-size:12px; color:#888;">
                            © {{ date('Y') }} Delicious4u. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
