@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit', 1) }} {{ trans_choice('client::general.client', 1) }}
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
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit', 1) }} {{ trans_choice('client::general.client', 1) }}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back', 1) }}</span>
                        </a>
                    </h6>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('dashboard') }}">{{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                href="{{ url('client') }}">{{ trans_choice('client::general.client', 2) }}---</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit', 1) }}
                            {{ trans_choice('client::general.client', 1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('client/' . $client->id . '/update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-none">
                            <div class="form-group">
                                <label for="branch_id"
                                    class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                    id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled selected>{{ trans_choice('core::general.select', 1) }}
                                    </option>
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
                        <div class="col-md-4 ">
                            <div class="form-group">
                                <label for="email"
                                    class="control-label">{{ trans_choice('client::general.shipping_cost', 1) }} <span class="text-danger">*</span></label>
                                <input type="text" name="service_fee" id="service_fee" v-model="service_fee"
                                    class="form-control @error('service_fee') is-invalid @enderror">
                                @error('service_fee')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="email"
                                    class="control-label">{{trans_choice('client::general.exchange_rate', 1)}} <span class="text-danger">*</span></label>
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
                    ព័ត៍មានហាង
                    </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="first_name"
                                    class="control-label">{{ trans_choice('client::general.customer_name', 1) }} <span
                                        class="text-danger">*</span> </label>
                                <input type="text" name="first_name" id="first_name" v-model="first_name"
                                    class="form-control @error('first_name') is-invalid @enderror" required>
                                @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="mobile"
                                    class="control-label">{{ trans_choice('client::general.phone_number', 1) }} <span
                                        class="text-danger">*</span> </label>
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
                                <label for="email"
                                    class="control-label">{{ trans_choice('core::general.address', 1) }}</label>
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

                        @foreach ($custom_fields as $custom_field)
                            <?php
                            $field = custom_field_build_form_field($custom_field);
                            ?>
                            <div class="col-md-6">
                                <div class="form-group">
                                    @if ($custom_field->type == 'radio')
                                        <label class="control-label"
                                            for="field_{{ $custom_field->id }}">{{ $field['label'] }}</label>
                                        {!! $field['html'] !!}
                                    @else
                                        <label class="control-label"
                                            for="field_{{ $custom_field->id }}">{{ $field['label'] }}</label>
                                        {!! $field['html'] !!}
                                    @endif
                                </div>
                            </div>
                        @endforeach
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
                    </div>
                </div>
                  <div class="card-header">
                    ព៌តមានធានាគារ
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
        const app = new Vue({
            el: "#app",
            data: {

                branch_id: parseInt("{{ old('branch_id', $client->branch_id) }}"),
                external_id: "{{ old('external_id', $client->external_id) }}",
                title_id: "{{ old('title_id', $client->title_id) }}",
                first_name: "{{ old('first_name', $client->first_name) }}",
                last_name: "{{ old('last_name', $client->last_name) }}",
                facebook: "{{ old('facebook', $client->facebook) }}",
                gis_code: "{{ old('gis_code', $client->gis_code) }}",
                gender: "{{ old('gender', $client->gender) }}",
                duration: "{{ old('duration', $client->duration) }}",
                name_eng: "{{ old('name_eng', $client->name_eng) }}",
                middle_name: "{{ old('middle_name', $client->middle_name) }}",
                member: "{{ old('member', $client->member) }}",
                monthly_income: "{{ old('monthly_income', $client->monthly_income) }}",
                marital_status: "{{ old('marital_status', $client->marital_status) }}",
                country_id: parseInt("{{ old('country_id', $client->country_id) }}"),
                client_identification_type_id: parseInt(
                    "{{ old('client_identification_type_id', $client->client_identification_type_id) }}"),
                mobile: "{{ old('mobile', $client->mobile) }}",
                dob: "{{ old('dob', $client->dob) }}",
                loan_officer_id: parseInt("{{ old('loan_officer_id', $client->loan_officer_id) }}"),
                email: "{{ old('email', $client->email) }}",
                profession_id: parseInt("{{ old('profession_id', $client->profession_id) }}"),
                client_type_id: parseInt("{{ old('client_type_id', $client->client_type_id) }}"),
                address: `{{ old('address', $client->address) }}`,
                notes: `{{ old('notes', $client->notes) }}`,
                created_date: "{{ old('created_date', $client->created_date) }}",
                // Location IDs (used for initial selection)
                province_id: "{{ old('province_id', $client->province_id) }}",
                district_id: "{{ old('district_id', $client->district_id) }}",
                commune_id: "{{ old('commune_id', $client->commune_id) }}",
                village_id: "{{ old('village_id', $client->village_id) }}",
                telegram: "{{ old('telegram', $client->telegram) }}",
                link_qrcode_khr: "{{ old('link_qrcode_khr', $client->link_qrcode_khr) }}",
                link_qrcode_usd: "{{ old('link_qrcode_usd', $client->link_qrcode_usd) }}",
                service_fee: "{{ old('service_fee', $client->service_fee) }}",
                client_exchange: "{{ old('client_exchange', $client->client_exchange) }}",
                bank: "{{ old('bank', $client->bank) }}",
                bank_name: "{{ old('bank_name', $client->bank_name) }}",
                bank_number: "{{ old('bank_number', $client->bank_number) }}",
                // Options from Laravel controller
                province: province,
                district: [],
                commune: [],
                village: [],
                // Selected objects
                selected_province: null,
                selected_district: null,
                selected_commune: null,
                selected_village: null,
            },
            mounted() {
                this.initializeSelections();
            },
           
        });
    </script>
@endsection
