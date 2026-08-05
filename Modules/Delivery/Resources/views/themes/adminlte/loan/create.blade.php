@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.loan',1) }}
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
                        <li class="breadcrumb-item"><a
                            href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                            href="{{url('loan')}}"><i class="fas fa-info"></i>  ប្រតិបត្ដិការសហ្វគ្រីអេដទីវ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i>  បង្កើតព័ត៌អតិថិជនចុះកុងត្រាថ្មី

                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>

                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label for="client_type"
                                       class="control-label">{{trans_choice('client::general.client_type',1)}}</label>
                                <select class="form-control @error('client_type') is-invalid @enderror"
                                        name="client_type" id="client_type" v-model="client_type"
                                        required>
                                    <option value=""></option>
                                    <option value="client" selected="selected">អតិថិជន (Personal Loan)</option>
                                    <option value="group">អតិថិជនក្រុម (Group Loan)</option>
                                </select>
                                @error('client_type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" v-if="client_type=='client'">
                                <label for="client_id"
                                       class="control-label">{{trans_choice('client::general.client',1)}}</label>
                                <v-select label="names" :options="clients"
                                          :reduce="client => client.id"
                                          v-on:input="change_client"
                                          v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('client_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!client_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id"
                                       v-model="client_id">
                                @error('client_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group" v-if="client_type=='group'">
                                <label for="client_id_group"
                                       class="control-label">{{trans_choice('client::general.client',1)}}</label>
                                <v-select label="names" :options="clients"
                                          :reduce="client => client.id"
                                          v-on:input="change_client"
                                          v-model="client_id_group" multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                            autocomplete="off"
                                            class="vs__search @error('client_id_group') is-invalid @enderror"
                                            v-bind="attributes"
                                            v-bind:required="!client_id_group"
                                            v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id_group"
                                       v-model="client_id_group">
                                @error('client_id_group')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="loan_product_id"
                                    class="control-label">{{trans_choice('loan::general.product',1)}}</label>
                                    <v-select label="name" :options="loanProductFitter"
                                        :reduce="loan_product => loan_product.id"
                                        v-on:input="change_loan_product"
                                        v-model="loan_product_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_product_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!loan_product_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_product_id"
                                    v-model="loan_product_id">
                                @error('loan_product_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>  
                        <div class="col-md-2 d-none">
                            <div class="form-group" v-if="client_type=='client'">
                                <label for="cycle"
                                       class="control-label">{{trans_choice('loan::general.loan cycle',1)}}</label>
                                <input type="number" name="cycle"
                                        id="cycle"
                                        class="form-control @error('cycle') is-invalid @enderror numeric"
                                        v-model="cycle" required readonly>
                                @error('cycle')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group" v-if="client_type=='group'">
                                    <label for="group_code"
                                        class="control-label">{{trans_choice('loan::general.group_code',1)}}</label>
                                    <input type="number" name="group_code"
                                            id="group_code"
                                            class="form-control @error('group_code') is-invalid @enderror numeric"
                                            v-model="group_code" required readonly>
                                    @error('group_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label for="currency_id"
                                    class="control-label">USD or KHR</label>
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
                                    v-model="currency_id" disabled="disabled">
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2" style="display:none">
                            <div class="form-group">
                                <label for="term_loan_type_id"
                                    class="control-label">ប្រភេទកម្ចី</label>
                                    <v-select label="name" :options="termloantype"
                                        :reduce="termType => termType.id"
                                        v-model="term_loan_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('term_loan_type_id') is-invalid @enderror"
                                                :required="!term_loan_type_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                <input type="hidden" name="term_loan_type_id"
                                v-model="term_loan_type_id">
                                @error('term_loan_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label for="term_loan_type_id"
                                    class="control-label">ប្រភេទកម្ចី</label>
                                    <v-select label="name" :options="product_type"
                                        :reduce="termType => termType.name"
                                        v-model="product_type_name">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('product_type_id') is-invalid @enderror"
                                                :required="!product_type_name"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                <input type="hidden" name="product_type_name"
                                v-model="product_type_name">
                                @error('product_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                            
                    <div v-if="check_loan_close==0">
                        <div class="row gy-4" >
                            <div class="col-md-2 d-none">
                                <div class="form-group">
                                    <label for="repayment_frequency_type_id"
                                        class="control-label">ប្រភេទរយៈពេលខ្ចីប្រាក់</label>
                                        <v-select label="name" :clearable="false" :options="repayment_frequency_types"
                                            :reduce="rft => rft.id"
                                            v-model="repayment_frequency_type_id">
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('repayment_frequency_type_id') is-invalid @enderror"
                                                    :required="!repayment_frequency_type_id"
                                                    v-bind="attributes"
                                                    v-on="events"
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="repayment_frequency_type_id"
                                        v-model="repayment_frequency_type_id">
                                    @error('repayment_frequency_type_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                                                 
                        </div>
                        <div v-show="loan_product">
                            <!-- <h3>{{trans_choice('loan::general.term',2)}}</h3> -->
                            <div class="row gy-4">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="applied_amount"
                                            class="control-label">ទឹកប្រាក់</label>
                                        <input type="text" name="applied_amount"
                                            id="applied_amount"
                                            class="form-control @error('applied_amount') is-invalid @enderror numeric"
                                            v-model="applied_amount" required>
                                        @error('applied_amount')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="loan_term"
                                            class="control-label">ចំនួនខែ (សេវាដាក់ ៥ឆ្នាំ 12*5)</label>
                                        <input type="text" name="loan_term"
                                            id="loan_term"
                                            v-on:input="change_loantearm"
                                            class="form-control @error('loan_term') is-invalid @enderror numeric"
                                            v-model="loan_term" required>
                                        @error('loan_term')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group" v-if="loan_product">
                                        <label for="interest_rate"
                                            class="control-label">
                                            អត្រាការប្រាក់ % <input type="text" v-model="interest_rate_display" style="border:none;width:30%" >
                                            
                                             <!-- <span v-if="loan_product.interest_rate_type=='month'">
                                                    (% {{trans_choice('loan::general.per',1)}}{{trans_choice('loan::general.month',1)}})
                                            </span>

                                            <span v-if="loan_product.interest_rate_type=='year'">
                                                (% {{trans_choice('loan::general.per',1)}}{{trans_choice('loan::general.year',1)}}
                                                )
                                            </span> -->

                                        </label>
                                        <input type="text" name="interest_rate"
                                            id="interest_rate" v-model="interest_rate"
                                            class="form-control @error('interest_rate') is-invalid @enderror text"
                                            required readonly>
                                        @error('interest_rate')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2 d-none">
                                    <div class="form-group">
                                        <label for="principal_redue"
                                            class="control-label">កំណត់ទឹកប្រាក់ថយចុះ</label>
                                        <input type="number" name="principal_redue"
                                            id="principal_redue"
                                            class="form-control @error('principal_redue') is-invalid @enderror numeric"
                                            v-model="principal_redue" required readonly>
                                        @error('principal_redue')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2 d-none">
                                    <div class="form-group">
                                        <label for="principal_frequency"
                                            class="control-label">{{trans_choice('loan::general.Principal Frequency',1)}}</label>
                                        <input type="number" name="principal_frequency"
                                            id="principal_frequency"
                                            class="form-control @error('principal_frequency') is-invalid @enderror numeric"
                                            v-model="principal_frequency" required readonly>
                                        @error('principal_frequency')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>                            
                                <div class="col-md-4 d-none">
                                    <div class="form-group">                                  
                                        <label for="fund_id"
                                            class="control-label">{{trans_choice('loan::general.fund',1)}}</label>
                                        <v-select label="name" :options="funds"
                                                :reduce="fund => fund.id"
                                                v-model="fund_id" disabled>
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('fund_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!fund_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="fund_id"
                                            v-model="fund_id">
                                        @error('fund_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row gy-4">
                               
                                <div class="col-md-4 d-none">
                                    <div class="form-group">
                                        <label for="repayment_frequency"
                                            class="control-label">{{trans_choice('loan::general.repayment_frequency',1)}}</label>
                                        <input type="text" name="repayment_frequency"
                                            id="repayment_frequency" v-model="repayment_frequency"
                                            class="form-control @error('repayment_frequency') is-invalid @enderror numeric"
                                            required readonly>
                                        @error('repayment_frequency')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 d-none">
                                    <div class="form-group">
                                        <label for="repayment_frequency_type"
                                            class="control-label">{{trans_choice('loan::general.type',1)}}</label>
                                        <select class="form-control  @error('repayment_frequency_type') is-invalid @enderror"
                                                name="repayment_frequency_type"
                                                v-model="repayment_frequency_type" id="repayment_frequency_type"
                                                required readonly>
                                            <option value=""></option>
                                            <option value="days">{{trans_choice('loan::general.day',2)}}</option>
                                            <option value="weeks">{{trans_choice('loan::general.week',2)}}</option>
                                            <option value="months">{{trans_choice('loan::general.month',2)}}</option>
                                        </select>
                                        @error('repayment_frequency_type')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row gy-4">
                            <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="loan_officer_id"
                                            class="control-label">{{trans_choice('loan::general.officer',1)}}</label>
                                        <v-select label="full_name" :options="users"
                                                :reduce="user => user.id"
                                                v-model="loan_officer_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!loan_officer_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="loan_officer_id"
                                            v-model="loan_officer_id">
                                        @error('loan_officer_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="expected_disbursement_date"
                                            class="control-label">ថ្ងៃចុះកិច្ចសន្យា</label>
                                        <flat-pickr
                                                v-model="expected_disbursement_date"
                                                class="form-control  @error('expected_disbursement_date') is-invalid @enderror"
                                                name="expected_disbursement_date" id="expected_disbursement_date" required>
                                        </flat-pickr>
                                        @error('expected_disbursement_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="expected_first_payment_date"
                                            class="control-label">ថ្ងៃបង់ប្រាក់លើកទី១</label>
                                        <flat-pickr
                                                v-model="expected_first_payment_date"
                                                class="form-control  @error('expected_first_payment_date') is-invalid @enderror"
                                                name="expected_first_payment_date" id="expected_first_payment_date"
                                                required>
                                        </flat-pickr>
                                        @error('expected_first_payment_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div v-if="fix_payment_day==1 && repayment_frequency_type=='weeks' && repayment_frequency==2" class="col-md-2">
                                    <div class="form-group">
                                        <label for="second_payment_date"
                                            class="control-label">{{trans_choice('loan::general.second_payment_date',1)}}</label>
                                        <flat-pickr
                                                v-model="second_payment_date"
                                                class="form-control  @error('second_payment_date') is-invalid @enderror"
                                                name="second_payment_date" id="second_payment_date"
                                                required>
                                        </flat-pickr>
                                        @error('second_payment_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                           
                            @foreach($custom_fields as $custom_field)
                                <?php
                                $field = custom_field_build_form_field($custom_field);
                                ?>
                                <div class="row gy-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            @if($custom_field->type=='radio')
                                                <label class="control-label"
                                                    for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                                {!! $field['html'] !!}
                                            @else
                                                <label class="control-label"
                                                    for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                                {!! $field['html'] !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!-- <h3>{{trans_choice('core::general.setting',2)}}</h3> -->
                            
                            <!-- <h3>{{trans_choice('loan::general.charge',2)}}</h3> -->
                            <table class="table table-bordered d-none">
                                <thead>
                                <tr style="font-size:12px;">
                                    <th>{{trans_choice('core::general.charge_name',1)}}</th>
                                    <th>{{trans_choice('core::general.type',1)}}</th>
                                    <th>{{trans_choice('core::general.charge_percentage',1)}} ឬ ជាទឹកប្រាក់</th>
                                    <th>{{trans_choice('loan::general.collected_on',1)}}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="charges_table_body">
                                <tr style="font-size:12px;" v-for="(charge,index) in selected_charges" v-bind:id="charge.charge.id">
                                    <td>@{{ charge.charge.name }}</td>
                                    <td>
                                        <span v-if="charge.charge.loan_charge_option_id==1">{{trans_choice('loan::general.flat', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==2">{{trans_choice('loan::general.principal_due_on_installment', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==3">{{trans_choice('loan::general.principal_interest_due_on_installment', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==4">{{trans_choice('loan::general.interest_due_on_installment', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==5">{{trans_choice('loan::general.total_outstanding_loan_principal', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==6">{{trans_choice('loan::general.percentage_of_original_loan_principal_per_installment', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==7">{{trans_choice('loan::general.original_loan_principal', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_option_id==8">@{{ charge.charge.name }}</span>
                                    </td>
                                    <td>
                                    <span v-if="charge.charge.allow_override=='0'">
                                        <input v-bind:name="'charges['+charge.charge.id+']'" type="hidden"
                                            v-bind:value="charge.charge.amount" step='any'>
                                        @{{ charge.charge.amount }}
                                    </span>
                                        <span v-if="charge.charge.allow_override=='1'">
                                        <input v-bind:name="'charges['+charge.charge.id+']'" type="number"
                                            class="form-control numeric" step='any' v-bind:value="charge.charge.amount" required>
                                    </span>
                                    </td>
                                    <td>
                                        <span v-if="charge.charge.loan_charge_type_id==1">{{trans_choice('loan::general.disbursement', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==2">{{trans_choice('loan::general.specified_due_date', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==3">{{trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==4">{{trans_choice('loan::general.overdue', 1) . ' ' . trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==5">{{trans_choice('loan::general.disbursement_paid_with_repayment', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==6">{{trans_choice('loan::general.loan_rescheduling_fee', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==7">{{trans_choice('loan::general.overdue_on_loan_maturity', 1)}}</span>
                                        <span v-if="charge.charge.loan_charge_type_id==8">{{trans_choice('loan::general.last_installment_fee', 1)}}</span>

                                    </td>
                                    <td><button v-on:click="remove_charge" v-bind:data-id="index">Remove</button></td>
                                </tr>
                                </tbody>
                            </table>
                            <div class="row gy-4 d-none">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="loan_charges"
                                            class="control-label">{{trans_choice('loan::general.charge',2)}}</label>
                                        <select class="form-control @error('loan_charges') is-invalid @enderror"
                                                name="loan_charges"
                                                id="loan_charges" v-model="selected_charge">
                                            <option value=""></option>
                                            <option v-for="(charge,index) in loan_product_charges" v-bind:value="index">
                                                @{{charge.charge.name }}
                                            </option>
                                        </select>
                                        @error('loan_charges')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label"></label>
                                    <button type="button" v-on:click="add_charge"
                                            class="btn btn-info"
                                            style="margin-top:20px">{{trans_choice('core::general.add',1)}} </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <span style="color:red;font-weight:bold">សូមធ្វើការ Close គណនីនេះជាមុនសិន ទើបអាចបង្កើតកម្ចីថ្មីបាន! សូមអរគុណ។</span>
                    </div>
                </div>
                <div class="card-footer border-top " v-if="check_loan_close==0">
                    <button type="submit"
                        class="btn btn-primary  float-right @if(Auth()->user()->eod_enable==1) isDisabled @endif">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div>
        </form>
       
        <div class="modal fade" id='myModal' aria-labelledby="gridSystemModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="gridSystemModalLabel"></h4>
                    </div>
                    <div class="modal-body">
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="group_code"
                                        class="control-label">{{trans_choice('loan::general.group_code',1)}}</label>
                                    <input type="number" name="group_code"
                                            id="group_code"
                                            class="form-control @error('group_code') is-invalid @enderror numeric"
                                            v-model="group_code" required readonly>
                                    @error('group_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>                        
                        </div>
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="group_name_en"
                                        class="control-label">{{trans_choice('loan::general.group_name_en',1)}}</label>
                                    <input type="text" name="group_name_en"
                                            id="group_name_en"
                                            class="form-control @error('group_name_en') is-invalid @enderror"
                                            v-model="group_name_en" required>
                                    @error('group_name_en')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>  
                        </div>
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="cycle"
                                        class="control-label">{{trans_choice('loan::general.group_name_kh',1)}}</label>
                                    <input type="text" name="group_name_kh"
                                            id="group_name_kh"
                                            class="form-control @error('group_name_kh') is-invalid @enderror"
                                            v-model="group_name_kh" required>
                                    @error('group_name_kh')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>  
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" @click="create_group()">{{trans_choice('core::general.save',1)}}</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
    </section>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                stage: 1,
                term_loan_type_id: "{{old('term_loan_type_id',2)}}",
                client_type: "{{old('client_type','client')}}",
                currency_id: parseInt("{{old('currency_id',1)}}"),
                loan_product: "{{old('loan_product')}}",
                loan_product_id: parseInt("{{old('loan_product_id')}}"),
                repayment_frequency_type_id: "{{old('repayment_frequency_type_id','months')}}",
                client_id: parseInt("{{old('client_id')}}"),               
                principal_frequency: 1,
                group_id: parseInt("{{old('group_id')}}"),
                group_name_en: "{{old('group_name_en')}}",
                group_name_kh: "{{old('group_name_kh')}}",
                group_code: "{{old('group_code')}}",                
                applied_amount: "{{old('applied_amount')}}",
                loan_term: parseInt("{{old('loan_term')}}"),
                repayment_frequency: "{{old('repayment_frequency')}}",
                principal_redue: 0,
                repayment_frequency_type: "{{old('repayment_frequency_type')}}",
                fund_id: parseInt("{{old('fund_id')}}"),
                cycle:parseInt("{{old('cycle')}}"),
                client_id_group:parseInt("{{old('client_id_group')}}"),
                interest_rate: "{{old('interest_rate')}}",
                expected_disbursement_date: "{{old('expected_disbursement_date',date("Y-m-d"))}}",
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),                
                expected_first_payment_date: "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addMonths(1)->format("Y-m-d"))}}",
                second_payment_date: "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addMonths(2)->format("Y-m-d"))}}",
                loan_purpose_id: parseInt("{{old('loan_purpose_id')}}"),
                loan_charges: loan_charges,
                currencies: {!! json_encode($currencies) !!},
                loan_product_charges: [],
                loan_products: loan_products,
                repayment_frequency_types: {!! json_encode($repayment_frequency_types) !!},
                clients: clients,
                funds: funds,
                product_type: {!! json_encode($product_type) !!},
                loan_purposes: loan_purposes,
                users: users,
                product_type_name:"{{old('product_type_name','Annuity')}}", 
                LoanGroup: LoanGroup,
                selected_charge: "",
                selected_charges: [],
                check_loan_close: 0,
                repayment_frequency_type_name: "",
                paid_onlyint: "",
                termloantype:term_loan_type,
                add_show_dialog: false,
                fix_payment_day: 0,
                interest_rate_display: '',
            },
            created: function () {                
            },
            watch: {
                applied_amount: function(newValue) {
                const result = newValue.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.applied_amount = result);
                }
            },
            computed: {
                repayment_frequencytype:function(){                    
                    return this.loan_products.filter(item => {
                        if (this.loan_product_id == item.id) {
                            return true;
                        }
                        return false; 
                    })                   
                },
                loanProductFitter:function(){
                    alert(this.currency_id);
                    return this.loan_products.filter(item => {
                        if (this.currency_id == item.currency_id && this.term_loan_type_id == item.term_type) {
                            return true;
                        }
                        return false; 
                    })
                }, 
                               
                loanProductFitter:function(){                
                    return this.loan_products.filter(item => {                        
                        if (this.term_loan_type_id == item.term_type && this.currency_id == item.currency_id && this.repayment_frequency_type_id == item.repayment_frequency_type) {
                            
                            return true;
                        }
                        return false; 
                    })
                },
                loanProductFitter:function(){                
                    return this.loan_products.filter(item => {    
                        if(item.repayment_frequency==2 && this.repayment_frequency_type_id=="2weeks")
                        {
                            if (this.term_loan_type_id == item.term_type && this.currency_id == item.currency_id && item.repayment_frequency==2 && this.repayment_frequency_type_id=="2weeks" && this.product_type_name==item.product_type) {
                            
                            return true;
                        }
                        }else{
                            if (item.repayment_frequency==1 && this.term_loan_type_id == item.term_type && this.currency_id == item.currency_id && this.repayment_frequency_type_id == item.repayment_frequency_type && this.product_type_name==item.product_type) {
                            
                                return true;
                            }
                        }
                                                
                        
                        return false; 
                    })
                },
                
            },
            methods: {               
                add_charge(event) {
                    this.selected_charges.push(this.loan_product_charges[this.selected_charge]);
                    //delete charges[this.selected_charge];
                    this.selected_charge = "";
                },                
                remove_charge(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_charges.splice(id, 1);
                    //charges.push(original_charges[id]);
                },
                change_loan_product() {
                    if (this.loan_product_id != "") {
                        this.loan_products.forEach(item => {
                            if (item.id == this.loan_product_id) {
                                this.loan_product = item;
                                this.applied_amount = this.loan_product.default_principal.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                this.applied_amount = this.loan_product.default_principal;
                                this.loan_term = this.loan_product.default_loan_term;
                                this.repayment_frequency = this.loan_product.repayment_frequency;
                                this.repayment_frequency_type = this.loan_product.repayment_frequency_type;
                                if(this.repayment_frequency_type=='days'){
                                   this.expected_first_payment_date= "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addDays(1)->format("Y-m-d"))}}";
                                   this.second_payment_date="{{old('second_payment_date',\Illuminate\Support\Carbon::today()->addDays(2)->format("Y-m-d"))}}";
                                }else if(this.repayment_frequency_type=='weeks'){
                                   if(this.repayment_frequency == 2){
                                        this.expected_first_payment_date= "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addDays(14)->format("Y-m-d"))}}";
                                        this.second_payment_date="{{old('second_payment_date',\Illuminate\Support\Carbon::today()->addDays(28)->format("Y-m-d"))}}";
                                    }else if(this.repayment_frequency == 1){
                                        this.expected_first_payment_date= "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addDays(7)->format("Y-m-d"))}}";
                                        this.second_payment_date="{{old('second_payment_date',\Illuminate\Support\Carbon::today()->addDays(14)->format("Y-m-d"))}}";
                                    }                                   
                                }
                                else if(this.repayment_frequency_type=='months'){
                                   this.expected_first_payment_date= "{{old('expected_first_payment_date',\Illuminate\Support\Carbon::today()->addMonths(1)->format("Y-m-d"))}}";
                                   this.second_payment_date="{{old('second_payment_date',\Illuminate\Support\Carbon::today()->addMonths(2)->format("Y-m-d"))}}";
                                }
                                this.fund_id = this.loan_product.fund_id;
                                this.paid_onlyint = this.loan_product.paid_onlyint;
                                if(this.paid_onlyint=="true"){
                                    this.principal_frequency = this.loan_term;
                                }else{
                                    this.principal_frequency = 1;
                                }
                                this.fix_payment_day = this.loan_product.fix_payment_day;
                                this.interest_rate = this.loan_product.default_interest_rate;
                                this.loan_product_charges = this.loan_product.charges;
                                this.is_interest_rate();
                            }
                        })
                    }
                },
                change_loantearm() {
                    if(this.paid_onlyint=="true"){
                        this.principal_frequency = this.loan_term;
                    }
                },
                change_client() {
                    this.loan_officer_id = "";
                    if (this.client_id != "") {
                            axios.get('get_loancycle/'+this.client_id)
                            .then((response)=>{
                                this.cycle = response.data.is_cycle;
                                this.check_loan_close = response.data.is_closed;
                            })                            
                        this.clients.forEach(item => {
                            if (item.id == this.client_id) {
                                this.loan_officer_id = item.loan_officer_id;
                            }
                        })
                    }
                    axios.get('get_group_referance')
                    .then((response)=>{
                        this.group_code = response.data;                                
                    });
                }, 
                is_interest_rate(){
                    if(this.repayment_frequency_type == 'days'){
                        this.interest_rate_display = 'ប្រចាំថ្ងៃ';
                    }else if(this.repayment_frequency==1 && this.repayment_frequency_type == 'weeks'){
                        this.interest_rate_display = 'ប្រចាំសប្ដាហ៍';
                    }else if(this.repayment_frequency==2 && this.repayment_frequency_type == 'weeks'){
                        this.interest_rate_display = 'ប្រចាំ ២សប្ដាហ៍';
                    }else{
                        this.interest_rate_display = 'ប្រចាំខែ';
                    }
                },
                create_group(event){                    
                    axios.get('add_group?group_name_en='+this.group_name_en+'&group_name_kh='+this.group_name_kh+'&group_code='+this.group_code);
                    $('#myModal').modal('hide');
                    this.group_name_en = '';
                    this.group_name_kh = '';
                    axios.get('getGroupName')
                    .then((response)=>{
                        this.LoanGroup = response.data;                                
                    });                    
                },
                add_group(event){   
                    axios.get('get_group_referance')
                    .then((response)=>{
                        this.group_code = response.data;                                
                    });
                    $('#myModal').modal('show');
                },
            }
        });
    </script>
@endsection