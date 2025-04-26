<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password111</title>
</head>
<body>
    <h2>Hello {{ $data['name'] }},</h2>

    <p>You requested a password reset for your account.</p>

    <p>
        <a href="{{ $data['reset_link'] }}" style="background: #3490dc; color: white; padding: 10px 20px; text-decoration: none;">
            Reset Password
        </a>
    </p>

    <p>If you didn’t request this, you can safely ignore this email.</p>

    <p>Thanks,<br/>{{ get_option('site_name') }}</p>
</body>
</html>
