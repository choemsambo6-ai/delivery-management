@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.create_delivery', 1) }}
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
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('loan') }}"><i class="fas fa-info"></i>
                                ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតដឹកជញ្ជូនថ្មី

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
        <form method="post" action="{{ url('delivery/store') }}">
            {{ csrf_field() }}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="client_id"
                                    class="control-label">{{ trans_choice('client::general.client', 1) }} <span class="text-danger">*</span> </label>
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
                                <label for="zone_id" class="control-label">{{trans_choice('loan::general.zone', 1)}} <span class="text-danger">*</span> </label>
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
                                <label for="applied_amount" class="control-label">{{ trans_choice('loan::general.delivery_service', 1) }}</label>
                                <input type="text" name="applied_amount" id="applied_amount"
                                    class="form-control @error('applied_amount') is-invalid @enderror numeric"
                                    v-model="applied_amount" required>
                                @error('applied_amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="destination_phone" class="control-label">{{ trans_choice('loan::general.recipient_number', 1) }}</label>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_id" class="control-label">{{trans_choice('loan::general.currency',1)}} <span class="text-danger">*</span> </label>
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
                                <label for="cod_amount" class="control-label">{{ trans_choice('loan::general.amount_cod', 1) }} <span class="text-danger">*</span> </label>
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
                                <label for="delivery_officer_id"
                                    class="control-label">{{ trans_choice('loan::general.delivery_by', 1) }}</label>
                                <v-select label="full_name" :options="users" :reduce="user => user.id"
                                    v-model="delivery_officer_id">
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
                                <label for="date"
                                    class="control-label">{{ trans_choice('loan::general.date', 1) }} <span class="text-danger">*</span> </label>
                                <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror"
                                    name="date" id="date" required>
                                </flat-pickr>
                                @error('date')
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
                    </div>

                </div>
                <div class="card-footer border-top ">
                    <button type="submit" @click="is_loads(true)" id="is_confrim"
                        class="btn btn-primary  float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.save', 1) }}
                    </button>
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
                stage: 1,
                applied_amount: "{{ old('applied_amount') }}",
                cod_amount: "{{ old('cod_amount', 0) }}",
                destination_phone: "{{ old('destination_phone') }}",
                notes: "{{ old('notes') }}",
                client_type: "{{ old('client_type', 'client') }}",
                currency_id: parseInt("{{ old('currency_id', 2) }}"),
                client_id: parseInt("{{ old('client_id') }}"),
                delivery_officer_id: parseInt("{{ old('delivery_officer_id', 0) }}"),
                date: "{{ old('date', date('Y-m-d')) }}",
                zone_id: parseInt("{{ old('zone_id') }}"),
                fund_id: parseInt("{{ old('fund_id') }}"),
                cycle: parseInt("{{ old('cycle') }}"),
                clients: clients,
                currencies: currencies,
                users: users,
                zone: zone,
            },
            created: function() {},
            watch: {
                applied_amount: function(newValue) {
                    const result = newValue.replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.applied_amount = result);
                },
                cod_amount: function(newValue) {
                    const result = newValue.replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.cod_amount = result);
                }

            },
            computed: {},
            methods: {
                change_client() {
                    if (this.client_id != "") {
                        axios.get('get_cycle/' + this.client_id)
                            .then((response) => {
                                this.cycle = response.data.is_cycle;
                                if (response.data.is_fee > 0) {
                                    this.applied_amount = response.data.is_fee;
                                }
                            })
                    }
                },

                is_loads() {
                    this.is_load = true;
                    $("#is_confrim").hide();
                    $("#is_show").show();
                    $("#is_close").hide();
                },

                change_zone() {
                    if (this.zone_id != "") {
                        this.zone.forEach(item => {
                            if (item.id == this.zone_id) {
                                this.zone_name = item;
                                this.applied_amount = this.zone_name.service_fee;
                            }
                        })
                    }
                }
            }
        });
    </script>
@endsection
