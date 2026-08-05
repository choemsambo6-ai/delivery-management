@extends('core::layouts.master')
@section('title')
របាយការណ៍ទឹកប្រាក់សកម្ម និង ហានីភ័យ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>របាយការណ៍ទឹកប្រាក់សកម្ម និង ហានីភ័យ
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
                                    href="{{url('report')}}">{{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/user')}}">របាយការណ៍ផលិតភាពការងារ</a>
                        </li>
                        <li class="breadcrumb-item active">របាយការណ៍ទឹកប្រាក់សកម្ម និង ហានីភ័យ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <v-select label="name" :options="branches"
                                          :reduce="brnach => brnach.id"
                                          v-on:input="getLoanofficer"
                                          name="branch_id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                ref="refbranch_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                    v-model="branch_id">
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
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទបញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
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
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        <div class="col-md-2" style="margin-left:-25px;">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-info btn-sm btn-trigger btn-icon dropdown-toggle"
                                    data-toggle="dropdown">
                                    Download
                                    </a>
                                    
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <a href="{{url('report/user/coperformance_detail?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id. '&loan_officer_id='.$loan_officer_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                                        <a href="{{url('report/user/coperformance_detail?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id. '&loan_officer_id='.$loan_officer_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>{{trans_choice('core::general.excel_format',1)}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        <!-- /.box -->
        <?php
              use KhmerDateTime\KhmerDateTime;
              $dateTime = KhmerDateTime::parse(Now());
              if($end_date==null){
              $monthly = KhmerDateTime::parse(Now());
                
              }
              else{
              $monthly = KhmerDateTime::parse($end_date);


              }
        ?>
        @if(!empty($start_date))
            <div class="card" style="padding:10px;">
            <?php
            if(@$_GET['loan_officer_id']!=''){
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')
                ->where('loans.loan_officer_id',$_GET['loan_officer_id'])
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                ->distinct()->get();
            }else{
                if($branch_id==0){
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                    ->distinct()->get();
                }else{
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->where('loans.branch_id',$branch_id) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                    ->distinct()->get();
                }
            }
        ?>
                <div class="card-body table-responsive p-0">


                    <table style="width:100%;margin-top:20px;">    
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name}}
                                </span>
                            </td>                    
                        </tr>                  
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name_eng}}
                                </span>
                            </td>                               
                        </tr>
                        <tr style="margin-top:-10px;">
                            <td style="text-align:center;">                       
                                <span>
                                របាយការណ៍ទឹកប្រាក់សកម្ម និង ហានីភ័យប្រចាំខែ {{ $monthly->fullMonth() }} ឆ្នាំ {{ $monthly->year() }}
                                </span>
                            </td>                               
                        </tr>
                        
                        <tr>
                            <td>                            
                            <table style="width:100%;">
                                <thead>    
                                <tr style="background-color: #D1F9FF;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ការិយាល័យកណ្ដាល</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">លទ្ធផលចាប់ពី</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;" colspan="2"><b>{{ @$_GET['start_date']}}</b> ដល់ <b>{{ @$_GET['end_date']}}</b></th>

                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;" colspan="9"></th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ថ្ងៃទាញរបាយការណ៍</th>
                                    <?php 
                                       $currentdate = date("Y-m-d");
                                     ?>
                                    <th style="white-space: nowrap;">
                                     {{$currentdate}}
                                    </th>
                                    
                                </tr>                                                 
                                <tr style="background-color: #D1F9FF;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">មន្ត្រីឥណទាន</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ចំនួនសកម្ម</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់សកម្ម</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត១ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត១ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត១ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត៧ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត៧ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត៧ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត១៥ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត១៥ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត១៥ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត៣០ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត៣០ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត៣០ថ្ងៃជា%</th>
                                    <!-- <th style="white-space: nowrap;">ភាគរយៈយឺត</th>                                    
                                    <th style="white-space: nowrap;">ប្រាក់ដើមប្រមូល</th> -->
                                    <!-- <th style="white-space: nowrap;">ការប្រាក់ប្រមូល</th>
                                    <th style="white-space: nowrap;">ប្រមូលសេវាផ្សេងៗ</th> -->
                                    <!-- <th style="white-space: nowrap;">ប្រាក់ពិន័យប្រមូល</th> -->
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                       
                                         $client_active = 0;
                                         $Outstanding = 0;
                                         $client_arrea = 0;
                                         $client_arrea1day = 0;
                                         $client_arrea7day = 0;
                                         $client_arrea15day = 0;
                                         $client_arrea30day = 0;

                                         $Amount_arrea1day = 0;
                                         $Amount_arrea7day = 0;
                                         $Amount_arrea15day = 0;
                                         $Amount_arrea30day = 0;
                                         
                                        
                                    ?>
                                    @foreach($officer_list as $offi)
                                    <?php 
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = $_GET["currency_id"];
                                        $loan = DB::select("SELECT
                                        CONCAT(u.first_name,' ',u.last_name) AS loan_officer,

                                        IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0) AS client_active,
                                        IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0) AS Outstanding,
                                        IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0) AS client_arrea,
                                        IFNULL(GetLoanArrea1day(u.id,'$currency_id'),0) AS client_arrea1day,
                                        IFNULL(GetLoanAmountArreaByLoanOfficer1day(u.id,'$currency_id'),0) AS Amount_arrea1day,
                                        IFNULL((GetLoanAmountArreaByLoanOfficer1day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea1day,
                                        
                                        IFNULL(GetLoanArrea7day(u.id,'$currency_id'),0) AS client_arrea7day,
                                        IFNULL(GetLoanAmountArreaByLoanOfficer7day(u.id,'$currency_id'),0) AS Amount_arrea7day,
                                        IFNULL((GetLoanAmountArreaByLoanOfficer7day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea7day,

                                        IFNULL(GetLoanArrea15day(u.id,'$currency_id'),0) AS client_arrea15day,
                                        IFNULL(GetLoanAmountArreaByLoanOfficer15day(u.id,'$currency_id'),0) AS Amount_arrea15day,
                                        IFNULL((GetLoanAmountArreaByLoanOfficer15day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea15day,

                                        IFNULL(GetLoanArrea30day(u.id,'$currency_id'),0) AS client_arrea30day,
                                        IFNULL(GetLoanAmountArreaByLoanOfficer30day(u.id,'$currency_id'),0) AS Amount_arrea30day,
                                        IFNULL((GetLoanAmountArreaByLoanOfficer30day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea30day
                                        
                                    FROM users u
                                    where u.id ='".$offi->id."'
                                    and u.branch_id='".@$_GET['branch_id']."'
                                    ");
                                   
                                    ?>
                                        @foreach($loan as $key)
                                        <?php
                                          
                                            $client_active =$client_active + $key->client_active;
                                            $Outstanding =$Outstanding + $key->Outstanding;                                            
                                            $client_arrea1day = $client_arrea1day + $key->client_arrea1day;
                                            $client_arrea7day = $client_arrea7day + $key->client_arrea7day;
                                            $client_arrea15day = $client_arrea15day + $key->client_arrea15day;
                                            $client_arrea30day = $client_arrea30day + $key->client_arrea30day;

                                            $Amount_arrea1day = $Amount_arrea1day + $key->Amount_arrea1day;
                                            $Amount_arrea7day = $Amount_arrea7day + $key->Amount_arrea7day;
                                            $Amount_arrea15day = $Amount_arrea15day + $key->Amount_arrea15day;
                                            $Amount_arrea30day = $Amount_arrea30day + $key->Amount_arrea30day;
                                            
                                            
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">

                                            <td style="padding:5px;white-space: nowrap;text-align:left;border: 1px solid #00000085 !important;">{{ $key->loan_officer }}</td>

                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Outstanding,0) }}</td>

                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;text-align:center">{{ number_format($key->client_arrea1day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea1day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea1day) }} %</td>
                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea7day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea7day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea7day) }} %</td>
                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea15day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea15day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea15day) }} %</td>
                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea30day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->Amount_arrea30day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea30day) }} %</td>
                                           
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">
                                    <td colspan="1" style="text-align:right;border: 1px solid #00000085 !important;"><b>សរុប</b></td>
                                    <td style="border: 1px solid #00000085 !important;">{{ number_format($client_active,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;text-align:right">{{ number_format($Outstanding,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center;">{{ number_format($client_arrea1day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea1day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center;padding:5px;">{{ number_format($Amount_arrea1day/$Outstanding,2) }} %</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea7day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea7day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea7day/$Outstanding,2) }} %</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea15day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea15day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea15day/$Outstanding,2) }} %</td>   
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea30day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;padding:5px;">{{ number_format($Amount_arrea30day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea30day/$Outstanding,2) }} %</td>                                       
                                </tr>
                                </tfoot>
                            </table>
                            </td>
                        </tr>               
                    </table>   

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

@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: { 
                users: users,
                loan_officer_id: parseInt("{{old('loan_officer_id')}}"),
                branches:branches, 
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),   
                selected_loanofficer:[],  
            },
            methods: {
                getLoanofficer() {
                    axios.get('get_loanofficer/'+this.branch_id)
                    .then((response)=>{
                        this.loan_officer_id = '';
                        this.users = response.data;
                    }); 
                }, 
            },
        })
    </script>
@endsection