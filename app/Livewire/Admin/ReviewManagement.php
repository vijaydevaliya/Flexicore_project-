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
            $this->dispatch('reviewUpdatedApprove', reviewId: $reviewId); // Correct usage of dispatch
        }
    }

    public function disapprove($reviewId)
    {
        $review = Review::find($reviewId);
        if ($review) {
            $review->approved = false;
            $review->save();
            $this->dispatch('reviewUpdatedDisapprove', reviewId: $reviewId); // Correct usage of dispatch
        }
    }

    public function deleteReview($reviewId)
    {
        $review = Review::find($reviewId);
        if ($review) {
            $review->delete();
            $this->dispatch('reviewDeleted', reviewId: $reviewId); // Correct usage of dispatch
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
