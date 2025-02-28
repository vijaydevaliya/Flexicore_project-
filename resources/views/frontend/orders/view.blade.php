@extends('layouts.app')

@section('title', 'My Order Details')

@section('content')

<div class="py-3 py-md-5">
    <div class="container">
        <div class="row">
            @if (session('success'))
                <h5 class="alert alert-success mb-2">{{ session('success') }}</h5>
            @endif
            @if (session('error'))
                <h5 class="alert alert-danger mb-2">{{ session('error') }}</h5>
            @endif
            <div class="col-md-12">
                <div class="shadow bg-white p-3">
                    <h4 class="text-primary">
                        <i class="fa fa-shopping-cart text-dark"></i> My Order Details
                        <a href="{{ url('orders') }}" class="btn btn-danger btn-sm float-end">Back</a>
                    </h4>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Order Details</h5>
                            <hr>
                            <h6>Order ID: {{ $order->id }}</h6>
                            <h6>Tracking No: {{ $order->tracking_no }}</h6>
                            <h6>Ordered Date: {{ $order->created_at->format('d-m-Y h:i A') }}</h6>
                            <h6>Payment Mode: {{ $order->payment_mode }}</h6>
                            <h6 class="border p-2 {{ $order->status_message == 'Cancelled' ? 'text-danger' : 'text-success' }}">
                                Order Status Message: <span class="text-uppercase">{{ $order->status_message }}</span>
                            </h6>

                        </div>
                        <div class="col-md-6">
                            <h5>User Details</h5>
                            <hr>
                            <h6>Full Name: {{ $order->fullname }}</h6>
                            <h6>Email ID: {{ $order->email }}</h6>
                            <h6>Phone: {{ $order->phone }}</h6>
                            <h6>Address: {{ $order->address }}</h6>
                            <h6>Pincode: {{ $order->pincode }}</h6>
                        </div>
                    </div>

                    <br>

                    <!-- Order Tracking Progress Bar -->
                    <!-- Order Tracking Progress Bar -->
                    @if ($order->status_message !== 'Cancelled')
                    <h5>Order Tracking</h5>
                    <hr>
                    <div class="order-tracking">
                        @php
                            $statuses = [
                                'order placed' => 'fa-cart-plus',    // Cart icon for "order placed"
                                'order confirmed' => 'fa-check-circle',
                                'packed' => 'fa-cogs',               // Cogs icon for "packed"
                                'shipped' => 'fa-truck',
                                'out for delivery' => 'fa-bicycle',
                                'delivered' => 'fa-home'
                            ];
                            $currentStatusIndex = array_search(strtolower($order->status_message), array_keys($statuses));
                        @endphp
                        @foreach ($statuses as $status => $icon)
                            <div class="tracking-step {{ $currentStatusIndex >= array_search($status, array_keys($statuses)) ? 'active' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fa {{ $icon }} fa-lg"></i>
                                </div>
                                <div class="tracking-label">{{ ucwords($status) }}</div>
                            </div>
                            @if (!$loop->last)
                                <div class="tracking-line {{ $currentStatusIndex >= array_search($status, array_keys($statuses)) ? 'active' : '' }}"></div>
                            @endif
                        @endforeach
                    </div>

                    @else
                        <h5>Cancellation Reason</h5>
                        <hr>
                        <div class="bg-light">{{$order->cancellation_reason}}</div>
                    @endif


                    <br>

                    <h5>Order Items</h5>
                    <hr>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <th>Item ID</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @php
                                    $totalPrice = 0;
                                @endphp
                                @foreach ($order->orderItems as $item)
                                <tr>
                                    <td width="10%">{{ $item->id }}</td>
                                    <td>
                                        @if ($item->product->productImages)
                                            <img src="{{ asset($item->product->productImages[0]->image) }}" style="width: 50px; height: 50px" alt="">
                                        @else
                                            <span>No Product Images</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $item->product->name }}
                                        @if ($item->productColor)
                                            @if ($item->productColor)
                                                <span>- Color: {{ $item->productColor->color->name }}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td width="10%">₹{{ $item->price }}</td>
                                    <td width="10%">{{ $item->quantity }}</td>
                                    <td width="10%" class="fw-bold">₹{{ $item->price * $item->quantity }}</td>
                                    <td width="15%">
                                        @if ($order->status_message == "Delivered")
                                            @if (!$item->review)
                                                <a href="{{ url('/reviews/' . $item->id) }}" class="btn btn-primary btn-sm">Write a Review</a>
                                            @else
                                                <span class="text-success">Review Submitted</span>
                                            @endif
                                        @else
                                            <span class="text-danger">{{ $order->status_message }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @php
                                    $totalPrice += $item->price * $item->quantity;
                                @endphp
                                @endforeach
                                <tr>
                                    <td colspan="6" class="fw-bold">Total Amount</td>
                                    <td colspan="1" class="fw-bold">₹{{ $totalPrice }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
   .order-tracking {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    flex-wrap: wrap; /* Allow for wrapping in smaller screens */
}

.tracking-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    margin-bottom: 20px; /* Add space between the steps vertically */
    flex: 1 1 0;
}

.tracking-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6c757d;
    transition: all 0.3s ease;
}

.tracking-step.active .tracking-icon {
    background-color: #28a745;
    color: #fff;
}

.tracking-label {
    margin-top: 5px;
    font-size: 14px;
    color: #6c757d;
    text-align: center;
}

.tracking-step.active .tracking-label {
    color: #28a745;
}

.tracking-line {
    flex: 1;
    height: 2px;
    background-color: #e9ecef;
    position: relative;
    top: -15px;
    transition: background-color 0.3s ease;
}

.tracking-line.active {
    background-color: #28a745;
}

/* For mobile view: switch to vertical layout */
@media (max-width: 768px) {
    .order-tracking {
        flex-direction: column;
        align-items: flex-start; /* Stack the items vertically */
    }

    .tracking-step {
        margin-bottom: 20px; /* Add spacing between steps */
        align-items: flex-start; /* Align steps to the left */
    }

    .tracking-line {
        width: 100%; /* Full width on smaller screens */
        height: 2px; /* Make the line thinner */
        margin-top: 5px; /* Add some spacing between the steps */
    }

    .tracking-step .tracking-icon {
        margin-bottom: 5px; /* Reduce the gap between the icon and label */
    }
}
</style>

@endsection
