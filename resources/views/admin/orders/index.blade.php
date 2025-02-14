@extends('layouts.admin')

@section('title','Orders')

@section('content')


<div class="row">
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
                                <option value="in progress" {{ request('status') == "in progress" ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ request('status') == "completed" ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') == "pending" ? 'selected' : '' }}>Pending</option>
                                <option value="cancelled" {{ request('status') == "cancelled" ? 'selected' : '' }}>Cancelled</option>
                                <option value="out-for-delivery" {{ request('status') == "out-for-delivery" ? 'selected' : '' }}>Out for delivery</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                </form>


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
