@extends('layouts.admin')

@section('title','Orders Detais')

@section('content')


<div class="row">
    <div class="col-md-12">
        @if (session('message'))
            <div class="alert alert-success mb-3">{{session('message')}}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>
                    {{$order->fullname}}'s Order Details
                </h3>
            </div>
            <div class="card-body">
                    <h4 class="text-primary">
                        <i class="fa fa-2x fa-shopping-basket text-white"></i>
                        <a href="{{url('admin/orders')}}" class="btn btn-danger btn-sm float-end mx-1">
                            <span class="fa fa-arrow-left"></span> Back</a>
                        <a href="{{url('admin/invoice/'.$order->id.'/generate')}}" class="btn btn-primary btn-sm float-end mx-1">
                            <span class="fa fa-download"></span> Download Invoice</a>
                        <a href="{{url('admin/invoice/'.$order->id)}}" target="blank" class="btn btn-success btn-sm float-end mx-1">
                            <span class="fa fa-eye"></span> View Invoice</a>

                        <a href="{{url('admin/invoice/'.$order->id.'/mail')}}"  class="btn btn-info btn-sm float-end mx-1">
                            <span class="fa fa-send"></span> Send Invoice Via Mail</a>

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
                        <table class="table table-bordered table-hover">
                            <thead>
                                <th>Item ID</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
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
                                      <td>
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
                                </tr>
                                @php
                                $totalPrice += $item->price*$item->quantity
                                @endphp
                                @endforeach
                                <tr>
                                    <td colspan="5" class="fw-bold">Total Amount</td>
                                    <td colspan="1" class="fw-bold">₹{{$totalPrice}}</td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4>Order Process (Order Status Updates)</h4>
                <hr>
                <div class="row">
                    @if ($order->status_message == 'Cancelled')
                        <div class="col-md-7">
                            <br>
                            <span class="form-control text-danger text-center">Cancelled</span>
                        </div>
                    @else

                    <div class="col-md-5">
                        <form action="{{url('admin/orders/'.$order->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <label for="">Update {{$order->fullname}}'s
                                Order Status</label>
                            <div class="input-group">
                                <select name="order_status" class="form-select text-white" id="">
                                    <option value="">Select All Status</option>
                                    <option value="Order Placed" {{ request('status') == "Order Placed" ? 'selected' : '' }}>Order Placed</option>
                                    <option value="Order Confirmed" {{ request('status') == "Order Confirmed" ? 'selected' : '' }}>Order Confirmed</option>
                                    <option value="Packed" {{ request('status') == "Packed" ? 'selected' : '' }}>Packed</option>
                                    <option value="Shipped" {{ request('status') == "Shipped" ? 'selected' : '' }}>Shipped</option>
                                    <option value="Out for Delivery" {{ request('status') == "Out for Delivery" ? 'selected' : '' }}>Out for Delivery</option>
                                    <option value="Delivered" {{ request('status') == "Delivered" ? 'selected' : '' }}>Delivered</option>
                                    <option value="Cancelled" {{ request('status') == "Cancelled" ? 'selected' : '' }}>Cancelled</option>

                                </select>
                                <button type="submit" class="btn btn-primary text-white">Update</button>
                            </div>
                        </form>
                    </div>

                    @endif


                    <div class="col-md-7">
                        <br>
                        <h4 class="mt-3">Order Status: <span class="text-upperccase">{{$order->status_message}}</span> </h4>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
