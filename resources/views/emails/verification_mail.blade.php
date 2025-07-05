<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap"
        rel="stylesheet">
</head>

<body
    style="margin: 0; padding: 20px; background-color: #f5f5f5; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif;">
    <table width="850" align="center"
        style="background: #ffffff; border-radius: 8px; padding: 30px; border-collapse: collapse; font-family: 'Plus Jakarta Sans', sans-serif;">
        
        <!-- Header -->
        <tr>
            <td style="border-bottom: 1px solid #e0e0e0; padding: 30px; text-align: center;">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 40px 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 0 10px;">
                            <h2 style="margin-top: 0; font-weight: 600; color: #333;">Welcome, {{ $data['name'] }}!</h2>
                            <p style="font-size: 16px; color: #555; line-height: 1.6;">
                                We're excited to have you on board. To complete your registration, please verify your email address by clicking the button below:
                            </p>

                            <p style="margin: 30px 0;">
                                <a href="{{ $data['verify_link'] }}" 
                                   style="background-color: #0057ff; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 500; display: inline-block;">
                                    Verify Email Address
                                </a>
                            </p>

                            <p style="font-size: 14px; color: #888;">
                                Or copy and paste this link into your browser:<br>
                                <a href="{{ $data['verify_link'] }}" style="color: #0057ff;">{{ $data['verify_link'] }}</a>
                            </p>

                            <p style="font-size: 16px; color: #555; line-height: 1.6;">
                                If you did not sign up for an account, please disregard this message.
                            </p>

                            <p style="font-size: 16px; color: #333; font-weight: 500; margin-top: 40px;">
                                Best regards,<br>
                                The {{ get_option('site_name') }} Team
                            </p>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #e0e0e0;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="50%">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Small Logo"
                                 style="max-width: 80px; display: block; margin-bottom: 10px;">
                            <p style="margin: 0; font-size: 14px; color: #777;">
                                1-800RealEstate.com Inc.<br>
                                380 Broadway, Providence, RI 02909
                            </p>
                        </td>
                        <td width="50%" style="text-align: right;">
                            <a href="{{ url('/page/privacy-policy') }}"
                               style="font-size: 14px; color: #777; text-decoration: none;">
                                Privacy Policy
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Copyright -->
    <p style="margin-top: 20px; font-size: 13px; color: #aaa;">© 2025 {{ get_option('site_name') }}. All rights reserved.</p>
</body>

</html>