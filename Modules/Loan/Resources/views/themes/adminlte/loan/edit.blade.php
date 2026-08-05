@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.loan',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit',1) }}{{ trans_choice('loan::general.loan',1) }}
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
                                    href="{{url('loan')}}">{{ trans_choice('loan::general.loan',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.loan',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/'.$loan->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">                   
                    <input type="hidden" name="loan_product_id" value="{{$loan_product->id}}"/>
                    <input type="hidden" name="client_id" value="{{$client->id}}"/>
                    <div v-if="stage==1">
                        <!-- <h3>{{trans_choice('loan::general.term',2)}}</h3> -->
                        <div class="row gy-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="applied_amount"
                                           class="control-label">{{trans_choice('loan::general.principal',1)}}</label>
                                    <input type="TEXT" name="applied_amount"
                                           id="applied_amount"
                                           class="form-control @error('applied_amount') is-invalid @enderror numeric"
                                           v-model="applied_amount" required step='any'>
                                    @error('applied_amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="principal_redue"
                                           class="control-label">ទឹកប្រាក់ថយចុះ</label>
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
                            <div class="col-md-2">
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
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="loan_term"
                                           class="control-label">{{trans_choice('loan::general.term',1)}} (Loan Term)</label>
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
                            <div class="col-md-4">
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
                                    <label for="interest_rate"
                                           class="control-label">
                                        {{trans_choice('loan::general.interest',1)}}
                                        % <input type="text" v-model="interest_rate_display" style="border:none;width:30%">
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
                                           required>
                                    @error('interest_rate')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="expected_disbursement_date"
                                           class="control-label">{{trans_choice('loan::general.expected_disbursement_date',1)}}</label>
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="expected_first_payment_date"
                                            class="control-label">{{trans_choice('loan::general.expected_first_payment_date',1)}}</label>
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
                                <div class="col-md-2">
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
                        <div v-if="stage==1">
                            <!-- <h3>{{trans_choice('core::general.setting',2)}}</h3> -->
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
                                        <label for="loan_purpose_id"
                                               class="control-label">{{trans_choice('loan::general.purpose',1)}}</label>
                                        <v-select label="name" :options="loan_purposes"
                                                  :reduce="loan_purpose => loan_purpose.id"
                                                  v-model="loan_purpose_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('loan_purpose_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!loan_purpose_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="loan_purpose_id"
                                               v-model="loan_purpose_id">
                                        @error('loan_purpose_id')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                        @enderror
                                    </div>
                                </div>
                               
                            </div>
                            @foreach($custom_fields as $custom_field)
                                <?php
                                $field = custom_field_build_form_field($custom_field, $loan->id);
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
                        </div>
                        <div v-if="stage==1">
                            <!-- <h3>{{trans_choice('loan::general.charge',2)}}</h3> -->
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>{{trans_choice('core::general.charge_name',1)}}</th>
                                    <th>{{trans_choice('core::general.type',1)}}</th>
                                    <th>{{trans_choice('core::general.charge_percentage',1)}} ឬ ជាទឹកប្រាក់</th>
                                    <th>{{trans_choice('loan::general.collected_on',1)}}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="charges_table_body">
                                <tr v-for="(charge,index) in selected_charges_defualt" v-bind:id="charge.charge.id">
                                    <td>@{{ charge.charge.name }}</td>
                                    <td>@{{ charge.charge.loan_charge_option_id }}</td>
                                    <td>
                                    <span v-if="charge.charge.allow_override=='0'">
                                        <input v-bind:name="'charges['+charge.charge.id+']'" type="hidden"
                                            v-bind:value="charge.amount" type="number" step="any">
                                        @{{ charge.charge.amount }}
                                    </span>
                                            <span v-if="charge.charge.allow_override=='1'">
                                        <input v-bind:name="'charges['+charge.charge.id+']'" type="number" step="any"
                                            class="form-control numeric" v-bind:value="charge.amount" required>
                                    </span>
                                    </td>
                                    <td>@{{ charge.charge.loan_charge_type_id }}</td>
                                    <td><button v-on:click="remove_charge_defualt" v-bind:data-id="index">Remove</button></td>
                                </tr>

                                
                                <tr v-for="(charge,index) in selected_charges" v-bind:id="charge.charge.id">
                                    <td>@{{ charge.charge.name }}</td>
                                    <td>@{{ charge.charge.loan_charge_option_id }}</td>
                                    <td>
                                <span v-if="charge.charge.allow_override=='0'">
                                    <input v-bind:name="'charges['+charge.charge.id+']'" type="hidden"
                                           v-bind:value="charge.charge.amount" type="number" step="any">
                                    @{{ charge.charge.amount }}
                                </span>
                                        <span v-if="charge.charge.allow_override=='1'">
                                    <input v-bind:name="'charges['+charge.charge.id+']'" type="number" step="any"
                                           class="form-control numeric" v-bind:value="charge.charge.amount" required>
                                </span>
                                    </td>
                                    <td>@{{ charge.charge.loan_charge_type_id }}</td>
                                    <td><button v-on:click="remove_charge" v-bind:data-id="index">Remove</button></td>
                                </tr>
                                </tbody>
                            </table>
                            <div class="row gy-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="loan_charges"
                                               class="control-label">{{trans_choice('loan::general.charge',2)}}</label>
                                        <!-- <select class="form-control @error('loan_charges') is-invalid @enderror"
                                                name="loan_charges"
                                                id="loan_charges" v-model="selected_charge">
                                            <option value=""></option>
                                            <option v-for="(charge,index) in loan_product_charges" v-bind:value="index">
                                                @{{charge.charge.name }}
                                            </option>
                                        </select> -->
                                        <v-select label="name" :options="loan_product_charges"
                                                  :reduce="loan_product_charge => loan_product_charge.id"
                                                  v-model="selected_charge">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('loan_charges') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!loan_charges"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="loan_charges"
                                               v-model="loan_charges">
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
                                            style="margin-top:20px">{{trans_choice('core::general.add',1)}} {{trans_choice('core::general.to',1)}} {{trans_choice('loan::general.product',1)}}</button>
                                </div>
                            </div>
                        </div>
                        <div v-if="stage==5">
                            <h3>{{trans_choice('loan::general.overview',1)}}</h3>
                        </div>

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
                stage: 1,
                loan_product: {!! $loan_product !!},                
                applied_amount: "{{old('applied_amount',number_format($loan->applied_amount,0))}}",
                principal_redue: "{{old('principal_redue',$loan->principal_redue)}}",
                principal_frequency: parseInt("{{old('principal_frequency',$loan->principal_frequency)}}"),
                loan_term: "{{old('loan_term',$loan->loan_term)}}",
                repayment_frequency: "{{old('repayment_frequency',$loan->repayment_frequency)}}",
                repayment_frequency_type: "{{old('repayment_frequency_type',$loan->repayment_frequency_type)}}",
                fund_id: parseInt("{{old('fund_id',$loan->fund_id)}}"),
                interest_rate: "{{old('interest_rate',$loan->interest_rate)}}",
                expected_disbursement_date: "{{old('expected_disbursement_date',$loan->expected_disbursement_date)}}",
                loan_officer_id: parseInt("{{old('loan_officer_id',$loan->loan_officer_id)}}"),
                expected_first_payment_date: "{{old('expected_first_payment_date',$loan->expected_first_payment_date)}}",
                second_payment_date: "{{old('expected_first_payment_date',$loan->second_payment_date)}}",                
                loan_purpose_id: parseInt("{{old('loan_purpose_id',$loan->loan_purpose_id)}}"),
                loan_charges: charges,
                funds: funds,
                loan_purposes: loan_purposes,
                selected_charge: "",
                selected_charges_defualt:charges_list,
                selected_charges: [],
                interest_rate_display: "",
                loan_product_charges: loan_product_charges,
                users: users,
                paid_onlyint: "{{old('paid_onlyint',$loan->loan_product->paid_onlyint)}}",
            },
            created: function () {
                this.is_interest_rate();
                //this.loan_charges=charges;
                this.is_interest_rate_display();
            },
            watch: {
                applied_amount: function(newValue) {
                const result = newValue.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.applied_amount = result);
                }
            },
            methods: {
                is_interest_rate(){
                    if(this.repayment_frequency_type == 'days'){
                    this.interest_rate = this.interest_rate/30;
                    }else if(this.repayment_frequency==1 && this.repayment_frequency_type == 'weeks'){
                        this.interest_rate = this.interest_rate/4;
                    }else if(this.repayment_frequency==2 && this.repayment_frequency_type == 'weeks'){
                        this.interest_rate = this.interest_rate/2;
                    }else{
                        this.interest_rate;
                    }
                },
                is_interest_rate_display(){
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
                add_charge(event) {
                    if (this.selected_charge != '') {
                        this.selected_charges.push(original_charges[this.selected_charge]);
                        delete charges[this.selected_charge];
                        this.selected_charge = '';
                    } else {
                        alert('Please select a charge')
                    }
                },
                remove_charge(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_charges.splice(id, 1);
                    //charges.push(original_charges[id]);
                },
                remove_charge_defualt(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_charges_defualt.splice(id, 1);
                    //charges.push(original_charges[id]);
                },
                change_loantearm() {
                  
                    if(this.paid_onlyint=="true"){
                        this.principal_frequency = this.loan_term;
                    }
                },
                onSubmit() {

                }
            }
        });
    </script>
@endsection