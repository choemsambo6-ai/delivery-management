@extends('core::layouts.master')

@section('title')
    {{ trans_choice('loan::general.edit_delivery', 1) }}
@endsection

@section('styles')
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('loan') }}">
                                <i class="fas fa-info"></i> ប្រតិបត្តិការ
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-edit"></i> កែប្រែដឹកជញ្ជូន
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content" id="app">
        <form method="post" action="{{ route('delivery.update_delivery', $delivery->id) }}">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="client_id" class="control-label">{{ trans_choice('client::general.client', 1) }}
                                    <span class="text-danger">*</span> </label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                    v-on:input="change_client" v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('client_id') is-invalid @enderror" v-bind="attributes"
                                            v-bind:required="!client_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="zone_id" class="control-label">{{ trans_choice('loan::general.zone', 1) }}
                                    <span class="text-danger">*</span> </label>
                                <v-select label="zone_name_kh" :options="zone" :reduce="zones => zones.id"
                                    v-on:input="change_zone" v-model="zone_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('zone_id') is-invalid @enderror"
                                            v-bind="attributes" v-bind:required="!zone_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="zone_id" v-model="zone_id">
                                @error('zone_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label for="cycle"
                                    class="control-label">{{ trans_choice('loan::general.loan cycle', 1) }}</label>
                                <input type="number" name="cycle" id="cycle"
                                    class="form-control @error('cycle') is-invalid @enderror numeric" v-model="cycle"
                                    required readonly>
                                @error('cycle')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="applied_amount"
                                    class="control-label">{{ trans_choice('loan::general.delivery_service', 1) }} $</label>
                                <input type="text" name="applied_amount" id="applied_amount"
                                    class="form-control @error('applied_amount') is-invalid @enderror numeric"
                                    v-model.number="applied_amount" required>
                                @error('applied_amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feekhr"
                                    class="control-label">{{ trans_choice('loan::general.delivery_service', 1) }} ៛</label>
                                <input type="text" name="service_feekhr" id="service_feekhr"
                                    class="form-control @error('service_feekhr') is-invalid @enderror numeric"
                                    v-model.number="service_feekhr" required>
                                @error('service_feekhr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feecar"
                                    class="control-label">សេវាខេត្ត $ </label>
                                <input type="text" name="service_feecar" id="service_feecar"
                                    class="form-control @error('service_feecar') is-invalid @enderror numeric"
                                    v-model.number="service_feecar" required>
                                @error('service_feecar')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feecar_khr"
                                    class="control-label">សេវាខេត្ត​​ ៛</label>
                                <input type="text" name="service_feecar_khr" id="service_feecar_khr"
                                    class="form-control @error('service_feecar_khr') is-invalid @enderror numeric"
                                    v-model.number="service_feecar_khr" required>
                                @error('service_feecar_khr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="destination_phone"
                                    class="control-label">{{ trans_choice('loan::general.recipient_number', 1) }}</label>
                                <input type="text" name="destination_phone" id="destination_phone"
                                    class="form-control @error('destination_phone') is-invalid @enderror numeric"
                                    v-model="destination_phone" required>
                                @error('destination_phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3 d-none">
                            <div class="form-group ">
                                <label for="currency_id"
                                    class="control-label">{{ trans_choice('loan::general.currency', 1) }} <span
                                        class="text-danger">*</span> </label>
                                <v-select label="name" :options="currencies" :reduce="currency => currency.id"
                                    v-model="currency_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('currency_id') is-invalid @enderror"
                                            v-bind="attributes" v-bind:required="!currency_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="currency_id" v-model="currency_id">
                                @error('currency_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="cod_amount"
                                    class="control-label">{{ trans_choice('loan::general.amount_cod', 1) }} $<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="cod_amount" id="cod_amount"
                                    class="form-control @error('cod_amount') is-invalid @enderror numeric"
                                    v-model.number="cod_amount" required>
                                @error('cod_amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="cod_khr"
                                    class="control-label">{{ trans_choice('loan::general.amount_cod', 1) }} ៛ <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="cod_khr" id="cod_khr"
                                    class="form-control @error('cod_khr') is-invalid @enderror numeric"
                                    v-model.number="cod_khr" required>
                                @error('cod_khr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="delivery_officer_id"
                                    class="control-label">{{ trans_choice('loan::general.delivery_by', 1) }}</label>
                                <v-select label="full_name" :options="users" :reduce="user => user.id"
                                    v-model="delivery_officer_id" :disabled="true">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('delivery_officer_id') is-invalid @enderror" 
                                            v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="delivery_officer_id" v-model="delivery_officer_id">
                                @error('delivery_officer_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="submitted_on_date" class="control-label">{{ trans_choice('loan::general.date', 1) }}
                                    <span class="text-danger">*</span></label>
                                <flat-pickr v-model="submitted_on_date" class="form-control @error('submitted_on_date') is-invalid @enderror"
                                    name="submitted_on_date" id="submitted_on_date" required></flat-pickr>
                                @error('submitted_on_date')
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
                                    class="form-control @error('notes') is-invalid @enderror"></textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top">
                    <input type="hidden" name="fund_id" v-model="fund_id">
                    {{-- <button type="submit" @click="is_loads(true)" id="is_confrim" class="btn btn-primary float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">
                        {{ trans_choice('core::general.save', 1) }}
                    </button> --}}
                    <button type="submit" class="btn btn-primary float-right">
                        {{ trans_choice('core::general.save', 1) }}
                    </button>
                </div>
            </div>
        </form>
    </section>
@endsection

@section('scripts')
    <script>
        var clients = @json($clients);
        var currencies = @json($currencies);
        var users = @json($users);
        var zone = @json($zones);
        var app = new Vue({
            el: '#app',
            data: {
                client_id: {{ $delivery->client_id }},
                zone_id: {{ $delivery->zone_id }},
                applied_amount:"{{ number_format($delivery->service_fee,2) }}",
                service_feekhr:"{{ number_format($delivery->service_feekhr,0) }}",
                service_feecar:"{{ number_format($delivery->service_feecar,2) }}",
                service_feecar_khr:"{{ number_format($delivery->service_feecar_khr,0) }}",
                cod_amount: "{{ number_format($delivery->cod_usd,2) }}",
                cod_khr: "{{ number_format($delivery->cod_khr,0) }}",
                destination_phone: "{{ $delivery->destination_phone}}",
                notes: "{{ $delivery->notes }}",
                currency_id: {{ $delivery->currency_id }},
                delivery_officer_id: {{ $delivery->delivery_officer_id ?? 0 }},
                submitted_on_date: "{{ $delivery->submitted_on_date }}",
                cycle: {{ $delivery->cycle ?? 0 }},
                fund_id: {{ $delivery->fund_id ?? 1 }},
                clients: clients,
                currencies: currencies,
                users: users,
                zone: zone,
                is_load: false
            },
            watch: {
            //   applied_amount: function(newValue) {
            //         const result = newValue.replace(/\D/g, "")
            //             .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            //         Vue.nextTick(() => this.applied_amount = result);
            //     },
                cod_amount: function(newValue) {
                    const result = newValue.replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.cod_amount = result);
                }
            },
            methods: {
                change_client() {
                    if (this.client_id != "") {
                        axios.get('get_cycle/' + this.client_id)
                            .then((response) => {
                                this.cycle = response.data.is_cycle;
                                if (response.data.is_fee > 0) {
                                    this.applied_amount = response.data.is_fee;
                                }
                            });
                    }
                },
                change_zone() {
                    if (this.zone_id != "") {
                        this.zone.forEach(item => {
                            if (item.id == this.zone_id) {
                                this.zone_name = item;
                                this.applied_amount = this.zone_name.service_fee;
                            }
                        });
                    }
                },
                is_loads() {
                    this.is_load = true;
                    $("#is_confrim").hide();
                    $("#is_show").show();
                    $("#is_close").hide();
                }
            }
        });
    </script>
@endsection
