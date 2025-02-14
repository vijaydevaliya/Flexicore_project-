@extends('layouts.admin')


@section('title','Category')


@section('content')
<livewire:admin.category.index/>
{{-- @livewire('component', ['user' => $user], key($user->id)) --}}

@endsection
