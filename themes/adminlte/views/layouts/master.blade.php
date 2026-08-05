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
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/tuyravy/adminlte-cdn/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/tuyravy/adminlte-cdn/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--<link href="{{ asset('assets/css/select2/select2.min.css') }}" rel="stylesheet">-->
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
  

    <style>
        body {
            font-family: "Khmer OS Battambang", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size:90% !important;
        }
        @font-face {
            font-family: "Khmer OS Battambang", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size:90% !important;         
        }

        @font-face {
            
            font-family: "Khmer OS Battambang", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size:90% !important;
        }

        @font-face {
            font-family: "Khmer OS Battambang", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size:90% !important;
        }

        @font-face {
            font-family: "Khmer OS Battambang", sans-serif;
           font-weight: 400;
            font-style: normal;
           font-size:90% !important;  
        }
       

    </style>
    @yield('styles')
    
   <script src="https://cdn.jsdelivr.net/gh/tuyravy/adminlte-cdn/adminlte.js"></script>
    <!-- <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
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
@yield('scripts')
</body>
</html>
