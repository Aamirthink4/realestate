<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Property Inquiry</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f9; font-family: Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

    <!-- Header -->
    <tr>
        <td style="background:#0d6efd; padding:20px; text-align:center; color:#ffffff;">
            <h2 style="margin:0;">🏠 New Inquiry Received</h2>
            <p style="margin:5px 0 0;">Someone is interested in your property</p>
        </td>
    </tr>

    <!-- Property Info -->
    <tr>
        <td style="padding:20px;">
            <div style="background:#f1f5ff; padding:15px; border-radius:6px;">
                <strong>Property ID:</strong> {{ $inquiry->property_id }}
            </div>
        </td>
    </tr>

    <!-- Buyer Details -->
    <tr>
        <td style="padding:0 20px 20px;">
            <h3 style="margin-bottom:10px; color:#333;">Buyer Details</h3>

            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">

                <tr style="background:#f9fafc;">
                    <td><strong>Name:</strong></td>
                    <td>{{ $inquiry->name }}</td>
                </tr>

                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $inquiry->email }}</td>
                </tr>

                <tr style="background:#f9fafc;">
                    <td><strong>Phone:</strong></td>
                    <td>{{ $inquiry->phone }}</td>
                </tr>

                <tr>
                    <td><strong>User Type:</strong></td>
                    <td>{{ ucfirst($inquiry->user_type) }}</td>
                </tr>

                <tr style="background:#f9fafc;">
                    <td><strong>Reason:</strong></td>
                    <td>{{ ucfirst($inquiry->reason) }}</td>
                </tr>

            </table>
        </td>
    </tr>

    <!-- Message Section -->
    <tr>
        <td style="padding:0 20px 20px;">
            <h3 style="margin-bottom:10px; color:#333;">Message</h3>
            <div style="background:#f8f9fa; padding:15px; border-left:4px solid #0d6efd; border-radius:6px;">
                {{ $inquiry->message }}
            </div>
        </td>
    </tr>

    <!-- CTA Button -->
    <!-- <tr>
        <td align="center" style="padding:20px;">
            <a href="{{ url('/property/'.$inquiry->property_id) }}"
               style="background:#0d6efd; color:#ffffff; padding:12px 25px;
                      text-decoration:none; border-radius:5px; display:inline-block;">
                View Property
            </a>
        </td>
    </tr> -->

    <!-- Footer -->
    <tr>
        <td style="background:#f4f6f9; text-align:center; padding:15px; font-size:12px; color:#777;">
            This inquiry was generated from your property listing.<br>
            Please respond to the buyer as soon as possible.
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>