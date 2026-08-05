@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        បង្កើតប្រតិបត្ដិការសង់ត្រឡប់អតិថិជនខ្មៅ (Written off)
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
        <form method="post" action="{{url('accounting/repayment_loan/writtenoff_store')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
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
                        <div class="col-md-4">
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="TotalRequiredToClose"
                                       class="control-label">ទឹកប្រាក់កាត់ចេញពីបញ្ចីរ(Balance WO)</label>
                                <input type="text" name="TotalRequiredToClose" v-model="TotalRequiredToClose"
                                       id="TotalRequiredToClose"
                                       class="form-control numeric @error('TotalRequiredToClose') is-invalid @enderror" readonly>
                                @error('TotalRequiredToClose')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>                
                        <div class="col-md-2">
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="amount"
                                       class="control-label">ទឹកប្រាក់ទទួលពីអតិថិជន</label>
                                <input type="number" name="amount" v-model="amount"
                                       id="amount"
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
                                <label for="penalties_amount"
                                       class="control-label">ប្រាក់ពិន័យ</label>
                                <input type="text" name="penalties_amount" v-model="penalties_amount"
                                       id="penalties_amount"
                                       class="form-control numeric @error('penalties_amount') is-invalid @enderror" required>
                                @error('penalties_amount')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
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
            </div><!-- .card-preview -->
           
        </form>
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
                amount: "{{old('amount')}}",
                reference: "{{old('reference')}}",
                users_id: parseInt("{{old('users_id')}}"),
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: parseInt("{{old('payment_type_id',1)}}"),
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                total_amount: 0,
                penalties_amount: 0,
                notes: "{{old('notes')}}",
                clients: clients,
                description: '',
                users: users,
                chart_of_accounts: chart_of_accounts,
                TotalRequiredToClose: 0,
            },
            methods: {                
                AmountDue() {
                    if (this.client_id != "") {
                        axios.get('getAmountDueWO/'+this.client_id)
                     .then((response)=>{                 
                       this.total_amount = response.data.total_written_off_amt;
                       this.users_id = parseInt(response.data.loan_officer);
                     });
                     axios.get('getTotalRequiredToCloseWO/'+this.client_id)
                     .then((response)=>{                      
                       this.TotalRequiredToClose = response.data.total_writtenoff;
                     });
                    }
                },
            },
        })
    </script>
@endsection
