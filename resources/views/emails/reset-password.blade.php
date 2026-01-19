<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello {{ $user->name }},</h2>
        <p>You requested to reset your password.</p>
        <p>Click the button below to reset it:</p>
        <p><a href="{{ $resetUrl }}" class="btn">Reset Password</a></p>
        <p>If you didn’t request this, ignore this email.</p>
        <br>
        <p>Thanks,<br>WealthBuilder Team</p>
    </div>
</body>
</html>
