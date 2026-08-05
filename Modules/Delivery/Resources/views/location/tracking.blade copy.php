@extends('core::layouts.master')

@section('title')
    បញ្ជីបញ្ជាទិញ
@endsection
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
         <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/item_store') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fa fa-bookmark" aria-hidden="true"></i> បញ្ជីបញ្ជាទិញ
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="card">
            <div class="m-3">
                <div class="head d-flex align-items-center justify-content-between">
                    <div class="title">
                        <h6 style="font-weight: bold"><i class="fas fa-cogs"></i> បញ្ជីបញ្ជាទិញ</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="map" style="height: 600px; width: 100%;">

                        </div>

                    </div>

                </div>
               
        </div>
    </div>
@endsection
@section('scripts')
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
   <script>
        // 1. Initialize the map (center and zoom level)
        var map = L.map('map').setView([11.5564, 104.9282], 13); // Phnom Penh example

        // 2. Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // 3. Add a point marker
        var marker = L.marker([11.5564, 104.9282]).addTo(map)
            .bindPopup('Name : Delivery 001')  // popup on click
            .openPopup();

        // 4. Optionally, add a circle around the point
        L.circle([11.5564, 104.9282], {
            color: 'blue',
            fillColor: '#30f',
            fillOpacity: 0.2,
            radius: 200 // in meters
        }).addTo(map);
</script>
  @endsection

