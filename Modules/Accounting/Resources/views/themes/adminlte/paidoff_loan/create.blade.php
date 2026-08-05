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
                        ប្រតិបត្ដិការបង់ផ្ដាច់អតិថិជន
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
                                    href="{{url('accounting/journal_entry')}}">ប្រតិបត្ដិការបង់ផ្ដាច់</a>
                        </li>
                        <li class="breadcrumb-item active">បង់ផ្ដាច់អតិថិជន</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/paid_off_loan/store')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row gy-4">
                                <div class="col-md-2">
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
                                <div class="col-md-2">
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
                                <div class="col-md-8">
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
                                <!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="amount"
                                            class="control-label">ទឹកប្រាក់ទទួលពីអតិថិជន</label>
                                        <input type="text" name="amount" v-model="amount"
                                            id="amount"
                                            class="form-control @error('amount') is-invalid @enderror">
                                        @error('amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div> 

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="penalties_amount"
                                            class="control-label">ប្រាក់ពិន័យ</label>
                                        <input type="text" name="penalties_amount" v-model="penalties_amount"
                                            id="penalties_amount"
                                            class="form-control @error('penalties_amount') is-invalid @enderror">
                                        @error('penalties_amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>  -->

                                <div class="col-md-4">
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="description"
                                            class="control-label">ប្រមូលដោយ</label>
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
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description"
                                            class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                        <textarea type="text" name="description" v-model="description"
                                                id="description"
                                                class="form-control @error('notes') is-invalid @enderror">
                                        </textarea>
                                        @error('description')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>         
                            </div>
                        </div>
                        <div class="col-md-4">
                            <table class="table table-striped table-bordered">
                                <tr>
                                    <th>មន្ដ្រីឥណទាន</th>
                                    <th><input type="text" v-model="loan_officer" style="width:120px;border:none" readonly></th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>ឈ្មោះអតិថិជន</th>
                                    <th><input type="text" v-model="client_name" style="width:120px;border:none" readonly></th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>គណនី</th>
                                    <th><input type="text" v-model="account_number" style="width:120px;border:none" readonly></th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                <th>ទឹកប្រាក់ត្រូវបង់ផ្ដាច់សរុប</th>
                                <th><input type="number" name="TotalRequiredToClose" id="TotalRequiredToClose" v-model="TotalRequiredToClose" style="width:120px;border:none" readonly></th>
                                <th></th>
                                </tr>
                                <tr>
                                <th>ប្រាក់ដើម</th>
                                <th><input type="text" v-model="principal" style="width:120px;border:none" readonly></th>
                                <th></th>
                                </tr>
                                <tr>
                                <th>ការប្រាក់</th>
                                <th><input type="text" v-model="interest" style="width:120px;border:none" readonly></th>
                                <th style="text-align:right">
                                    <a href="#" data-toggle="modal" data-target="#waive_interest_modal"
                                        class="btn btn-primary btn-xs">
                                        {{ trans_choice('loan::general.waive',1) }} Interest
                                    </a>
                                    
                                </th>
                                </tr>
                                <tr>
                                <th>សេវាផ្សេងៗ</th>
                                <th><input type="text" v-model="fees" style="width:120px;border:none" readonly></th>
                                <th style="text-align:right">
                                    <a href="#" data-toggle="modal" data-target="#waive_Fee_modal"
                                        class="btn btn-primary btn-xs">
                                        {{ trans_choice('loan::general.waive',1) }} Fee
                                    </a>
                            </th>
                                </tr>
                                <tr>
                                <th>ប្រាក់ពិន័យ</th>
                                <th><input type="text" v-model="penalties" style="width:120px;border:none" readonly></th>
                                <th style="text-align:right"></th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
           
        </form>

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
                        action="{{ url('accounting/paid_off_loan/waive_interest') }}">
                        {{csrf_field()}}
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="date"
                                        class="control-label">{{ trans_choice('core::general.date',1) }}</label>
                                <flat-pickr
                                        class="form-control  @error('date') is-invalid @enderror"
                                        name="date" value="{{date("Y-m-d")}}"
                                        :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"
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
                        action="{{ url('accounting/paid_off_loan/waive_fee') }}">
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
                amount_usd: "{{old('amount_usd',0)}}",
                amount_kh: "{{old('amount_kh',0)}}",
                client_id: parseInt("{{old('client_id')}}"),
                credit: "{{old('credit')}}",
                amount: "{{old('amount')}}",
                reference: "{{old('reference')}}",
                user_id:parseInt("{{old('user_id')}}"),
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: parseInt("{{old('payment_type_id',1)}}"),
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                total_amount: 0,
                principal: 0,
                fees: 0,
                interest: 0,
                penalties: 0,
                penalties_amount: 0,
                penalties_amount_kh: 0,
                penalties_amount_usd: 0,
                notes: "{{old('notes')}}",
                clients: clients,
                description: '',
                loan_officer: '',
                users: users,
                loan_id: 0,
                client_name: 0,
                chart_of_accounts: chart_of_accounts,
                TotalRequiredToClose: 0,
                users_id: parseInt("{{old('users_id')}}"),
            },
            methods: {                
                AmountDue() {
                    if (this.client_id != "") {
                    //     axios.get('getAmountDue/'+this.client_id)
                    //  .then((response)=>{                      
                    //    this.total_amount = response.data;
                    //  });
                     axios.get('getTotalRequiredToClose/'+this.client_id)
                     .then((response)=>{                      
                       this.principal = response.data["principal"];
                       this.loan_officer = response.data["loan_officer"];
                       this.fees = response.data["fees"];
                       this.interest = response.data["interest"];
                       this.penalties = response.data["penalties"];
                       this.TotalRequiredToClose = response.data["total_outstanding"];
                       this.loan_id = response.data["loan_id"];
                       this.client_name = response.data["client_name"];
                       this.account_number = response.data["account_number"];
                     });
                    }
                },
            },
        })
    </script>
@endsection
