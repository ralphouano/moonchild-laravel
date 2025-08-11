<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - Moonchild</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            height: 60px;
            margin-bottom: 20px;
        }
        h1 {
            color: #4b0082;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #f4005e, #b70d76);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 20px 0;
            transition: all 0.3s ease;
        }
        .verify-button:hover {
            background: linear-gradient(135deg, #b70d76, #f4005e);
            transform: translateY(-2px);
        }
        .alternative-link {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #f4005e;
        }
        .alternative-link p {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #666;
        }
        .alternative-link a {
            color: #f4005e;
            word-break: break-all;
            font-size: 13px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to Moonchild!</h1>
            <p class="subtitle">Hi {{ $user->first_name }}, please verify your email address to complete your registration.</p>
        </div>

        <div style="text-align: center;">
            <p>Click the button below to verify your email address:</p>
            <a href="{{ $verificationUrl }}" class="verify-button">Verify Email Address</a>
        </div>

        <div class="alternative-link">
            <p><strong>Button not working?</strong> Copy and paste this link into your browser:</p>
            <a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a>
        </div>

        <div class="warning">
            <strong>Security Notice:</strong> This verification link will expire in 24 hours. If you didn't create an account with Moonchild, please ignore this email.
        </div>

        <div class="footer">
            <p>Thank you for choosing Moonchild Bespoke Accessories!</p>
            <p>If you have any questions, please contact our support team.</p>
        </div>
    </div>
</body>
</html>