@extends('layouts.app')

@section('title')
{{$category->meta_title}}
@endsection

@section('meta_keyword')
{{$category->meta_keyword}}
@endsection

@section('meta_description')
{{$category->meta_keyword}}
@endsection

@section('content')

<div class="py-3 py-md-5 bg-light">
    <div class="container">
        <div class="row">

            <div class="col-md-12 mb-3">
                <div class="owl-carousel owl-theme">
                    @foreach($subcategories as $subcategory)
                        <div class="item">
                            <a href="{{ url('/collection/'.$category->slug.'/'.$subcategory->slug) }}">
                                <div class="subcategory-image-wrapper">
                                    <img src="{{asset($subcategory->image)}}" alt="{{ $subcategory->name }}" class="img-fluid">
                                    <div class="subcategory-overlay">
                                        <h5>{{ $subcategory->name }}</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div> <hr>
            <div class="col-md-12">
                <h2 class="mb-4">Our Products</h2>
            </div>

            @livewire('frontend.product.index', ['category' => $category])

        </div>
    </div>
</div>

<style>
.subcategory-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    height: 200px; /* Fixed height for all images */
    width: 100%; /* Full width to maintain responsiveness */
}

.subcategory-image-wrapper img {
    object-fit: cover; /* Ensures the image covers the area without distortion */
    width: 100%;
    height: 100%;
    transition: transform 0.3s ease;
    border-radius: 10px;
}

.subcategory-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 10px;
}

.subcategory-image-wrapper:hover .subcategory-overlay {
    opacity: 1;
}

.subcategory-image-wrapper:hover img {
    transform: scale(1.1);
}

.subcategory-overlay h5 {
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-align: center;
}

</style>
<script>
  $(document).ready(function() {
    $(".owl-carousel").owlCarousel({
        items: 6,
        margin: 10,
        loop: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        nav: true, // Enable navigation
        navText: ['<span class="owl-prev">Prev</span>', '<span class="owl-next">Next</span>'], // Customize text or HTML for nav buttons
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 3
            },
            1000: {
                items: 6
            }
        }
    });
});

</script>


@endsection
