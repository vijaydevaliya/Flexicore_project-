<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\PlaceOrderMailable;


class CheckoutController extends Controller
{
    public function index()
    {
        return view('frontend.checkout.index');
    }


    public function paymentPage($order_id)
    {

        $checkoutShowComponent = new \App\Livewire\Frontend\Checkout\CheckoutShow();
        $orderData = session()->get('order_data');
        return view('frontend.checkout.payment', [
            'order_id' => $order_id,
            'amount' => $orderData['totalAmount'] * 100 , // Assuming 'total_price' exists in the Order model
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $attributes = [
                'razorpay_signature' => $request->razorpay_signature,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id' => $request->razorpay_order_id,
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $orderData = session()->get('order_data');

        if (!$orderData) {
            return redirect()->back()->with('error', 'Order data not found!');
        }

        $checkoutShowComponent = new \App\Livewire\Frontend\Checkout\CheckoutShow();
        $checkoutShowComponent->payment_mode = 'Razorpay';
        $checkoutShowComponent->payment_id = $request->razorpay_payment_id;
        $checkoutShowComponent->fullname = $orderData['fullname'];
        $checkoutShowComponent->email = $orderData['email'];
        $checkoutShowComponent->phone = $orderData['phone'];
        $checkoutShowComponent->pincode = $orderData['pincode'];
        $checkoutShowComponent->address = $orderData['address'];
        $checkoutShowComponent->carts = Cart::where('user_id',auth()->user()->id)->get();
        $checkoutShowComponent->discountedPrice = $orderData['totalAmount'];
            $order = $checkoutShowComponent->placeOrder();

            Cart::where('user_id', auth()->user()->id)->delete();

            try{
                $order = Order::findOrFail($order->id);
                Mail::to("$order->email")->send(new PlaceOrderMailable($order));
            }
            catch(\Exception $e){
                $this->dispatch('message',[
                    'text' => 'Invoice Cannot be send'.$e->getMessage(),
                    'type' => 'error',
                    'status' => 200
                ]);
            }
            return redirect()->to('thank-you')->with('message', 'Payment Successful! Order Placed.');
        } catch (\Exception $e) {
            return redirect()->to('/checkout')->with('message', 'Payment Failed! ' . $e->getMessage());
        }
    }

}
