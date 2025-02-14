@extends('layouts.admin')

@section('content')
<div class="container">
    @if (session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
    @endif
    <h1>Set Location</h1>
    <form action="{{ url('admin/location/update') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="address">Address:</label>
            <input type="text" name="address" id="address" class="form-control" value="{{ $location->address ?? '' }}">
        </div>
        <div class="form-group">
            <label for="latitude">Latitude:</label>
            <input type="text" name="latitude" id="latitude" class="form-control" value="{{ $location->latitude ?? '' }}" readonly>
        </div>
        <div class="form-group">
            <label for="longitude">Longitude:</label>
            <input type="text" name="longitude" id="longitude" class="form-control" value="{{ $location->longitude ?? '' }}" readonly>
        </div>
        <div id="map" style="height: 400px; width: 100%;"></div>
        <button type="submit" class="btn btn-primary mt-3">Save Location</button>
    </form>
</div>

<script>


    const map = L.map('map').setView([{{ $location->latitude ?? 0 }}, {{ $location->longitude ?? 0 }}], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);


    let marker = L.marker([{{ $location->latitude ?? 0 }}, {{ $location->longitude ?? 0 }}], { draggable: true }).addTo(map);


    marker.on('dragend', function (event) {
        const latLng = event.target.getLatLng();
        document.getElementById('latitude').value = latLng.lat;
        document.getElementById('longitude').value = latLng.lng;
    });

    
    map.on('click', function (event) {
        const latLng = event.latlng;
        marker.setLatLng(latLng);
        document.getElementById('latitude').value = latLng.lat;
        document.getElementById('longitude').value = latLng.lng;
    });
</script>
@endsection
