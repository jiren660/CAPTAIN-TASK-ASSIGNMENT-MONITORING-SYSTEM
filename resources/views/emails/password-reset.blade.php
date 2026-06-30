<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 40px; color: #334155;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
        <h1 style="color: #4f46e5; margin-bottom: 8px; font-size: 24px;">Reset your password</h1>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 24px;">Hi {{ $user->first_name }},</p>
        <p style="font-size: 16px; line-height: 1.6; margin-bottom: 24px;">
            We received a request to reset the password for your Captain account. Click the button below to set a new password. This link will expire in <strong>60 minutes</strong>.
        </p>
        <div style="text-align: center; margin-bottom: 32px;">
            <a href="{{ $resetUrl }}"
               style="display: inline-block; padding: 14px 28px; background-color: #4f46e5; color: #ffffff; text-decoration: none; font-weight: bold; border-radius: 8px; font-size: 16px; letter-spacing: 0.01em;">
                Reset Password
            </a>
        </div>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 16px;">
            If the button doesn't work, copy and paste this link into your browser:
        </p>
        <p style="font-size: 12px; word-break: break-all; background: #f1f5f9; padding: 12px; border-radius: 6px; color: #475569;">
            {{ $resetUrl }}
        </p>
        <p style="font-size: 14px; color: #64748b; line-height: 1.5; margin-top: 24px; margin-bottom: 0;">
            If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged.
        </p>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 32px 0;">
        <p style="font-size: 12px; color: #94a3b8; text-align: center;">
            &copy; {{ date('Y') }} Captain TAMS. All rights reserved.
        </p>
    </div>
</body>
</html>
