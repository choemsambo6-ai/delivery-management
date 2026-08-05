@extends('core::layouts.master')
@section('title')
កែប្រែព័ត៌មានទ្រព្យបញ្ចាំ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        ព័ត៌មានដក់ទ្រព្យបញ្ចាំ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan/'.$loan_collateral->loan_id.'/show')}}">ព័ត៌មានដក់ទ្រព្យបញ្ចាំ</a>
                        </li>
                        <li class="breadcrumb-item active">ព័ត៌មានដក់ទ្រព្យបញ្ចាំ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="get" action="{{ url('loan/collateral/'.$loan_collateral->id.'/withdrawalStore') }}"
              enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">ឈ្មោះអតិថិជន</label>
                                <input type="text" name="client_name" v-model="client_name"
                                    id="client_name"
                                    class="form-control  @error('client_name') is-invalid @enderror" disabled>                               
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="loan_collateral_type_id"
                                    class="control-label">{{trans_choice('loan::general.type',1)}}</label>
                                <v-select label="name" :options="loan_collateral_types"
                                        :reduce="loan_collateral_type => loan_collateral_type.id"
                                        v-model="loan_collateral_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_collateral_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!loan_collateral_type_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_collateral_type_id"
                                    v-model="loan_collateral_type_id">
                                @error('loan_collateral_type_id')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">ឈ្មោះម្ចាស់កម្មសិទ្ធ</label>
                                <input type="text" name="collateral_owe" v-model="collateral_owe"
                                    id="collateral_owe"
                                    class="form-control  @error('collateral_owe') is-invalid @enderror" readonly>
                                @error('collateral_owe')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">លេខទ្រព្យ</label>
                                <input type="text" name="collateral_number" v-model="collateral_number"
                                    id="collateral_number"
                                    class="form-control  @error('collateral_number') is-invalid @enderror" readonly>
                                @error('collateral_number')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">{{trans_choice('loan::general.value',1)}}</label>
                                <input type="number" name="value" v-model="value"
                                    id="value"
                                    class="form-control  @error('value') is-invalid @enderror numeric" readonly>
                                @error('value')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">កាលបរិច្ឆេទចុះ</label>
                                <flat-pickr value=""
                                            class="form-control  @error('collateral_date_create') is-invalid @enderror"
                                            name="collateral_date_create" id="collateral_date_create" readonly>
                                </flat-pickr>
                            
                                @error('collateral_date_create')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">កាលបរិច្ឆេទផុតកំណុត</label>
                                <flat-pickr value=""
                                            class="form-control  @error('collateral_expiry_date') is-invalid @enderror"
                                            name="collateral_expiry_date" id="collateral_expiry_date" readonly>
                                </flat-pickr>
                            
                                @error('collateral_expiry_date')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="gis_code" class="control-label">GIS Code</label>
                                <input type="gis_code" name="gis_code" v-model="gis_code"
                                    id="gis_code"
                                    class="form-control  @error('gis_code') is-invalid @enderror numeric" readonly>
                                @error('gis_code')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="withdrawal_by" class="control-label">ដកដោយ</label>
                                <input type="text" name="withdrawal_by" v-model="gis_code"
                                    id="withdrawal_by"
                                    class="form-control  @error('withdrawal_by') is-invalid @enderror numeric"
                                    required>
                                @error('withdrawal_by')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="provide_by" class="control-label">ប្រគលដោយ</label>
                                <input type="text" name="provide_by" v-model="provide_by"
                                    id="provide_by"
                                    class="form-control  @error('provide_by') is-invalid @enderror numeric" required>
                                @error('provide_by')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="received_by" class="control-label">ទទួលដោយ</label>
                                <input type="received_by" name="received_by" v-model="received_by"
                                    id="received_by"
                                    class="form-control  @error('received_by') is-invalid @enderror numeric" required>
                                @error('received_by')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="file" class="control-label">{{trans_choice('client::general.file',1)}}</label>
                        <input type="file" name="file"
                               id="file"
                               class="form-control @error('file') is-invalid @enderror">
                        @error('file')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="description"
                               class="control-label">{{trans_choice('core::general.description',1)}}</label>
                        <textarea type="text" name="description" id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3" v-model="description"></textarea>
                        @error('description')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                loan_collateral_type_id: parseInt("{{ old('loan_collateral_type_id',$loan_collateral->loan_collateral_type_id) }}"),
                name: "{{ old('name',$loan_collateral->name) }}",
                value: "{{ old('value',$loan_collateral->value) }}",
                description: `{{ old('description',$loan_collateral->description) }}`,
                collateral_number: "{{ old('collateral_number',$loan_collateral->collateral_number)}}",
                gis_code: "{{ old('gis_code',$loan_collateral->gis_code)}}",
                loan_collateral_types: {!! json_encode($loan_collateral_types) !!},
                collateral_owe: "{{ old('collateral_owe',$loan_collateral->collateral_owe)}}",
                collateral_date_create: "{{ old('collateral_date_create',$loan_collateral->collateral_date_create)}}",
                collateral_expiry_date: "{{ old('collateral_expiry_date',$loan_collateral->collateral_expiry_date)}}",
                client_name: "{{ $client->first_name }} {{ $client->last_name }}",
                withdrawal_by: "{{ old('withdrawal_by',$loan_collateral->withdrawal_by)}}",
                provide_by: "{{ old('provide_by',$loan_collateral->provide_by)}}",
                received_by: "{{ old('received_by',$loan_collateral->received_by)}}",
            },
            methods: {
                change_charge() {
                    this.amount = charges[this.loan_charge_id].amount;
                },
                onSubmit() {

                }
            }
        })
    </script>
@endsection