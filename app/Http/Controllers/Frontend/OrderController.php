<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderCancelled;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id',auth()->user()->id)->orderBy('created_at','desc')->paginate(5);
        return view('frontend.orders.index',compact('orders'));
    }
    public function show($orderId)
    {
        $order = Order::where('user_id',auth()->user()->id)->where('id',$orderId)->first();
        if($order)
        {
            return view('frontend.orders.view',compact('order'));
        }
        else{
            return redirect()->back()->with('message','No Order Found');
        }


    }

    public function cancelOrder(Request $request, $orderId)
    {
        $order = Order::find($orderId);

        if (!$order || $order->status_message == 'Delivered' || $order->status_message == 'Cancelled') {
            return redirect('orders')->with('error', 'Order not found or already delivered/cancelled.');
        }

        $validatedData = $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        $order->status_message = 'Cancelled';
        $order->cancellation_reason = $validatedData['cancellation_reason'];
        $order->save();

        Mail::to($order->email)->send(new OrderCancelled($order));

        return redirect('orders')->with('success', 'Order has been successfully canceled. A confirmation email has been sent.');
    }



}
