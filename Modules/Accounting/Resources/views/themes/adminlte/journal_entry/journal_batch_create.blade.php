@extends('core::layouts.master')
@section('title')
    {{ trans_choice('accounting::general.journal_entry',1) }}
@endsection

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
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('accounting::general.journal_entry',1) }}

                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>

                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/journal_entry_batch/addCapital')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">{{trans_choice('delivery::general.date',1)}}</label>
                                       @if(Auth::user()->allow_backdate==1)
                                       <flat-pickr
                                                v-model="date"
                                                class="form-control  @error('date') is-invalid @enderror"
                                                name="date" required>
                                        </flat-pickr>
                                       @else
                                       <flat-pickr
                                            v-model="date"
                                            class="form-control  @error('date') is-invalid @enderror"
                                            :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"
                                            name="date" required>
                                        </flat-pickr>
                                       @endif
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>  
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}} </label>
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
                                <label for="amount"
                                       class="control-label">{{trans_choice('accounting::general.amount',1)}}</label>
                                <input type="text" name="amount" v-model="amount"
                                          id="amount"
                                          class="form-control @error('amount') is-invalid @enderror">
                                </input>
                                @error('amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 d-none">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}} (Branch)</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" >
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
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label for="reference"
                                       class="control-label">លេខយោង (Receipt No)</label>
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
                        <div class="col-md-6">
                            <div class="form-group d-none">
                                <label for="debit"
                                       class="control-label">ប្រភេទប្រតិបត្ដិការ (Type of Transaction)</label>
                                        <v-select label="name" :options="transtype"
                                            :reduce="transtypes => transtypes.id"                                           
                                            v-model="transtype_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('transtype_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-on="events" 
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="transtype_id"
                                        v-model="transtype_id">
                                    @error('debit')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror       
                                   
                            </div>
                        </div>

                        <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label for="payment_type_id"
                                       class="control-label">ប្រភេទបង់ប្រាក់ (Type of Payment)</label>
                                <select class="form-control @error('payment_type_id') is-invalid @enderror"
                                        name="payment_type_id"
                                        id="payment_type_id" v-model="payment_type_id" >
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

                        <!-- <div class="col-md-4">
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
                        </div> -->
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
                        </div> -->
                        <!-- <div class="col-md-4">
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
                        <!-- <div class="col-md-4">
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
                        </div> -->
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
                        <div class="col-md-6 d-none">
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
        <div class="card">
            <table class="table table-striped table-condensed table-hover">
                <tr>
                    <td style="text-align:center">{{trans_choice('core::general.id',1)}}</td>
                    <td>{{trans_choice('accounting::general.transaction',1)}}</td>
                    <td style="text-align:center">{{trans_choice('accounting::general.transaction_amount',1)}} (USD)</td>
                    <td>{{trans_choice('accounting::general.create_by',1)}}</td>
                    <td>{{trans_choice('accounting::general.create_date',1)}}</td>
                    <td style="text-align:center">{{trans_choice('core::general.action',1)}}</td>
                </tr>
                @foreach($journalEntries as $key=>$journalEntry)
                    <tr>
                        <td style="text-align:center">{{$key+1}}</td>
                        <td>{{ $journalEntry->notes }}</td>
                        <td style="text-align:center">$ {{number_format($journalEntry->debit,2)}}</td>
                        <td>{{$journalEntry->created_by->first_name}} {{$journalEntry->created_by->last_name}}</td>
                        <td>{{date('Y-m-d',strtotime($journalEntry->created_at))}}</td>
                        <td style="text-align:center">
                            <a href="{{url('accounting/journal_entry_batch/'.$journalEntry->transaction_number.'/show')}}"
                               class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                @endforeach
            </table>
       
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-4">
                        <div>{{ trans_choice('core::general.page', 1) }} {{ $journalEntries->currentPage() }}
                            {{ trans_choice('core::general.of', 1) }} {{ $journalEntries->lastPage() }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            {{ $journalEntries->links() }}
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>
            </div>
         </div>
    </section>
@endsection
@section('scripts')
    <script>

       var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id:1,
                debit: "{{old('debit')}}",
                credit: "{{old('credit')}}",
                amount: 0 ,
                reference: "{{old('reference')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                transtype_id: 1,
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                transtype: {!! json_encode($transtype) !!},
                supplier: supplier,
                tableRows:['Table Row 1'],
              
                supplier_id: [],
               
                description: [],
                total_qty_dr: [],
                total_qty_cr: [],
                counter:1,
            },
            computed: {
                totalAmountDr() {
                    let total = 0;
                    // Iterate through each row using its index
                    this.tableRows.forEach((row, index) => {
                        // If there's a valid debit account selected for this row, add the corresponding amount
                        if (this.debit_chart_of_account_id[index]) {
                            // Safely convert amount to a number
                            total += Number(this.amount[index] || 0);
                        }
                    });
                    return total;
                },
                totalAmountCr() {
                    let total = 0;
                    // Iterate through each row using its index
                    this.tableRows.forEach((row, index) => {
                        // If there's a valid credit account selected for this row, add the corresponding amount
                        if (this.credit_chart_of_account_id[index]) {
                            total += Number(this.amount[index] || 0);
                        }
                    });
                    return total;
                }
            },
            methods: {
                change_currency(){
                    this.debit = '';
                    this.credit = '';
                    if (this.currency_id != "") {
                        axios.get('get_ChartOfAccount/'+this.currency_id)
                     .then((response)=>{
                      
                       this. credit_chart_of_account_id = response.data.chart_credit[0].id;
                       this. debit_chart_of_account_id = response.data.chart_debit[0].id;
                     })
                    }
                },
                addTableRow: function () { 
                    this.counter++;
                    
                    this.tableRows.push("Table Row "+this.couner);
                    this.supplier_id[this.counter-1]=0;
                },
                deleteRow(index, invoice_product) {
                    var idx = this.tableRows.indexOf(invoice_product);
                    console.log(idx, index);
                    if (idx > -1) {
                        this.tableRows.splice(idx, 1);
                    }
                },
            }
            
        })
                    
    </script>
@endsection
