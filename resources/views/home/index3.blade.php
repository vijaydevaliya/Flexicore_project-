@extends('layouts.layoutStyleThree')
@section('title', 'Flexicore | Best Solid Surface Manufacturer in Rajkot')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/before-after.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/how-it-work.css') }}">
@endpush

@section('content')
    <x-strickyHeaderTwo />
    <!-- /.stricky-header -->


    <!--Main Slider Three Start-->
    <section class="main-slider-three">
        <ul class="list-unstyled main-slider-three__contact-list">
            <li>
                <div class="icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="text">
                    <p><a href="mailto:flexicore2yahoo.com">flexicore@yahoo.com</a></p>
                </div>
            </li>
            <li>
                <div class="icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="text">
                    <p><a href="tel:0012346823705">+91 96624 96622</a></p>
                </div>
            </li>
            <li>
                <div class="main-slider-three__social">
                    <a href="#"><span class="fab fa-facebook-f"></span></a>
                    <a href="#"><span class="fab fa-twitter"></span></a>
                    <a href="#"><span class="fab fa-vine"></span></a>
                    <a href="#"><span class="fab fa-instagram"></span></a>
                </div>
            </li>
        </ul>
        <div class="container-full">
            <div class="main-slider-three__slider">
                <div class="row">

                    <div class="col-xl-4 col-lg-4 col-md-5">
                        <div class="main-slider-three__left">
                            <div class="swiper-container" id="main-slider-three__thumb">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="main-slider-three__content-one">
                                            <h2 class="main-slider-three__title-one">Flexicore</h2>
                                            <h3 class="main-slider-three__title-two">Design Create Dream</h3>
                                            {{-- <p class="main-slider-three__price">$500</p> --}}
                                            <div class="main-slider-three__btn-box">
                                                <a href="{{ route('contact') }}" class="thm-btn main-slider-three__btn">Get
                                                    In
                                                    Touch
                                                    <span class="icon-up-right-arrow"></span> </a>
                                            </div>
                                            <h3 class="main-slider-three__title-three">Design</h3>
                                        </div>
                                    </div><!-- /.swiper-slide -->
                                    <div class="swiper-slide">
                                        <div class="main-slider-three__content-one">
                                            <h2 class="main-slider-three__title-one">Flexicore</h2>
                                            <h3 class="main-slider-three__title-two">Living Room Design That Inspires
                                                Comfort</h3>
                                            {{-- <p class="main-slider-three__price">$800</p> --}}
                                            <div class="main-slider-three__btn-box">
                                                <a href="{{ route('contact') }}" class="thm-btn main-slider-three__btn">Get
                                                    In
                                                    Touch
                                                    <span class="icon-up-right-arrow"></span> </a>
                                            </div>
                                            <h3 class="main-slider-three__title-three">Design</h3>
                                        </div>
                                    </div><!-- /.swiper-slide -->
                                    <div class="swiper-slide">
                                        <div class="main-slider-three__content-one">
                                            <h2 class="main-slider-three__title-one">Flexicore</h2>
                                            <h3 class="main-slider-three__title-two">Stunning Interior Design That Inspires
                                            </h3>
                                            {{-- <p class="main-slider-three__price">$500</p> --}}
                                            <div class="main-slider-three__btn-box">
                                                <a href="{{ route('contact') }}" class="thm-btn main-slider-three__btn">Get
                                                    In
                                                    Touch
                                                    <span class="icon-up-right-arrow"></span> </a>
                                            </div>
                                            <h3 class="main-slider-three__title-three">Design</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /#main-slider-three__Nav -->
                            <div class="main-slider-three__nav">
                                <div class="swiper-button-next" id="main-slider-three__swiper-button-prev">
                                    <i class="icon-left-arrow"></i>
                                </div>
                                <div class="swiper-button-prev" id="main-slider-three__swiper-button-next">
                                    <i class="icon-right-arrow"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8 col-lg-8 col-md-7">
                        <div class="main-slider-three__right">
                            <div class="main-slider-three__main-content">
                                <div class="swiper-container" id="main-slider-three__carousel">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="main-slider-three__img-box">
                                                <div class="main-slider-three__img">
                                                    <img src="{{ asset('assets/images/backgrounds/slider.png') }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        </div><!-- /.swiper-slide -->
                                        <div class="swiper-slide">
                                            <div class="main-slider-three__img-box">
                                                <div class="main-slider-three__img">
                                                    <img src="{{ asset('assets/images/backgrounds/slider2.png') }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        </div><!-- /.swiper-slide -->
                                        <div class="swiper-slide">
                                            <div class="main-slider-three__img-box">
                                                <div class="main-slider-three__img">
                                                    <img src="{{ asset('assets/images/backgrounds/slider1.png') }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        </div><!-- /.swiper-slide -->
                                    </div>
                                    <!-- /# If Need main-slider-three__carousel-pagination -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Main Slider Three End-->

    <!--About Three Start -->
    <section class="about-three">
        <div class="about-three__shape1">
            <img class="float-bob-x" src="{{ asset('assets/images/shapes/site-footer-two-shape-1.png') }}" alt="Shape">
        </div>
        <div class="about-three__shape2">
            <img class="float-bob-x" src="{{ asset('assets/images/shapes/site-footer-two-shape-2.png') }}" alt="Shape">
        </div>
        <div class="about-three__shape3">
            <img class="float-bob-x" src="{{ asset('assets/images/shapes/about-v1-shape1.png') }}" alt="Shape">
        </div>
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="about-three__left">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <h2 class="section-title__title title-animation">Solid Surface <br> Manufacturer</h2>
                        </div>
                        <p class="about-three__text">Solid surface is a man-made material used in interior
                            design that offers a smooth, seamless, and durable finish.
                            It is designed to look elegant while being strong, hygienic, and easy to maintain.</p>
                        <ul class="about-three__points-list list-unstyled">
                            <li>
                                {{-- <div class="icon">
                                    <span class="icon-workstations"></span>
                                </div> --}}
                                <div class="content">
                                    <h3>Crafting Space Shaping Life</h3>
                                    <p>Creating seamless surfaces for modern living Designed to elevate everyday spaces</p>
                                </div>
                            </li>
                            <li>
                                {{-- <div class="icon">                                    <span class="icon-social-media-marketing"></span>
                                </div> --}}
                                <div class="content">
                                    <h3>Crafted for Beautiful Interiors</h3>
                                    <p>Focused on interior spaces (homes, rooms, living areas)
                                        Design-driven, not just product-driven</p>
                                </div>
                            </li>
                        </ul>
                        <div class="about-three__btn-box">
                            <a href="{{ route('about') }}" class="thm-btn about-three__btn">More Details <span
                                    class="icon-up-right-arrow"></span> </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="about-three__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="about-three__img">
                            <img src="{{ asset('assets/images/backgrounds/about-img1.jpg') }}" alt="">
                            {{-- <div class="about-three__experience-box">
                                <h3 class="about-three__experience-title">Funfacts
                                    in Great<br> Numbers</h3>
                                <div class="about-three__experience">
                                    <div class="about-three__experience-count-shape"></div>
                                    <p class="about-three__experience-sub-title">Years Of <br>Experience</p>
                                    <div class="about-three__experience-count count-box">
                                        <h3 class="count-text" data-stop="25" data-speed="1500">00</h3>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--About Three End -->


    <!--How It Work Start -->
    <section class="how-it-work">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">How It Works</h2>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4">
                    <div class="how-it-work__single">
                        <div class="how-it-work__count"></div>
                        <h3 class="how-it-work__title">Browse and Select Series</h3>
                        <p class="how-it-work__text">Marble Solid Surface: Natural patterns like <br> Black Fantasy or
                            White Fantasy.</p>
                        <div class="how-it-work__icon">
                            {{-- <span class="icon-staircase"></span> --}}
                            <i class="fas fa-layer-group" style="color:#4B3621 ; font-size: 55px;"></i>
                        </div>

                    </div>
                    <div class="how-it-work__single">
                        <div class="how-it-work__count"></div>
                        <h3 class="how-it-work__title">Focus on quality</h3>
                        <p class="how-it-work__text">Prioritizing accuracy and excellence over the <br>speed of completion.
                        </p>
                        <div class="how-it-work__icon">
                            {{-- <span class="icon-plant"></span> --}}

                            <div style="font-family: sans-serif; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-award" style="color: #4B3621; font-size: 60px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="how-it-work__img-box">
                        <div class="how-it-work__img">
                            <img src="{{ asset('assets/images/backgrounds/semless_image.png') }}" alt="">
                        </div>
                        {{-- <div class="how-it-work__icon-2">
                            <span class="icon-globe"></span>
                        </div> --}}
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="how-it-work__single how-it-work__single-2">
                        <div class="how-it-work__count"></div>
                        <h3 class="how-it-work__title">Easy To clean</h3>
                        <p class="how-it-work__text">Flexicore Solid Surface is easy to clean and maintain. Flexicore Solid
                            Surface can be ,
                            formed in almost any shapes</p>
                        <div class="how-it-work__icon">
                            {{-- <span class="icon-vacuum-cleaner"></span> --}}
                            <i class="fa fa-magic" style="color:#4B3621; font-size: 53px;"></i>
                        </div>
                    </div>
                    <div class="how-it-work__single how-it-work__single-2">
                        <div class="how-it-work__count"></div>
                        <h3 class="how-it-work__title">Suitable for Applications</h3>
                        <p class="how-it-work__text">Flexicore Solid Surface is durable and practical surface
                            solution,suitable for many
                            more commercial or residential applications.</p>
                        <div class="how-it-work__icon">
                            {{-- <span class="icon-workstations"></span> --}}
                            <i class="fas fa-couch" style="color: #3E2723; font-size: 53px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--How It Work End -->

    <!--Services Three Start -->
    <section class="services-three">
        <div class="services-three__bg"
            style="background-image: url({{ asset('assets/images/shapes/site-footer-shape-1.jpg') }});"></div>
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">FlexiCore: <span>Where Innovation Meets Interior
                        Design</span></h2>
            </div>
            <div class="row">

                @foreach ($categories as $category)
                    <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="{{ $loop->index * 200 }}ms">


                        <div class="services-three__single">


                            <h3 class="services-three__title">
                                {{ $category->name }}
                            </h3>


                            <div class="services-three__img">
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                            </div>

                            {{-- <p>{{ $category->  }}</p> --}}

                            <p class="services-three__text">
                                {{ $category->short_description }}
                            </p>


                            <div class="services-three__arrow">
                                <a href="{{ url('collection/products' . $category->slug) }}">
                                    <span class="icon-up-right-arrow-1"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>


                            <!--Services Three Single Start -->
                            {{-- <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="services-three__single">
                        {{-- <div class="services-three__icon">
                            <span class="icon-staircase"></span>
                        </div> --}}
                            {{-- <a href="{{ route('interior-design') }}"></a> --}}
                            {{-- <h3 class="services-three__title">Alabaster</h3>
                        <div class="services-three__img">
                            <img src="{{ asset('assets/images/backgrounds/alabster.png') }}" alt="">
                        </div>
                        <p class="services-three__text">Lighting: Used for sconces and pendants because it diffuses
                            removing harsh shadows.</p>

                        <div class="services-three__arrow">
                            <a href="{{ route('product') }}"><span class="icon-up-right-arrow-1"></span></a>
                        </div>
                    </div>
                </div> --}}
                            <!--Services Three Single End -->
                            <!--Services Three Single Start -->
                            {{-- <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="300ms">
                                <div class="services-three__single"> --}}
                                    {{-- <div class="services-three__icon">
                            <span class="icon-workstations"></span>
                        </div> --}}
                                    {{-- <a href="{{ route('evolve-space-designs') }}"> --}}
                                    {{-- <h3 class="services-three__title">Marble
                                    </h3>
                                    <div class="services-three__img">
                                        <img src="{{ asset('assets/images/backgrounds/marble.png') }}" alt="">
                                    </div>
                                    <p class="services-three__text">Natural Cooling Properties: Marble has a high thermal
                                        mass,
                                        naturally touch.</p>

                                    <br>
                                    <div class="services-three__arrow">
                                        <a href="{{ route('contact') }}"><span class="icon-up-right-arrow-1"></span></a>
                                    </div>
                                </div> 
                            </div>
                            <!--Services Three Single End -->
                            <!--Services Three Single Start -->
                            {{-- <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="600ms">
                    <div class="services-three__single">
                        {{-- <div class="services-three__icon">
                            <span class="icon-plant"></span>
                        </div> --}}
                            {{-- <a href="{{ route('eden-home-styling') }}"></a> --}}
                            {{-- <h3 class="services-three__title">Sparkle

                            </h3>
                            <div class="services-three__img">
                                <img src="{{ asset('assets/images/backgrounds/sparkle.png') }}" alt="">
                            </div>
                            <p class="services-three__text">A surface that sparkles immediately tells the human eye is the
                                well-maintained and sanitary.</p>
                            <div class="services-three__arrow">
                                <a href="{{ route('contact') }}">
                                    <span class="icon-up-right-arrow-1"></span></a>
                            </div>
                        </div> --}}
                        {{-- </div>  --}}
                        <!--Services Three Single End -->
                        <!--Services Three Single Start -->
                        {{-- <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="600ms">
                    <div class="services-three__single">
                        {{-- <div class="services-three__icon">
                            <span class="icon-vacuum-cleaner"></span>
                        </div> --}}
                        {{-- <a href="{{ route('harmony-interiors') }}"></a> --}}
                        {{-- <h3 class="services-three__title">Transcluent
                        </h3>


                        <div class="services-three__img">

                            <img src="{{ asset('assets/images/backgrounds/transcluent.png') }}" alt="">
                        </div>
                        <p class="services-three__text">Backlit Countertops: Perfect for home bars or luxury kitchen
                            islands.</p><br>
                        <div class="services-three__arrow">
                            <a href="{{ route('contact') }}"><span class="icon-up-right-arrow-1"></span></a>
                        </div>
                    </div> --}}
                    {{-- </div>  --}}

                    {{-- <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="600ms">
                    <div class="services-three__single">
                        {{-- <a href="#"></a> --}}
                    {{-- <h3 class="services-three__title">Mosaic</h3>
                    <div class="services-three__img">
                        <img src="{{ asset('assets/images/backgrounds/mosaic2.png') }}" alt="">
                    </div>
                    <p class="services-three__text">A Texture of Small Wonders: The Mosaic collection features a
                        surface embedded with varied.</p>
                    <div class="services-three__arrow">
                        <a href="#"><span class="icon-up-right-arrow-1"></span></a>
                    </div> --}}
            {{-- </div> --}}
            {{-- </div>
                <div class="col-xl col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="600ms"> --}}
            {{-- <div class="services-three__single">
                        {{-- <a href="#"></a> --}}
            {{-- <h3 class="services-three__title">Plain-surface</h3>
            <div class="services-three__img">
                <img src="{{ asset('assets/images/backgrounds/plain-surface.png') }}" alt="">
            </div>
            <p class="services-three__text">The Beauty of Simplicity: A collection of pure, solid colors that
                smooth edge.</p>
            <div class="services-three__arrow">
                <a href="#"><span class="icon-up-right-arrow-1"></span></a>
            </div> --}}
            {{-- </div>
                </div>  --}}
        {{-- </div> --}}
        <!--Services Three Single End -->

        {{-- </div> --}}

    </section>
    <!--Services Three End -->

    <!-- Sliding Text Two Start -->
    {{-- <section class="sliding-text-two">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="sliding-text-two__wrap">
            <ul class="sliding-text-two__list list-unstyled marquee_mode">
                <li>
                    <h2 data-hover="Alabaster" class="sliding-text-two__title">Alabaster</h2>
                </li>
                <li>
                    <h2 data-hover="Marble Series" class="sliding-text-two__title">Marble Series</h2>
                </li>
                <li>
                    <h2 data-hover="Mosaic Texture" class="sliding-text-two__title">Mosaic Texture</h2>
                </li>
                <li>
                    <h2 data-hover="Sparkle Collection" class="sliding-text-two__title">Sparkle Collection</h2>
                </li>
                <li>
                    <h2 data-hover="Translucent Glow" class="sliding-text-two__title">Transcluent Glow</h2>
                </li>
                <li>
                    <h2 data-hover="Plain Surface" class="sliding-text-two__title">Plain Surface</h2>
                </li>
                <li>
                    <h2 data-hover="Flexicore Solid Surface" class="sliding-text-two__title">Flexicore Solid Surface</h2>
                </li>
            </ul>
        </div>
    </section> --}}
    <!-- Sliding Text Two End -->

    <!--Projects Three Start-->
    <section class="projects-three">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="projects-three__wrapper">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">Innovative Surfaces for <br>
                    Modern Architecture.</h2>
            </div>
            <div class="projects-three__carousel owl-theme owl-carousel">

                <div class="item">
                    <div class="projects-three__single">
                        <div class="projects-three__img">
                            <img src="{{ asset('assets/images/backgrounds/flexicore-kitchen.png') }}"
                                alt="Flexicore Kitchen">
                            <div class="projects-three__content">
                                <p class="projects-three__sub-title">Residential</p>
                                <h4 class="projects-three__title">
                                    <a href="{{ route('contact') }}">Seamless Kitchen Countertops</a>
                                </h4>
                            </div>
                            <div class="projects-three__arrow">
                                {{-- <a href="{{ asset('assets/images/project/kitchen-solid-surface.jpg') }}" class="img-popup"> --}}
                                <span class="icon-up-right-arrow-1"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="item">
                    <div class="projects-three__single">
                        <div class="projects-three__img">
                            <img src="{{ asset('assets/images/backgrounds/transcluent-grow.png') }}"
                                alt="Translucent Glow">
                            <div class="projects-three__content">
                                <p class="projects-three__sub-title">Commercial</p>
                                <h4 class="projects-three__title">
                                    <a href="{{ route('contact') }}">Backlit Feature Walls</a>
                                </h4>
                            </div>
                            <div class="projects-three__arrow">
                                {{-- <a href="{{ asset('assets/images/project/translucent-wall.jpg') }}" class="img-popup"> --}}
                                <span class="icon-up-right-arrow-1"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="item">
                    <div class="projects-three__single">
                        <div class="projects-three__img">
                            <img src="{{ asset('assets/images/backgrounds/hygenic-surface.png') }}"
                                alt="Hygienic Surface">
                            <div class="projects-three__content">
                                <p class="projects-three__sub-title">Healthcare</p>
                                <h4 class="projects-three__title">
                                    <a href="{{ route('contact') }}">Hygienic Laboratory Benchtop</a>
                                </h4>
                            </div>
                            <div class="projects-three__arrow">
                                {{-- <a href="{{ asset('assets/images/project/healthcare-surface.jpg') }}" class="img-popup"> --}}
                                <span class="icon-up-right-arrow-1"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="item">
                    <div class="projects-three__single">
                        <div class="projects-three__img">
                            <img src="{{ asset('assets/images/backgrounds/corporate-reception.png') }}"
                                alt="Corporate Reception">
                            <div class="projects-three__content">
                                <p class="projects-three__sub-title">Corporate</p>
                                <h4 class="projects-three__title">
                                    <a href="{{ route('contact') }}">Thermoformed Reception Desk</a>
                                </h4>
                            </div>
                            <div class="projects-three__arrow">
                                {{-- <a href="{{ asset('assets/images/project/reception-desk.jpg') }}" class="img-popup"> --}}
                                <span class="icon-up-right-arrow-1"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--Projects Three End-->

    <!--Before And After Start -->
    {{-- <section class="before-and-after">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">The Flexicore Transformation</h2>
            </div>

            <p class="before-and-after__text text-center">
                Witness the power of functional design. We turn outdated spaces into
                high-performance, aesthetic environments tailored to your lifestyle.
            </p>

            <div class="before-and-after__img-box">
                <div class="before-after">
                    <div class="before-after-twentytwenty" id="flexicore-before-after">
                        <img src="{{ asset('assets/images/backgrounds/before-flexicore.png') }}"
                            alt="Flexicore Original Space">

                        <img src="{{ asset('assets/images/backgrounds/after-flexicore.png') }}"
                            alt="Flexicore Redesigned Interior">
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!--Before And After End -->

    <!-- Testimonial One Start -->

    <section class="testimonial-one">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style2">
                <h2 class="section-title__title title-animation">
                    What Our Clients Say About Flexicore
                </h2>
            </div>
            <div class="testimonial-one__top">
                <div class="row">
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                        <div class="testimonial-one__single">
                            <div class="testimonial-one__client-info">
                                <div class="testimonial-one__client-img">
                                    <img src="{{ asset('assets/images/backgrounds/reviews_persone1.png') }}"
                                        alt="Flexicore Client">
                                </div>
                                <div class="testimonial-one__client-content">
                                    <h5 class="testimonial-one__client-name">
                                        <a href="{{ route('contact') }}">Madriya Merin</a>
                                    </h5>
                                    <p class="testimonial-one__client-sub-title">Residential Project</p>
                                </div>
                            </div>
                            <p class="testimonial-one__text">Flexicore completely transformed our living space. Their
                                attention to detail and innovative use of materials exceeded our expectations.</p>
                            <div class="testimonial-one__rating-and-review">
                                <ul class="list-unstyled testimonial-one__rating">
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                </ul>
                                <p class="testimonial-one__review">5.0/5 on Design</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="testimonial-one__single">
                            <div class="testimonial-one__client-info">
                                <div class="testimonial-one__client-img">
                                    <img src="{{ asset('assets/images/backgrounds/mark-hardson.webp') }}"
                                        alt="Flexicore Client">
                                </div>
                                <div class="testimonial-one__client-content">
                                    <h5 class="testimonial-one__client-name">
                                        <a href="{{ route('contact') }}">Mike Hardson</a>
                                    </h5>
                                    <p class="testimonial-one__client-sub-title">Commercial Interior</p>
                                </div>
                            </div>
                            <p class="testimonial-one__text">The Flexicore team managed our office renovation flawlessly.
                                The workflow is better and the aesthetic is modern and professional.</p>
                            <div class="testimonial-one__rating-and-review">
                                <ul class="list-unstyled testimonial-one__rating">
                                    <li>
                                        <div class="testimonial-one__rating-icon">
                                            <img src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-3.png') }}" alt="star">
                                        </div>
                                    </li>
                                </ul>
                                <p class="testimonial-one__review">4.8/5 on Quality</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="400ms">
                        <div class="testimonial-one__single">
                            <div class="testimonial-one__client-info">
                                <div class="testimonial-one__client-img">
                                    <img src="{{ asset('assets/images/backgrounds/marion samuls.jpg') }}"
                                        alt="Flexicore Client">
                                </div>
                                <div class="testimonial-one__client-content">
                                    <h5 class="testimonial-one__client-name">
                                        <a href="{{ route('contact') }}">Marlon Samuls</a>
                                    </h5>
                                    <p class="testimonial-one__client-sub-title">Kitchen Remodel</p>
                                </div>
                            </div>
                            <p class="testimonial-one__text">I highly recommend Flexicore for anyone looking to modernize
                                their home. They have a unique eye for luxury and functionality.</p>
                            <div class="testimonial-one__rating-and-review">
                                <ul class="list-unstyled testimonial-one__rating">
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                </ul>
                                <p class="testimonial-one__review">4.9/5 on Service</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-one__bottom">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="600ms">
                        <div class="testimonial-one__single">
                            <div class="testimonial-one__client-info">
                                <div class="testimonial-one__client-img">
                                    <img src="{{ asset('assets/images/backgrounds/marco-jenson.jpg') }}"
                                        alt="Flexicore Client">
                                </div>
                                <div class="testimonial-one__client-content">
                                    <h5 class="testimonial-one__client-name">
                                        {{-- <a href="{{ route('testimonials') }}">Marco Jansen</a> --}}
                                    </h5>
                                    <p class="testimonial-one__client-sub-title">Studio Apartment</p>
                                </div>
                            </div>
                            <p class="testimonial-one__text">The spatial design solutions provided by Flexicore made my
                                small apartment feel twice as large. Truly expert work.</p>
                            <div class="testimonial-one__rating-and-review">
                                <ul class="list-unstyled testimonial-one__rating">
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                </ul>
                                <p class="testimonial-one__review">5.0/5 on Design</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="800ms">
                        <div class="testimonial-one__single">
                            <div class="testimonial-one__client-info">
                                <div class="testimonial-one__client-img">
                                    <img src="{{ asset('assets/images/backgrounds/mithel_mars.jpg') }}"
                                        alt="Flexicore Client">
                                </div>
                                <div class="testimonial-one__client-content">
                                    <h5 class="testimonial-one__client-name">
                                        {{-- <a href="{{ route('testimonials') }}">Mithel Mars</a> --}}
                                    </h5>
                                    <p class="testimonial-one__client-sub-title">Office Lobby</p>
                                </div>
                            </div>
                            <p class="testimonial-one__text">Professional, timely, and creative. Flexicore is the only
                                design firm we trust for our corporate renovation needs.</p>
                            <div class="testimonial-one__rating-and-review">
                                <ul class="list-unstyled testimonial-one__rating">
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-2.png') }}" alt="star">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="testimonial-one__rating-icon"><img
                                                src="{{ asset('assets/images/icon/star-icon-3.png') }}" alt="star">
                                        </div>
                                    </li>
                                </ul>
                                <p class="testimonial-one__review">4.7/5 on Execution</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial One End -->

    <!--Team One Start -->
    {{-- <section class="team-one">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">The Visionaries Behind <br>
                    Flexicore Innovations</h2>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="team-one__sinlge">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/images/backgrounds/jonathan_S.avif') }}"
                                alt="Jonathan S. Wilcox">
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__social">
                                <a href="#"><span class="fab fa-facebook-f"></span></a>
                                <a href="#"><span class="fab fa-linkedin-in"></span></a>
                                <a href="#"><span class="fab fa-twitter"></span></a>
                                <a href="#"><span class="fab fa-instagram"></span></a>
                            </div>
                            <p class="team-one__sub-title">Principal Architect</p>
                            <h3 class="team-one__title"><a href="{{ route('team-details') }}">Jonathan S. Wilcox</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                    <div class="team-one__sinlge">
                        <div class="team-one__img">
                            <img src="{{ asset('assets/images/backgrounds/jassica_brown.avif') }}" alt="Jessica Brown">
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__social">
                                <a href="#"><span class="fab fa-facebook-f"></span></a>
                                <a href="#"><span class="fab fa-linkedin-in"></span></a>
                                <a href="#"><span class="fab fa-twitter"></span></a>
                                <a href="#"><span class="fab fa-instagram"></span></a>
                            </div>
                            <p class="team-one__sub-title">Lead Interior Designer</p>
                            <h3 class="team-one__title"><a href="{{ route('team-details') }}">Jessica Brown</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="600ms">
                    <div class="team-one__sinlge">
                        <div class="team-one__img" style="width: 437px; height: 500px; overflow: hidden;">
                            <img src="{{ asset('assets/images/backgrounds/jonathan_trot.png') }}" alt="Jonathan Trot" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__social">
                                <a href="#"><span class="fab fa-facebook-f"></span></a>
                                <a href="#"><span class="fab fa-linkedin-in"></span></a>
                                <a href="#"><span class="fab fa-twitter"></span></a>
                                <a href="#"><span class="fab fa-instagram"></span></a>
                            </div>
                            <p class="team-one__sub-title">Project Manager</p>
                            <h3 class="team-one__title"><a href="{{ route('team-details') }}">Jonathan Trot</a></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!--Team One End -->

    <!-- Blog One Start -->
    <section class="blog-one blog-three">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">Latest News & Articles From <br> Flexicore Tiles &
                    Interior</h2>
            </div>
            <div class="row">
                <!-- Blog One Single Start -->
                <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="blog-one__single">
                        <div class="blog-one__img">
                            <img src="{{ asset('assets/images/backgrounds/bulindg_blog.avif') }}"
                                alt="Flexicore Tiles Modern Installation">
                        </div>
                        <div class="blog-one__content">
                            <div class="blog-one__content-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/blog-one-content-shape-1.png') }});">
                            </div>
                            <div class="blog-one__date-and-title-box">
                                <div class="blog-one__date">
                                    <h3>23</h3>
                                    <p>Jan 2026</p>
                                </div>
                                <div class="blog-one__title-box">
                                    <h3 class="blog-one__title"><a href="{{ route('blog-details') }}">Top 10 Flexicore
                                            Tiles <br> Applications in Modern Homes</a></h3>
                                </div>
                            </div>
                            <div class="blog-one__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-one__btn">More Details <span
                                        class="icon-up-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Blog One Single End -->

                <!-- Blog One Single Start -->
                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                    <div class="blog-one__single">
                        <div class="blog-one__img">
                            <img src="{{ asset('assets/images/backgrounds/luxury_light.avif') }}"
                                alt="Flexicore Luxury Interior Design">
                        </div>
                        <div class="blog-one__content">
                            <div class="blog-one__content-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/blog-one-content-shape-1.png') }});">
                            </div>
                            <div class="blog-one__date-and-title-box">
                                <div class="blog-one__date">
                                    <h3>13</h3>
                                    <p>Jan 2026</p>
                                </div>
                                <div class="blog-one__title-box">
                                    <h3 class="blog-one__title"><a href="{{ route('blog-details') }}">Flexicore Tiles
                                            Revolutionizing <br> Contemporary Interior Design</a></h3>
                                </div>
                            </div>
                            <div class="blog-one__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-one__btn">More Details <span
                                        class="icon-up-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Blog One Single End -->

                <!-- Blog One Single Start -->
                <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                    <div class="blog-one__single">
                        <div class="blog-one__img">
                            <img src="{{ asset('assets/images/backgrounds/printing_technology.avif') }}"
                                alt="Flexicore Professional Installation">
                        </div>
                        <div class="blog-one__content">
                            <div class="blog-one__content-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/blog-one-content-shape-1.png') }});">
                            </div>
                            <div class="blog-one__date-and-title-box">
                                <div class="blog-one__date">
                                    <h3>04</h3>
                                    <p>Jan 2026</p>
                                </div>
                                <div class="blog-one__title-box">
                                    <h3 class="blog-one__title"><a href="{{ route('blog-details') }}">Complete Guide to
                                            Flexicore Tiles <br> Installation & Maintenance</a></h3>
                                </div>
                            </div>
                            <div class="blog-one__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-one__btn">More Details <span
                                        class="icon-up-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Blog One Single End -->
            </div>
        </div>
    </section>


    <!-- Blog One End -->

    <x-footer.footerStyleOne />
@endsection
