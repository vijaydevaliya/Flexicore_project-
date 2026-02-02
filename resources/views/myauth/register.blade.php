@extends('layouts.app')

@section('content')
{{--
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-header text-center text-dark">
                <h3>Register</h3>
            </div>
            <div class="card shadow shadow-lg  border-0">

                <div class="card-body">
                    <form action="{{ url('/register') }}" method="POST">
                        @csrf
                        <!-- Name Field -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                             <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control border-secondary"
                                value="{{ old('name') }}"
                                onkeypress="return /[a-zA-Z\s]/.test(event.key)"
                                required>
                            @if ($errors->has('name'))
                                <small class="text-danger">{{ $errors->first('name') }}</small>
                            @endif
                        </div>

                        <!-- Email Field -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control border-secondary" value="{{ old('email') }}" required>
                            @if ($errors->has('email'))
                                <small class="text-danger">{{ $errors->first('email') }}</small>
                            @endif
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control border-secondary" required>
                            @if ($errors->has('password'))
                                <small class="text-danger">{{ $errors->first('password') }}</small>
                            @endif
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-secondary" required>
                            @if ($errors->has('password_confirmation'))
                                <small class="text-danger">{{ $errors->first('password_confirmation') }}</small>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn w-100 text-white" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};"  >Register</button>
                    </form>

                    <!-- Link to Login -->
                    <div class="text-center mt-3">
                        <a href="{{ url('/login') }}" class="text-primary">Already have an account? Log in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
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
            padding: 20px 25px;
            border: 1px solid #ddd;
            border-radius: 0;
        }

        .account-dropdown-form {
            width: 100%;
        }

        .login-popup-box .input,
        .login-popup-box .button,
        .login-popup-box .form-control {
            width: 100% !important;
            border-radius: 0 !important;
        }
    </style>

    <div class="login-popup-container">
        <div class="login-popup-box">

            <div class="account-control">
                <a class="login" href="{{ url('/profile') }}"></a>

                <div class="account-dropdown-form dropdown-container">
                    <div class="form-content">



                        <form action="{{ url('/register') }}" method="POST">
                            @csrf

                            <!-- Name -->
                            <p class="login-email">
                                <label for="name">Name</label>
                                <input type="text"
                                    name="name"
                                    id="name"
                                    class="input"
                                    value="{{ old('name') }}"
                                    onkeypress="return /[a-zA-Z\s]/.test(event.key)"
                                    required>
                                @if ($errors->has('name'))
                                    <small style="color:red;">{{ $errors->first('name') }}</small>
                                @endif
                            </p>

                            <!-- Email -->
                            <p class="login-email">
                                <label for="email">Email</label>
                                <input type="email"
                                    name="email"
                                    id="email"
                                    class="input"
                                    value="{{ old('email') }}"
                                    required>
                                @if ($errors->has('email'))
                                    <small style="color:red;">{{ $errors->first('email') }}</small>
                                @endif
                            </p>

                            <!-- Password -->
                            <p class="login-password">
                                <label for="password">Password</label>
                                <input type="password"
                                    name="password"
                                    id="password"
                                    class="input"
                                    required>
                                @if ($errors->has('password'))
                                    <small style="color:red;">{{ $errors->first('password') }}</small>
                                @endif
                            </p>

                            <!-- Confirm Password -->
                            <p class="login-password">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="input"
                                    required>
                                @if ($errors->has('password_confirmation'))
                                    <small style="color:red;">{{ $errors->first('password_confirmation') }}</small>
                                @endif
                            </p>

                            <!-- Submit -->
                            <p class="login-submit">
                                <button type="submit"
                                        class="button button-primary"
                                        style="width:100%; border-radius:0%; ">
                                    Register
                                </button>
                            </p>

                        </form>

                        <!-- Already have an account -->
                        <div class="create-account-wrapper">
                            <span>Already have an account?</span>
                            <a class="create-account" href="{{ url('/login') }}">Log in</a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

</body>

@endsection
