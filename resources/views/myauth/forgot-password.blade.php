@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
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

{{-- <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">

            <div class="card shadow shadow-lg border-0">
                <div class="card-header text-center" style="background-color: {{$theme->background_color}}; color: {{$theme->text_color}};">
                    <h4>Forgot Password</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('send-otp') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label">Enter your Email</label>
                            <input type="email" name="email" id="email" class="form-control border-secondary" required>
                            @error('email')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn w-100" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">Send OTP</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}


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
        background: #fff;
    }

    .account-dropdown-form {
        width: 100%;
    }

    .login-popup-box .input,
    .login-popup-box .button {
        width: 100% !important;
    }

    .create-account-wrapper {
        margin-top: 20px;
        text-align: center;
    }
</style>

<div class="login-popup-container">
    <div class="login-popup-box">

        <div class="account-control">
            <div class="account-dropdown-form dropdown-container">
                <div class="form-content">

                    {{-- <h3 style="margin-bottom: 20px;">
                       Forgot Password
                    </h3> --}}

                    <form action="{{ url('send-otp') }}" method="POST">
                        @csrf

                        <p class="login-email">
                            <label for="email">Enter your Email</label>
                            <input type="email" name="email" id="email"
                                   class="input" required style="border-radius: 0%;">
                        </p>

                        @error('email')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <p class="login-submit">
                            <input type="submit"
                                   class="button button-primary"
                                   value="Send OTP"
                                   style="border-radius: 0%;">
                        </p>

                    </form>

                    <div class="create-account-wrapper">
                        <span>Back to Login?</span>
                        <a href="{{ url('/login') }}">Login</a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>



@endsection
