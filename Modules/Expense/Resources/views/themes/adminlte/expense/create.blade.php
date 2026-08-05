@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }}{{ trans_choice('expense::general.expense',1) }}
@endsection
@section('content')
<?php use Illuminate\Support\Facades\Auth; ?>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
               
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('accounting/expense')}}"><i class="fas fa-list"></i> {{ trans_choice('expense::general.expense',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('core::general.add',1) }} {{ trans_choice('expense::general.expense',1) }}
                            <!-- <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                                <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                            </a> -->
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('accounting/expense/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="form-group col-sm-4">
                            <label for="branch_id"
                                class="control-label">{{trans_choice('branch::general.branch',1)}}
                            </label>
                            <v-select label="name" :options="branches"
                                    :reduce="branch => branch.id"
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
                    
                        <div class="form-group col-sm-4">
                            <label for="currency_id"
                                class="control-label">{{trans_choice('core::general.currency',1)}}
                            </label>
                            <v-select label="name" :options="currencies"
                                    :reduce="currency => currency.id"
                                    v-on:input="change_currency"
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
                        <div class="form-group col-sm-4">
                            <label for="date"
                                class="control-label">{{trans_choice('core::general.date',1)}}</label>
                            <flat-pickr v-model="date" name="date"
                                        class="form-control @error('date') is-invalid @enderror"
                                        :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"
                                        required></flat-pickr>
                            @error('date')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                        <div class="form-group col-sm-4">
                            <label for="expense_type_id"
                                class="control-label">{{trans_choice('expense::general.type',1)}}{{trans_choice('expense::general.expense',1)}}
                            </label>
                            <v-select label="name" :options="expense_types"
                                    :reduce="expense_type => expense_type.id"                                
                                    v-model="expense_type_id">
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('expense_type_id') is-invalid @enderror"
                                            :required="!expense_type_id"
                                            v-bind="attributes"
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="expense_type_id"
                                v-model="expense_type_id">
                            @error('expense_type_id')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                        
                        <div class="form-group col-sm-4">
                            <label for="amount" class="control-label">{{trans_choice('expense::general.amount',1)}}</label>
                            <input type="text" name="amount" v-model="amount"
                                id="amount"
                                class="form-control numeric @error('amount') is-invalid @enderror" required>
                            @error('amount')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                        
                        <div class="form-group col-sm-4">
                            <label for="branch_id"
                                class="control-label">{{trans_choice('expense::general.expense_by',1)}}
                            </label>
                            <v-select label="name" :options="expenses_by"
                                    :reduce="expenses_bys => expenses_bys.id"
                                    v-model="employee_id">
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('employee_id') is-invalid @enderror"
                                            :required="!employee_id"
                                            v-bind="attributes"
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="employee_id"
                                v-model="employee_id">
                            @error('employee_id')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>     
                      
                        
                    </div>

                    <div class="row d-none">
                    <div class="form-group col-sm-2">
                            <label for="recurring"
                                class="control-label">កំណត់ការទូទាត់</label>
                            <select class="form-control @error('recurring') is-invalid @enderror" name="recurring"
                                    id="recurring"
                                    v-model="recurring" required>
                                <option value="0">{{trans_choice('core::general.no',1)}}</option>
                                <option value="1">{{trans_choice('core::general.yes',1)}}</option>
                            </select>
                            @error('recurring')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                        <div class="col-md-2" v-show="recurring==1">
                            <div class="form-group">
                                <label for="recur_frequency"
                                       class="control-label">{{trans_choice('expense::general.recur_frequency',1)}}</label>
                                <input type="number" name="recur_frequency" id="recur_frequency"
                                       class="form-control @error('recur_frequency') is-invalid @enderror numeric"
                                       v-model="recur_frequency"
                                       v-bind:required="recurring==1">
                                @error('tenant_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2" v-show="recurring==1">
                            <div class="form-group">
                                <label for="recur_type"
                                       class="control-label">{{trans_choice('expense::general.recur_type',1)}}</label>
                                <select class="form-control @error('recur_type') is-invalid @enderror"
                                        name="recur_type"
                                        id="recur_type"
                                        v-model="recur_type">
                                    <option value="day">{{trans_choice('expense::general.day',1)}}</option>
                                    <option value="week">{{trans_choice('expense::general.week',1)}}</option>
                                    <option value="month">{{trans_choice('expense::general.month',1)}}</option>
                                    <option value="year">{{trans_choice('expense::general.year',1)}}</option>
                                </select>
                                @error('recur_type')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3" v-show="recurring==1">
                            <div class="form-group">
                                <label for="recur_start_date"
                                       class="control-label">{{trans_choice('expense::general.recur_start_date',1)}}</label>
                                <flat-pickr v-model="recur_start_date" name="recur_start_date" id="recur_start_date"
                                            class="form-control  @error('recur_start_date') is-invalid @enderror"
                                            v-bind:required="recurring==1"></flat-pickr>
                                @error('recur_start_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3" v-show="recurring==1">
                            <div class="form-group">
                                <label for="recur_end_date"
                                       class="control-label">{{trans_choice('expense::general.recur_end_date',1)}}</label>
                                <flat-pickr v-model="recur_end_date" name="recur_end_date" id="recur_end_date"
                                            class="form-control  @error('recur_end_date') is-invalid @enderror"></flat-pickr>
                                @error('recur_end_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="description"
                               class="control-label">{{trans_choice('core::general.description',1)}}</label>
                        <textarea type="text" name="description" v-model="description"
                                  id="description"
                                  class="form-control @error('description') is-invalid @enderror">
                        </textarea>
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
                expense_type_id: "{{old('expense_type_id',0)}}",
                currency_id: parseInt("{{old('currency_id',is_home_currency()->id)}}"),
                branch_id: parseInt("{{old('branch_id',auth::user()->branch_id)}}"),
                employee_id: parseInt("{{old('employee_id')}}"),
                amount: "{{old('amount')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                recurring: "{{old('recurring',0)}}",
                recur_frequency: "{{old('recur_frequency',1)}}",
                recur_start_date: "{{old('recur_start_date')}}",
                recur_end_date: "{{old('recur_end_date')}}",
                recur_next_date: "{{old('recur_next_date')}}",
                recur_type: "{{old('recur_type','month')}}",
                description: "{{old('description')}}",
                expense_types: {!! json_encode($expense_types) !!},
                currencies: {!! json_encode($currencies) !!},
                branches: {!! json_encode($branches) !!},
                expenses_by: {!! json_encode($expenses_by) !!},
            },
            methods: {
                change_currency(){
                    this.expense_chart_of_account_id = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccount/'+this.currency_id+'/'+ this.expense_type_id)
                     .then((response)=>{
                       this.expenses = response.data.expenses;
                       this.assets = response.data.assets;
                       this.asset_chart_of_account_id = response.data.default_gl;
                     })
                    }
                },  
            }
        })
    </script>
@endsection