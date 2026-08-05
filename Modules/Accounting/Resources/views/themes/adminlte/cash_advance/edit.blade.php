@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>
                        បង្កើតប្រតិបត្ដិការ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">
                                    <i class="fas fa-home"></i>
                                    {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('accounting/cash_advance/index')}}"><i class="fas fa-eye"></i> ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> កែប្រែ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/cash_advance/'.$edit_query->id.'/update')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-sm-3">
                            <label for="branch_id"
                                class="control-label">ឈ្មោះបុគ្គលិក
                            </label>
                            <v-select label="name" :options="create_by"
                                    :reduce="create_by => create_by.id"
                                    v-on:input="getClearAdv"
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="advance_type">{{trans_choice('core::general.type',1)}}</label>
                                <select class="form-control select2" v-model="advance_type" name="advance_type" id="advance_type" required>
                                    <option value="advance" 
                                            selected>Advance</option>
                                    <option value="clear" 
                                            >Clear </option>
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                <flat-pickr
                                        v-model="date"
                                        class="form-control  @error('date') is-invalid @enderror"
                                        name="date" required>
                                </flat-pickr>
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="amount"
                                       class="control-label">ទឹកប្រាក់</label>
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
                        <div class="col-md-3">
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
                       
                        <div class="col-md-3">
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
                <div class="col-md-12" v-if="advance_type=='clear'">
                    <table class="table table-bordered">
                        <tr>
                            <td style="text-align:center">ល.រ</td>
                            <td>ប្រភេទប្រតិបត្ដិការ</td>
                            <td>ទឹកប្រាក់</td>
                           
                        </tr>
                        <tr>
                            <td style="text-align:center">1</td>
                            <td>ទឹកប្រាក់ស្នើរសុំ</td>
                            <td><input type="text" v-model="advanceAmt" style="border:none"> </td>
                        </tr>
                        <tr>
                            <td style="text-align:center">2</td>
                            <td>ទឹកប្រាក់បើកកម្ចីអោយអតិថិជន</td>
                            <td><input type="text" v-model="disbursementAmt" style="border:none"></td>
                        </tr>
                        <tr>
                            <td style="text-align:center">3</td>
                            <td>ទឹកប្រាក់ទទួលបានពីអតិថិជន​(សេវា,ពិន័យ,ការប្រាក់,ប្រាក់ដើម)</td>
                            <td><input type="text" v-model="repaymentAmt" style="border:none"></td>
                        </tr>
                        <tr>
                            <td style="text-align:center">4</td>
                            <td>ទឹកប្រាក់ទទួលបានពីអតិថិជនពេលបើកកម្ចី​(សេវារដ្ធបាល)</td>
                            <td><input type="text" v-model="feeAmt" style="border:none"></td>
                        </tr>
                    </table>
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
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id: parseInt("{{old('currency_id',$edit_query->currency_id)}}"),
                debit: "{{old('debit')}}",
                credit: "{{old('credit')}}",
                amount: "{{old('amount',$edit_query->amount)}}",
                reference: "{{old('reference',$edit_query->reference)}}",
                date: "{{old('date',$edit_query->date)}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt',$edit_query->receipt)}}",
                advance_type: "{{old('advance_type',$edit_query->advance_type)}}",
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes',$edit_query->notes)}}",
                employee_id: parseInt("{{old('employee_id',$edit_query->employee_id)}}"),
                create_by: {!! json_encode($create_by) !!},
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: chart_of_accounts,
                advanceAmt: 0 ,
                disbursementAmt: 0,
                repaymentAmt: 0,
                feeAmt:0,
            },
            methods: {
                change_currency(){
                    this.debit = '';
                    this.credit = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccount/'+this.currency_id)
                     .then((response)=>{
                       this.chart_of_accounts = response.data.ChartOfAccount;
                     })
                    }
                },  
                getClearAdv(){
                    axios.get('get_ClearAdv/'+this.employee_id+'/'+this.date)
                     .then((response)=>{
                       this.advanceAmt = response.data.CashAdv;
                       this.disbursementAmt = response.data.Disb;
                       this.repaymentAmt = response.data.Repay;
                       this.feeAmt = response.data.FeeAmt;
                     })
                }
            }
        })
    </script>
@endsection
