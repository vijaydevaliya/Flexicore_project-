@extends('layouts.admin')

@section('title', 'Inquiries Reply')

@section('content')

<div class="container">
    <h1>Reply to {{ $contact->name }}</h1>

    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Subject:</strong> {{ $contact->subject }}</p>
    <p><strong>Message:</strong> {{ $contact->message }}</p>

    <form action="{{ url('admin/contacts/'.$contact->id.'/reply') }}" method="POST">
        @csrf
        <textarea name="reply" class="form-control"  style="height: 200px;" placeholder="Type your reply here..." rows="8"></textarea>
        <button type="submit" class="btn btn-success mt-3">Send Reply</button>
    </form>
</div>

@endsection
