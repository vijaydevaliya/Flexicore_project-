<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\OrderItem;


class ReviewController extends Controller
{
    public function create($orderItemId)
{
    $orderItem = OrderItem::findOrFail($orderItemId);

    // Ensure user owns the order item
    if ($orderItem->order->user_id !== auth()->id()) {
        return back()->with('error', 'Unauthorized');
    }

    return view('frontend.reviews.create', [
        'orderItem' => $orderItem,
        'product' => $orderItem->product
    ]);
}

public function store(Request $request, $orderItemId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'required|string|max:500'
    ]);

    $orderItem = OrderItem::findOrFail($orderItemId);

    // Ensure user owns the order item
    if ($orderItem->order->user_id !== auth()->id()) {
        return back()->with('error', 'Unauthorized');
    }

    // Check if the item already has a review
    if ($orderItem->review) {
        return redirect('/orders/'.$orderItem->order_id)->with('error', 'You have already reviewed this product.');
    }

    Review::create([
        'user_id' => auth()->id(),
        'order_item_id' => $orderItemId,
        'product_id' => $orderItem->product_id,
        'rating' => $request->rating,
        'review' => $request->review,
        'approved' => false  // Admin must approve before it's visible
    ]);

    return redirect('/orders/'.$orderItem->order_id)->with('success', 'Review submitted successfully.');
}


}
