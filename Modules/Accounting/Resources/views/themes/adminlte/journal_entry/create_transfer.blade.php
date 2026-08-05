@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        បង្កើតប្រតិបត្ដិការផ្ទេរប្រាក់ឆ្លង់សាខា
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
                                    href="{{url('accounting/journal_entry')}}">ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active">បន្ថែមប្រតិបត្ដិការ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/journal_entry/storebranchtransfer')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_type_id"
                                       class="control-label">ប្រភេទបង់ប្រាក់</label>
                                <select class="form-control @error('payment_type_id') is-invalid @enderror"
                                        name="payment_type_id"
                                        id="payment_type_id" v-model="payment_type_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($payment_types as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('payment_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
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
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                <flat-pickr
                                        v-model="date"
                                        class="form-control  @error('date') is-invalid @enderror"
                                        :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"
                                        name="date" required>
                                </flat-pickr>
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">សាខាដែលត្រូវផ្ទេរ</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="from_branch_id"
                                        id="from_branch_id" v-model="from_branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('from_branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">សាខាដែលត្រូវទទួល</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="to_branch_id"
                                        id="to_branch_id" v-model="to_branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches_receive as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('to_branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount"
                                       class="control-label" style="margin-top:8px">ទឹកប្រាក់</label>
                                <input type="number" name="amount" v-model="amount"
                                       id="amount"
                                       class="form-control numeric @error('amount') is-invalid @enderror" step='any' required>
                                @error('amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exspance_amount"
                                       class="control-label">សេវាបង់ 
                                       
                                       <input type="radio" v-model="paid_by" name="paid_by" value="1" @click="Charge">
                                        <label for="one">អ្នកផ្ទេរ</label>

                                        <input type="radio" v-model="paid_by" name="paid_by" value="0" @click="Charge">
                                        <label for="two">អ្នកទទួល</label>
                                    </label>
                                <input type="number" name="exspance_amount" :disabled="isDisabled" v-model="exspance_amount"
                                       id="exspance_amount"
                                       class="form-control numeric @error('exspance_amount') is-invalid @enderror" step='any' required>
                                @error('exspance_amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="debit"
                                       class="control-label">{{trans_choice('accounting::general.debit',1)}}</label>
                                        <v-select label="gl_code" :options="chart_of_accounts"
                                            :reduce="chart_of_account => chart_of_account.id"                                           
                                            v-model="debit">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('debit') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!debit"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="debit"
                                        v-model="debit">
                                    @error('debit')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror       
                                   
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="credit"
                                       class="control-label">{{trans_choice('accounting::general.credit',1)}}</label>
                              
                                <v-select label="gl_code" :options="chart_of_accounts"
                                    :reduce="chart_of_account => chart_of_account.id"                                           
                                    v-model="credit">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('credit') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!credit"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="credit"
                                v-model="credit">
                                @error('credit')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        
                      
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reference"
                                       class="control-label">លេខយោង</label>
                                <input type="text" name="reference" v-model="reference"
                                       id="reference"
                                       class="form-control @error('reference') is-invalid @enderror">
                                @error('reference')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="account_number"
                                       class="control-label">{{trans_choice('core::general.account',1)}}#</label>
                                <input type="text" name="account_number" v-model="account_number"
                                       id="account_number"
                                       class="form-control @error('account_number') is-invalid @enderror">
                                @error('account_number')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="routing_code"
                                       class="control-label">{{trans_choice('core::general.routing_code',1)}}</label>
                                <input type="text" name="routing_code" v-model="routing_code"
                                       id="routing_code"
                                       class="form-control @error('routing_code') is-invalid @enderror">
                                @error('routing_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="receipt"
                                       class="control-label">លេខបណ្ណ</label>
                                <input type="text" name="receipt" v-model="receipt"
                                       id="receipt"
                                       class="form-control @error('receipt') is-invalid @enderror">
                                @error('receipt')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="bank_name"
                                       class="control-label">គណនីធានាគា</label>
                                <input type="text" name="bank_name" v-model="bank_name"
                                       id="bank_name"
                                       class="form-control @error('bank_name') is-invalid @enderror">
                                @error('bank_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                <textarea type="text" name="notes" v-model="notes"
                                          id="notes"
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
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
        <style>
            
        </style>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                from_branch_id: "{{old('from_branch_id')}}",
                to_branch_id: "{{old('to_branch_id')}}",
                currency_id: 2,
                // debit: parseInt("{{old('debit',201)}}"),    
                // credit: parseInt("{{old('credit',4)}}"),
                amount: "{{old('amount')}}",
                exspance_amount: "{{old('exspance_amount')}}",
                paid_by: "{{old('paid_by')}}",
                
                reference: "{{old('reference')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: chart_of_accounts,
                checked: true,
                isDisabled: true,
            },
            methods: {
                change_currency(){
                    this.debit = '';
                    this.credit = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccounttransfer/'+this.currency_id)
                     .then((response)=>{
                       this.chart_of_accounts = response.data.ChartOfAccount;
                     })
                    }
                    if(this.currency_id==1){
                        this.debit = parseInt("{{old('debit',652)}}");
                        this.credit= parseInt("{{old('credit',525)}}");
                    }else{
                        this.debit = parseInt("{{old('debit',864)}}");
                        this.credit= parseInt("{{old('credit',4)}}");
                    }
                },  
                Charge() {
                    this.isDisabled = false;
                    this.exspance_amount=0;
                }
            }
        })
    </script>
@endsection
