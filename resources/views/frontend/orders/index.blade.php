@extends('layouts.app')

@section('title','Orders')

@section('content')





<div class="py-3 py-md-5">
    <div class="container">
        @if (session('success'))
        <h5 class="alert alert-success mb-2">{{ session('success') }}</h5>
        @endif
        @if (session('error'))
        <h5 class="alert alert-danger mb-2">{{ session('error') }}</h5>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="shadow bg-white p-3">
                    <h4 class="mb-4">
                        My Orders
                    </h4>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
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
                                        <a href="{{url('orders/'.$order->id)}}" class="btn btn-sm" style="color:{{$theme->text_color}};background-color:{{$theme->button_color}};">View</a>

                                        {{-- Show Cancel Button if the Order is not yet delivered --}}
                                        @if($order->status_message != 'Delivered' && $order->status_message != 'Cancelled')
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal{{ $order->id }}">Cancel</button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7">No Orders Available</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div>
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal for cancelling orders --}}
@foreach ($orders as $order)
<div class="modal fade" id="cancelOrderModal{{ $order->id }}" tabindex="-1" aria-labelledby="cancelOrderModalLabel{{ $order->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelOrderModalLabel{{ $order->id }}">Cancel Order #{{ $order->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('/orders/cancel/'.$order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for cancellation:</label>
                        <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn w-100" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">Confirm Cancellation</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
