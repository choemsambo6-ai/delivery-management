<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> @yield('title') </title>
    <link rel="manifest" href="{{ asset('themes/adminlte/manifest.json') }}">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="{{ asset('themes/adminlte/css/adminlte.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('themes/adminlte/css/custom.css') }}" type="text/css"/>
    <link href="{{ asset('assets/css/select2/select2.min.css') }}" rel="stylesheet">
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:80% !important;
        }
        @font-face {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:80% !important;           
        }

        @font-face {
            
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:80% !important;
        }

        @font-face {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:80% !important;
        }

        @font-face {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:80% !important;    
        }
        .loader {
            width: 48px;
            height: 48px;
            display: inline-block;
            position: relative;
            background-color: #EBA24D;
            background: radial-gradient(ellipse at center, #FFF 0%, #FFF 14%, #EBA24D 15%, #EBA24D 100%);
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            }
            .loader::after,
            .loader::before {
            content: '';  
            position: absolute;
            height: 16px;
            width: 4px;
            background: #FFF;
            top: 50%;
            left: 50%;
            transform: translateX(-50%) rotate(0deg);
            transform-origin: 25% 0;
            box-sizing: border-box;
            animation: rotation 10s linear infinite;
            }
            .loader::before {
            height: 22px;
            width: 2px;
            transform: translateX(-50%) rotate(0deg);
            animation-duration: 1s;
            } 
            @keyframes rotation {
            0%    { transform: rotate(0deg)}
            100%  { transform: rotate(360deg)}
            } 
    </style>
    @yield('styles')
    <script src="{{ asset('themes/adminlte/js/adminlte.js') }}"></script>
    <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
    
</head>
{{-- hold-transition sidebar-mini layout-fixed layout-navbar-fixed  --}}
<body class="sidebar-collapse layout-top-nav">
<div class="wrapper">
    @include('core::partials.top_nav')
    @if(Auth::user()->hasRole('client'))
        @include('core::menu.client')
    @else
        @include('core::menu.admin')
    @endif
    <div class="content-wrapper" id="app">
        <section class="content pt-2">
            <div class="row">
                <div class="col-md-12">
                    @include('core::partials.flash.message')
                </div>
            </div>
        </section>
        @yield('content')
    </div>
    @include('core::partials.footer')
</div>
<script src="{{ asset('themes/adminlte/js/custom.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#flash-overlay-modal').modal();
        $('.confirm').on('click', function (e) {
            e.preventDefault();
            var href = $(this).attr('href');
            Swal.fire({
                title: '{{trans_choice('core::general.are_you_sure',1)}}',
                text: '',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "{{trans_choice('core::general.ok',1)}}",
                cancelButtonText: "{{trans_choice('core::general.cancel',1)}}"
            }).then(function (result) {
                if (result.value) {
                    window.location = href;
                }

            })
        });

    })
</script>
<script>
      if ('serviceWorker' in navigator ){
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/themes/adminlte/service-worker.js').then(function(registration) {
                    // Registration was successful
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, function(err) {
                    // registration failed :(
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
@yield('scripts')
</body>
</html>
