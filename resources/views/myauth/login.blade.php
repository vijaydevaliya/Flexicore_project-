@extends('layouts.app')

@section('title','Login')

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
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-header text-center text-dark">
                <h3>Login</h3>
            </div>
            <div class="card shadow shadow-lg border-0">

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control border-secondary" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control border-secondary" required>
                        </div>
                        <button type="submit" class="btn w-100" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">Login</button>
                    </form>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ url('/forgot-password') }}" class="text-primary">Forgot Your Password?</a>
                        <a href="{{ url('/register') }}" class="text-primary">Don't have an account? Register</a>
                    </div>
                    <hr>
                    <div class="text-center mt-3">
                        <a href="#" class="btn" data-bs-toggle="modal" data-bs-target="#resendModal" style="font-size: 14px; padding: 6px 12px; background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">
                            Resend Verification Link
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


{{-- modal --}}
<div class="modal fade" id="resendModal" tabindex="-1" aria-labelledby="resendModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resendModalLabel">Resend Verification Email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('/resend-verification-email') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Enter your email to resend the verification link:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn w-100" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">Resend Verification Link</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
