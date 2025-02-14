@extends('layouts.app')
@section('title', 'Contact Us - MegaMart')
@section('content')
<div class="container card shadow border-0 mt-5 mb-5">
    {{-- <h1 class="text-center">Contact Us</h1><br> --}}
    <div class="row">
        <!-- Left Side: Contact Details and Map -->
        <div class="col-md-6" style="border-right: 1px solid #ddd;">
            <h3 class="text-center mt-5" style="color:{{$theme->secondary_color}};">Our Location</h3>
            <div id="map" style="width: 100%; height: 300px;"></div>
            <div class="contact-info py-5 mx-3">
                <p><i class="fa fa-map-marker"></i> Address: {{ $location->address ?? 'N/A' }}</p>
                <p><i class="fa fa-phone"></i> Phone1: {{ $appSetting->phone1 }}</p>
                <p><i class="fa fa-phone"></i> Phone2: {{ $appSetting->phone2 }}</p>
                <p><i class="fa fa-envelope"></i> Email1: {{ $appSetting->email1 }}</p>
                <p><i class="fa fa-envelope"></i> Email2: {{ $appSetting->email2 }}</p>
            </div>
        </div>

        <!-- Right Side: Contact Form -->
        <div class="col-md-6">
            <h3 class="text-center mt-5" style="color:{{$theme->secondary_color}};">Contact Form</h3>
            <form action="{{url('/contact') }}" method="POST">
                @csrf
                <div class="">
                    <div class="card-body">
                        <div class="form-row">
                            <!-- Full Name -->
                            <div class="col-md-12 mb-4">
                                <label for="name" class="font-weight-bold">Full Name</label>
                                <input type="text" class="form-control custom-input @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter your name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Email Address -->
                            <div class="col-md-12 mb-4">
                                <label for="email" class="font-weight-bold">Email Address</label>
                                <input type="email" class="form-control custom-input @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <!-- Phone Number -->
                            <div class="col-md-12 mb-4">
                                <label for="phone" class="font-weight-bold">Phone Number</label>
                                <input type="tel" class="form-control custom-input @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Enter your phone number" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Subject -->
                            <div class="col-md-12 mb-4">
                                <label for="subject" class="font-weight-bold">Subject</label>
                                <input type="text" class="form-control custom-input @error('subject') is-invalid @enderror" id="subject" name="subject" placeholder="Enter the subject of your message" value="{{ old('subject') }}">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <!-- Message -->
                            <label for="message" class="font-weight-bold">Your Message</label>
                            <textarea class="form-control custom-input @error('message') is-invalid @enderror" id="message" name="message" rows="5" placeholder="Write your message here...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-block float-end mb-2 font-weight-bold" style="padding: 12px;background-color:{{$theme->button_color}}; color:{{$theme->text_color}};">Send Message</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Custom input styling */
    .custom-input {
        background-color: #333; /* Dark background for input */
        border: 1px solid #444; /* Light border for contrast */
        color: white; /* White text */
        padding: 12px 15px; /* More padding for input fields */
        border-radius: 8px; /* Rounded corners for inputs */
        width: 100%; /* Ensure input takes full available width */
    }
    .custom-input:focus {
        border-color: #f39c12; /* Yellow border on focus */
        background-color: #2c2c2c; /* Slightly darker background when focused */
        box-shadow: 0 0 5px rgba(243, 156, 18, 0.6); /* Glow effect around the input */
    }
    .custom-input::placeholder {
        color: #bbb; /* Lighter color for placeholder text */
    }
    /* Full-width form for large screens */
    .col-12.col-lg-10 {
        max-width: 100%; /* Form takes full width of screen */
    }
    /* For mobile, make sure to add spacing */
    @media (max-width: 767px) {
        .custom-input {
            padding: 10px 15px; /* Smaller padding on mobile */
        }
    }
    #map {
        height: 300px; /* Adjust the height of the map */
    }
</style>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure we have valid latitude and longitude values
    console.log("new");
    const lat = {{ $location->latitude ?? 0 }};
    const lon = {{ $location->longitude ?? 0 }};
    const map = L.map('map').setView([lat, lon], 13);

    if (lat && lon) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lon]).addTo(map)
            .bindPopup("<b>{{ $location->address ?? 'Unknown' }}</b>")
            .openPopup();
    } else {
        document.getElementById('map').innerHTML = '<p>Location not available.</p>';
    }
});
</script>
@endsection
