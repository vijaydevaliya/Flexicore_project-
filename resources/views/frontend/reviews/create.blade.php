@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%; border-radius: 12px;">
        <h2 class="text-center text-primary mb-4">Review {{ $product->name }}</h2>

        <form action="{{ url('reviews/'. $orderItem->id) }}" method="POST">
            @csrf

            <!-- Star Rating -->
            <div class="star-rating text-center mb-3">
                <input type="radio" name="rating" value="5" id="5-stars"><label for="5-stars">★</label>
                <input type="radio" name="rating" value="4" id="4-stars"><label for="4-stars">★</label>
                <input type="radio" name="rating" value="3" id="3-stars"><label for="3-stars">★</label>
                <input type="radio" name="rating" value="2" id="2-stars"><label for="2-stars">★</label>
                <input type="radio" name="rating" value="1" id="1-star"><label for="1-star">★</label>
            </div>

            <!-- Review Text -->
            <div class="mb-3">
                <textarea name="review" class="form-control" placeholder="Write your review..." rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Review</button>
        </form>
    </div>
</div>

<!-- Star Rating Styles -->
<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        font-size: 2.5rem;
        cursor: pointer;
        gap: 5px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        color: lightgray;
        transition: transform 0.3s, color 0.3s;
    }

    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: gold;
        transform: scale(1.2);
    }

    /* Card Styling */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
