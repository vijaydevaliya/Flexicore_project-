@extends('layouts.layoutCommon')
@section('title', 'Flexicore')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/module-css/error-page.css') }}">
@endpush

@section('content')
    <x-strickyHeaderTwo />
    <x-page-header title="lOGIN" subtitle="lOGIN"/>
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<body
    class="archive tax-product_cat term-lighting term-1395 wp-theme-cozycorner theme-cozycorner woocommerce woocommerce-page woocommerce-no-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ajax-pagination ts_desktop elementor-default elementor-kit-11157">

   <style>
        .login-popup-container {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .login-popup-box {
            width: 450px;
            /* ADJUST WIDTH HERE */
            padding: 20px 25px;
            border: 1px solid #ddd;
            border-radius: 0;
        }

        .account-dropdown-form {
            width: 100%;
            /* force full width inside box */
        }

        .login-popup-box .input,
        .login-popup-box .button {
            width: 100% !important;
        }

    </style>

    <div class="login-popup-container">
        <div class="login-popup-box">

            <div class="account-control">
                <a class="login" href="{{ url('/profile') }}"></a>

                <div class="account-dropdown-form dropdown-container">
                    <div class="form-content">

                        <form class="contact-page__form " action="{{ url('/login') }}" method="POST">
                        @csrf
                         <div class="row">
                                    <div class="col-lg-12">
                                        <div class="contact-page__input-box">
                                <input type="email" name="email" id="user_login" autocomplete="username" class="input" value="" size="20" style="border-radius: 0%;">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contact-page__input-box">
                                     <input type="password" name="password" id="user_pass" autocomplete="current-password" spellcheck="false" class="input" value="" size="20"  >

                                        </div>
                                    </div>
                                    
                            <p class="login-forget-password">
                                <a class="forget-password" href="/forgot-password">forget the password</a>
                            </p>

                            <p class="login-remember">
                                <label><input name="rememberme" type="checkbox" id="rememberme" value="forever"> Remember Me</label>
                            </p>







 




                            <div class="col-xl-12">
                                    
                                        <div class="contact-page__btn-box">
                               
                                            <button type="submit" class="thm-btn contact-page__btn"
                                               >
                                                Get Started
                                                <span class="icon-up-right-arrow"></span>
                                            </button>
                                             <input type="hidden" name="redirect_to" value="#">
                                        </div>
                                    </div>
                                </div>
                                <div class="result mt-2"></div>

                        </form>

                        <div class="create-account-wrapper">
                            <span>Not Register Than Register..?</span>
                            <a class="create-account" href="{{ url('/register') }}">Register</a>
                        </div>

                        {{-- <div>
                            <a class="dropdown-item"
                            style="color: #000000;"
                            href="{{ url('/login') }}">
                                <i class="fa fa-sign-out"></i>
                                <u>Logout</u>
                            </a>
                        </div> --}}

                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

    <x-footer.footerStyleOne />
@endsection
