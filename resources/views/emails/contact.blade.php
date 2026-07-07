<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>New Contact Form Submission</title>
<style>
  /* Simple responsive styles (some clients ignore <style>, but it's fine for progressive enhancement) */
  @media only screen and (max-width: 600px) {
    .container { width: 100% !important; }
    .two-col { display: block !important; width: 100% !important; }
    .stack { display: block !important; width: 100% !important; }
    .pad-sm { padding: 12px !important; }
  }
</style>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; font-family: Arial, Helvetica, sans-serif; -webkit-font-smoothing:antialiased;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6; padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" class="container" width="620" cellpadding="0" cellspacing="0" style="width:100%; max-width:620px; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.08);">
          <!-- Header -->
          <tr>
            <td style="background:#0b74de; padding:18px 20px; color:#ffffff;">
              <table role="presentation" width="100%">
                <tr>
                  <td style="font-size:18px; font-weight:600;">New Contact Form Submission</td>
                  <td align="right" style="font-size:18px; opacity:0.95;">Nectar Live</td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:20px;">
              <p style="margin:0 0 12px 0; color:#111827; font-size:15px;">
                Dear {{ $name }},
              </p>

              <p style="margin:0 0 16px 0; color:#374151; font-size:14px;">
                You have received a new inquiry through the contact form on your website. Details are below.
              </p>

              <!-- Contact details card -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6e9ee; border-radius:6px;">
                <tr>
                  <td style="padding:16px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td style="font-size:13px; color:#6b7280; width:140px; padding-bottom:8px;">Name</td>
                        <td style="font-size:14px; color:#111827; padding-bottom:8px;">{{ $name }}</td>
                      </tr>
                      <tr>
                        <td style="font-size:13px; color:#6b7280; padding-bottom:8px;">Email</td>
                        <td style="font-size:14px; color:#111827; padding-bottom:8px;">{{ $email }}</td>
                      </tr>
                      <tr>
                        <td style="font-size:13px; color:#6b7280; padding-bottom:8px;">Phone</td>
                        <td style="font-size:14px; color:#111827; padding-bottom:8px;">{{ $phone }}</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <!-- Message -->
              <div style="margin-top:14px; padding:14px; border-radius:6px; background:#f9fafb; border:1px solid #eef2f7;">
                <div style="font-size:13px; color:#6b7280; margin-bottom:8px;"> Message</div>
                <div style="font-size:14px; color:#111827; white-space:pre-wrap;">{{ $messageText }}</div>
              </div>

              <p style="margin:18px 0 0 0; color:#6b7280; font-size:13px;">
                If this message is not relevant to your team, kindly forward it to the concerned department.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc; padding:14px 20px; font-size:12px; color:#6b7280; text-align:center;">
              <div style="margin-bottom:6px;">Thank you,</div>
              <div style="font-weight:600; color:#111827;">Nectar Live – Automated Notification System</div>
              <div style="margin-top:8px; font-size:11px; color:#9ca3af;">This is an automated message — do not reply directly to this email.</div>
            </td>
          </tr>
        </table>

      </td>
    </tr>
  </table>
</body>
</html>
