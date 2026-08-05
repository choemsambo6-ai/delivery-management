@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }}{{ trans_choice('client::general.client', 1) }}
@endsection
<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
</style>
@section('content')
    <?php use Illuminate\Support\Facades\Auth; ?>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('client') }}"><i class="fas fa-list"></i>
                                {{ trans_choice('client::general.client_list', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('core::general.add', 1) }} {{ trans_choice('client::general.client', 1) }}</li>
                    </ol>
                    <a href="#" onclick="window.history.back()" style="color:#007bff"
                        class="btn-sm d-none d-sm-inline-flex">
                        <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content" id="app">

        <form method="post" action="{{ url('client/store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="control-label">{{ trans_choice('delivery::general.service_fee', 1) }} <span class="text-danger">*</span></label>
                                <input type="text" name="service_fee" id="service_fee" v-model="service_fee"
                                    class="form-control @error('service_fee') is-invalid @enderror">
                                @error('service_fee')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="form-group">
                                <label for="email" class="control-label"> {{trans_choice('client::general.exchange_rate', 1)}}<span class="text-danger">*</span></label>
                                <input type="text" name="client_exchange" id="client_exchange" v-model="client_exchange"
                                    class="form-control @error('client_exchange') is-invalid @enderror">
                                @error('client_exchange')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="card-header">
                    {{ trans_choice('client::general.client_details', 1) }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="row col-md-12">
                            <div class="col-md-4 d-none">
                                <div class="form-group">
                                    <label for="branch_id"
                                        class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                                    <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" >
                                        
                                        @foreach ($branches as $key)
                                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="first_name" class="control-label">{{ trans_choice('client::general.shop_name', 1) }} <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" v-model="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror" required>
                                    @error('first_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 d-none">
                                <div class="form-group">
                                    <label for="gender"
                                        class="control-label">{{ trans_choice('core::general.gender', 1) }} <span class="text-danger">*</span></label>
                                    <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                        id="gender" v-model="gender">
                                        <option value="male">{{ trans_choice('core::general.male', 1) }}</option>
                                        <option value="female">{{ trans_choice('core::general.female', 1) }}</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mobile" class="control-label">{{trans_choice('client::general.phone_number', 1)}} <span class="text-danger">*</span></label>
                                    <input type="text" name="mobile" id="mobile" v-model="mobile"
                                        class="form-control @error('mobile') is-invalid @enderror">
                                    @error('mobile')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="address" class="control-label">{{ trans_choice('core::general.address', 1) }}<span class="text-danger">*</span></label>
                                    <input type="text" name="address" id="address" v-model="address"
                                        class="form-control @error('address') is-invalid @enderror">
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 d-none">
                                <div class="form-group">
                                    <label for="address"
                                        class="control-label">{{ trans_choice('core::general.address', 1) }}</label>
                                    <textarea type="text" name="address" v-model="address" id="address"
                                        class="form-control @error('address') is-invalid @enderror">
                                    </textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"
                                        class="control-label">{{ trans_choice('core::general.note', 2) }}</label>
                                    <textarea type="text" name="notes" v-model="notes" id="notes"
                                        class="form-control @error('notes') is-invalid @enderror">
                                    </textarea>
                                    @error('notes')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="middle_name" class="control-label">ឈ្មោះហៅក្រៅ</label>
                                    <input type="text" name="middle_name" id="middle_name" v-model="middle_name"
                                        class="form-control @error('middle_name') is-invalid @enderror">
                                    @error('middle_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="country_id" class="control-label">សញ្ជាតិ</label>
                                    <select class="form-control isDisabled @error('country_id') is-invalid @enderror"
                                        name="country_id" id="country_id" v-model="country_id">

                                        @foreach ($countries as $key)
                                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('country_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="dob"
                                        class="control-label">{{ trans_choice('core::general.dob', 1) }}</label>
                                    <flat-pickr v-model="dob" class="form-control  @error('dob') is-invalid @enderror"
                                        name="dob" >
                                    </flat-pickr>
                                    @error('dob')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="external_id"
                                        class="control-label">{{ trans_choice('core::general.external_id', 1) }}</label>
                                    <input type="text" name="external_id" v-model="external_id" id="external_id"
                                        class="form-control @error('external_id') is-invalid @enderror">
                                    @error('external_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="title_id" class="control-label">ប្រភេទប័ណ្ណសម្គាល់</label>
                                    <v-select label="name" :options="client_identification_types"
                                        :reduce="client_identification_type => client_identification_type.id"
                                        v-model="client_identification_type_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('client_identification_type_id') is-invalid @enderror"
                                                v-bind="attributes" 
                                                v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="client_identification_type_id"
                                        v-model="client_identification_type_id">
                                    @error('client_identification_type_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="marital_status"
                                        class="control-label">{{ trans_choice('client::general.marital_status', 1) }}</label>
                                    <select class="form-control @error('marital_status') is-invalid @enderror"
                                        name="marital_status" id="marital_status" v-model="marital_status">
                                        <option value=""></option>
                                        <option value="single">{{ trans_choice('client::general.single', 1) }}</option>
                                        <option value="married">{{ trans_choice('client::general.married', 1) }}</option>
                                        <option value="divorced">{{ trans_choice('client::general.divorced', 1) }}
                                        </option>
                                        <option value="widowed">{{ trans_choice('client::general.widowed', 1) }}</option>
                                    </select>
                                    @error('marital_status')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="email"
                                        class="control-label">{{ trans_choice('core::general.gis_code', 1) }}</label>
                                    <input type="text" name="gis_code" id="gis_code" v-model="gis_code"
                                        class="form-control @error('gis_code') is-invalid @enderror">
                                    @error('gis_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 d-none">
                                <div class="form-group">
                                    <label for="profession_id"
                                        class="control-label">{{ trans_choice('client::general.profession', 1) }}</label>
                                    <v-select label="name" :options="professions" :reduce="profession => profession.id"
                                        v-model="profession_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('profession_id') is-invalid @enderror"
                                                v-bind="attributes" v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="profession_id" v-model="profession_id">
                                    @error('profession_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror


                                </div>
                            </div>
                            <div class="col-md-6 d-none">
                                <div class="form-group">
                                    <label for="client_type_id"
                                        class="control-label">{{ trans_choice('client::general.type', 1) }}</label>
                                    <select class="form-control @error('client_type_id') is-invalid @enderror"
                                        name="client_type_id" id="client_type_id" v-model="client_type_id">
                                        <option value=""></option>
                                        @foreach ($client_types as $key)
                                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('client_type_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="province_id"
                                        class="control-label">{{ trans_choice('core::general.Province / Town / City', 1) }}</label>
                                    <v-select label="name_kh" :options="province"
                                        :reduce="provinces => provinces.province_id" v-on:input="change_province"
                                        v-model="province_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('province_id') is-invalid @enderror"
                                                v-bind="attributes"  v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="province_id" v-model="province_id">
                                    @error('province_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="district_id"
                                        class="control-label">{{ trans_choice('core::general.District', 1) }}</label>
                                    <v-select label="name_kh" :options="district"
                                        :reduce="districts => districts.district_id" v-on:input="change_district"
                                        v-model="district_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('district_id') is-invalid @enderror"
                                                v-bind="attributes"  v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="district_id" v-model="district_id">
                                    @error('district_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="commune_id"
                                        class="control-label">{{ trans_choice('core::general.Commune', 1) }}</label>
                                    <v-select label="name_kh" :options="commune"
                                        :reduce="communes => communes.commune_id" v-on:input="change_commune"
                                        v-model="commune_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('commune_id') is-invalid @enderror"
                                                v-bind="attributes"  v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="commune_id" v-model="commune_id">
                                    @error('commune_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 d-none">
                                <div class="form-group">
                                    <label for="village_id"
                                        class="control-label">{{ trans_choice('core::general.Village', 1) }}</label>
                                    <v-select label="name_kh" :options="village"
                                        :reduce="villages => villages.village_id" v-model="village_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('village_id') is-invalid @enderror"
                                                v-bind="attributes"  v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="village_id" v-model="village_id">
                                    @error('village_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12 d-none">
                                <div class="form-group">
                                    <label for="photo"
                                        class="control-label">{{ trans_choice('core::general.photo', 1) }}</label>
                                    <input type="file" name="photo" id="photo"
                                        class="form-control @error('photo') is-invalid @enderror">
                                    @error('photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row d-none">
                                <div class="" style="padding-left:20px">
                                    <p> <span>Shop MOU Config Package</span></p>
                                </div>
                                <table class="table">
                                    <tr>
                                        <td>ល.រ</td>
                                        <td>ឈ្មោះហាង</td>
                                        <td>ចំនួនកញ្ចប់</td>
                                        <td>ចំនួនកញ្ចប់</td>
                                        <td>តម្លៃ</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <input type="text" name="client" id="client" v-model="client"
                                                class="form-control @error('client') is-invalid @enderror">
                                            @error('client')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="text" name="from_pakage" id="from_pakage"
                                                v-model="from_pakage"
                                                class="form-control @error('from_pakage') is-invalid @enderror">
                                            @error('from_pakage')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="text" name="to_pakage" id="to_pakage" v-model="to_pakage"
                                                class="form-control @error('to_pakage') is-invalid @enderror">
                                            @error('to_pakage')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="text" name="price" id="price" v-model="price"
                                                class="form-control @error('price') is-invalid @enderror">
                                            @error('price')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-success">រក្សាទុក</button>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-header">
                    {{ trans_choice('client::general.bank_details', 1) }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="row gy-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email" class="control-label">{{trans_choice('client::general.telegram', 1)}} (ឧទាហរណ៍ @tuyravey99)</label>
                                    <input type="text" name="telegram" id="telegram" v-model="telegram"
                                        class="form-control @error('telegram') is-invalid @enderror">
                                    @error('telegram')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="email" class="control-label">Link QrCode KHR</label>
                                <input type="text" name="link_qrcode_khr" id="link_qrcode_khr" v-model="link_qrcode_khr"
                                    class="form-control @error('link_qrcode_khr') is-invalid @enderror">
                                @error('link_qrcode_khr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="email" class="control-label">Link QrCode USD</label>
                                <input type="text" name="link_qrcode_usd" id="link_qrcode_usd" v-model="link_qrcode_usd"
                                    class="form-control @error('link_qrcode_usd') is-invalid @enderror">
                                @error('link_qrcode_usd')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6"> 
                                <div class="group-form">
                                    <label for="" class="control-label">QR (KHR) <span class="text-danger">*</span></label><br>
                                    <input type="file" name="khqr" id="khqr" class="form-control p-0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="group-form">
                                    <label for="" class="control-label">QR (USD) <span class="text-danger">*</span></label><br>
                                    <input type="file" name="usdqr" id="usdqr" class="form-control p-0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer border-top">
                    <button type="submit"
                        class="btn btn-primary  float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.save', 1) }}</button>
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

                branch_id: parseInt("{{ old('branch_id', auth::user()->branch_id) }}"),
                external_id: "{{ old('external_id') }}",
                title_id: "{{ old('title_id') }}",
                first_name: "{{ old('first_name') }}",
                last_name: "{{ old('last_name') }}",
                gis_code: "{{ old('gis_code') }}",
                gender: "{{ old('gender') }}",
                telegram: "{{ old('telegram') }}",
                service_fee: "{{ old('service_fee') }}",
                client_exchange:"{{old('client_exchange')}}",
                name_eng: "{{ old('name_eng') }}",
                middle_name: "{{ old('middle_name') }}",
                professions: {!! json_encode($professions) !!},

                client_identification_type_id: parseInt("{{ old('client_identification_type_id') }}"),

                client_identification_types: {!! json_encode($client_identification_types) !!},
                marital_status: "{{ old('marital_status', 1) }}",
                country_id: parseInt("{{ old('country_id', 1) }}"),
                mobile: "{{ old('mobile') }}",
                dob: "{{ old('dob') }}",
                email: "{{ old('email') }}",
                profession_id: parseInt("{{ old('profession_id', 1) }}"),
                client_type_id: parseInt("{{ old('client_type_id', 1) }}"),
                active: "{{ old('active', 1) }}",
                address: `{{ old('address') }}`,
                notes: `{{ old('notes') }}`,
                created_date: "{{ old('created_date', date('Y-m-d')) }}",
                province: province,
                district: [],
                commune: [],
                village: [],
                province_id: parseInt("{{ old('province_id') }}"),
                district_id: "{{ old('district_id') }}",
                commune_id: "{{ old('commune_id') }}",
                village_id: "{{ old('village_id') }}",
                relationships: {!! json_encode($client_relationships) !!},
                active: "{{ old('active', 1) }}",
                client: "",
                to_pakage: 0,
                from_pakage: 0,
                price: 0,
                link_qrcode_khr: "",
                link_qrcode_usd: "",

            },
            methods: {
                change_province() {
                    if (this.province_id != "") {
                        axios.get('get_district/' + this.province_id)
                            .then((response) => {
                                this.district_id = '';
                                this.commune_id = '';
                                this.village_id = '';
                                this.district = response.data;
                            })
                    }
                },
                change_district() {
                    if (this.district_id != "") {
                        axios.get('get_commune/' + this.district_id)
                            .then((response) => {
                                this.commune_id = '';
                                this.village_id = '';
                                this.commune = response.data;
                            })
                    }
                },
                change_commune() {
                    if (this.commune_id != "") {
                        axios.get('get_village/' + this.commune_id)
                            .then((response) => {
                                this.village_id = '';
                                this.village = response.data;
                            })
                    }
                },
                co_change_province() {
                    if (this.co_province_id != "") {

                        axios.get('get_co_district/' + this.co_province_id)
                            .then((response) => {
                                this.co_district_id = '';
                                this.co_commune_id = '';
                                this.co_village_id = '';
                                this.co_district = response.data;
                            })
                    }
                },
                co_change_district() {

                    if (this.co_district_id != "") {
                        axios.get('get_co_commune/' + this.co_district_id)
                            .then((response) => {
                                this.co_commune_id = '';
                                this.co_village_id = '';
                                this.co_commune = response.data;
                            })
                    }
                },
                co_change_commune() {
                    if (this.co_commune_id != "") {
                        axios.get('get_co_village/' + this.co_commune_id)
                            .then((response) => {
                                this.co_village_id = '';
                                this.co_village = response.data;
                            })
                    }
                },
            }
        })
    </script>
@endsection
