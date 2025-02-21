<?php

namespace App\Livewire\Frontend\Checkout;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Orderitem;
use App\Models\Coupon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PlaceOrderMailable;
use Razorpay\Api\Api;

class CheckoutShow extends Component
{
    public $carts, $totalProductAmount = 0;
    public $fullname, $email, $phone, $pincode, $address, $payment_mode = null, $payment_id = null;
    public $couponCode, $discountedPrice = null;

    protected $rules = [
        'fullname' => ['required', 'string', 'max:121', 'regex:/^[a-zA-Z\s]+$/'],
        'email' => 'required|email|max:121',
        'phone' => ['required', 'string', 'max:10', 'min:10', 'regex:/^[0-9]{10}$/'],
        'pincode' => ['required', 'string', 'max:6', 'min:6', 'regex:/^[0-9]{6}$/'],
        'address' => 'required|string|max:500',
    ];

    protected $messages = [
        'fullname.regex' => 'The full name should only contain letters and spaces.',
        'phone.regex' => 'The phone number must be exactly 10 digits.',
        'pincode.regex' => 'The pincode must be exactly 6 digits.',
    ];

    public function mount()
    {
        $this->fullname = auth()->user()->name;
        $this->email = auth()->user()->email;
        $this->phone = auth()->user()->userDetail->phone ?? '';
        $this->pincode = auth()->user()->userDetail->pincode ?? '';
        $this->address = auth()->user()->userDetail->address ?? '';
        $this->totalProductAmount = $this->totalProductAmount();
    }

    public function totalProductAmount()
    {
        $this->carts = Cart::where('user_id', auth()->user()->id)->get();
        $this->totalProductAmount = $this->carts->sum(function ($cartItem) {
            return $cartItem->product->selling_price * $cartItem->quantity;
        });
        if ($this->discountedPrice) {
            return $this->discountedPrice;
        }
        return $this->totalProductAmount;
    }

    public function applyCoupon()
    {
        // dd($this->couponCode);
        $coupon = Coupon::where('code', $this->couponCode)
            ->where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where('valid_until', '>=', now())
            ->first();

        if ($coupon) {
            // Ensure the coupon is not used by this user already
            $order = Order::where('user_id', auth()->user()->id)
                ->where('coupon_code', $this->couponCode)
                ->first();

            if ($order) {
                session()->flash('coupon_error', 'You have already used this coupon code.');
                return;
            }

            if ($coupon->upto_price) {
                $calculatedDiscount = ($coupon->discount_percentage / 100) * $this->totalProductAmount;

                $discount = min($calculatedDiscount, $coupon->upto_price);
            } else {
                $discount = ($coupon->discount_percentage / 100) * $this->totalProductAmount;
            }

            $this->discountedPrice = $this->totalProductAmount - $discount;

            session()->flash('coupon_message', 'Coupon applied successfully!');
        } else {
            session()->flash('coupon_error', 'Invalid or expired coupon code.');
        }
    }


    public function codOrder()
    {
        $this->payment_mode = 'Cash on Delivery';
        $this->validate();
        $order = $this->placeOrder();

        if ($order) {
            Cart::where('user_id', auth()->user()->id)->delete();
            try {
                Mail::to($order->email)->send(new PlaceOrderMailable($order));
            } catch (\Exception $e) {
                session()->flash('error', 'Invoice could not be sent: ' . $e->getMessage());
            }

            session()->flash('message', 'Order placed successfully!');
            return redirect()->to('thank-you');
        } else {
            session()->flash('error', 'Something went wrong!');
        }
    }

    public function onlineOrder()
    {
        $this->payment_mode = 'Online';
        $this->validate();
        $amount = $this->discountedPrice ?? $this->totalProductAmount;
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $orderData = [
            'receipt' => 'order_rcptid_' . Str::random(10),
            'amount' => $amount * 100,
            'currency' => 'INR',
        ];

        $razorpayOrder = $api->order->create($orderData);
        $this->payment_id = $razorpayOrder->id;

        session()->put('order_data', [
            'fullname' => $this->fullname,
            'email' => $this->email,
            'phone' => $this->phone,
            'pincode' => $this->pincode,
            'address' => $this->address,
            'totalAmount' => $this->discountedPrice ?? $this->totalProductAmount,
        ]);

        return redirect()->to('/payment/' . $razorpayOrder->id);
    }

    public function placeOrder()
    {
        $order = Order::create([
            'user_id' => auth()->user()->id,
            'tracking_no' => 'MegaMart-' . Str::random(10),
            'fullname' => $this->fullname,
            'email' => $this->email,
            'phone' => $this->phone,
            'pincode' => $this->pincode,
            'address' => $this->address,
            'status_message' => 'Order Placed',
            'payment_mode' => $this->payment_mode,
            'payment_id' => $this->payment_id,
            'coupon_code' => $this->couponCode,
            'total_price' => $this->discountedPrice ?? $this->totalProductAmount,  // Store the discounted price or original price if no discount
        ]);

        foreach($this->carts as $cartItem)
        {
            $orderItems = Orderitem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'product_color_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->selling_price
            ]);

            if($cartItem->product_color_id != NULL){
                $cartItem->productColor()->where('id',$cartItem->product_color_id)->decrement('quantity',$cartItem->quantity);
            }
            else{
                $cartItem->product()->where('id',$cartItem->product_id)->decrement('quantity',$cartItem->quantity);

            }

        }


        return $order;
    }

    public function render()
    {
        return view('livewire.frontend.checkout.checkout-show');
    }
}
