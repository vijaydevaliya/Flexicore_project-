<style>
    .flexicore-icon {
        color: #e6e6e6;
    }
</style>


@extends('layouts.layoutCommon')
@section('title', 'Flexicore')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/error-page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/google-map.css') }}">
@endpush

@section('content')
    <x-strickyHeaderTwo />
    <x-page-header title="About Us" subtitle="About Us" />


    <!--Page Header End-->

    <!--Services Four Start-->
    <section class="services-four">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style2">
                <h2 class="section-title__title title-animation">
                    Elevate Your Space with <br>
                    Premium Flexicore Interior Solutions
                </h2>
            </div>

            <div class="row">
                <!-- Service 1 -->
                <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="services-four__single">
                        <div class="services-four__icon-box">
                            <div class="services-four__icon">
                                <svg class="flexicore-icon" width="48" height="48" viewBox="0 0 64 64" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="6" y="10" width="24" height="18" rx="2" stroke="currentColor"
                                        stroke-width="2" />
                                    <rect x="34" y="10" width="24" height="18" rx="2" stroke="currentColor"
                                        stroke-width="2" />
                                    <rect x="20" y="36" width="24" height="18" rx="2" stroke="currentColor"
                                        stroke-width="2" />
                                </svg>
                            </div>
                        </div>

                        <div class="services-four__content">
                            <h4 class="services-four__title">
                                <a href="{{ route('contact') }}">Premium Tiles & Surfaces</a>
                            </h4>
                            <p class="services-four__text">
                                High-quality Flexicore tiles crafted for durability,
                                elegance, and modern interiors.
                            </p>
                        </div>

                        <div class="services-four__arrow">
                            <a href="{{ route('contact') }}"><span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service 2 -->
                <!-- Interior Design Solutions -->
                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                    <div class="services-four__single">
                        <div class="services-four__icon-box">
                            <div class="services-four__icon">
                                <!-- Interior Design SVG Icon -->
                                <svg class="flexicore-icon" width="48" height="48" viewBox="0 0 64 64" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="8" y="16" width="48" height="32" rx="2" stroke="currentColor"
                                        stroke-width="2" />
                                    <line x1="8" y1="32" x2="56" y2="32" stroke="currentColor"
                                        stroke-width="2" />
                                    <line x1="32" y1="16" x2="32" y2="48" stroke="currentColor"
                                        stroke-width="2" />
                                </svg>
                            </div>
                        </div>
                        <div class="services-four__content">
                            <h4 class="services-four__title">
                                <a href="{{ route('contact') }}">Interior Design Solutions</a>
                            </h4>
                            <p class="services-four__text">
                                Smart interior planning with Flexicore finishes
                                offices, and commercial spaces.
                            </p>
                        </div>
                        <div class="services-four__arrow">
                            <a href="{{ route('contact') }}"><span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>

                <!-- 3D Visualization & Planning -->
                <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                    <div class="services-four__single">
                        <div class="services-four__icon-box">
                            <div class="services-four__icon">
                                <!-- 3D Visualization SVG Icon -->
                                <svg class="flexicore-icon" width="48" height="48" viewBox="0 0 64 64" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <polygon points="32,8 56,20 32,32 8,20" stroke="currentColor" stroke-width="2"
                                        fill="none" />
                                    <polygon points="32,32 56,44 32,56 8,44" stroke="currentColor" stroke-width="2"
                                        fill="none" />
                                    <line x1="32" y1="32" x2="32" y2="56"
                                        stroke="currentColor" stroke-width="2" />
                                </svg>
                            </div>
                        </div>
                        <div class="services-four__content">
                            <h4 class="services-four__title">
                                <a href="{{ route('contact') }}">3D Visualization & Planning</a>
                            </h4>
                            <p class="services-four__text">
                                Experience your Flexicore interiors with realistic 3D
                                previews before execution.
                            </p>
                        </div>
                        <div class="services-four__arrow">
                            <a href="{{ route('contact') }}"><span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Services Four End-->

    <!--About One Start -->
    <section class="about-one">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <div class="about-one__left wow slideInLeft" data-wow-delay="100ms">
                        <ul class="list-unstyled about-one__img-list">
                            <li>
                                <div class="about-one__img">
                                    <img src="{{ asset('assets/images/backgrounds/after-flexicore.png') }}"
                                        alt="">
                                </div>
                            </li>
                            <li>
                                <div class="about-one__img">
                                    <img src="{{ asset('assets/images/backgrounds/flexicore-kitchen.png') }}"
                                        alt="">
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-7">
                    <div class="about-one__right wow fadeInLeft" data-wow-delay="300ms">
                        <div class="about-one__content">
                            <div class="section-title sec-title-animation animation-style2">
                                <h2 class="section-title__title title-animation">
                                    Where Innovation Meets <br>
                                    Flexicore Interior Excellence
                                </h2>
                            </div>

                            <div class="about-one__design-make">
                                <div class="about-one__design-make-content">
                                    <h5 class="about-one__design-make-title">Design • Build • Finish</h5>
                                    <p class="about-one__design-make-text">
                                        We deliver premium Flexicore interior tiles and
                                        surface solutions that redefine modern living.
                                    </p>
                                </div>
                            </div>

                            <ul class="about-one__progress-list list-unstyled">
                                <li class="about-one__progress">
                                    <h4 class="about-one__progress-title">Interior Design</h4>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="90%">
                                            <div class="count-text">90%</div>
                                        </div>
                                    </div>
                                </li>
                                <li class="about-one__progress">
                                    <h4 class="about-one__progress-title">Tiles & Surface Quality</h4>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="95%">
                                            <div class="count-text">95%</div>
                                        </div>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--About One End -->

    <!-- Projects One Start -->
    <section class="projects-one projects-four">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="projects-one__top">
            <div class="container">
                <div class="projects-one__top-inner">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <h2 class="section-title__title title-animation">
                            Crafted Flexicore Surfaces <br>
                            For Inspired Interiors
                        </h2>
                    </div>


                    <!-- Filter Box -->
                    <div class="projects-one__filter-box"><br>
                        <ul class="projects-one__filter style1 post-filter list-unstyled clearfix">
                            <li data-filter=".filter-item" class="active">
                                <span class="filter-text">All</span>
                            </li>
                            <li data-filter=".alabaster"><span class="filter-text">Alabaster</span></li>
                            <li data-filter=".marble"><span class="filter-text">Marble</span></li>
                            <li data-filter=".mosaic"><span class="filter-text">Mosaic</span></li>
                            <li data-filter=".plain"><span class="filter-text">Plain Surface</span></li>
                            <li data-filter=".sparkle"><span class="filter-text">Sparkle</span></li>
                            <li data-filter=".translucent"><span class="filter-text">Transcluent</span></li>
                        </ul>
                    </div>
                    <!-- End Filter Box -->

                </div>
            </div>
        </div>

        <div class="projects-one__bottom">
            <div class="container">
                <div class="row filter-layout">

                    <!-- Project 1 -->
                    <div class="col-xl-3 col-lg-6 col-md-6 filter-item marble sparkle">
                        <div class="projects-one__single">
                            <div class="projects-one__img-box">
                                <div class="projects-one__img">
                                    <img src="{{ asset('assets/images/project/flexicore_aboute_us_image1.png') }}" alt="">
                                </div>
                                <div class="projects-one__content">
                                    <div class="projects-one__content-shape-1"
                                        style="background-image: url({{ asset('assets/images/shapes/projects-one-content-shape-1.png') }});">
                                    </div>
                                    <h4 class="projects-one__title">
                                        <a href="#">Marble Sparkle Tile</a>
                                    </h4>
                                    <p class="projects-one__sub-title">Living Room Surface</p>
                                </div>
                                <div class="projects-one__arrow">
                                    <a href="{{ asset('assets/images/project/flexicore-1.jpg') }}" class="img-popup">
                                        <span class="icon-up-right-arrow-1"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 2 -->
                    <div class="col-xl-3 col-lg-6 col-md-6 filter-item alabaster plain">
                        <div class="projects-one__single">
                            <div class="projects-one__img-box">
                                <div class="projects-one__img">
                                    <img src="{{ asset('assets/images/project/flexicore_about_us_image2.png') }}" alt="">
                                </div>
                                <div class="projects-one__content">
                                    <div class="projects-one__content-shape-1"
                                        style="background-image: url({{ asset('assets/images/shapes/projects-one-content-shape-1.png') }});">
                                    </div>
                                    <h4 class="projects-one__title">
                                        <a href="#">Alabaster Plain Surface</a>
                                    </h4>
                                    <p class="projects-one__sub-title">Kitchen Wall Tiles</p>
                                </div>
                                <div class="projects-one__arrow">
                                    <a href="{{ asset('assets/images/project/flexicore-2.jpg') }}" class="img-popup">
                                        <span class="icon-up-right-arrow-1"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 3 -->
                    <div class="col-xl-3 col-lg-6 col-md-6 filter-item mosaic sparkle">
                        <div class="projects-one__single">
                            <div class="projects-one__img-box">
                                <div class="projects-one__img">
                                    <img src="{{ asset('assets/images/project/flexore_about_us_image3.png') }}" alt="">
                                </div>
                                <div class="projects-one__content">
                                    <div class="projects-one__content-shape-1"
                                        style="background-image: url({{ asset('assets/images/shapes/projects-one-content-shape-1.png') }});">
                                    </div>
                                    <h4 class="projects-one__title">
                                        <a href="#">Mosaic Sparkle Finish</a>
                                    </h4>
                                    <p class="projects-one__sub-title">Bathroom Feature Wall</p>
                                </div>
                                <div class="projects-one__arrow">
                                    <a href="{{ asset('assets/images/project/flexicore-3.jpg') }}" class="img-popup">
                                        <span class="icon-up-right-arrow-1"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 4 -->
                    <div class="col-xl-3 col-lg-6 col-md-6 filter-item translucent marble">
                        <div class="projects-one__single">
                            <div class="projects-one__img-box">
                                <div class="projects-one__img">
                                    <img src="{{ asset('assets/images/project/flexicore_about_us_image4 (2).png') }}" alt="">
                                </div>
                                <div class="projects-one__content">
                                    <div class="projects-one__content-shape-1"
                                        style="background-image: url({{ asset('assets/images/shapes/projects-one-content-shape-1.png') }});">
                                    </div>
                                    <h4 class="projects-one__title">
                                        <a href="#">Translucent Marble Panel</a>
                                    </h4>
                                    <p class="projects-one__sub-title">Luxury Commercial Interior</p>
                                </div>
                                <div class="projects-one__arrow">
                                    <a href="{{ asset('assets/images/project/flexicore-4.jpg') }}" class="img-popup">
                                        <span class="icon-up-right-arrow-1"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

   

    <!-- Sliding Text One Start -->
    <section class="sliding-text-one">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="sliding-text-one__wrap">
            <ul class="sliding-text__list list-unstyled marquee_mode">
                <li>
                    <h2 data-hover="Flexicore Interiors" class="sliding-text__title">
                        Flexicore Interiors
                        <img src="{{ asset('assets/images/icon/star-icon.png') }}" alt="">
                    </h2>
                </li>

                <li>
                    <h2 data-hover="Premium Solid Surfaces" class="sliding-text__title">
                        Premium Solid Surfaces
                        <img src="{{ asset('assets/images/icon/star-icon.png') }}" alt="">
                    </h2>
                </li>

                <li>
                    <h2 data-hover="Luxury Tiles & Panels" class="sliding-text__title">
                        Luxury Tiles & Panels
                        <img src="{{ asset('assets/images/icon/star-icon.png') }}" alt="">
                    </h2>
                </li>

                <li>
                    <h2 data-hover="Innovative Interior Solutions" class="sliding-text__title">
                        Innovative Interior Solutions
                        <img src="{{ asset('assets/images/icon/star-icon.png') }}" alt="">
                    </h2>
                </li>
            </ul>
        </div>
    </section>

    <!-- Sliding Text One End -->

    <!--Testimonial Two Start-->
    <section class="testimonial-two testimonial-three">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h2 class="section-title__title title-animation">
                    What Our Flexicore Clients Say
                </h2>
            </div>

            <div class="testimonial-two__bottom">
                <div class="testimonial-two__carousel owl-carousel owl-theme thm-owl__carousel">

                    <!-- Testimonial Start -->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/testimonial-two-single-shape-1.png') }});">
                            </div>
                            <div class="testimonial-two__img">
                                <img src="{{ asset('assets/images/testimonial/change_rakesh_maheta.png') }}" alt="">
                            </div>
                            <div class="testimonial-two__shape-1">
                                <img src="{{ asset('assets/images/shapes/testimonial-two-shape-1.png') }}"
                                    alt="">
                            </div>
                            <ul class="testimonial-two__ratting list-unstyled">
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>4
                            </ul>
                            <h3 class="testimonial-two__name">
                                <a href="{{ route('contact') }}">Rakesh Mehta</a>
                            </h3>
                            <p class="testimonial-two__sub-title">Residential Project Owner</p>
                            <p class="testimonial-two__text">
                                Flexicore completely transformed our interiors. The solid surface quality,
                                finishing, and installation were flawless. Truly premium work.
                            </p>
                        </div>
                    </div>
                    <!-- Testimonial End -->

                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/testimonial-two-single-shape-1.png') }});">
                            </div>
                            <div class="testimonial-two__img">
                                <img src="{{ asset('assets/images/testimonial/image_in_about_interior_designer.png') }}" alt="">
                            </div>
                            <div class="testimonial-two__shape-1">
                                <img src="{{ asset('assets/images/shapes/testimonial-two-shape-1.png') }}"
                                    alt="">
                            </div>
                            <ul class="testimonial-two__ratting list-unstyled">
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                            </ul>
                            <h3 class="testimonial-two__name">
                                <a href="{{ route('contact') }}">Neha Patel</a>
                            </h3>
                            <p class="testimonial-two__sub-title">Interior Designer</p>
                            <p class="testimonial-two__text">
                                The Flexicore marble and translucent surfaces add a luxurious feel.
                                My clients are always impressed with the final results.
                            </p>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/testimonial-two-single-shape-1.png') }});">
                            </div>
                            <div class="testimonial-two__img">
                                <img src="{{ asset('assets/images/testimonial/commercial_developer.png') }}" alt="">
                            </div>
                            <div class="testimonial-two__shape-1">
                                <img src="{{ asset('assets/images/shapes/testimonial-two-shape-1.png') }}"
                                    alt="">
                            </div>
                            <ul class="testimonial-two__ratting list-unstyled">
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                            </ul>
                            <h3 class="testimonial-two__name">
                                <a href="{{ route('contact') }}">Amit Shah</a>
                            </h3>
                            <p class="testimonial-two__sub-title">Commercial Space Developer</p>
                            <p class="testimonial-two__text">
                                From planning to execution, Flexicore delivered on time with excellent quality.
                                Their surfaces are durable and visually stunning.
                            </p>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-shape-1"
                                style="background-image: url({{ asset('assets/images/shapes/testimonial-two-single-shape-1.png') }});">
                            </div>
                            <div class="testimonial-two__img">
                                <img src="{{ asset('assets/images/testimonial/architect_in_aboute.png') }}" alt="">
                            </div>
                            <div class="testimonial-two__shape-1">
                                <img src="{{ asset('assets/images/shapes/testimonial-two-shape-1.png') }}"
                                    alt="">
                            </div>
                            <ul class="testimonial-two__ratting list-unstyled">
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                                <li><span class="icon-pointed-star"></span></li>
                            </ul>
                            <h3 class="testimonial-two__name">
                                <a href="{{ route('contact') }}">Priya Joshi</a>
                            </h3>
                            <p class="testimonial-two__sub-title">Architect</p>
                            <p class="testimonial-two__text">
                                Flexicore surfaces give my architectural projects a modern, premium edge.
                                Highly recommended for luxury interiors.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!--Testimonial Two End-->

    <!--Blog Two Start -->
    <section class="blog-two">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <div class="container">
            <div class="section-title text-left sec-title-animation animation-style2">
                <h2 class="section-title__title title-animation">
                    Explore Ideas & Insights for <br>
                    Modern Flexicore Interiors
                </h2>
            </div>

            <div class="blog-two__carousel owl-theme owl-carousel">

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/blog_image_in_about.png') }}" alt="Flexicore Interior Trends">
                            <div class="blog-two__date">
                                <p>17</p>
                                <h5>Dec</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Top Solid Surface Trends for Luxury Interiors
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/image2_about_in_blog.png') }}" alt="Flexicore Marble Surfaces">
                            <div class="blog-two__date">
                                <p>10</p>
                                <h5>Dec</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Marble vs Solid Surface: Choosing the Right Finish
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/image3_about_in_blog.png') }}" alt="Flexicore Kitchen Design">
                            <div class="blog-two__date">
                                <p>05</p>
                                <h5>Dec</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Why Flexicore Surfaces Are Perfect for Modern Kitchens
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/image4_about_in_blog.png') }}" alt="Flexicore Translucent Panels">
                            <div class="blog-two__date">
                                <p>28</p>
                                <h5>Nov</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Translucent Panels: Lighting Up Interior Spaces
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/image5_about_in_blog.png') }}" alt="Flexicore Installation Guide">
                            <div class="blog-two__date">
                                <p>22</p>
                                <h5>Nov</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Installation Tips for Long-Lasting Solid Surfaces
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Blog Item -->
                <div class="item">
                    <div class="blog-two__single">
                        <div class="blog-two__img">
                            <img src="{{ asset('assets/images/blog/image6_about_in_blog.png') }}" alt="Flexicore Interior Care">
                            <div class="blog-two__date">
                                <p>15</p>
                                <h5>Nov</h5>
                            </div>
                            <div class="blog-two__btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn blog-two__btn">
                                    Read More <span class="icon-up-right-arrow"></span>
                                </a>
                            </div>
                        </div>
                        <div class="blog-two__content">
                            <h3 class="blog-two__title">
                                <a href="{{ route('blog-details') }}">
                                    Easy Maintenance Guide for Flexicore Surfaces
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Blog Two End -->

    <!--Site Footer Start-->


    <x-footer.footerStyleOne />
@endsection
