@extends('layouts.app')

@section('title','User Profile')

@section('content')

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h4 style="color:{{$theme->secondary_color}};">User Profile</h4>
                <div class="underline mb-4"></div>
            </div>
            <div class="col-md-10">

                @if (session('message'))
                    <p class="alert alert-success">{{ session('message') }}</p>
                @endif

                <div class="card shadow">
                    <div class="card-header" style="color:{{$theme->text_color}}; background-color: {{$theme->background_color}};">
                        <h4 class="mb-0">User Details</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <!-- User Details Table -->
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 30%;">Username</th>
                                    <td>{{ Auth::user()->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email Address</th>
                                    <td>{{ Auth::user()->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{ Auth::user()->userDetail->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Zip/Pin Code</th>
                                    <td>{{ Auth::user()->userDetail->pincode ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ Auth::user()->userDetail->address ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-end">
                        <!-- Buttons -->
                        <a href="{{ url('edit-profile') }}" class="btn" style="color:{{$theme->text_color}};background-color:{{$theme->button_color}};">Edit Profile</a>
                        <a href="{{ url('change-password') }}" class="btn" style="color:{{$theme->text_color}}; background-color:{{$theme->button_color}};">Change Password</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
