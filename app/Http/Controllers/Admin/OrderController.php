<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceOrderMailable;
use Razorpay\Api\Api;
use App\Mail\RefundProcessed;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $ordersQuery = Order::query();

        // Filter by date
        if ($request->has('date') && $request->date) {
            $ordersQuery->whereDate('created_at', $request->date);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $ordersQuery->where('status_message', $request->status);
        }

        // Filter by refund status and ensure payment mode is not 'Cash on Delivery'
        if ($request->has('refund_status') && $request->refund_status) {
            // Adding condition for refund status and payment mode
            $ordersQuery->where('refund_status', $request->refund_status)
                        ->where('payment_mode', '!=', 'Cash on Delivery')->where('status_message', 'Cancelled');
        }

        // Get the orders with applied filters
        $orders = $ordersQuery->get();

        return view('admin.orders.index', compact('orders'));
    }


    public function show(int $orderId)
    {
        $order = Order::where('id',$orderId)->first();
        if($order){
            return view('admin.orders.view',compact('order'));
        }
        return redirect('admin/orders')->with("message",'Order Id not found');
    }

    public function updateOrderStatus(int $orderId, Request $request)
    {
        $order = Order::where('id' ,$orderId);
        if($order){
            $order->update([
                'status_message' => $request->order_status
            ]);
        return redirect('admin/orders/'.$orderId)->with('message' , 'Order Status Updated');

        }
        else{
        return redirect('admin/orders/'.$orderId)->with('message' , 'Order ld not found');

        }
    }


    public function viewInvoice(int $orderId){
        $order = Order::findOrFail($orderId);
        return view('admin.invoice.generate-invoice',compact('order'));
    }

    public function generateInvoice(int $orderId)
    {

        $order = Order::findOrFail($orderId);
        $data = ['order' => $order];
        $pdf = Pdf::loadView('admin.invoice.download-invoice', $data);
        $todayDate = Carbon::now()->format('d-m-Y');
        return $pdf->download('invoice-'.$order->id.'-'.$todayDate.'.pdf');

    }

    public function mailInvoice(int $orderId)
    {

        try{
            $order = Order::findOrFail($orderId);
            Mail::to("$order->email")->send(new InvoiceOrderMailable($order));
            return redirect('admin/orders/'.$orderId)->with('message','Invoice Mail has been sent to '.$order->email);
        }
        catch(\Exception $e)
        {
        return redirect('admin/orders')->with('message','something went wrong');
        }

    }

    public function processRefund(Request $request, $orderId)
    {
        $order = Order::find($orderId);

        if (!$order || $order->status_message != 'Cancelled') {
            return redirect('admin/orders')->with('error', 'Invalid order or the order is not canceled.');
        }

        if ($order->refund_status == 'Processed') {
            return redirect('admin/orders')->with('error', 'Refund already processed for this order.');
        }

        if ($order->payment_mode == 'Cash on Delivery') {
            return redirect('admin/orders')->with('error', 'No refund required for Cash on Delivery orders.');
        }

        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $paymentId = $order->payment_id;

            if (!$paymentId) {
                return redirect('admin/orders')->with('error', 'Payment ID not found for this order.');
            }

            // Issue the refund via Razorpay
            $refund = $api->refund->create([
                'payment_id' => $paymentId,
                'amount' => $order->total_price * 100,
                'notes' => [
                'order_id' => $order->id,
                'reason' => 'Refund for canceled order',
            ],
            ]);

            $order->refund_status = 'Processed';
            $order->refund_amount = $order->total_price;
            $order->refund_processed_at = now();
            $order->save();

            Mail::to($order->email)->send(new RefundProcessed($order));

            return redirect('admin/orders')->with('success', 'Refund processed successfully.');

        } catch (\Razorpay\Api\Errors\BadRequestError $e) {

            $order->refund_status = 'Failed';
            $order->save();

            return redirect('admin/orders')->with('error', 'Refund failed. Please try again.'.$e->getMessage());
        }
    }

}
