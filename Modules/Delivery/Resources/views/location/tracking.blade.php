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
                        
                        <li class="breadcrumb-item active"><i class="fa fa-bookmark" aria-hidden="true"></i> Delivery Map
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
    <section class="content" id="app">
        <div class="container-fluid">
            <div class="card">
                <div class="m-3">
                    <div class="head d-flex align-items-center justify-content-between">
                        <div class="title">
                            <h6 style="font-weight: bold"><i class="fas fa-cogs"></i> Dashboard Delivery Map</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div style="margin-bottom:10px;">
                                <input type="text" v-model="searchText" placeholder="Search Phone Number" class="form-control" style="width:250px; display:inline-block; margin-right:10px;">
                                <button @click="searchDriver" class="btn btn-primary">Search</button>
                            </div>
                            <div id="map" style="height: 600px; width: 100%;">

                            </div>

                        </div>

                    </div>
                
            </div>
        </div>
    </section>
    <style>
        .my-label {
            background-color: #6d0cecff;
            border: 2px solid #6d0cecff;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            color: #000;
        }
    </style>
@endsection
@section('scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
<script>
    new Vue({
        el: '#app',
        data: {
            locations: locations,
            map: null,
            markers: {}
        },
        mounted() {
            this.initMap();
            this.showLocations();
        },
        methods: {
            initMap() {
                // Create map only once
                this.map = L.map('map').setView([11.5564, 104.9282], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);
            },
            showLocations() {
                this.locations.forEach(item => {
                    const marker = L.marker([item.lat, item.lng]).addTo(this.map);
                    const imageUrl = `${item.photo}`;
                    const tooltipHtml = `
                    <div style="text-align:left;">
                        <img class="img-circle img-size-32 mr-2" 
                            src="${imageUrl}" 
                            alt="User Image" 
                            style="width:32px; height:32px; border-radius:50%; margin-bottom:5px;">
                        <br/>
                        <strong>Driver Name:</strong> ${item.delivery_name}<br/>
                        <strong>Driver Phone:</strong> ${item.delivery_phone}
                    </div>
                `;

                marker.bindTooltip(tooltipHtml, {
                    permanent: true,
                    direction: 'top',
                    className: 'my-label'
                }).openTooltip();

                // Optional popup
                marker.bindPopup(`Location: ${item.lat}, ${item.lng}`);

                this.markers[item.id] = marker;
                });
            },
             searchDriver() {
                const query = this.searchText.trim().toLowerCase();

                if (!query) {
                    alert('Please enter driver name or phone');
                    return;
                }

                const driver = this.locations.find(item =>
                    item.delivery_name.toLowerCase().includes(query) ||
                    item.delivery_phone.includes(query)
                );

                if (driver) {
                    const marker = this.markers[driver.id];
                    this.map.setView([driver.lat, driver.lng], 16);
                    marker.openPopup(); // highlight driver
                } else {
                    alert('Driver not found');
                }
            }
        }
    });
</script>
  @endsection

