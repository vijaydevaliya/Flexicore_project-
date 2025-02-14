<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center; /* Center all text */
        }
        h2 {
            color: #2c3e50;
            font-size: 24px;
        }
        p {
            font-size: 16px;
            color: #7f8c8d;
            line-height: 1.6;
        }
        .otp {
            display: inline-block;
            background-color: #f39c12;
            color: white;
            padding: 15px 25px;
            font-size: 24px;
            font-weight: bold;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #7f8c8d;
        }
        .footer a {
            color: #f39c12;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Reset OTP</h2>
        <p>Hi there,</p>
        <p>We received a request to reset your password. Please use the OTP below to proceed:</p>

        <!-- Centered OTP -->
        <p><span class="otp">{{ $otp }}</span></p>

        <p>This OTP will expire in 10 minutes.</p>
        <p>If you did not request a password reset, please ignore this email.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{$appSetting->website_name ?? 'MegaMart'}}. All rights reserved.</p>
            <p><a href="{{ url('/') }}">Visit {{$appSetting->website_name ?? 'MegaMart'}}</a></p>
        </div>
    </div>
</body>
</html>
