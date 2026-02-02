@extends('layouts.admin')

@section('title', 'Contact Inquiries')

@section('content')
    <div class="row">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Contact Inquiries</h3>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Interested_To</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>State</th>
                                    <th>City</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inquiry as $inquiries)
                                    <tr>
                                        <td>{{ $inquiries->intrested }}</td>
                                        <td>{{ $inquiries->name }}</td>
                                        <td>{{ $inquiries->email }}</td>
                                        <td>{{ $inquiries->phone }}</td>
                                        <td>{{ $inquiries->state }}</td>
                                        <td>{{ $inquiries->city }}</td>
                                        <td>
                                             <a href="{{ url('admin/inquiry/'.$inquiries->id.'/reply2') }}" class="btn btn-sm btn-primary">View</a>

                                            <form action="{{ url('admin/inquiry/' . $inquiries->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>


    @endsection
