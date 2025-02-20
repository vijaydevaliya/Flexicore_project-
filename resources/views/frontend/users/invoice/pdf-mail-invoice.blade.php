</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta charset="UTF-8">
    <title>Invoice #{{$order->id}}</title>
    <style>
        html, body {
            margin: 10px;
            padding: 10px;
            font-family: 'DejaVu Sans', sans-serif; /* Supports ₹ symbol */
            background-color: #1c1c1c;
            color: #ffffff;
        }
        h1, h2, h3, h4, h5, h6, p, span, label {
            font-family: 'DejaVu Sans', sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            background-color: #262626;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.5);
        }
        table thead th {
            text-align: left;
            font-size: 16px;
            background-color: #ff850a; /* Orange Theme */
            color: #ffffff;
            padding: 12px;
        }
        table, th, td {
            border: 1px solid #444444;
            padding: 10px;
            font-size: 14px;
        }
        th {
            font-weight: bold;
        }
        td {
            vertical-align: top;
        }
        .heading {
            font-size: 26px;
            font-weight: bold;
            color: #ff850a; /* Orange Heading */
            margin-bottom: 20px;
        }
        .small-heading {
            font-size: 18px;
            font-weight: bold;
            color: #ffad33;
        }
        .total-heading {
            font-size: 18px;
            font-weight: bold;
            color: #ffad33;
        }
        .text-start {
            text-align: left;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .company-data span {
            display: block;
            font-size: 14px;
            color: white;
            margin-bottom: 4px;
        }
        .logo {
            width: 150px;
            height: auto;
        }
        .order-details tr:nth-child(even) {
            background-color: #333333;
        }
        .bg-orange {
            background-color: #ff850a; /* Bright Orange */
            color: #ffffff;
        }
        .footer-note {
            font-size: 14px;
            color: #aaaaaa;
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid #444444;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h2>
            Thank You for Your Order
        </h2>
        <p>
            Thank you for purchasing with {{$appSetting->website_name ?? 'MegaMart'}}
        </p>
    </div>
    <table class="order-details">
        <thead>
            <tr>
                <th colspan="2" class="text-start">
                    <img src="{{ public_path('logo/logo1.png') }}" alt="Logo" class="logo">
                </th>
                <th colspan="2" class="text-end company-data">
                    <span><strong>Invoice #{{$order->id}}</strong></span>
                    <span>Date: {{date('d / m / Y')}}</span>
                    <span>Zip code: 360003</span>
                    <span>Address: Morbi Road, Rajkot, Gujarat, India</span>
                </th>
            </tr>
            <tr class="bg-orange">
                <th colspan="2">Order Details</th>
                <th colspan="2">User Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Order Id:</td>
                <td>{{$order->id}}</td>
                <td>Full Name:</td>
                <td>{{$order->fullname}}</td>
            </tr>
            <tr>
                <td>Tracking Id/No.:</td>
                <td>{{$order->tracking_no}}</td>
                <td>Email Id:</td>
                <td>{{$order->email}}</td>
            </tr>
            <tr>
                <td>Ordered Date:</td>
                <td>{{$order->created_at->format('d-m-Y h:i A')}}</td>
                <td>Phone:</td>
                <td>{{$order->phone}}</td>
            </tr>
            <tr>
                <td>Payment Mode:</td>
                <td>{{$order->payment_mode}}</td>
                <td>Address:</td>
                <td>{{$order->address}}</td>
            </tr>
            <tr>
                <td>Order Status:</td>
                <td>{{$order->status_message}}</td>
                <td>Pin code:</td>
                <td>{{$order->pincode}}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th colspan="5" class="bg-orange">Order Items</th>
            </tr>
            <tr class="bg-orange">
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPrice = 0; @endphp
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{$item->id}}</td>
                <td>
                    {{$item->product->name}}
                    @if ($item->productColor)
                        <span>- Color: {{$item->productColor->color->name}}</span>
                    @endif
                </td>
                <td>₹{{$item->price}}</td>
                <td>{{$item->quantity}}</td>
                <td class="total-heading">₹{{$item->price * $item->quantity}}</td>
            </tr>
            @php $totalPrice += $item->price * $item->quantity; @endphp
            @endforeach
            <tr>
                <td colspan="4" class="total-heading">Total Amount</td>
                <td class="total-heading">₹{{$totalPrice}}</td>
            </tr>
            @if($order->coupon_code)
            <tr>
                <td colspan="4" class="total-heading">{{$appSetting->website_name ?? 'MegaMart'}}'s Discounted Amount</td>
                <td class="total-heading">₹{{$order->total_price}}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <p class="footer-note">
        Thank you for shopping with MegaMart! We appreciate your business.
    </p>

</body>
</html>
