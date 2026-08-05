@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.disbursement',2)}}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/loan')}}"><i class="fas fa-list"></i> {{trans_choice('loan::general.loan',1)}} {{trans_choice('report::general.report',2)}}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍កាលបរិច្ឆេទផុតកំណត់
                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content" id="app">
        <div class="card">
        
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label"
                                        for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                    <v-select label="name" :options="branches" :reduce="brnach => brnach.id"
                                        v-on:input="getLoanofficer" name="branch_id" v-model="branch_id">
                                        <template #search="{attributes, events}">
                                            <input autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror" v-bind="attributes"
                                                ref="refbranch_id" v-on="events" />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="branch_id" v-model="branch_id">
                                    @error('branch_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2" style="display:none">
                                <div class="form-group">
                                    <label for="currency_id"
                                        class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                    <select class="form-control @error('currency_id') is-invalid @enderror"
                                            name="currency_id"
                                            id="currency_id" required>
                                        
                                        @foreach($currencies as $key)
                                            <option value="{{$key->id}}" @if(2==$key->id) selected @endif>{{$key->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('currency_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label"
                                        for="start_date">កាលបរិច្ឆេទ</label>
                                    <flat-pickr value="{{$start_date}}"
                                                class="form-control  @error('start_date') is-invalid @enderror"
                                                name="start_date" id="start_date" required>
                                    </flat-pickr>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class="control-label" 
                                            for="start_arrear">ចំនួនចាប់ផ្តើម</label>
                                    <input type="number" name="start_arrear" v-model="start_arrear"
                                        id="start_arrear"
                                        class="form-control @error('start_arrear') is-invalid @enderror">
                                    @error('start_arrear')
                                    <span class="invalid-feedback" role="alert">
                                            <char>{{ $message }}</char>
                                        </span>
                                    @enderror
                                </div>
                            </div> 
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class="control-label" 
                                            for="end_arrear">ចំនួនបញ្ចប់</label>
                                    <input type="number" name="end_arrear" v-model="end_arrear"
                                        id="end_arrear"
                                        class="form-control @error('end_arrear') is-invalid @enderror">
                                    @error('end_arrear')
                                    <span class="invalid-feedback" role="alert">
                                            <char>{{ $message }}</char>
                                        </span>
                                    @enderror
                                </div>
                            </div> 

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label"
                                        for="loan_officer_id">{{trans_choice('loan::general.officer',1)}}</label>
                                    <v-select label="name" :options="users"
                                            :reduce="user => user.id"                                       
                                            v-model="selected_loanofficer"
                                        multiple>
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                                    v-bind="attributes"   
                                                    ref="refloan_officer_id"                                             
                                                    v-on="events"
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="loan_officer_id"
                                        v-model="selected_loanofficer">
                                        @error('loan_officer_id')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-2" style="display:none">
                                <div class="form-group">
                                    <label class="control-label"
                                        for="loan_product_id">{{trans_choice('loan::general.product',1)}}</label>
                                    <select class="form-control select2" name="loan_product_id" id="loan_product_id">
                                        <option value="" disabled
                                                selected>{{trans_choice('core::general.select',1)}}</option>
                                        @foreach($loan_products as $key)
                                            <option value="{{$key->id}}"
                                                    @if($loan_product_id==$key->id) selected @endif>{{$key->name}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    <div class="row">
                        <div class="col-md-2">
                            <span class="input-group-btn">
                                <button type="submit"
                                    class="btn bg-olive btn-flat" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($start_date))
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <a href="{{url('report/loan/alert_maturity_installment?download=1&type=excel&&start_date='.$start_date.'&start_arrear='.$start_arrear.'&end_arrear='.$end_arrear.'&branch_id='.$branch_id.'&loan_officer_id='.json_encode($loan_officer_id_array).'&currency_id='.$currency_id.'&loan_product_id='.$loan_product_id.'')}}"
                                            class="dropdown-item">
                                            <i class="fa fa-file-excel"></i> Excel</a>
                                        <a href="{{url('report/loan/alert_maturity_installment?download=1&type=pdf&start_date='.$start_date.'&start_arrear='.$start_arrear.'&end_arrear='.$end_arrear.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id)}}"
                                            class="dropdown-item">
                                            <i class="fa fa-file-pdf"></i> PDF </a>
                  
                                    </div>
                                </div>
                            </div>
                            <!-- <span class="input-group-btn">
                            <a href="{{Request::url()}}"
                                class="btn bg-purple  btn-flat pull-right">{{trans_choice('general.reset',1)}}!</a>
                            </span> -->
                        </div>
                        @endif
                    </div>
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        <?php 
                                        
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
            
        ?>
        @if(!empty($start_date))
            <?php 
              
                if(is_array(json_decode($loan_officer_id_arrays))==true)
                {
                        $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')   
                        ->where('loans.branch_id',$_GET['branch_id']) 
                        ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                            $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                        })    
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                        ->distinct()->get();
                }
                else {
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')
                        ->where('loans.branch_id',$_GET['branch_id']) 
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                        ->distinct()->get();
                        
                }
                
            ?>
            <div class="card">
                <div class="card-body table-responsive p-0">
                @foreach($officer_list as $offi)   
                   
                    <table class="table table-bordered table-striped table-condensed table-hover">
                        <thead>
                        <tr>
                            <th colspan="5" >
                            <span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }} </br>
                            សាខា៖ {{ get_branchName($_GET['branch_id'])->name_kh }}
                            </th>
                           
                            <th colspan="4">{{trans_choice('core::general.date',1)}}: {{$start_date}}</th>
                            <th colspan="4">Installment: {{$start_arrear}} - {{$end_arrear}}</th>
                        </tr>                       
                        <tr style="background-color: #D1F9FF">
                            <th>ល.រ</th>
                            <th style="white-space: nowrap;">{{trans_choice('client::general.client',1)}}</th>
                            <th style="white-space: nowrap;">{{trans_choice('core::general.mobile',1)}}</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.disbursed',1)}}</th>
                            <th style="white-space: nowrap;">កាលបរិច្ឆេទផុតកំណត់</th>
                            <th style="white-space: nowrap;">Installment</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.principal',1)}}</th>
                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th>
                            <th style="white-space: nowrap;">{{trans_choice('loan::general.fee',2)}}</th>
                            <th style="white-space: nowrap;">ប្រាក់ជំពាក់សរុប</th>                    
                            <th style="white-space: nowrap;">ផ្សេងៗ</th>
                            
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $total_principal = 0;
                        $total_principal_outstanding = 0;
                        $total_principal_overdue = 0;
                        $total_interest = 0;
                        $total_interest_outstanding = 0;
                        $total_interest_overdue = 0;
                        $total_fees = 0;
                        $total_fees_outstanding = 0;
                        $total_fees_overdue = 0;
                        $total_penalties = 0;
                        $total_penalties_outstanding = 0;
                        $total_penalties_overdue = 0;
                        $total_arrears_amount = 0;
                        $principal_outstanding_Waive = 0;
                        $i=1;
                        $datas = DB::select("
                             SELECT
                                CONCAT(c.first_name,' ',c.last_name) AS client,
                                CONCAT(s.first_name,' ',s.last_name) AS loan_officer,
                                c.mobile AS mobile,
                                lr.installment,
                                c.id AS acc,
                                RIGHT(l.account_number, 8) AS account_number,
                                l.disbursed_on_date,
                                l.id AS loan_id,
                                `GetMatDate`(`l`.`id`)AS expected_maturity_date,
                                GetBalAmt(l.id) AS principal,
                                GetIntAmt(l.id) AS interest,
                                GetChangBalAmt(l.id) AS fee,
                                GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS ending_balance
                            FROM loans l 
                            INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                            INNER JOIN clients c ON c.id = l.client_id
                            INNER JOIN branches b ON b.id = l.branch_id
                            INNER JOIN users s ON s.id = l.loan_officer_id
                            WHERE l.`status`='active' AND l.loan_officer_id='$offi->id'  AND lr.installment BETWEEN '".$start_arrear."' AND '".$end_arrear."' AND lr.due_date ='".$start_date."'
                            GROUP BY l.id
                        ");
                        ?>
                        @foreach($datas as $key)
                            <?php
                            $total_principal = $total_principal + ($key->principal);
                            $total_interest = $total_interest + ($key->interest);
                            $total_fees = $total_fees + ($key->fee);
                            ?>
                            
                            <tr style="white-space: nowrap;">
                                <td>{{ $i++}}</td>
                                <td>
                                    {{$key->client}}
                                </td>
                                <td>{{ $key->mobile }}</td>
                                <td>{{ $key->disbursed_on_date }}</td>
                                <td>{{ $key->expected_maturity_date }}</td>
                                <td>{{ $key->installment }}</td>
                                <td>{{ number_format($key->principal,2) }}</td>
                                <td>{{ number_format($key->interest,2) }}</td>
                                <td>{{ number_format($key->fee,2) }}</td>
                                <td>
                                    {{ get_TotalRequiredToClose($key->loan_id) }}
                                </td>
                                <td></td>
                                
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="6"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td>{{number_format($total_principal,2)}}</td>
                            <td>{{number_format($total_interest,2)}}</td>
                            <td>{{number_format($total_fees,2)}}</td>
                            <td>{{number_format($total_principal+$total_interest+$total_fees,2)}}</td>
                            <td></td>
                        </tr>
                        </tfoot>
                    </table>
                @endforeach
                </div>
            </div>
        @endif
        <div class="modal fade" id="confrim_approve_loan_modal">            
            <div class="modal-dialog">
                <div>                   
                    <div  style="text-align:center">  
                        
                        <div class="preload">
                            <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        th {
            white-space: nowrap;
        }
    </style>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],    
                currency_id: parseInt("{{old('currency_id',2)}}"),  
                branches: branches,
                branch_id: parseInt("{{old('branch_id',@$branch_id)}}"),
            },
            methods: {
                getLoanofficer() {
                    axios.get('get_loanofficer/' + this.branch_id)
                        .then((response) => {
                            this.loan_officer_id = '';
                            this.users = response.data;
                        });
                },
            },
        })
    </script>
@endsection