@extends('layouts.admin')

@section('title','Orders')

@section('content')


<div class="row">
        @if (session('success'))
        <h5 class="alert alert-success mb-2">{{ session('success') }}</h5>
        @endif
        @if (session('error'))
        <h5 class="alert alert-danger mb-2">{{ session('error') }}</h5>
        @endif

    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>
                    All Orders
                </h3>
            </div>
            <div class="card-body">

                <form action="{{ url('admin/orders') }}" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="date">Filter By Date</label>
                            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="status">Filter By Status</label>
                            <select name="status" class="form-select text-white">
                                <option value="">Select All Status</option>
                                <option value="Order Placed" {{ request('status') == "Order Placed" ? 'selected' : '' }}>Order Placed</option>
                                <option value="Order Placed" {{ request('status') == "Order Placed" ? 'selected' : '' }}>Order Placed</option>
                                    <option value="Order Confirmed" {{ request('status') == "Order Confirmed" ? 'selected' : '' }}>Order Confirmed</option>
                                    <option value="Packed" {{ request('status') == "Packed" ? 'selected' : '' }}>Packed</option>
                                    <option value="Shipped" {{ request('status') == "Shipped" ? 'selected' : '' }}>Shipped</option>
                                    <option value="Out for Delivery" {{ request('status') == "Out for Delivery" ? 'selected' : '' }}>Out for Delivery</option>
                                    <option value="Delivered" {{ request('status') == "Delivered" ? 'selected' : '' }}>Delivered</option>
                                    <option value="Cancelled" {{ request('status') == "Cancelled" ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="refund_status">Filter By Refund Status</label>
                            <select name="refund_status" class="form-select text-white">
                                <option value="">Select All Refund Status</option>
                                <option value="Pending" {{ request('refund_status') == "Pending" ? 'selected' : '' }}>Pending</option>
                                <option value="Processed" {{ request('refund_status') == "Processed" ? 'selected' : '' }}>Processed</option>
                                <option value="Failed" {{ request('refund_status') == "Failed" ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                </form>
                <br>    

                <div class="table-responsive">
                        <table id="Table" class="table table-bordered table-hover">
                            <thead>
                                <th>Order ID</th>
                                <th>Tracking No</th>
                                <th>Username</th>
                                <th>Payment Mode</th>
                                <th>Ordered Date</th>
                                <th>Status Message</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order )
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->tracking_no }}</td>
                                    <td>{{ $order->fullname }}</td>
                                    <td>{{ $order->payment_mode }}</td>
                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $order->status_message }}</td>
                                    <td>
                                        <a href="{{url('admin/orders/'.$order->id)}}" class="btn btn-sm btn-primary">View</a>
                                        @if($order->status_message == 'Cancelled' && $order->payment_mode != 'Cash on Delivery' && $order->refund_status == "Pending")
                                        <form action="{{ url('admin/orders/refund/'.$order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Process Refund</button>
                                        </form>
                                        @elseif($order->refund_status == 'Processed')
                                            <span class="text-success">Refund Processed</span>
                                        @elseif($order->refund_status == 'Failed')
                                            <span class="text-danger">Refund Failed</span>

                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center fs-2">No Orders Available</td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
