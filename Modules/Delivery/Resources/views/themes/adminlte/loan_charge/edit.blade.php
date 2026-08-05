@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.charge',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit',1) }}{{ trans_choice('loan::general.charge',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan/charge')}}">{{ trans_choice('loan::general.charge',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }}{{ trans_choice('loan::general.charge',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/charge/'.$loan_charge->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                    class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <v-select label="name" :options="branches"
                                        :reduce="branche => branche.id"
                                        v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                :required="!branch_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                    v-model="branch_id">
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
                                <label for="name"
                                       class="control-label">{{trans_choice('core::general.charge_name',1)}}</label>
                                <input type="text" name="name" v-model="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="loan_charge_type_id"
                                       class="control-label">{{trans_choice('loan::general.charge',1)}} {{trans_choice('core::general.type',1)}}
                                </label>
                                <v-select label="name" :options="charge_types"
                                          :reduce="charge_type => charge_type.id"
                                          v-model="loan_charge_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_charge_type_id') is-invalid @enderror"
                                                :required="!loan_charge_type_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_charge_type_id"
                                       v-model="loan_charge_type_id">
                                @error('loan_charge_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="amount"
                                       class="control-label">ជាភាគរយៈ(%)</label>
                                <input type="number" name="amount" v-model="amount"
                                       id="amount"
                                       :disabled="disabled_p"
                                       step="any"
                                       class="form-control numeric @error('amount') is-invalid @enderror" required>
                                @error('amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">                                
                                <label class="radio-inline" style="margin-left:10px;margin-top:40px">
                                    <input type="checkbox" name="allow_fix_amount" v-model="allow_fix_amount" v-on:change="is_allow_checked"> Allow Fix Amount
                                </label> 
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="fix_amount"
                                       class="control-label">ជាទឹកប្រាក់(Fix Amount)</label>
                                <input type="number" name="fix_amount" v-model="fix_amount"
                                       id="fix_amount"
                                       class="form-control numeric @error('fix_amount') is-invalid @enderror" 
                                       :disabled="disabled" required>
                                @error('fix_amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>                     
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="loan_charge_option_id"
                                       class="control-label">{{trans_choice('loan::general.charge',1)}} {{trans_choice('core::general.option',1)}}
                                </label>
                                <v-select label="name" :options="charge_options"
                                          :reduce="charge_option => charge_option.id"
                                          v-model="loan_charge_option_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_charge_type_id') is-invalid @enderror"
                                                :required="!loan_charge_option_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_charge_option_id"
                                       v-model="loan_charge_option_id">
                                @error('loan_charge_option_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}
                                </label>
                                <v-select label="name" :options="currencies"
                                          :reduce="currency => currency.id"
                                          v-model="currency_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('currency_id') is-invalid @enderror"
                                                :required="!currency_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="currency_id"
                                       v-model="currency_id">
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_penalty"
                                       class="control-label">{{trans_choice('loan::general.penalty',1)}}</label>
                                <select v-model="is_penalty"
                                        class="form-control @error('is_penalty') is-invalid @enderror" name="is_penalty"
                                        id="is_penalty" required>
                                    <option value="0" selected>{{trans_choice("core::general.no",1)}}</option>
                                    <option value="1">{{trans_choice("core::general.yes",1)}}</option>
                                </select>
                                @error('is_penalty')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="allow_override"
                                       class="control-label">{{trans('loan::general.override')}}</label>
                                <select v-model="allow_override"
                                        class="form-control @error('allow_override') is-invalid @enderror"
                                        name="allow_override" id="allow_override" required>
                                    <option value="0" selected>{{trans_choice("core::general.no",1)}}</option>
                                    <option value="1">{{trans_choice("core::general.yes",1)}}</option>
                                </select>
                                @error('allow_override')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="active" class="control-label">{{trans('core::general.active')}}</label>
                                <select v-model="active" class="form-control @error('active') is-invalid @enderror"
                                        name="active" id="active" required>
                                    <option value="0" selected>{{trans_choice("core::general.no",1)}}</option>
                                    <option value="1">{{trans_choice("core::general.yes",1)}}</option>
                                </select>
                                @error('active')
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
                name: "{{old('name',$loan_charge->name)}}",
                currency_id: parseInt("{{old('currency_id',$loan_charge->currency_id)}}"),
                loan_charge_option_id: parseInt("{{old('loan_charge_option_id',$loan_charge->loan_charge_option_id)}}"),
                loan_charge_type_id: parseInt("{{old('loan_charge_type_id',$loan_charge->loan_charge_type_id)}}"),
                amount: @if($loan_charge->type=='percentage'){{ old('amount',$loan_charge->amount)}} @else {{ old('amount',0)}} @endif,
                active: "{{old('active',$loan_charge->active)}}",
                is_penalty: "{{old('is_penalty',$loan_charge->is_penalty)}}",
                allow_override: "{{old('allow_override',$loan_charge->allow_override)}}",
                charge_types: {!! json_encode($charge_types) !!},
                charge_options: {!! json_encode($charge_options) !!},
                currencies: {!! json_encode($currencies) !!},
                branches: branches,
                fix_amount: @if($loan_charge->type=='fix amount'){{ old('amount',$loan_charge->amount)}} @else {{ old('amount',0)}} @endif,
                branch_id: parseInt("{{old('active',$loan_charge->branch_id)}}"),
                allow_fix_amount: @if($loan_charge->type=='fix amount'){{ old('allow_fix_amount',1)}} @else {{ old('allow_fix_amount',0)}} @endif,
                disabled: @if($loan_charge->type=='fix amount') false  @else true @endif,
                disabled_p:@if($loan_charge->type=='fix amount') true  @else false @endif,
            },
            methods: {
                is_allow_checked(){
                    if(this.allow_fix_amount==true){  
                       this. fix_amount = @if($loan_charge->type=='fix amount'){{ old('amount',$loan_charge->amount)}} @else {{ old('amount',0)}} @endif;                     
                       this.disabled = false;
                       this.disabled_p = true;
                    }else{
                       this.fix_amount = 0;
                       this.disabled = true;
                       this.disabled_p = false;
                    }
                }
            }
        })
    </script>
@endsection