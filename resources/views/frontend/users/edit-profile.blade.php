@extends('layouts.app')

@section('title','User Profile')

@section('content')

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h4>User Profile
                    <a href="{{url('change-password')}}" class="btn float-end" style="color:{{$theme->text_color}};background-color:{{$theme->button_color}};">Change Password ?</a>
                </h4>
                <div class="underline mb-4"></div>
            </div>
            <div class="col-md-10">

                @if (session('message'))
                    <p class="alert alert-success">{{session('message')}}</p>
                @endif

                @if ($errors->any())
                <ul class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <li class="text-danger">{{$error}}</li>
                    @endforeach
                </ul>

                @endif

                <div class="card shadow">
                    <div class="card-header" style="color:{{$theme->text_color}};background-color:{{$theme->background_color}};">
                        <h4 class="mb-0" >User Details</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{url('profile')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="">Username</label>
                                        <input type="text" name="username" value="{{Auth::user()->name}}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="">Email Address</label>
                                        <input type="text" value="{{Auth::user()->email}}" disabled class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="">Phone Number</label>
                                        <input type="text" name="phone" value="{{Auth::user()->userDetail->phone ?? ''}}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="">Zip/pin Code</label>
                                        <input type="text" name="pin_code" value="{{Auth::user()->userDetail->pincode ?? ''}}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="">Address</label>
                                        <textarea name="address" class="form-control" rows="3">{{Auth::user()->userDetail->address ?? ''}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn" style="color:{{$theme->text_color}};background-color:{{$theme->button_color}};">Save Data</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
