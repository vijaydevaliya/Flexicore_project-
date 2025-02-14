<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Review;

class ReviewManagement extends Component
{
    public function approve($reviewId)
    {
        $review = Review::find($reviewId);
        if ($review) {
            $review->approved = true;
            $review->save();
        }
    }

    public function disapprove($reviewId)
    {
        $review = Review::find($reviewId);
        if ($review) {
            $review->approved = false;
            $review->save();
        }
    }

    public function deleteReview($reviewId)
    {
        $review = Review::find($reviewId);
        if ($review) {
            $review->delete();
        }
    }

    public function render()
    {
        return view('livewire.admin.review-management', [
            'reviews' => Review::with('user', 'product')->get()
        ])->extends('layouts.admin')
        ->section('content');
    }
}
