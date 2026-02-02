@extends('layouts.layoutCommon')
@section('title', 'Flexicore')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/error-page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/google-map.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/united-kingdom.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
@endpush
@section('content')
    <x-strickyHeaderTwo />
    <x-page-header title="Contact" subtitle="Contact" />

    <!--Contact Page Start-->
    <section class="contact-page">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>
        <div class="container">
            <div class="contact-page__inner">
                <div class="row">
                    <div class="col-xl-5 col-lg-5">
                        <div class="contact-page__left">
                            <div class="contact-page__information">
                                <h3 class="contact-page__information-title">Contact Informatlon</h3>
                                <ul class="contact-page__information-list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-pin"></span>
                                        </div>
                                        <div class="content">
                                            <h3>Address</h3>
                                            <p>VERAVAL(SHAPAR) RAJKOT,360024 GUJARAT,INDIA</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="icon-trading"></span>
                                        </div>
                                        <div class="content">
                                            <h3>Contact Namber</h3>
                                            <p><a href="tel:66561598596969">+91 9662496622</a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="icon-envelope-1"></span>
                                        </div>
                                        <div class="content">
                                            <h3>Email Us</h3>
                                            <p><a href="mailinfo:FLEXICORE@YAHOO.COM">FLEXICORE@YAHOO.COM</a>
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-7 col-lg-7">
                        <div class="contact-page__right">
                            <h3 class="contact-page__contact-title">Get in Touch</h3>
                            <p class="mb-4">But who has any right to find fault</p>
                            <form  class="contact-page__form "
                               method="POST" action={{ url('/contact') }} >
                               @csrf
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="contact-page__input-box">
                                            <input type="text" name="name" placeholder="Your name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="contact-page__input-box">
                                            <input type="email" name="email" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="contact-page__input-box">
                                            <input type="number" placeholder="Mobile" name="phone" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="contact-page__input-box">
                                            <input type="text" placeholder="Subject" name="subject" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="contact-page__input-box text-message-box">
                                            <textarea name="message" placeholder="Messege" required></textarea>
                                        </div>
                                        <div class="contact-page__btn-box">
                                            <button type="submit" class="thm-btn contact-page__btn"
                                               >
                                                Get Started
                                                <span class="icon-up-right-arrow"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="result mt-2"></div>
                            </form>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <!--Contact Page End-->

    <!--Contact Info Start-->
        <section class="contact-info-section">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3">
                        <div class="single-contact-info-section">
                            <div class="icon">
                                <i class="icon-pin"></i>
                            </div>
                            <div class="single-contact-info-section__content">
                                <div class="text">
                                    <h3>Location</h3>
                                    <p>Discover innovation doorstep.</p>
                                    <p>VERAVAL(SHAPAR) RAJKOT, 360024 GUJARAT, INDIA</p>
                                </div>
                                <div class="btn-box">
                                    <a href="https://www.google.com/maps/search/VERAVAL+SHAPAR+RAJKOT+360024" target="_blank">
                                        View On Map
                                        <span class="icon-up-right-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="single-contact-info-section">
                            <div class="icon">
                                <i class="icon-telephone"></i>
                            </div>
                            <div class="single-contact-info-section__content">
                                <div class="text">
                                    <h3>Telephone</h3>
                                    <p>Your bridge to hassle-free service.</p>
                                    <p><a href="tel:+919662496622">+91 96624 96622</a></p>
                                </div>
                                <div class="btn-box">
                                    <a href="tel:+919662496622">
                                        Call Now
                                        <span class="icon-up-right-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="single-contact-info-section">
                            <div class="icon">
                                <i class="icon-envelope-2"></i>
                            </div>
                            <div class="single-contact-info-section__content">
                                <div class="text">
                                    <h3>Your Email</h3>
                                    <p>Your bridge to hassle-free service.</p>
                                    <p><a href="mailto:FLEXICORE@YAHOO.COM">FLEXICORE@YAHOO.COM</a></p>
                                </div>
                                <div class="btn-box">
                                    <a href="mailto:FLEXICORE@YAHOO.COM">
                                        Send Email
                                        <span class="icon-up-right-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="single-contact-info-section">
                            <div class="icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <div class="single-contact-info-section__content">
                                <div class="text">
                                    <h3>Off. Hrs</h3>
                                    <p>Monday-Saturday: 9.00 am to 7.30 pm</p>
                                    <p>Hotline is available 24/7.</p>
                                </div>
                                <div class="btn-box">
                                    <a href="#contact-form">
                                        Get Call Back
                                        <span class="icon-up-right-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!--Google Map Start-->
    <section class="google-map-one">
        <div class="section-shape-1"
            style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});"></div>

        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14777.291763155705!2d70.7805692!3d22.1482162!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959350025659f2f%3A0xadb212b2ce931edc!2sVeraval%2C%20Gujarat%20360024!5e0!3m2!1sen!2sin!4v1715625186412"
            class="google-map__one" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>
    <!--Google Map End-->

    <!--Site Footer Start-->


    <x-footer.footerStyleOne />
@endsection
