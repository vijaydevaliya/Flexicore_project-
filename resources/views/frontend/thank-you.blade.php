@extends('layouts.app')

@section('title','Thank You')

@section('content')

<div class="py-3 pyt-md-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                @if (session('message'))
                <h5 class="alert alert-success">{{session('message')}}</h5>
                @endif
                <div class="p-4 shadow bg-white">
                    <h2>
                        MegaMart
                     </h2>
                     <h4>
                         Thank You for shopping with MegaMart
                     </h4>
                     <a href="{{url('collection')}}" class="btn btn-primary">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
