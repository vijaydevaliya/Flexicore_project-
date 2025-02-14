<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification | MegaMart</title>
    <style>
        /* General Email Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c3e50;
            font-size: 24px;
            text-align: center;
        }

        p {
            color: #7f8c8d;
            font-size: 16px;
            line-height: 1.6;
            text-align: center;
        }

        .btn {
            display: block; /* Makes the button a block-level element */
            width: 200px;  /* Set a fixed width for the button */

            color: #ffffff;
            padding: 12px 25px;
            font-size: 16px;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            margin: 20px auto;  /* Centers the button horizontally */
        }



        .footer {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-top: 30px;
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
        <h1>Email Verification for MegaMart</h1>
        <p>Hello {{ $user->name }},</p>
        <p>Thank you for registering with MegaMart! We are excited to have you with us. Please verify your email address by clicking the button below:</p>
        <a href="{{ $verificationUrl }}" class="btn btn-primary">Verify Your Email</a>
        <p>If you didn't create an account with MegaMart, please ignore this email.</p>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{$appSetting->website_name ?? 'MegaMart'}}. All rights reserved.</p>
            <p><a href="{{ url('/') }}">Visit {{$appSetting->website_name ?? 'MegaMart'}}</a></p>

        </div>
    </div>
</body>
</html>
