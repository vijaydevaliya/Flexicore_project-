@extends('layouts.app')

@section('title','My Order Details')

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
                        <i class="fa fa-shopping-cart text-dark">My Order Details</i>
                        <a href="{{url('orders')}}" class="btn btn-danger btn-sm float-end">Back</a>
                    </h4>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Order Details</h5>
                            <hr>
                            <h6>Order ID : {{$order->id}}</h6>
                            <h6>Tracking No : {{$order->tracking_no}}</h6>
                            <h6>Ordered Date : {{$order->created_at->format('d-m-Y h:i A')}}</h6>
                            <h6>Payment Mode : {{$order->payment_mode}}</h6>
                            <h6 class="border p-2 text-success">
                                Order Status Message: <span class="text-uppercase">{{$order->status_message}}</span>
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <h5>User Details</h5>
                            <hr>
                            <h6>Full Name : {{$order->fullname}}</h6>
                            <h6>Email ID : {{$order->email}}</h6>
                            <h6>Phone : {{$order->phone}}</h6>
                            <h6>Address : {{$order->address}}</h6>
                            <h6>Pincode : {{$order->pincode}}</h6>

                        </div>
                    </div>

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
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td width="10%">{{$item->id}}</td>
                                    <td>
                                    @if ($item->product->productImages)
                                        <img src="{{asset($item->product->productImages[0]->image)}}" style="width: 50px; height: 50px" alt="">
                                    @else
                                        <span>No Product Images</span>
                                    @endif
                                    </td>
                                      <td >
                                        {{$item->product->name}}
                                        @if ($item->productColor)
                                                @if ($item->productColor)
                                                    <span>- Color: {{$item->productColor->color->name}}</span>
                                                @endif
                                        @endif
                                      </td>
                                    <td width="10%">₹{{$item->price}}</td>
                                    <td width="10%">{{$item->quantity}}</td>
                                    <td width="10%" class="fw-bold">₹{{$item->price*$item->quantity}}</td>
                                    <td width="15%">
                                        @if ($order->status_message == "completed")
                                            @if(!$item->review)
                                                <a href="{{ url('/reviews/'. $item->id) }}" class="btn btn-primary btn-sm">Write a Review</a>
                                            @else
                                                <span class="text-success">Review Submitted</span>
                                            @endif
                                        @else
                                            <span class="text-danger">{{$order->status_message}}</span>
                                        @endif

                                    </td>
                                </tr>
                                @php
                                $totalPrice += $item->price*$item->quantity
                                @endphp
                                @endforeach
                                <tr>
                                    <td colspan="6" class="fw-bold">Total Amount</td>
                                    <td colspan="1" class="fw-bold">₹{{$totalPrice}}</td>

                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
