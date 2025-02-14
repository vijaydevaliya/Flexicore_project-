@extends('layouts.app')

@section('title', 'Reset Password')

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
            <div class="card shadow-lg">
                <div class="card-header text-center bg-warning" >
                    <h4>Reset Your Password</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('reset-password') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{session('email')}}">

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn w-100 mt-3" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}};">Reset Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
