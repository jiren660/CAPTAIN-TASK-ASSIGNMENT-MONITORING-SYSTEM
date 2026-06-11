<!DOCTYPE html>
<html>
<head>
    <title>Verify Your Email</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 40px; color: #334155;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
        <h1 style="color: #4f46e5; margin-bottom: 24px; font-size: 24px;">Welcome to Captain, {{ $user->first_name }}!</h1>
        <p style="font-size: 16px; line-height: 1.6; margin-bottom: 24px;">
            Thank you for creating an account with us. To complete your registration and start managing your tasks, please verify your email address by clicking the button below.
        </p>
        <div style="text-align: center; margin-bottom: 32px;">
            <a href="{{ url('/verify-email/' . $token) }}" style="display: inline-block; padding: 12px 24px; background-color: #4f46e5; color: #ffffff; text-decoration: none; font-weight: bold; border-radius: 8px; font-size: 16px;">
                Verify Email Address
            </a>
        </div>
        <p style="font-size: 14px; color: #64748b; line-height: 1.5; margin-bottom: 0;">
            If you did not create an account, no further action is required.
        </p>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 32px 0;">
        <p style="font-size: 12px; color: #94a3b8; text-align: center;">
            &copy; {{ date('Y') }} Captain TAMS. All rights reserved.
        </p>
    </div>
</body>
</html>
