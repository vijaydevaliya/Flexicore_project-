<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Orderitem;

class Order extends Model
{
    use HasFactory;
    protected $table= "orders";
    protected $fillable = [
        'user_id',
        'tracking_no',
        'fullname',
        'email',
        'phone',
        'pincode',
        'address',
        'status_message',
        'payment_mode',
        'payment_id',
        'coupon_code',
        'total_price',
        'cancellation_reason',
        'refund_status',
        'refund_amount',
        'refund_processed_at'
        ];

        public function orderItems()
        {
            return $this->hasMany(Orderitem::class, 'order_id', 'id');
        }

        // public function reviews()
        // {

        // }


}
