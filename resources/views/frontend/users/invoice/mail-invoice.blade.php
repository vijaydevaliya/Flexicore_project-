<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{$order->id}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f7f7f7; /* Light background for email compatibility */
            color: #333333; /* Dark text for readability */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #dddddd;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }
        table th {
            background-color: #ff850a; /* Orange header background */
            color: #ffffff; /* White text for headers */
        }
        .heading {
            font-size: 24px;
            font-weight: bold;
            color: #ff850a; /* Orange heading color */
            margin-bottom: 20px;
        }
        .total-heading {
            font-weight: bold;
            color: #ff850a;
        }
        .footer-note {
            font-size: 12px;
            text-align: center;
            color: #555555;
            margin-top: 20px;
        }
        .company-data span, .text-muted {
            font-size: 12px;
            color: #666666;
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

    <div>
        <h1 class="heading">{{$appSetting->website_name ?? 'MegaMart'}}</h1>
        <table>
            <tr>
                <td colspan="2">
                    <strong>Invoice #{{$order->id}}</strong><br>
                    <span>Date: {{date('d / m / Y')}}</span><br>
                    <span>Zip code: 360003</span><br>
                    <span>Address: Morbi Road, Rajkot, Gujarat, India</span>
                </td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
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
            Thank you for shopping with {{$appSetting->website_name ?? 'MegaMart'}}! We appreciate your business.
        </p>
    </div>
</body>
</html>

