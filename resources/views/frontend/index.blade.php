@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

@if (session('status'))
<div class="alert alert-success" role="alert">
    {{ session('status') }}
</div>
@endif
@if (session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
        @foreach ($sliders as $key => $sliderItem)
        <div class="carousel-item {{ $key == '0' ? 'active' : '' }}">
            @if ($sliderItem->image)

            <img src="{{ asset($sliderItem->image) ? $sliderItem->image : 'uploads/slider/default slider.jpg' }}" class="d-block w-100" alt="{{ $sliderItem->title }}" style="max-height: 700px; object-fit: cover;">

            @endif
            <div class="carousel-caption d-none d-md-block">
                <div class="custom-carousel-content">
                    <h1>{{ $sliderItem->title }}</h1>
                    <p>{{ $sliderItem->description }}</p>
                    <div>
                        <a href="{{url('/collection')}}" class="btn btn-slider">
                            Get Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h4 class="text-center">Welcome to {{ $appSetting->website_name ?? 'MegaMart' }}</h4>
                <div class="underline mx-auto"></div>
                <p>
                    MegaMart began with a simple idea: to make online shopping easier, more affordable, and more enjoyable for everyone. What started as a small marketplace quickly grew into a trusted name in e-commerce. Our early days were full of challenges, from finding reliable suppliers to building trust with our customers. But through hard work, innovation, and a commitment to quality, we were able to grow into a platform that millions of people trust today.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Trending Products</h4>
                <div class="underline mb-4"></div>
            </div>
            @if ($trendingProducts && count($trendingProducts) > 0)
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme four-carousel">
                        @foreach($trendingProducts as $productItem)
                            <div class="item">
                                <div class="product-card">
                                    <div class="product-card-img">
                                        <label class="stock bg-danger">Trending</label>
                                        @if($productItem->productImages->count() > 0)
                                            <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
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
                        @endforeach
                    </div>
                </div>
            @else
                <div class="col-md-12">
                    <div class="p-2">
                        <h4>No Products Available</h4>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>New Arrivals
                    <a href="{{url('new-arrivals')}}" class="btn float-end" style="background-color:{{$theme->button_color}}; color:{{$theme->text_color}};">View More</a>

                </h4>
                <div class="underline mb-4"></div>
            </div>
            @if ($newArrivalProducts && count($newArrivalProducts) > 0)
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme four-carousel">
                        @foreach($newArrivalProducts as $productItem)
                            <div class="item">
                                <div class="product-card">
                                    <div class="product-card-img">
                                        <label class="stock bg-primary">New</label>
                                        @if($productItem->productImages->count() > 0)
                                            <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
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
                        @endforeach
                    </div>
                </div>
            @else
                <div class="col-md-12">
                    <div class="p-2">
                        <h4>No New Arrivals Available</h4>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Featured Products
                    <a href="{{url('featured-products')}}" class="btn float-end" style="background-color:{{$theme->button_color}}; color:{{$theme->text_color}};">View More</a>
                </h4>
                <div class="underline mb-4"></div>
            </div>
            @if ($featuredProducts && count($featuredProducts) > 0)
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme four-carousel">
                        @foreach($featuredProducts as $productItem)
                            <div class="item">
                                <div class="product-card">
                                    <div class="product-card-img">
                                        <label class="stock bg-success">Featured</label>
                                        @if($productItem->productImages->count() > 0)
                                            <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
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
                        @endforeach
                    </div>
                </div>
            @else
                <div class="col-md-12">
                    <div class="p-2">
                        <h4>No Featured Products Available</h4>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    // GSAP Animation for Mouse Hover Effect on Product Cards
    // gsap.from(".product-card", {
    //     opacity: 0,
    //     scale: 0.8,
    //     duration: 0.5,
    //     stagger: 0.3,
    //     ease: "power2.out",
    //     scrollTrigger: {
    //         trigger: ".product-card",
    //         start: "top 80%",
    //         toggleActions: "play none none reverse"
    //     }
    // });

    // Animate carousel captions on entry
    gsap.from(".carousel-caption", {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: "power4.out",
        scrollTrigger: {
            trigger: ".carousel-caption",
            start: "top 70%",
            toggleActions: "play none none reverse"
        }
    });

    // Animating Button Hover Effect
    gsap.utils.toArray('.btn').forEach(button => {
        button.addEventListener('mouseenter', () => {
            gsap.to(button, { scale: 1.1, duration: 0.3, ease: "power1.out" });
        });
        button.addEventListener('mouseleave', () => {
            gsap.to(button, { scale: 1, duration: 0.3, ease: "power1.out" });
        });
    });

    // Scroll-based animation for product cards
    // gsap.from(".product-card-img img", {
    //     opacity: 0,
    //     y: 100,
    //     duration: 0.8,
    //     stagger: 0.3,
    //     ease: "power4.out",
    //     scrollTrigger: {
    //         trigger: ".product-card-img img",
    //         start: "top 80%",
    //         toggleActions: "play none none reverse"
    //     }
    // });

    // ScrollTrigger for smooth fade-in of the new arrivals and trending sections
    ScrollTrigger.create({
        trigger: ".py-5.bg-light, .py-5.bg-white",
        start: "top bottom",
        end: "bottom top",
        toggleClass: { className: "fade-in", targets: ".py-5.bg-light, .py-5.bg-white" }
    });
</script>
<script>
    $(document).ready(function(){
        $('.four-carousel').owlCarousel({
            loop: true,
            margin: 10,
            dots:true,
            nav: false,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 4
                }
            }
        });
    });
</script>
@endsection



