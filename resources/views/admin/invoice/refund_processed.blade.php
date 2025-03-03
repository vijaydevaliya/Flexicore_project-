<!DOCTYPE html>
<html>
<head>
    <title>Your Refund Has Been Processed</title>
</head>
<body>
    <h1>Hello {{ $order->fullname }},</h1>

    <p>We are happy to inform you that your refund for order ID <strong>{{ $order->id }}</strong> has been successfully processed.</p>

    <p><strong>Refund Amount:</strong> ₹{{ number_format($order->refund_amount, 2) }}</p>

    <p>Your refund has been approved by our admin team, and the processing through Razorpay may take 2 to 4 business days to reflect in your account.</p>

    <p>If you have any further questions or concerns, feel free to reach out to our support team.</p>

    <p>Thank you for shopping with us!</p>

    <p>Best regards,<br>The {{ $appSetting->website_name ?? 'MegaMart' }} Team</p>
</body>
</html>
