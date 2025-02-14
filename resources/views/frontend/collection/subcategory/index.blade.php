@extends('layouts.app')

@section('title')
{{$subcategory->meta_title}}
@endsection

@section('meta_keyword')
{{$subcategory->meta_keyword}}
@endsection

@section('meta_description')
{{$subcategory->meta_keyword}}
@endsection

@section('content')

<div class="bg-light">
    @if($subcategory->banner)
        <div class="subcategory-banner">
            <img src="{{ asset($subcategory->banner) }}" alt="Banner" class="img-fluid">
        </div>
    @endif
    <div class="container">
        <div class="row">


            <div class="py-5 col-md-12">
                <h2 class="mb-4">Our Products</h2>
            </div>

            @livewire('frontend.subcategory.index', ['products' => $products ,'subcategory' => $subcategory ])

        </div>
    </div>
</div>

@endsection
