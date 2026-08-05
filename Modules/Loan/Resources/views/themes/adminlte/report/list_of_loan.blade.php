@extends('core::layouts.master')
@section('title')
របាយការណ៍ព័ត៌មានលំអិតតាមអតិថិជន
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>របាយការណ៍ព័ត៌មានលំអិតតាមអតិថិជន
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> របាយការណ៍ព័ត៌មានលំអិតតាមអតិថិជន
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
        <div class="card ">
        
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                    for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <option value="" disabled
                                        selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                        @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>             
                        <div class="col-md-2" style="display:none">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                        <option value="2"
                                            selected>All</option>
                                    <!-- <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option> -->
                                    <!-- @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach -->
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>    
                        <div class="col-md-3">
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
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        <div class="col-md-2">
                        <div class="card-tools hidden-print">
                            <div class="dropdown">
                                <a href="#" class="btn btn-info btn-sm btn-trigger btn-icon dropdown-toggle"
                                data-toggle="dropdown">Download</a>
                                <?php 
                                    if($loan_officer_id_array==''){
                                        $loan_officer_id_array = '';
                                    }else{
                                        $loan_officer_id_array = json_encode($loan_officer_id_array);
                                    }
                                ?>
                                <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                    <a href="{{url('report/loan/listOffLoan?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_array)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                    <a href="{{url('report/loan/listOffLoan?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&loan_officer_id='.$loan_officer_id_array)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if(!empty($_GET['branch_id']))
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                            <tr style="background-color: #D1F9FF">
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">លេខគណនី</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">លេខអតិថិជន</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ឈ្មោះអតិថិជន</th>                                                       
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ទំនាក់ទំនង</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">អាស័យដ្ឋាន</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ប្រភេទកម្ជី</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ការប្រាក់(%)</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ដើមនៅសល់</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">ការនៅសល់</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">សរុប</th>
                                <th style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">រូបិយបណ្ណ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $data_users = DB::table('users')
                                    ->where('users.branch_id',auth::user()->branch_id)
                                    ->join('loans','loans.loan_officer_id','users.id')
                                    ->where('loans.status','active')   
                                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                                        $query->where("loans.loan_officer_id", $loan_officer_id);
                                    })            
                                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                                    ->distinct()->get();

                                $total_all_balAmt = 0;
                                $total_all_intAmt = 0 ;
                                $total_all_os = 0;
                                $countnum =0;
                            ?>
                            @foreach($data_users as $officer)
                                <tr>
                                    <td colspan="11" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">ភ្នាក់ងារឥណទាន  :  {{ $officer->name }}</td>
                                </tr> 
                            
                             <?php 
                                $total_balAmt = 0;
                                $total_intAmt = 0;
                                $total_os = 0;
                                $total_client = 0;
                                $group = DB::select("
                                        SELECT 
                                        distinct(lg.id) as group_id,
                                        lg.`group_name_kh`,
                                        lg.group_no
                                        FROM loans l
                                        INNER JOIN `clients` c ON c.id = l.client_id
                                        LEFT JOIN `provinces` p ON p.province_id = c.province_id
                                        LEFT JOIN `districts` d ON d.district_id = c.district_id
                                        LEFT JOIN `communes` cc ON cc.commune_id = c.commune_id
                                        LEFT JOIN `villages` v ON v.village_id = c.village_id
                                        LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                        LEFT JOIN users u ON u.id = l.loan_officer_id
                                        WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                        and l.branch_id='".$_GET['branch_id']."'
                                        and c.branch_id='".$_GET['branch_id']."'
                                        group by lg.group_name_kh,lg.id
                                    ");
                                ?>
                                @foreach($group as $gr)
                            <?php
                                if(empty($start_date)){
                                    $data = DB::select("
                                    SELECT 
                                    l.loan_officer_id,
                                    CONCAT(u.first_name,' ',u.last_name) AS COName,
                                    l.account_number,
                                    c.reference,
                                    CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                    c.mobile,
                                    c.address AS address,
                                    l.repayment_frequency_type,
                                    l.`interest_rate`,
                                    `GetBalAmt`(l.id) AS BalanceAmount,
                                    `GetIntAmt`(l.id) AS InterestAmount,
                                    `GetBalAmt`(l.id)+`GetIntAmt`(l.id)+GetFeeAmt(l.id,l.currency_id) AS Balance,
                                    lg.`group_name_kh`,
                                    lg.id as group_id,
                                    CASE WHEN l.currency_id=1 THEN 'USD' ELSE 'KHR' END AS ccy_name
                                FROM loans l
                                INNER JOIN clients c ON c.id = l.client_id
                                LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                LEFT JOIN users u ON u.id = l.loan_officer_id
                                WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                and l.branch_id='".$_GET['branch_id']."'
                                and c.branch_id='".$_GET['branch_id']."'
                                and l.group_id='".$gr->group_id."'
                                ");
                     
                            }else{
                                $data = DB::select("
                                    SELECT 
                                    l.loan_officer_id,
                                    CONCAT(u.first_name,' ',u.last_name) AS COName,
                                    l.account_number,
                                    c.reference,
                                    CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                    c.mobile,
                                    c.address AS address,
                                    l.repayment_frequency_type,
                                    l.`interest_rate`,
                                    `GetBalAmt`(l.id) AS BalanceAmount,
                                    `GetIntAmt`(l.id) AS InterestAmount,
                                    `GetBalAmt`(l.id)+`GetIntAmt`(l.id)+GetFeeAmt(l.id,l.currency_id) AS Balance,
                                    lg.`group_name_kh`,
                                    lg.id as group_id,
                                    CASE WHEN l.currency_id=1 THEN 'USD' ELSE 'KHR' END AS ccy_name
                                FROM loans l
                                INNER JOIN clients c ON c.id = l.client_id
                                LEFT JOIN `loan_group` lg ON lg.id = l.group_id
                                LEFT JOIN users u ON u.id = l.loan_officer_id
                                WHERE l.status='active' and l.loan_officer_id='".$officer->id."'
                                and l.disbursed_on_date between '".$start_date."'and '".$end_date."'
                                and l.branch_id='".$_GET['branch_id']."'
                                and c.branch_id='".$_GET['branch_id']."'
                                and l.group_id='".$gr->group_id."'
                                ");
                            }
                            ?>
                            <tr>
                                <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left" colspan="11">ក្រុមឥណទាន : @if($gr->group_no=="" && $gr->group_name_kh=="") Private @else @if($gr->group_no=="") {{ $gr->group_name_kh }} {{ $gr->group_id }} @else {{ $gr->group_name_kh }} @endif @endif</td>
                            </tr>
                            

                                @foreach($data as $loans)
                                <?php 
                                    $total_balAmt = $total_balAmt + $loans->BalanceAmount;
                                    $total_intAmt = $total_intAmt + $loans->InterestAmount;
                                    $total_os     = $total_os + $loans->Balance;
                                    $total_client = $total_client+1;
                                ?>
                                    <tr>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->account_number }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->reference }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">{{ $loans->client_name }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->mobile }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:left">{{ $loans->address }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->repayment_frequency_type }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->interest_rate }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->BalanceAmount }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->InterestAmount }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $loans->Balance }}</td>
                                        <td style="white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ $loans->ccy_name }}</td>
                                    </tr>
                                @endforeach
                            
                             @endforeach
                                    <tr>                             
                                        <td colspan="2" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបចំនួនអតិថិជនតាមភ្នាក់ងារ ៖ {{ $total_client }}</td>
                                        <td  colspan="5"style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបទឹកប្រាក់ តាមភ្នាក់ងារ(f):</td>  
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_balAmt }}</td>
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_intAmt }}</td>
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_os }}</td> 
                                        <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{ @$loans->ccy_name }}</td>                                      
                                    </tr>
                                   <?php 
                                    $total_all_balAmt = $total_all_balAmt+$total_balAmt;
                                    $total_all_intAmt = $total_all_intAmt + $total_intAmt;
                                    $total_all_os = $total_all_os +$total_os;
                                    $countnum = $countnum + $total_client;
                                   ?>
                                    
                            @endforeach  
                            <tr>                             
                                <td colspan="6" style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">សរុបទឹកប្រាក់</td>  
                                <td  style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center">{{$countnum}}</td>  
                                <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{$total_all_balAmt}}</td>
                                <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{$total_all_intAmt}}</td>
                                <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:right">{{ $total_all_os}}</td> 
                                <td style="font-weight: bold;white-space: nowrap;margin:0;padding:5px;border:2px solid;text-align:center"></td>                                      
                            </tr>    
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                start_date: '{{ Date("Y-m-d") }}',
                end_date: '{{ Date("Y-m-d") }}',
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),              
                selected_loanofficer:[],       
            },  
            methods: {},
        })
    </script>
@endsection