<!DOCTYPE html>
<html>
<head>
    <title>Your Order Has Been Cancelled</title>
</head>
<body>
    <h1>Hello {{ $order->fullname }},</h1>

    <p>We regret to inform you that your order with ID <strong>{{ $order->id }}</strong> has been cancelled.</p>

    <p><strong>Reason for cancellation:</strong> {{ $order->cancellation_reason }}</p>

    @if($order->payment_mode != 'Cash on Delivery')
        <p>We are processing your refund, and it may take 2-3 business days for the amount to be credited back to your account. We appreciate your patience during this time.</p>
    @else
        <p>Since your payment was made using Cash on Delivery, no refund is required. Thank you for your understanding.</p>
    @endif

    <!-- Display Order Items -->
    <h3>Order Items:</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td>{{ $item->product->name}}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Optional: Show total price -->
    <p><strong>Total Amount:</strong> {{ number_format($order->total_price, 2) }}</p>

    <p>If you have any further questions or concerns, feel free to reach out to our support team.</p>

    <p>Thank you for shopping with us!</p>
    <p>Best regards,<br>{{$appSetting->website_name ?? 'MegaMart'}} Team</p>
</body>
</html>
