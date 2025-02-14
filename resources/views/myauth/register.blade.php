@extends('layouts.app')

@section('content')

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
</div>
@endsection
