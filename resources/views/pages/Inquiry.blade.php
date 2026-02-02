@extends('layouts.layoutCommon')
@section('title', 'Flexicore')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/inquiry.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/error-page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/google-map.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/united-kingdom.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/ajax-form.js') }}" defer></script>
@endpush
@section('content')
    <x-strickyHeaderTwo />
    <x-page-header-inquiry title="Inquiry" subtitle="Inquiry" />

    <section class="inquiry-page">
    <div class="section-shape-1"
        style="background-image: url({{ asset('assets/images/shapes/section-shape-1.png') }});">
    </div>

    <div class="container">
        <div class="inquiry-page__inner">
            <div class="row align-items-stretch">

                <!-- LEFT IMAGE -->
                <div class="col-xl-5 col-lg-5">
                    <div class="inquiry-page__left h-100">
                        <div class="inquiry-page__information h-100 text-center">
                            <img src="{{ asset('assets/images/backgrounds/2.jpg') }}"
                                 alt="Inquiry Image"
                                 style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        </div>
                    </div>
                </div>

                <!-- RIGHT FORM -->
                <div class="col-xl-7 col-lg-7">
                    <div class="inquiry-page__right h-100">
                        <h3 class="inquiry-page__contact-title">Inquiry Form</h3>
                        <p class="mb-4">
                            We will contact you as soon as possible
                        </p>

                        <form class="inquiry-page__form" method="POST" action={{ url('/inq2') }}>
                            @csrf
                            <div class="row">

                                    <div class="col-lg-6">
                                        <div class="inquiry-page__input-box">
                                            <select name="intrested">
                                                <option value="">Interested To</option>
                                                <option>Designer</option>
                                                <option>Consultant</option>
                                                <option>Builder</option>
                                                <option>Other</option>
                                            </select>
                                        </div>
                                    </div>

                                <div class="col-lg-6">
                                    <div class="inquiry-page__input-box">
                                        <input type="text" placeholder="Your Name" name="name">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="inquiry-page__input-box">
                                        <input type="email" placeholder="Your Email" name="email">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="inquiry-page__input-box">
                                        <input type="tel" placeholder="Your Phone" name="phone">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="inquiry-page__input-box">
                                        <input type="text" placeholder="Your State" name="state">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="inquiry-page__input-box">
                                        <input type="text" placeholder="Your City" name="city">
                                    </div>
                                </div>

                                <div class="col-xl-12 text-center">
                                    <div class="inquiry-page__btn-box">
                                        <button type="submit" class="thm-btn contact-page__btn">
                                            Submit Inquiry
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>




    














    <x-footer.footerStyleOne />
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/vendors/nice-select/nice-select.css') }}">
@endpush


@push('scripts')
<script src="{{ asset('assets/vendors/nice-select/jquery.nice-select.min.js') }}"></script>
<script>
$(function () {
$('.inquiry-page select').niceSelect();
});
</script>
@endpush
