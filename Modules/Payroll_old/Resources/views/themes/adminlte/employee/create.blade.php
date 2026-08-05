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
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('payroll::general.employee',2) }}</li>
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
                            {!! Form::open(array('route' => 'employee.store','method'=>'POST','class'=>'form-horizontal','enctype'=>'multipart/form-data')) !!}
                           
                            <div class="card-header">
                               <h4> @lang('message.addemployee') </h4>
                            </div>
                            <div class="row gy-4 border-bottom">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.last_name_en')</label> <span class="text-danger">*</span></div>
                                                <div class="col-sm-12 @if($errors->has('first_name_en')) has-error @endif">
                                                    {!! Form::text('first_name_en', null, array('placeholder' => 'Ex: Sok','class' => 'form-control')) !!}
                                                    @if($errors->first('first_name_en'))
                                                        <span class="text-danger">{{$errors->first('first_name_en')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.first_name_en')</label> <span class="text-danger">*</span></div>
                                                <div class="col-sm-12 @if($errors->has('last_name_en')) has-error @endif">
                                                    {!! Form::text('last_name_en', null, array('placeholder' => 'Ex: Mao','class' => 'form-control')) !!}
                                                    @if($errors->first('last_name_en'))
                                                        <span class="text-danger">{{$errors->first('last_name_en')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.last_name_kh') </label> <span class="text-danger">*</span></div>
                                                <div class="col-sm-12 @if($errors->has('first_name_kh')) has-error @endif">
                                                    {!! Form::text('first_name_kh', null, array('placeholder' => 'Ex: សុខ','class' => 'form-control')) !!}
                                                    @if($errors->first('first_name_kh'))
                                                        <span class="text-danger">{{$errors->first('first_name_kh')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.first_name_kh')</label> <span class="text-danger">*</span></div>
                                                <div class="col-sm-12 @if($errors->has('last_name_kh')) has-error @endif">
                                                    {!! Form::text('last_name_kh', null, array('placeholder' => 'Ex: ម៉ៅ','class' => 'form-control')) !!}
                                                    @if($errors->first('last_name_kh'))
                                                        <span class="text-danger">{{$errors->first('last_name_kh')}}</span>
                                                    @endif
                                                </div>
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
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.national_id_card')</label></div>
                                                <div class="col-sm-12 @if($errors->has('id_card')) has-error @endif">
                                                    {!! Form::text('id_card', null, array('placeholder' => '','class' => 'form-control')) !!}

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.date_of_birth')</label></div>
                                                <div class="col-sm-12 @if($errors->has('dob')) has-error @endif">
                                                    <div class="controls"  id="data_dob">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                                            <input placeholder="yyyy/mm/dd" class="form-control input-group dob" autocomplete="off" name="dob" type="date">
                                                        </div>
                                                    </div>
                                                    @if($errors->first('dob'))
                                                        <span class="text-danger">{{$errors->first('dob')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row info">
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.wife_husband_name')</label></div>
                                                <div class="col-sm-12 @if($errors->has('wife_husband_name')) has-error @endif">
                                                    {!! Form::text('wife_husband_name', null, array('placeholder' => 'Ex: Sok','class' => 'form-control')) !!}
                                                    @if($errors->first('wife_husband_name'))
                                                        <span class="text-danger">{{$errors->first('wife_husband_name')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.daughter_value')</label></div>
                                                <div class="col-sm-12 @if($errors->has('daughter_value')) has-error @endif">
                                                    {!! Form::number('daughter_value', 0, array('class' => 'form-control')) !!}
                                                    @if($errors->first('daughter_value'))
                                                        <span class="text-danger">{{$errors->first('daughter_value')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-4">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.son_value')</label></div>
                                                <div class="col-sm-12 @if($errors->has('son_value')) has-error @endif">
                                                    {!! Form::number('son_value', 0, array('class' => 'form-control')) !!}
                                                    @if($errors->first('son_value'))
                                                        <span class="text-danger">{{$errors->first('son_value')}}</span>
                                                    @endif
                                                </div>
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
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.bank_account_number')</label></div>
                                                <div class="col-sm-12 @if($errors->has('account_number')) has-error @endif">
                                                    {!! Form::text('account_number', null, array('placeholder' => 'Ex: 000 000 000','class' => 'form-control')) !!}
                                                    @if($errors->first('account_number'))
                                                        <span class="text-danger">{{$errors->first('account_number')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.bank_account_name')</label></div>
                                                <div class="col-sm-12 @if($errors->has('account_name')) has-error @endif">
                                                    {!! Form::text('account_name', null, array('placeholder' => 'Ex: Sok Mao','class' => 'form-control')) !!}
                                                    @if($errors->first('account_name'))
                                                        <span class="text-danger">{{$errors->first('account_name')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.driver_licence')</label></div>
                                                <div class="col-sm-12 @if($errors->has('driver_license')) has-error @endif">
                                                    {!! Form::text('driver_license', null, array('placeholder' => '','class' => 'form-control')) !!}
                                                </div>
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
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.phone_number') </label> <span class="text-danger">*</span></div>
                                                <div class="col-sm-12 @if($errors->has('phone_number')) has-error @endif">
                                                    {!! Form::text('phone_number', null, array('placeholder' => 'Ex: 093322910','class' => 'form-control')) !!}
                                                    @if($errors->first('phone_number'))
                                                        <span class="text-danger">{{$errors->first('phone_number')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.email')</label></div>
                                                <div class="col-sm-12 @if($errors->has('email')) has-error @endif">
                                                    {!! Form::text('email', null, array('placeholder' => '','class' => 'form-control')) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.height')</label></div>
                                                <div class="col-sm-12 @if($errors->has('height')) has-error @endif">
                                                    {!! Form::text('height', null, array('placeholder' => 'Ex: 1.60','class' => 'form-control')) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.place_Of_birth')</label></div>
                                                <div class="col-sm-12 @if($errors->has('pob')) has-error @endif">
                                                    {!! Form::textarea('pob', null, array('placeholder' => '','class' => 'form-control','rows' => 3)) !!}
                                                    @if($errors->first('pob'))
                                                        <span class="text-danger">{{$errors->first('pob')}}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-header" style="padding: 0 !important;margin: 0 !important;font-weight:bold">@lang('message.crrent_address')</div>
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
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.address_detail') </label></div>
                                                <div class="col-sm-12 @if($errors->has('location')) has-error @endif">
                                                    {!! Form::text('location', null, array('placeholder' => '','class' => 'form-control')) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-lg-3">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.emergency_contact')</label> </div>
                                                <div class="col-sm-12 @if($errors->has('emergency_contact')) has-error @endif">
                                                    {!! Form::text('emergency_contact', null, array('placeholder' => '','class' => 'form-control')) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.note') </label></div>
                                                <div class="col-sm-12 @if($errors->has('noted')) has-error @endif">
                                                    {!! Form::textarea('noted', null, array('placeholder' => '','class' => 'form-control','rows' => 2)) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-lg-12">
                                            <div class="form-group row">
                                                <div class="col-sm-12 control-label @if($errors->has('staffProfile')) has-error @endif"><label for="nf-email">@lang('message.attachment_file') </label></div>
                                                <div class="group-staff-profile" style="margin-left:15px;">
                                                    <img class="img-responsive" id="img-profile" src="{{ asset('upload/no_img.png') }}"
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
                                    <div class="card-header">
                                        <h4> ព័ត៌មានអ្នកធានា </h4>
                                        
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
                                            
                                            
                                            
                                    <!-- Gurantor Employee -->
                                    
                               
                                </div>     
                                                                
                            </div>
                            
                            <div class="card-footer text-right">
                                <button class="btn btn-md btn-primary btn-square" type="submit"> @lang('message.save')</button>
                            </div>
                        {!! Form::close() !!}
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
