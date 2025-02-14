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

<div class="container py-5">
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
</div>
@endsection
