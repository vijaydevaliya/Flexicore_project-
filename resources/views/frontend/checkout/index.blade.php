@extends('layouts.app')

@section('title','Checkout')

@section('content')

    @if (session('message'))
    <div class="alert alert-danger">
        <span>{{session('message')}}</span>
    </div>
    @endif


@livewire('frontend.checkout.checkout-show')

@endsection
