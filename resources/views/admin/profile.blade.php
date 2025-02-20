@extends('layouts.admin')

@section('titel','profile')

@section('content')

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h4>User Profile</h4>
                <div class="underline mb-4"></div>
            </div>
            <div class="col-md-10">

                @if (session('message'))
                    <p class="alert alert-success">{{ session('message') }}</p>
                @endif

                <div class="card shadow">
                    <div class="card-header bg-dark">
                        <h4 class="mb-0 text-white">User Details</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <!-- User Details Table -->
                        <table class="table table-bordered table-hover ">
                            <tbody>
                                <tr>
                                    <th class="text-white" style="width: 30%;">Username</th>
                                    <td>{{ Auth::user()->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-white">Email Address</th>
                                    <td>{{ Auth::user()->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-white">Phone Number</th>
                                    <td>{{ Auth::user()->userDetail->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-white">Zip/Pin Code</th>
                                    <td>{{ Auth::user()->userDetail->pincode ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-white">Address</th>
                                    <td>{{ Auth::user()->userDetail->address ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-end">
                        <!-- Buttons -->
                        <a href="{{ url('admin/edit-profile') }}" class="btn btn-primary">Edit Profile</a>
                        <a href="{{ url('admin/change-password') }}" class="btn btn-info">Change Password</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



@endsection
