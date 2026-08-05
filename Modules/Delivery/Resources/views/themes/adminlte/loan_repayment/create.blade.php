@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.repayment',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.repayment',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan/'.$id.'/show')}}">{{ trans_choice('loan::general.loan',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.repayment',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/'.$id.'/repayment/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-12">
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
                                       class="control-label">ទឹកប្រាក់ជំពាក់នៅសល់</label>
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
            </div><!-- .card-preview -->
           
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                amount: "{{old('amount')}}",
                client_id: parseInt("{{old('client_id',$client_id)}}"),
                credit: "{{old('credit')}}",
                amount_usd: "{{old('amount_usd',0)}}",
                amount_kh: "{{old('amount_kh',0)}}",
                reference: "{{old('reference')}}",
                users_id: parseInt("{{old('users_id')}}"),
                date: "{{old('date',date('Y-m-d'))}}",
                payment_type_id: parseInt("{{old('payment_type_id',1)}}"),
                account_number: "{{old('account_number')}}",
                cheque_number: "{{old('cheque_number')}}",
                routing_code: "{{old('routing_code')}}",
                receipt: "{{old('receipt')}}",
                bank_name: "{{old('bank_name')}}",
                description: `{{old('description')}}`,
                total_amount: 0,
                penalties_amount: 0,
                penalties_amount_kh: 0,
                penalties_amount_usd: 0,
                notes: "{{old('notes')}}",
                payment_types: {!! json_encode($payment_types) !!},
                clients: clients,
                users: users,
                TotalRequiredToClose: 0,
            },     
            created: function () {
               this.AmountToClose();
               this.AmountDue();
            },      
            methods: {
                AmountDue() {
                    if (this.client_id != "") {
                        axios.get('getAmountDue/'+this.client_id)
                     .then((response)=>{                      
                       this.total_amount = response.data.total_due;
                       this.users_id = parseInt(response.data.loan_officer);
                     });
                     
                    }
                },
                AmountToClose() {
                    axios.get('getTotalRequiredToClose/'+this.client_id)
                     .then((response)=>{                      
                       this.TotalRequiredToClose = response.data.total_outstanding;
                     });
                },
            }
        });
    </script>
@endsection
