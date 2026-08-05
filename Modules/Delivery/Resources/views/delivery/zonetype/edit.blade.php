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
        <form method="post" action="{{ url('setting/zone_type/'.$zonetype->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                    <div class="col-md-4">
                            <div class="form-group">
                                <label for="zone_type_en"
                                       class="control-label">{{ trans_choice('loan::general.zone_type_name_en',1) }}</label>
                                <input type="text" name="zone_type_en" id="zone_type_en" v-model="zone_type_en"
                                       class="form-control @error('zone_type_en') is-invalid @enderror" required>
                                @error('zone_type_en')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="zone_type_kh"
                                       class="control-label">{{ trans_choice('loan::general.zone_type_name_en',1) }}</label>
                                <input type="text" name="zone_type_kh" id="zone_type_kh" v-model="zone_type_kh"
                                       class="form-control @error('zone_type_kh') is-invalid @enderror" required>
                                @error('zone_type_kh')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                for="menager_id">ឈ្មោះភ្នាក់ងារដឹក</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"
                                        v-model="menager_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('menager_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="menager_id"
                                    v-model="menager_id">
                                @error('menager_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            
                        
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
                        <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>
                                    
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
                branch_id: parseInt("{{old('branch_id',$zonetype->branch_id)}}"),
                zone_type_en: "{{old('zone_type_en',$zonetype->zone_type_en)}}",
                zone_type_kh: "{{old('zone_type_kh',$zonetype->zone_type_kh)}}",
                service_fee:  "{{old('service_fee',$zonetype->service_fee)}}",
                menager_id: parseInt("{{old('menager_id',$zonetype->driver_id)}}"),
                users: users
            }
        })
    </script>
@endsection