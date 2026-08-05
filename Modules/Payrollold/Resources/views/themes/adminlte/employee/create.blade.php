@extends('core::layouts.master')
@section('title')
    {{ trans_choice('payroll::general.employee',2) }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <a href="#" onclick="window.history.back()"
                        class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                        <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                    </a>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('message.add_newemployee')</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">

                        <form method="post" action="{{ url('payroll/employee/save') }}">

                            <form method="post" action="{{ url('loan/store') }}">
                            {{csrf_field()}}
                            <div class="card-header" style="padding: 5px !important;margin: 0 !important;font-weight:bold">
                                @lang('message.addemployee')
                            </div>
                            <div class="row gy-4 border-bottom">
                                <div class="card-body">
                                    <div class="row">
                                        
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="first_name_en" class="control-label">@lang('message.first_name_en')</label><span class="text-danger">*</span>
                                                <input type="text" name="first_name_en" id="first_name_en" v-model="first_name_en"
                                                    class="form-control @error('first_name') is-invalid @enderror" required>
                                                @error('first_name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="last_name_en" class="control-label">@lang('message.last_name_en')</label><span class="text-danger">*</span>
                                                <input type="text" name="last_name_en" id="last_name_en" v-model="last_name_en"
                                                    class="form-control @error('first_name') is-invalid @enderror" required>
                                                @error('last_name_en')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="first_name_kh" class="control-label">@lang('message.first_name_kh')</label><span class="text-danger">*</span>
                                                <input type="text" name="first_name_kh" id="first_name_kh" v-model="first_name_kh"
                                                    class="form-control @error('first_name') is-invalid @enderror" required>
                                                @error('first_name_kh')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="last_name_kh" class="control-label">@lang('message.last_name_kh')</label><span class="text-danger">*</span>
                                                <input type="text" name="last_name_kh" id="last_name_kh" v-model="last_name_kh"
                                                    class="form-control @error('first_name') is-invalid @enderror" required>
                                                @error('last_name_kh')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.marital_status') </label> </div>
                                                <div class="col-sm-12 @if($errors->has('marital_status')) has-error @endif">
                                                    <select name="marital_status"  class="form-control select2" style="width: 100% !important;" id="marital_status">
                                                        <option value="" disabled selected>@lang('message.select')</option>
                                                        @foreach($marital_status as $k => $v)
                                                            <option @if(old('marital_status') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->full_name }}</option>
                                                        @endforeach
                                                        
                                                    </select>
                                                    @if($errors->first('marital_status'))
                                                        <span class="text-danger">{{$errors->first('marital_status')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.gender')</label> </div>
                                                <div class="col-sm-12 @if($errors->has('gender')) has-error @endif">
                                                    <select name="gender"  class="form-control select2" style="width: 100% !important;">
                                                        <option value="" disabled selected>@lang('message.select')</option>
                                                        @foreach($gender as $k => $v)
                                                            <option @if(old('gender') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->full_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if($errors->first('gender'))
                                                        <span class="text-danger">{{$errors->first('gender')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="id_card" class="control-label">@lang('message.national_id_card')</label>
                                                <input type="text" name="id_card" id="id_card" v-model="id_card"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('id_card')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="dob" class="control-label">@lang('message.date_of_birth')</label>
                                                <flat-pickr v-model="dob" class="form-control  @error('dob') is-invalid @enderror"
                                                    name="dob" required>
                                                </flat-pickr>
                                                @error('dob')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="row info">
                                    
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group">
                                                <label for="wife_husband_name" class="control-label">@lang('message.wife_husband_name')</label>
                                                <input type="text" name="wife_husband_name" id="wife_husband_name" v-model="wife_husband_name"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('wife_husband_name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group">
                                                <label for="daughter_value" class="control-label">@lang('message.daughter_value')</label>
                                                <input type="text" name="daughter_value" id="daughter_value" v-model="daughter_value"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('daughter_value')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group">
                                                <label for="son_value" class="control-label">@lang('message.son_value')</label>
                                                <input type="text" name="son_value" id="son_value" v-model="son_value"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('son_value')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                      
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.bankname') </label> </div>
                                                <div class="col-sm-12 @if($errors->has('bank_name')) has-error @endif">
                                                    <select name="bank_name"  class="form-control select2" style="width: 100% !important;">
                                                        <option value="" disabled selected>@lang('message.select')</option>
                                                        @foreach($bank_name as $k => $v)
                                                            <option @if(old('bank_name') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->full_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if($errors->first('bank_name'))
                                                        <span class="text-danger">{{$errors->first('bank_name')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                   
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="account_number" class="control-label">@lang('message.bank_account_number')</label>
                                                <input type="text" name="account_number" id="account_number" v-model="account_number"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('account_number')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="account_name" class="control-label">@lang('message.bank_account_name')</label>
                                                <input type="text" name="account_name" id="account_name" v-model="account_name"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('account_name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="driver_license" class="control-label">@lang('message.driver_licence')</label>
                                                <input type="text" name="driver_license" id="driver_license" v-model="driver_license"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('driver_license')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                      
                                    </div>

                                    <div class="row">

                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.branch') </label> </div>
                                                <div class="col-sm-12 @if($errors->has('branch')) has-error @endif">
                                                    <select name="branch"  class="form-control select2" style="width: 100% !important;">
                                                        <option value="" disabled selected>@lang('message.select')</option>
                                                        @foreach($branch as $k => $v)
                                                            <option @if(old('branch') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if($errors->first('branch'))
                                                        <span class="text-danger">{{$errors->first('branch')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="phone_number" class="control-label">@lang('message.phone_number')</label>
                                                <input type="text" name="phone_number" id="phone_number" v-model="phone_number"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('phone_number')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="email" class="control-label">@lang('message.email')</label>
                                                <input type="text" name="email" id="email" v-model="email"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="height" class="control-label">@lang('message.height')</label>
                                                <input type="text" name="height" id="height" v-model="height"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('height')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group">
                                                <label for="pob"
                                                    class="control-label">@lang('message.place_Of_birth')</label>
                                                <textarea type="text" name="pob" v-model="pob" id="pob"
                                                    class="form-control @error('notes') is-invalid @enderror">
                                                    </textarea>
                                                @error('pob')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                    </div>

                                    <div class="card-header" style="padding: 5px !important;margin: 0 !important;font-weight:bold">@lang('message.crrent_address')</div>
                                    <br/>
                                    <div class="card-body" style="padding: 0 !important;margin: 0 !important;">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="province_id"
                                                        class="control-label">{{trans_choice('core::general.Province / Town / City',1)}}</label>
                                                            <v-select label="name_kh" :options="province"
                                                                    :reduce="provinces => provinces.province_id"
                                                                    v-on:input="change_province"
                                                                    v-model="province_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search @error('province_id') is-invalid @enderror"
                                                                            v-bind="attributes"
                                                                            v-bind:required="!province_id"
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="province_id"
                                                            v-model="province_id">
                                                        @error('province_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror                                    
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="district_id"
                                                        class="control-label">{{trans_choice('core::general.District',1)}}</label>
                                                        <v-select label="name_kh" :options="district"
                                                                :reduce="districts => districts.district_id"
                                                                v-on:input="change_district"
                                                                v-model="district_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search @error('district_id') is-invalid @enderror"
                                                                            v-bind="attributes"
                                                                            v-bind:required="!district_id"
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="district_id"
                                                            v-model="district_id">
                                                        @error('district_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="commune_id"
                                                    class="control-label">{{trans_choice('core::general.Commune',1)}}</label>
                                                    <v-select label="name_kh" :options="commune"
                                                        :reduce="communes => communes.commune_id"
                                                        v-on:input="change_commune"
                                                        v-model="commune_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search @error('commune_id') is-invalid @enderror"
                                                                    v-bind="attributes"
                                                                    v-bind:required="!commune_id"
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="commune_id"
                                                            v-model="commune_id">
                                                        @error('commune_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="village_id"
                                                        class="control-label">{{trans_choice('core::general.Village',1)}}</label>
                                                    <v-select label="name_kh" :options="village"
                                                        :reduce="villages => villages.village_id"
                                                        v-model="village_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search @error('village_id') is-invalid @enderror"
                                                                    v-bind="attributes"
                                                                    v-bind:required="!village_id"
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="village_id"
                                                            v-model="village_id">
                                                        @error('village_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                       
                                        <div class="col-sm-12 col-lg-9">
                                            <div class="form-group">
                                                <label for="location" class="control-label">@lang('message.address_detail')</label>
                                                <input type="text" name="location" id="location" v-model="location"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('location')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group">
                                                <label for="emergency_contact" class="control-label">@lang('message.emergency_contact')</label>
                                                <input type="text" name="emergency_contact" id="emergency_contact" v-model="emergency_contact"
                                                    class="form-control @error('first_name') is-invalid @enderror">
                                                @error('emergency_contact')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                       
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group">
                                                <label for="noted"
                                                    class="control-label">@lang('message.place_Of_birth')</label>
                                                <textarea type="text" name="noted" v-model="noted" id="noted"
                                                    class="form-control @error('notes') is-invalid @enderror">
                                                    </textarea>
                                                @error('noted')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label @if($errors->has('staffProfile')) has-error @endif"><label for="nf-email">@lang('message.attachment_file') </label></div>
                                                <div class="group-staff-profile" style="margin-left:15px;">
                                                    <img class="img-responsive" id="img-profile" style="width:20%" src="{{ asset('upload/no_img.png') }}"
                                                        alt="Default image">
                                                    <input type="file" id="staffProfile" name="profile">
                                                    <button type="button" class="btn btn-danger" id="img-delete" style="display:none"><i class="fas fa-trash-alt"></i></button>
                                                </div>
                                                @if($errors->first('profile'))
                                                    <span class="text-danger">{{$errors->first('profile')}}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-header" style="padding: 5px !important;margin: 0 !important;font-weight:bold">
                                        ព័ត៌មានអ្នកធានា
                                    </div>
                                    </br>
                                    <div class="row">
                                       
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="co_client_relationship_id"
                                                    class="control-label">ប្រភេទទំនាក់ទំនង</label>
                                                <v-select label="name" :options="relationships"
                                                        :reduce="co_client_relationship => co_client_relationship.id"
                                                        v-model="co_client_relationship_id">
                                                    <template #search="{attributes, events}">
                                                        <input
                                                                class="vs__search"
                                                                
                                                                v-bind="attributes"
                                                                v-on="events"
                                                        />
                                                    </template>
                                                </v-select>
                                                <input type="hidden" name="co_client_relationship_id" v-model="co_client_relationship_id">
                                                @error('co_client_relationship_id')
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="co_first_name"
                                                    class="control-label">នាមត្រកូល</label>
                                                <input type="text" name="co_first_name" id="co_first_name" v-model="co_first_name"
                                                    class="form-control" >
                                                @error('co_first_name')
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_last_name"
                                                        class="control-label">នាមខ្លូន</label>
                                                    <input type="text" name="co_last_name" id="co_last_name" v-model="co_last_name"
                                                        class="form-control" >
                                                    @error('co_last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_name_eng"
                                                        class="control-label">ឡាតាំង</label>
                                                    <input type="text" name="co_name_eng" id="co_name_eng" v-model="co_name_eng"
                                                        class="form-control ">
                                                    @error('co_name_eng')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_middle_name"
                                                        class="control-label">ឈ្មោះហៅក្រៅ</label>
                                                    <input type="text" name="co_middle_name" id="co_middle_name" v-model="co_middle_name"
                                                        class="form-control @error('co_middle_name') is-invalid @enderror">
                                                    @error('co_middle_name')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_gender"
                                                        class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                                    <select class="form-control @error('co_gender') is-invalid @enderror" name="co_gender"
                                                            id="co_gender" v-model="co_gender">
                                                        <option value="male">{{trans_choice("core::general.male",1)}}</option>
                                                        <option value="female">{{trans_choice("core::general.female",1)}}</option>
                                                    </select>
                                                    @error('co_gender')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_marital_status"
                                                            class="control-label">{{trans_choice('client::general.marital_status',1)}}</label>
                                                    <select class="form-control @error('co_marital_status') is-invalid @enderror"
                                                            name="co_marital_status"
                                                            id="co_marital_status" v-model="co_marital_status">
                                                        <option value=""></option>
                                                        <option value="single">{{trans_choice("client::general.single",1)}}</option>
                                                        <option value="married">{{trans_choice("client::general.married",1)}}</option>
                                                        <option value="divorced">{{trans_choice("client::general.divorced",1)}}</option>
                                                        <option value="widowed">{{trans_choice("client::general.widowed",1)}}</option>
                                                    </select>
                                                    @error('co_marital_status')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_mobile"
                                                        class="control-label">លេខទូរស័ព្ទ</label>
                                                    <input type="text" name="co_mobile" id="co_mobile" v-model="co_mobile"
                                                        class="form-control @error('co_mobile') is-invalid @enderror">
                                                    @error('co_mobile')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_province_id"
                                                        class="control-label">{{trans_choice('core::general.Province / Town / City',1)}}</label>
                                                            <v-select label="name_kh" :options="co_province"
                                                                    :reduce="co_provinces => co_provinces.province_id"
                                                                    v-on:input="co_change_province"
                                                                    v-model="co_province_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search"
                                                                            v-bind="attributes"
                                                                            
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="co_province_id"
                                                            v-model="co_province_id">
                                                        @error('co_province_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror                                    
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_district_id"
                                                        class="control-label">{{trans_choice('core::general.District',1)}}</label>
                                                        <v-select label="name_kh" :options="co_district"
                                                                :reduce="co_districts => co_districts.district_id"
                                                                v-on:input="co_change_district"
                                                                v-model="co_district_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search"
                                                                            v-bind="attributes"
                                                                    
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="co_district_id"
                                                            v-model="co_district_id">
                                                        @error('co_district_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror

                                                
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_commune_id"
                                                    class="control-label">{{trans_choice('core::general.Commune',1)}}</label>
                                                    <v-select label="name_kh" :options="co_commune"
                                                        :reduce="co_communes => co_communes.commune_id"
                                                        v-on:input="co_change_commune"
                                                        v-model="co_commune_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search"
                                                                    v-bind="attributes"
                                                                
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="co_commune_id"
                                                            v-model="co_commune_id">
                                                        @error('co_commune_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_village_id"
                                                        class="control-label">{{trans_choice('core::general.Village',1)}}</label>
                                                    <v-select label="name_kh" :options="co_village"
                                                        :reduce="co_villages => co_villages.village_id"
                                                        v-model="co_village_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search"
                                                                    v-bind="attributes"
                                                                
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="co_village_id"
                                                            v-model="co_village_id">
                                                        @error('village_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_address"
                                                        class="control-label">{{trans('user::general.address')}}</label>
                                                    <textarea type="text" name="co_address" id="co_address" v-model="co_address"
                                                            class="form-control @error('co_address') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('co_address')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_notes"
                                                        class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                                    <textarea type="text" name="co_notes" id="co_notes" v-model="co_notes"
                                                            class="form-control @error('co_notes') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('co_notes')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                    </div>
                                </div>                               
                            </div>
                            
                            <div class="card-footer text-right">
                                <button class="btn btn-md btn-primary btn-square" type="submit"> @lang('message.save')</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .select2-container .select2-selection--single{
            height: 34px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 34px !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field{
            border: 1px solid #dadada !important;
            outline: blanchedalmond;
        }
    </style>
@endsection
@section('scripts')
    <script>
             var app = new Vue({
                el: "#app",
                data: {
               
                    // coborrower info
                    co_client_relationship_id: "{{old('co_client_relationship_id')}}",
                    relationships: {!! json_encode($client_relationships) !!},
                    co_name_eng: "{{old('co_name_eng')}}",
                    co_middle_name: "{{old('co_middle_name')}}",
                    co_marital_status: "{{old('co_marital_status')}}",
                    co_country_id: "{{old('co_country_id')}}",
                    co_title_id: "{{old('co_title_id')}}",
                    co_profession_id: "{{old('co_profession_id')}}",
                    co_first_name: "{{old('co_first_name')}}",
                    co_last_name: "{{old('co_last_name')}}",
                    co_mobile: "{{old('co_mobile')}}",
                    // co_dob: "{{old('co_dob')}}",
                    co_email: "{{old('co_email')}}",
                    co_gender: "{{old('co_gender')}}",
                    co_notes: "{{old('co_notes')}}",
                    co_address: "{{old('co_address')}}",
                    co_photo: "{{old('co_photo')}}",
                    co_province_id: parseInt("{{old('co_province_id')}}"),
                    co_district_id: "{{old('co_district_id')}}",
                    co_commune_id: "{{old('co_commune_id')}}",
                    co_village_id: "{{old('co_village_id')}}",
                    province_id: parseInt("{{old('province_id')}}"),
                    district_id: "{{old('district_id')}}",
                    commune_id: "{{old('commune_id')}}",
                    village_id: "{{old('village_id')}}", 
                    co_client_identification_type_id: parseInt("{{old('co_client_identification_type_id')}}"),
                    co_province_id: parseInt("{{old('co_province_id')}}"),
                    co_address: `{{old('co_address')}}`,
                    co_notes: `{{old('co_notes')}}`,
                    province: province,
                    co_province: co_province,
                    co_district: [],
                    co_commune: [],
                    co_village: [],

                    district: [],
                    commune: [],
                    village: [],
                
                 },
                methods: {                
                    change_province() {
                        if (this.province_id != "") {
                            axios.get('get_district/'+this.province_id)
                        .then((response)=>{
                        this.district_id = '';
                        this.commune_id = '';
                        this.village_id = '';
                        this.district = response.data;
                        })
                        }
                    },
                    change_district() {
                        if (this.district_id != "") {
                            axios.get('get_commune/'+this.district_id)
                        .then((response)=>{
                        this.commune_id = '';
                        this.village_id = '';
                        this.commune = response.data;
                        })
                        }
                    },
                    change_commune() {
                        if (this.commune_id != "") {
                            axios.get('get_village/'+this.commune_id)
                        .then((response)=>{
                        this.village_id = '';
                        this.village = response.data;
                        })
                        }
                    },
                    co_change_province() {
                        
                        if (this.co_province_id != "") {
                        
                            axios.get('get_co_district/'+this.co_province_id)
                        .then((response)=>{
                        this.co_district_id = '';
                        this.co_commune_id = '';
                        this.co_village_id = '';
                        this.co_district = response.data;
                        })
                        }
                    },
                    co_change_district() {
                    
                        if (this.co_district_id != "") {
                            axios.get('get_co_commune/'+this.co_district_id)
                        .then((response)=>{
                        this.co_commune_id = '';
                        this.co_village_id = '';
                        this.co_commune = response.data;
                        })
                        }
                    },
                    co_change_commune() {
                        if (this.co_commune_id != "") {
                            axios.get('get_co_village/'+this.co_commune_id)
                        .then((response)=>{
                        this.co_village_id = '';
                        this.co_village = response.data;
                        })
                        }
                    },
                    
                            
                }
            });
            $('.select2').select2();
          
       
            
    </script>
    <script>
        $(document).ready(function(){
            $(".info").hide();

             $("#marital_status").change(function() {
                var check = this.value;
                if(check!=2){
                   $(".info").show();
                }else{
                    $(".info").hide();
                }
               
            });
           
        });
    </script>
@endsection
