@extends('layouts.admin')

@section('title', 'Inquiries Reply')

@section('content')
<div class="container">

    <h1>Reply to {{$inquiry->intrested  }}</h1>

     <p><strong>Name :</strong> {{ $inquiry->name }}</p>
     <p><strong>Email :</strong> {{ $inquiry->email }}</p>
     <p><strong>Phon_no :</strong> {{ $inquiry->phone }}</p>
     <p><strong>State :</strong> {{ $inquiry->state }}</p>
     <p><strong>City :</strong> {{ $inquiry->city }}</p>




</div>




@endsection