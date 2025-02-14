@extends('layouts.app')

@section('title','All Categories')

@section('content')
<div class="py-3 py-md-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h4 class="mb-4 text-primary">Our Categories</h4>
                <div class="underline mx-auto"></div>
            </div>

            @forelse ($categories as $categoryItem)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="category-card border rounded shadow-sm overflow-hidden position-relative">
                    <a href="{{url('/collection/'.$categoryItem->slug)}}">
                        <div class="category-card-img position-relative">
                            <img src="{{asset($categoryItem->image)}}" class="w-100 h-100 object-fit-cover" alt="{{$categoryItem->name}}">
                            <div class="category-overlay position-absolute top-50 start-50 translate-middle w-100 text-center">
                                <h5 class="text-white">{{$categoryItem->name}}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-md-12 text-center">
                <h5>No categories Available</h5>
            </div>
            @endforelse

        </div>
    </div>
</div>
@endsection

