@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('client::general.type',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.zone_type',1) }}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.zone_type',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('setting/zone/'.$zone->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                     <div class="row gy-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zone_name_en"
                                       class="control-label">{{ trans_choice('loan::general.zone_type_name_en',1) }}</label>
                                <input type="text" name="zone_name_en" id="zone_name_en" v-model="zone_name_en"
                                       class="form-control @error('zone_name_en') is-invalid @enderror" required>
                                @error('zone_name_en')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zone_name_kh"
                                       class="control-label">{{ trans_choice('loan::general.zone_type_name_en',1) }}</label>
                                <input type="text" name="zone_name_kh" id="zone_name_kh" v-model="zone_name_kh"
                                       class="form-control @error('zone_name_kh') is-invalid @enderror" required>
                                @error('zone_name_kh')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zone_type_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('zone_type_id') is-invalid @enderror" name="zone_type_id"
                                        id="zone_type_id" v-model="zone_type_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($zonetype as $key)
                                        <option value="{{$key->id}}">{{$key->zone_type_kh}}</option>
                                    @endforeach
                                </select>
                                @error('zone_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_fee"
                                       class="control-label">{{ trans_choice('loan::general.zone_type_name_en',1) }}</label>
                                <input type="text" name="service_fee" id="service_fee" v-model="service_fee"
                                       class="form-control @error('service_fee') is-invalid @enderror" required>
                                @error('service_fee')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branch_id: parseInt("{{old('branch_id',$zone->branch_id)}}"),
                zone_name_en: "{{old('zone_name_en',$zone->zone_name_en)}}",
                zone_name_kh: "{{old('zone_name_kh',$zone->zone_name_kh)}}",
                service_fee:  "{{old('service_fee',$zone->service_fee)}}",
                zone_type_id:  "{{old('zone_type_id',$zone->zone_type_id)}}",
               
            }
        })
    </script>
@endsection