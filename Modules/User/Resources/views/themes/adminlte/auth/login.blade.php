@extends('core::layouts.auth')
    <meta name="description" content="Delivery Management System">
    <meta name="keyword" content="Loan System, Pawnshop, E-Commcerce, Website, Delivery System, Room Management System, POS, and Accounting System.">
@section("title")
    {{trans_choice("user::general.login",1)}}
    
@endsection
@section('content')
<?php /*
    <div class="login-box">       
        <div class="card">
            <div class="card-body login-card-body">                
                <div class="login-logo">
                    <a href="{{url('/')}}" class="logo-link text-center">
                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img class="logo-light logo-img logo-img-lg rounded-circle" src="{{asset('uploads/'.$logo)}}"
                                srcset="{{asset('uploads/'.$logo)}} 2x"
                                alt="logo" style="width:30%">
                        @else
                            <h4>{{\Modules\Setting\Entities\Setting::where('setting_key','core.company_name')->first()->setting_value}}</h4>
                        @endif
                        
                    </a>
                </div>
                <p class="login-box-msg">{{trans_choice("user::general.login_msg",1)}}</p>
                <form method="post" action="{{ route('login') }}">
                    {{csrf_field()}}
                    <div class="form-group">
                        <div class="form-label-group">
                            <label class="form-label" for="email">{{trans_choice("user::general.email",1)}}</label>
                        </div>
                        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               name="email"
                               placeholder="{{trans_choice("user::general.email",1)}}" value="{{ old('email') }}"
                               required
                               autocomplete="email" id="email" autofocus>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="form-label-group">
                            <label class="form-label"
                                   for="password">{{trans_choice("user::general.password",1)}}</label>
                            <a class="link link-primary link-sm" tabindex="-1" href="{{ route('password.request') }}">
                                {{trans_choice("user::general.forgot_password",1)}}
                            </a>
                        </div>
                        <div class="form-control-wrap">
                            <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch"
                               data-target="password">
                                <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                            </a>
                            <input type="password" name="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="{{trans_choice("user::general.password",1)}}" required
                                   autocomplete="password" id="password">
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input"
                                   {{ old('remember') ? 'checked' : '' }} id="remember">
                            <label class="custom-control-label"
                                   for="remember">{{trans_choice("user::general.remember_me",1)}}</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-lg btn-primary btn-block">{{trans_choice("user::general.login",1)}}</button>
                    </div>
                </form>
                @if(\Modules\Setting\Entities\Setting::where('setting_key','user.enable_registration')->first()->setting_value=='yes')
                    <p class="mb-1">
                        <a href="{{ route('register') }}">{{trans_choice("user::general.register_msg",1)}}</a>
                    </p>
                @endif
            </div>
        </div>
    </div> */?>


    <style>
        @media (max-width: 576px){
            .d-sm-block {
                display: block !important;
            }
        }
        @media (min-width: 76px) and (max-width: 767.98px) {
            .d-sm-block {
                display: block !important;
            }
        }
    </style>


    <div class="container" style="margin-top:5%">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card-group">
                    <div class="card p-4">
                        <div class="card-body">
                        
                            <form method="post" action="{{ url('/login') }}">
                                @csrf
                                <div class="text-center">
                                    <div class="d-none d-sm-block d-md-none">
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    
                                        <img style="width: 50%" src="{{asset('uploads/'.$logo)}}"/>

                                        @else
                                            <h4>{{\Modules\Setting\Entities\Setting::where('setting_key','core.company_name')->first()->setting_value}}</h4>
                                        @endif
                                        
                                    </div>
                                    <div class="d-md-down-none">
                                    <h1>Login</h1>
                                    <p class="text-muted">Sign In to your account</p>
                                </div>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                        </span>
                                    </div>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}"
                                        placeholder="Email">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                        <i class="fas fa-key"></i>
                                        </span>
                                    </div>
                                    <input type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Password" name="password">
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                {{ old('remember') ? 'checked' : '' }} id="remember">
                                            <label class="custom-control-label"
                                                for="remember">{{trans_choice("user::general.remember_me",1)}}</label>
                                        </div><hr>
                                    </div>

                                    <div class="col-6">
                                        <button class="btn px-5 btn btn-square btn-info" type="submit">Login</button>
                                    </div>
                                    <div class="col-6 text-right">
                                        <a class="btn btn-link px-0" href="{{ route('password.request') }}">
                                            Forget Password
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card py-5 d-none d-lg-block d-md-block" style="width:44%">
                        <div class="card-body text-center">
                            <div>
                                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img style="width: 50%" src="{{asset('uploads/'.$logo)}}"/>
                                        @else
                                            <h4>{{\Modules\Setting\Entities\Setting::where('setting_key','core.company_name')->first()->setting_value}}</h4>
                                        @endif
                                @php $em = \Modules\Setting\Entities\Setting::where('setting_key','core.company_email')->first()->setting_value; @endphp
                                <p>Email: <a href="mailto:{{$em}}"> {{$em}}</a> / Hotline: 078 35 82 72</p>
                                
                                <hr>
                            </div>
                            <div class="btn px-5 btn btn-square border">
                                <i class="fas fa-user"></i> <a href="https://t.me/softcreative" class="text-dark" target="_blank">Join Telegram</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





@endsection
