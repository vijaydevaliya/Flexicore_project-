<?php

namespace App\Livewire\Frontend\Checkout;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Orderitem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PlaceOrderMailable;
use Razorpay\Api\Api;


class CheckoutShow extends Component
{
    public $carts,$totalProductAmount = 0;

    public $fullname,$email,$phone,$pincode,$address,$payment_mode = NULL, $payment_id = NULL;



    public function rules()
    {
        return [
            'fullname' => ['required', 'string', 'max:121', 'regex:/^[a-zA-Z\s]+$/'], // Only alphabets and spaces
            'email' => 'required|email|max:121',
            'phone' => ['required', 'string', 'max:10', 'min:10', 'regex:/^[0-9]{10}$/'], // Only 10-digit phone numbers
            'pincode' => ['required', 'string', 'max:6', 'min:6', 'regex:/^[0-9]{6}$/'], // Only 6-digit numbers
            'address' => 'required|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'fullname.regex' => 'The full name should only contain letters and spaces.',
            'phone.regex' => 'The phone number must be exactly 10 digits.',
            'pincode.regex' => 'The pincode must be exactly 6 digits.',
        ];
    }

    public function placeOrder(){
        $validatedData = $this->validate();
        $order = Order::create([
            'user_id'=> auth()->user()->id,
            'tracking_no'=> 'MegaMart-'.Str::random(10),
            'fullname'=> $this->fullname ,
            'email'=> $this->email,
            'phone'=> $this->phone,
            'pincode'=> $this->pincode,
            'address'=> $this->address,
            'status_message'=> 'in progress',
            'payment_mode'=> $this->payment_mode,
            'payment_id' => $this->payment_id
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

    public function codOrder(){
        $this->payment_mode = 'Cash on Delivery';
        $codOrder = $this->placeOrder();
        if($codOrder)
        {
            Cart::where('user_id',auth()->user()->id)->delete();

            try{
                $order = Order::findOrFail($codOrder->id);
                Mail::to("$order->email")->send(new PlaceOrderMailable($order));
            }
            catch(\Exception $e){
                $this->dispatch('message',[
                    'text' => 'Invoice Cannot be send'.$e->getMessage(),
                    'type' => 'error',
                    'status' => 200
                ]);
            }

            session()->flash('message','Order Placed Successfully');
            $this->dispatch('message',[
                'text' => 'Order Placed Successfully',
                'type' => 'success',
                'status' => 200
            ]);

            return redirect()->to('thank-you');
        }
        else{
            $this->dispatch('message',[
                'text' => 'Something Went Wrong!',
                'type' => 'error',
                'status' => 200
            ]);
        }
    }



    public function onlineOrder()
    {
        $validatedData = $this->validate();

        $this->payment_mode = 'Online';

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $orderData = [
            'receipt' => 'order_rcptid_' . Str::random(10),
            'amount' => $this->totalProductAmount * 100,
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
        ]);

        return redirect()->to('/payment/' . $razorpayOrder->id);
    }



    public function totalProductAmount()
    {
        $this->carts = Cart::where('user_id',auth()->user()->id)->get();
        foreach ($this->carts as $cartItem)
        {
            $this->totalProductAmount += $cartItem->product->selling_price * $cartItem->quantity;
        }
        return $this->totalProductAmount;
    }


    public function render()
    {
        $this->fullname = auth()->user()->name;
        $this->email = auth()->user()->email;

        $this->phone = auth()->user()->userDetail->phone;
        $this->pincode = auth()->user()->userDetail->pincode;
        $this->address = auth()->user()->userDetail->address;

        $this->totalProductAmount = $this->totalProductAmount();
        return view('livewire.frontend.checkout.checkout-show');
    }
}
