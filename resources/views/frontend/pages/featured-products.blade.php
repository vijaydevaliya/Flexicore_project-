@extends('layouts.app')

@section('title','Featured Products')

@section('content')

<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Featured Products</h4>
                <div class="underline mb-4"></div>
            </div>

                    @forelse($featuredProducts as $productItem)
                        <div class="col-md-3">
                            <div class="product-card">
                                    <div class="product-card-img">
                                        <label class="stock bg-success">Featured</label>
                                        @if ($productItem->productImages->count() > 0)
                                        <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                            <img src="{{asset($productItem->productImages[0]->image)}}" alt="{{ $productItem->name }}">
                                        </a>
                                        @endif

                                    </div>
                                    <div class="product-card-body">
                                        <p class="product-brand">{{ $productItem->brand }}</p>
                                        <h5 class="product-name">
                                            <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                {{ $productItem->name }}
                                            </a>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-6 text-warning">
                                                @php
                                                    $approvedReviews = $productItem->reviews->where('approved', true);
                                                    $averageRating = $approvedReviews->count() > 0 ? round($approvedReviews->avg('rating'), 1) : 0;
                                                    $fullStars = floor($averageRating);
                                                    $halfStar = ($averageRating - $fullStars) >= 0.5;
                                                @endphp

                                                @for($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $fullStars)
                                                        <i class="fa fa-star"></i>
                                                    @elseif($halfStar && $i == $fullStars + 1)
                                                        <i class="fa fa-star-half-alt"></i>
                                                    @else
                                                        <i class="fa fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                            </span>
                                            <span class="review-text ms-2">({{ $approvedReviews->count() }} Reviews)</span>
                                        </div>
                                        <div>
                                            <span class="selling-price">₹{{ $productItem->selling_price }}</span>
                                            <span class="original-price">₹{{ $productItem->original_price }}</span>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    @empty
                            <div class="col-md-12 p-2">
                                <h4>No Featured Products Available</h4>
                            </div>
                    @endforelse

                    <div class="text-center">
                        <a href="{{url('collection')}}" class="btn btn-primary px-3">Shop More</a>
                    </div>


        </div>
    </div>
</div>

@endsection
