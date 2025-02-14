@extends('layouts.app')

@section('title', 'About Us - MegaMart')

@section('content')
<div class="about-us-page">
    <!-- About Us Heading -->
    <div class="about-us-heading text-center py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <h1 class="display-3 font-weight-bold">About Us</h1>
            <p class="lead text-dark">Discover the story behind MegaMart and our commitment to you.</p>
        </div>
    </div>

    @foreach ($sections as $section)
        @if ($section->style == 1)
            <!-- Style 1: Hero Section with Title, Paragraph, and Image -->
            <div class="hero-section py-5" style="background-color: #f8f9fa;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="display-4 font-weight-bold" style="color: #2c3e50; font-family: 'Merriweather', serif; font-size: 1.8rem;">{{ $section->title }}</h1>
                            <p class="lead text-dark" style="font-family: 'Open Sans', sans-serif;">{{ $section->content }}</p>
                        </div>
                        @if (!empty($section->image))
                            <div class="col-md-6">
                                <img src="{{ asset($section->image) }}" class="img-fluid rounded shadow-lg" alt="{{ $section->title }}" style="max-width: 100%;">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        @elseif ($section->style == 2)
            <!-- Style 2: Image and Text Section (Image on Left) -->
            <div class="image-text-section py-5" style="background-color: #ffffff;">
                <div class="container">
                    <div class="row align-items-center">
                        @if (!empty($section->image))
                            <div class="col-md-6">
                                <img src="{{ asset($section->image) }}" class="img-fluid rounded shadow-lg" alt="{{ $section->title }}" style="max-width: 100%;">
                            </div>
                        @endif
                        <div class="col-md-6">
                            <h2 class="font-weight-bold" style="color: #e74c3c; font-family: 'Roboto Slab', serif;">{{ $section->title }}</h2>
                            <p class="text-dark" style="font-family: 'Lato', sans-serif;">{{ $section->content }}</p>
                        </div>
                    </div>
                </div>
            </div>

        @elseif ($section->style == 3)
            <!-- Style 3: Image and Text Section (Image on Right) -->
            <div class="image-text-section py-5" style="background-color: #f8f9fa;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2 class="font-weight-bold" style="color: #3498db; font-family: 'Playfair Display', serif;">{{ $section->title }}</h2>
                            <p class="text-dark" style="font-family: 'Poppins', sans-serif;">{{ $section->content }}</p>
                        </div>
                        @if (!empty($section->image))
                        <div class="col-md-6">
                            <img src="{{ asset($section->image) }}" class="img-fluid rounded shadow-lg" alt="{{ $section->title }}" style="max-width: 100%;">
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        @elseif ($section->style == 4)
            <!-- Style 4: Full-Width Image with Overlay Text -->
            <div class="full-width-image-section py-2 position-relative">
                @if (!empty($section->image))
                    <img src="{{ asset($section->image) }}" class="img-fluid w-100" alt="{{ $section->title }}" style="height: 400px; object-fit: cover;">
                @endif
                <div class="overlay-text position-absolute top-50 start-50 translate-middle text-center">
                    <h2 class="font-weight-bold text-white" style="font-family: 'Montserrat', sans-serif;">{{ $section->title }}</h2>
                    <p class="text-white" style="font-family: 'Raleway', sans-serif;">{{ $section->content }}</p>
                </div>
            </div>

        @endif
    @endforeach
</div>
@endsection

@section('styles')
<style>
    .about-us-heading {
        padding: 100px 0;
    }

    .hero-section {
        padding: 100px 0;
    }

    .image-text-section {
        padding: 80px 0;
    }

    .full-width-image-section {
        position: relative;
        overflow: hidden;
    }

    .overlay-text {
        background: rgba(0, 0, 0, 0.5);
        padding: 20px;
        border-radius: 10px;
    }

    .img-fluid {
        transition: transform 0.3s ease;
    }

    .img-fluid:hover {
        transform: scale(1.05);
    }

    /* Google Fonts */

</style>
@endsection
