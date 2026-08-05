<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

        <!-- Styles -->
        <!-- <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif !important;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 36px;
                padding: 20px;
            }
            .loader {
            width: 48px;
            height: 48px;
            display: inline-block;
            position: relative;
            background-color: #FFF;
            background: radial-gradient(ellipse at center, #FF3D00 0%, #FF3D00 14%, #FFF 15%, #FFF 100%);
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
            background: #FF3D00;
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
        </style> -->

         <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif !important;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 36px;
                padding: 20px;
            }
            .loader {
            width: 48px;
            height: 48px;
            display: inline-block;
            position: relative;
            background-color: #FFF;
            background: radial-gradient(ellipse at center, #FF3D00 0%, #FF3D00 14%, #FFF 15%, #FFF 100%);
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
            background: #FF3D00;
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
    </head>
    <body>
        <div class="flex-center position-ref full-height">
            <div class="content">
                <div class="title">
                    @yield('message')
                </div>
            </div>
        </div>
    </body>
</html>
