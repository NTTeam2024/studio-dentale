<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New KSL Website Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e1e8ed;">
        <div style="background-color: #0c2340; padding: 20px; text-align: center; color: #ffffff;">
            <h2 style="margin: 0; font-size: 20px;">Khandwala Securities Limited (KSL)</h2>
            <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.9;">New Form Inquiry Received</p>
        </div>
        <div style="padding: 30px; color: #333333; line-height: 1.6;">
            <p style="font-size: 16px; margin-top: 0;">Hello Admin,</p>
            <p>You have received a new submission from the KSL website. Here are the details:</p>
            
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                <tr style="border-bottom: 1px solid #eeeeee;">
                    <td style="padding: 10px 0; font-weight: bold; width: 30%;">Full Name:</td>
                    <td style="padding: 10px 0;">{{ $full_name ?? 'N/A' }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #eeeeee;">
                    <td style="padding: 10px 0; font-weight: bold;">Email Address:</td>
                    <td style="padding: 10px 0;"><a href="mailto:{{ $email }}" style="color: #0c2340;">{{ $email ?? 'N/A' }}</a></td>
                </tr>
                <tr style="border-bottom: 1px solid #eeeeee;">
                    <td style="padding: 10px 0; font-weight: bold;">Contact Number:</td>
                    <td style="padding: 10px 0;">{{ $phone ?? 'N/A' }}</td>
                </tr>
                @if(!empty($subject))
                <tr style="border-bottom: 1px solid #eeeeee;">
                    <td style="padding: 10px 0; font-weight: bold;">Subject:</td>
                    <td style="padding: 10px 0;">{{ $subject }}</td>
                </tr>
                @endif
                @if(!empty($city))
                <tr style="border-bottom: 1px solid #eeeeee;">
                    <td style="padding: 10px 0; font-weight: bold;">City:</td>
                    <td style="padding: 10px 0;">{{ $city }}</td>
                </tr>
                @endif
                @if(!empty($message_body))
                <tr>
                    <td style="padding: 10px 0; font-weight: bold; vertical-align: top;">Message / Details:</td>
                    <td style="padding: 10px 0;">{!! nl2br(e($message_body)) !!}</td>
                </tr>
                @endif
            </table>

            <p style="font-size: 13px; color: #777777; margin-bottom: 0;">This email was automatically sent from Khandwala Securities Limited (KSL) website contact system.</p>
        </div>
    </div>
</body>
</html>
