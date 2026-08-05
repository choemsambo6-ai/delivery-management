@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
<style>
    fieldset
{
  background-color:#CCC;
  width:100%;
  padding:16px;	
}
.legend1
{
  margin-bottom:0px;
  margin-left:16px;
}
.preload{
  position: absolute;
  margin:0;
  top: 50%;
  margin-right:-50%;
  transform:translate(-50%,-50%);
  left: 50%;
  z-index: 10;  
  height:100%;
}
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        បង្កើតប្រតិបត្ដិការ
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
                                    href="{{url('accounting/journal_entry')}}">ប្រតិបត្ដិការសង់ត្រឡប់</a>
                        </li>
                        <li class="breadcrumb-item active">បង្កើតប្រតិបត្ដិការ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    
    <section class="content" id="app">
       <div class="row">
            <div class="col-sm-8">
                <form method="post" action="{{url('accounting/repayment_loan/store')}}">
                    {{csrf_field()}}
                    <div class="card card-bordered card-preview">
                        <div class="card-body">                   
                            <div class="row gy-12">
                            <div class="preload" v-if="is_load==true">
                                <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px" />
                            </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="payment_type_id"
                                            class="control-label">បង់ប្រាក់តាមរយៈ</label>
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date"
                                            class="control-label">{{trans_choice('core::general.date',1)}}</label>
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="client_id"
                                            class="control-label">{{trans_choice('client::general.client',1)}}</label>
                                        <v-select label="names" :options="clients"
                                                :reduce="client => client.id"
                                                
                                                v-on:input="AmountDue"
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
                                </div> 
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date"
                                            class="control-label">គណនី</label>
                                        <input type="text" v-model="account_number" class="form-control" readonly>
                                    </div>
                                </div>              
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="total_amount"
                                            class="control-label">ទឹកប្រាក់ត្រូវបង់</label>
                                        <input type="text" name="total_amount" v-model="total_amount"
                                            id="total_amount"
                                            class="form-control numeric @error('total_amount') is-invalid @enderror" readonly>
                                        @error('total_amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>  
                                
                                <div class="col-md-6">    
                                    <div class="card card-body">       
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="amount"
                                                    class="control-label">ទឹកប្រាក់ទទួលពីអតិថិជន (លុយខ្មែរ)</label>
                                                <input type="number" name="amount_kh" v-model="amount_kh"
                                                    id="amount_kh"
                                                    class="form-control numeric @error('amount_kh') is-invalid @enderror" step='any' required>
                                                @error('amount_kh')
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="penalties_amount_kh"
                                                        class="control-label">ប្រាក់ពិន័យ (លុយខ្មែរ)</label>
                                                    <input type="text" name="penalties_amount_kh" v-model="penalties_amount_kh"
                                                        id="penalties_amount_kh"
                                                        class="form-control numeric @error('penalties_amount_kh') is-invalid @enderror" step='any' required>
                                                    @error('penalties_amount')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                    </div>
                                </div>
                                <div class="col-md-6">                           
                                    <div class="card card-body">                                
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="amount_usd"
                                                    class="control-label">ទឹកប្រាក់ទទួលពីអតិថិជន (លុយដុល្លារ)</label>
                                                <input type="number" name="amount_usd" v-model="amount_usd"
                                                    id="amount_usd"
                                                    class="form-control numeric @error('amount_usd') is-invalid @enderror" step='any' required>
                                                @error('amount')
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="penalties_amount_usd"
                                                    class="control-label">ប្រាក់ពិន័យ (លុយដុល្លារ)</label>
                                                <input type="text" name="penalties_amount_usd" v-model="penalties_amount_usd"
                                                    id="penalties_amount_usd"
                                                    class="form-control numeric @error('penalties_amount_usd') is-invalid @enderror" step='any' required>
                                                @error('penalties_amount_usd')
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="col-md-6" style="padding:10px;">
                                    <div class="form-group">
                                        <label for="receipt"
                                            class="control-label">លេខបណ្ណទទួលប្រាក់</label>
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
                                <div class="col-md-6" style="padding:10px;">
                                    <div class="form-group">
                                        <label for="description"
                                            class="control-label">ឈ្មោះមន្ដ្រីឥណទាន</label>
                                        <v-select label="name" :options="users"
                                                :reduce="user => user.id"                                         
                                                v-model="users_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                    autocomplete="off"
                                                    class="vs__search @error('users_id') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    v-bind:required="!users_id"                                          
                                                    v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="users_id"
                                            v-model="users_id">
                                        @error('users_id')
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
                    </div>
                </form>
            </div>
            <div class="col-md-4">
                <table class="table table-striped table-bordered">
                    <tr >
                        <th colspan="3" style="width:120px;border:none">ប្រតិបត្ដិការបង់ផ្ដាច់អតិថិជន</th>
                    </tr>
                    <tr>
                        <th >មន្ដ្រីឥណទាន</th>
                        <th colspan="2">
                            <input type="text"  v-model="coname" class="form-control numeric @error('loanofficer') is-invalid @enderror" readonly>
                        </th>
                    </tr>
                    <tr >
                        <th>ទឹកប្រាក់ត្រូវបង់ផ្ដាច់សរុប</th>
                        <th>
                            <input type="text" name="TotalRequiredToClose" v-model="TotalRequiredToClose"id="TotalRequiredToClose"class="form-control numeric @error('TotalRequiredToClose') is-invalid @enderror" readonly>
                            @error('TotalRequiredToClose')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </th>
                        
                        <th style="text-align:right">
                            <a href="#" data-toggle="modal" data-target="#waive_totalamount"
                                class="btn btn-primary btn-xs">
                                Change All
                            </a>
                        </th>
                    </tr>
                    <tr>
                        <th>ប្រាក់ដើម</th>
                        <th  colspan="2">
                            <input type="text" v-model="principal" style="width:120px;border:none"  class="form-control numeric @error('total_penalty') is-invalid @enderror" readonly>
                        </th>
                    </tr>
                    <tr>
                        <th>ការប្រាក់</th>
                        <th><input type="text" v-model="interest" style="width:120px;border:none"  class="form-control numeric @error('total_penalty') is-invalid @enderror" readonly></th>
                        <th style="text-align:right">
                            <a href="#" data-toggle="modal" data-target="#waive_interest_modal"
                                class="btn btn-primary btn-xs">
                                {{ trans_choice('loan::general.waive',1) }} Interest
                            </a>
                        </th>
                    </tr>
                    <tr>
                        <th>សេវាផ្សេងៗ</th>
                        <th> 
                            <input type="text" v-model="fees" style="width:120px;border:none" class="form-control numeric @error('total_penalty') is-invalid @enderror" readonly>

                        </th>
                        <th style="text-align:right">
                            <a href="#" data-toggle="modal" data-target="#waive_Fee_modal"
                                class="btn btn-primary btn-xs">
                                {{ trans_choice('loan::general.waive',1) }} Fee
                            </a>
                        </th>
                    </tr>
                    <tr>
                        <th>ប្រាក់ពិន័យ</th>
                        <th>
                            <input type="text" name="total_penalty" v-model="total_penalty"
                                    id="total_penalty"
                                    class="form-control numeric @error('total_penalty') is-invalid @enderror" readonly>
                                @error('total_penalty')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </th>
                        <th style="text-align:right">
                            <a href="#" data-toggle="modal" data-target="#waive_penalty_modal"
                                class="btn btn-primary btn-xs">
                                {{ trans_choice('loan::general.waive',1) }} Penalty
                            </a>
                           
                        </th>
                    </tr>
                </table>
            </div>
            
            <div class="modal fade" id="waive_totalamount">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Payoff Charge All</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                        </div>
                        <form method="post"
                            action="{{ url('accounting/repayment_loan/waive_payoff') }}">
                            {{csrf_field()}}
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="date"
                                            class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                    <flat-pickr
                                            class="form-control  @error('date') is-invalid @enderror"
                                            name="date" value="{{date("Y-m-d")}}"
                                            id="date" required>
                                    </flat-pickr>
                                </div>
                                <div class="form-group">
                                    <label for="waived_amount_payoff"
                                            class="control-label">Payoff Charge%</label>
                                    <input type="number" name="waived_amount_payoff"
                                            class="form-control numeric"
                                            value="" required=""                                        
                                            id="waived_amount_payoff" step='any'>
                                        <input type="hidden" name="loan_id" v-model="loan_id">
                                </div>
                                <div class="form-group">
                                    <label for="description"
                                            class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                    <textarea name="description"
                                                class="form-control"
                                                id="description"
                                                rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-default pull-left"
                                        data-dismiss="modal">
                                    {{ trans_choice('core::general.close',1) }}
                                </button>
                                <button type="submit"
                                        class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="waive_interest_modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">លើកលែងការប្រាក់</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                        </div>
                        <form method="post"
                            action="{{ url('accounting/repayment_loan/waive_interest') }}">
                            {{csrf_field()}}
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="date"
                                            class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                    <flat-pickr
                                            class="form-control  @error('date') is-invalid @enderror"
                                            name="date" value="{{date("Y-m-d")}}"
                                            id="date" required>
                                    </flat-pickr>
                                </div>
                                <div class="form-group">
                                    <label for="interest_waived_amount"
                                            class="control-label">ការប្រាក់ត្រូវលើកលែង</label>
                                    <input type="number" name="interest_waived_amount"
                                            class="form-control numeric"
                                            value="" required=""                                        
                                            id="interest_waived_amount" step='any'>
                                        <input type="hidden" name="loan_id" v-model="loan_id">
                                </div>
                                <div class="form-group">
                                    <label for="description"
                                            class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                    <textarea name="description"
                                                class="form-control"
                                                id="description"
                                                rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-default pull-left"
                                        data-dismiss="modal">
                                    {{ trans_choice('core::general.close',1) }}
                                </button>
                                <button type="submit"
                                        class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="waive_Fee_modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">លើកលែងសេវារដ្ឋបាល</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                        </div>
                        <form method="post"
                            action="{{ url('accounting/repayment_loan/waive_fee') }}">
                            {{csrf_field()}}
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="date"
                                            class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                    <flat-pickr
                                            class="form-control  @error('date') is-invalid @enderror"
                                            name="date" value="{{date("Y-m-d")}}"
                                            id="date" required>
                                    </flat-pickr>
                                </div>
                                <div class="form-group">
                                    <label for="fee_waived_amount"
                                            class="control-label">សេវារដ្ឋបាលត្រូវលើកលែង</label>
                                    <input type="number" name="fee_waived_amount"
                                            class="form-control numeric"
                                            value="" required=""                                        
                                            id="fee_waived_amount" step='any'>
                                        <input type="hidden" name="loan_id" v-model="loan_id">
                                </div>
                                <div class="form-group">
                                    <label for="description"
                                            class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                    <textarea name="description"
                                                class="form-control"
                                                id="description"
                                                rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-default pull-left"
                                        data-dismiss="modal">
                                    {{ trans_choice('core::general.close',1) }}
                                </button>
                                <button type="submit"
                                        class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="waive_penalty_modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">លើកលែងប្រាក់ពិន័យ</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span></button>
                        </div>
                        <form method="post"
                            action="{{ url('accounting/repayment_loan/waive_penalty') }}">
                            {{csrf_field()}}
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="date"
                                            class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                    <flat-pickr
                                            class="form-control  @error('date') is-invalid @enderror"
                                            name="date" value="{{date("Y-m-d")}}"
                                            id="date" required>
                                    </flat-pickr>
                                </div>
                                <div class="form-group">
                                    <label for="fee_waived_amount"
                                            class="control-label">ប្រាក់ពិន័យត្រូវលើកលែង</label>
                                    <input type="number" name="fee_waived_amount"
                                            class="form-control numeric"
                                            value="" required=""                                        
                                            id="fee_waived_amount" step='any'>
                                        <input type="hidden" name="loan_id" v-model="loan_id">
                                </div>
                                <div class="form-group">
                                    <label for="description"
                                            class="control-label">{{ trans_choice('core::general.note',2) }}</label>
                                    <textarea name="description"
                                                class="form-control"
                                                id="description"
                                                rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-default pull-left"
                                        data-dismiss="modal">
                                    {{ trans_choice('core::general.close',1) }}
                                </button>
                                <button type="submit"
                                        class="btn btn-primary">{{ trans_choice('core::general.save',1) }}</button>
                            </div>
                        </form>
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
                branch_id: "{{old('branch_id',1)}}",
                currency_id: "{{old('currency_id',2)}}",
                debit: "{{old('debit')}}",
                client_id: parseInt("{{old('client_id')}}"),
                credit: "{{old('credit')}}",
                amount_usd: "{{old('amount_usd',0)}}",
                amount_kh: "{{old('amount_kh',0)}}",
                reference: "{{old('reference')}}",
                users_id: parseInt("{{old('users_id')}}"),
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: parseInt("{{old('payment_type_id',1)}}"),
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                loan_id: "{{old('loan_id')}}",
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                total_amount: 0,
                penalties_amount: 0,
                penalties_amount_kh: 0,
                penalties_amount_usd: 0,
                is_load: false,
                total_penalty: 0,
                fees: 0,
                interest: 0,
                principal: 0,
                
                notes: "{{old('notes')}}",
                clients: clients,
                description: '',
                coname:'',
                users: users,
                chart_of_accounts: chart_of_accounts,
                TotalRequiredToClose: 0,
             
              

            },
            methods: {                
                AmountDue() {
                    
             
                    if (this.client_id != "") {
                        this.is_load = true;
                            axios.get('getAmountDue/'+this.client_id)
                        .then((response)=>{                      
                        this.total_amount = response.data.total_due;
                       
                        this.coname = response.data.coname;
                        this.total_penalty = response.data.total_penalty;
                      
                        this.users_id = parseInt(response.data.loan_officer);
                        this.account_number = response.data.account_number;
                        this.is_load = false;
                        });
                        
                    
                        axios.get('getTotalRequiredToClose/'+this.client_id)
                        .then((response)=>{                      
                        this.TotalRequiredToClose = response.data.total_outstanding;
                        this.fees = response.data["fee"];
                        this.loan_id = response.data["loanid"];
                        this.interest = response.data["interest"];
                        this.principal = response.data["printcipal"];
                        
                        this.is_load = false;
                        });
                    
                    }
                },
            },
        })
    </script>
@endsection
