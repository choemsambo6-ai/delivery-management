@extends('core::layouts.master')
@section('title')
   {{trans_choice('loan::general.collect_by_client', 1)}}
@endsection
@section('content')
    <section class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i>  {{trans_choice('loan::general.collect_by_client', 1)}}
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
        <?php 
            use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(NOW());
            use Illuminate\Support\Carbon;
            use Modules\Loan\Entities\DeliveryTransactionDetail;
                            
            $i=1;
             $shop_success = DeliveryTransactionDetail::query()
            ->join("payment_transactions_details", "payment_transactions_details.reference", "=", "delivery_transactions_detail.reference")
            ->where("delivery_transactions_detail.client_id", $client_id)
            // ->where("delivery_transactions_detail.created_on", $end_date)
            ->where("delivery_transactions_detail.status", "closed")
            ->selectRaw("
                delivery_transactions_detail.*,
                payment_transactions_details.khr,
                payment_transactions_details.usd
            ")
            ->get();
            $inprogress = DB::table("delivery_transactions_detail")
                ->where('client_id',$client_id)
                ->where('status','Delivery')->get();
            $cancel = DB::table("delivery_transactions_detail")
                ->where('client_id',$client_id)
                ->whereIn('status',['Cancel','ReturnToStock'])->get();
            $return = DB::table("delivery_transactions_detail")
                ->where('client_id',$client_id)
                ->where('status','ReturnToShop')->get();
            $instock = DB::table("delivery_transactions_detail")
                ->where('client_id',$client_id)
                ->whereIn('status',['Booking','active','Dispatch'])->get();
            $totalPodUsd=0;
            $totalPodKhr=0;
            $totalServicefee=0;
            $amountPaidUsd = 0;
            $amountPaidKhr = 0;
            $shop_infor = DB::table("clients")
            ->selectRaw("CONCAT(first_name,' ',last_name) as names, mobile, created_date")
            ->where('id', $client_id)
            ->first();
            ?>
        <div class="card ">
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2 d-none">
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទ</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" v-model="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                         <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="client_id">{{ trans_choice('loan::general.client', 1) }}</label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                    v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('client_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-top:35px">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        
                       
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle"
                                    data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        {{-- <a href="{{url('report/collect_by_client?download=1&type=excel&end_date='.$end_date.'&client_id='.$client_id)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a> --}}
                                        <a href="{{url('report_payment_customer?download=1&type=pdf&end_date='.$end_date.'&client_id='.$client_id .'&reference='.$reference)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>  {{trans_choice('core::general.pdf_format',1)}}</a>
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
        {{-- @if(!empty($start_date)) --}}
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                        <tr style="border:1px solid;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">ល.រ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">កាលបរិច្ឆេទ</td>
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;;vertical-align: middle;">បរិយាយ</td> 
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;text-align:center;" colspan="2">ទឹកប្រាក់ទទួលបាន (ដុល្លា / ខ្មែរ)</td>  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> សេវាដឹក</td>   
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;"> ផ្សេងៗ</td>                                        
                                    </tr>
                                     {{-- data success --}}
                                     <tr style="border:1px solid;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
                                    </tr>
                        </thead>
                        <tbody>
                            @foreach ($shop_success as $item)
                             <?php 
                                    $totalPodUsd += ($item->payment_type_id != 2) ? $item->amount_usd : 0;
                                    $totalPodKhr += ($item->payment_type_id != 2) ? $item->amount_khr : 0;
                                    $totalServicefee += $item->service_fee;
                                    $amountPaidUsd = $item->usd;
                                    $amountPaidKhr = $item->khr;
                                ?>
                                <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{ Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="float:right;">
                                        {{ $item->payment_type_id != 2 ? '$' . number_format($item->amount_usd, 2) : '$0.00' }}
                                    </span>
                                    </td>
                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;"> {{ $item->payment_type_id != 2 ? number_format($item->amount_khr, 0) . ' ៛' : '0 ៛' }}</td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_fee,2)}}</span></td>
                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                    <span style="text-align:left;">{{ getRemark($item->remark_id)}}</span>
                                    <span>{{getReason($item->reason_id)}} </span>
                                    <span style="float:right;">{{@$item->notes}} </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfooter>
                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalPodUsd,2)}}</span></td>
                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{number_format($totalPodKhr,0)}} រៀល</td>
                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalServicefee,2)}}</span></td>
                            </tr>
                        </tfooter>
                         {{-- data ingrogress --}}
                        <?php 
                         $i=1;
                        $inpAmountUsd=0;
                        $inpAmountKhr=0;
                        $inpAmountfee=0;
                            ?> 
                            @if(count($inprogress)>0)
                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់កំពុងដឹក</td>
                            </tr>
                            <tr>
                                @foreach($inprogress as $item)
                                <?php
                                    $inpAmountUsd += $item->amount_usd;
                                    $inpAmountKhr += $item->amount_khr;
                                    $inpAmountfee += $item->service_fee;
                                    ?>
                                <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                                <span style="text-align:left">{{ getRemark($item->remark_id)}}</span>
                                                <span>{{getReason($item->reason_id)}} </span>
                                                <span style="float:right">{{(@$item->notes)}}</span>
                                        </td>
                                </tr>
                                @endforeach
                                
                            </tr>
                            @endif 

                            <?php 
                                       
                                    $canAmountUsd=0;
                                    $canAmountKhr=0;
                                    $canAmountfee=0;
                                    $i=1;
                                    ?>  
                                    @if(count($cancel)>0)
                                      <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់បោះបង់</td>
                                      </tr>
                                        <tr>
                                            @foreach($cancel as $item)
                                            <?php
                                            $canAmountUsd += $item->amount_usd;
                                            $canAmountKhr += $item->amount_khr;
                                            $canAmountfee += $item->service_fee;
                                            ?>
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                                            <span style="text-align:left">{{getRemark($item->remark_id)}}</span>
                                                            <span>{{getReason($item->reason_id)}} </span>
                                                            <span style="float:right">{{ (@$item->notes)}}</span>
                                            </tr>
                                            @endforeach
                                           
                                        </tr>
                                    @endif

                                    {{-- data return --}}
                                     <?php 
                                            $i=1;
                                            
                                        $reAmountUsd=0;
                                        $reAmountKhr=0;
                                        $reAmountfee=0;
                                    ?>  
                                     @if(count($return)>0)
                                        <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ត្រឡប់</td>
                                        </tr>
                                        <tr>
                                            @foreach($return as $item )
                                            <?php
                                            $reAmountUsd += $item->amount_usd;
                                            $reAmountKhr += $item->amount_khr;
                                            $reAmountfee += $item->service_fee;
                                            ?>
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                                            <span style="text-align:left">{{getRemark($item->remark_id)}}</span>
                                                            <span>{{getReason($item->reason_id)}} </span>
                                                            <span style="float:right">{{ (@$item->notes)}}</span>
                                                        </td>
                                                        
                                            </tr>
                                            @endforeach
                                            {{-- <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span></td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;font-weight: bold;">{{number_format($reAmountKhr,2)}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountfee,2)}}</span> </td>
                                            </tr> --}}
                                        </tr>
                                    @endif


                                     {{-- data instock --}}
                                        <?php 
                                            $i=1;
                                            
                                        $stoAmountUsd=0;
                                        $stoAmountKhr=0;
                                        $stoAmountfee=0;
                                      ?> 
                                 @if(count($instock)>0)
                                     <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ក្នុងស្តុក</td>
                                    </tr>
                                    {{-- <tr>
                                        @foreach($instock as $item )

                                         <?php
                                          $stoAmountUsd += $item->amount_usd;
                                          $stoAmountKhr += $item->amount_khr;
                                          $stoAmountfee += $item->service_fee;
                                         ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->update_status_date)) }}</td>
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->zone_name_kh}} ({{$item->destination_phone}})</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                        </tr>
                                        @endforeach
                                        <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span></td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;text-align:right;font-weight: bold;">{{number_format($stoAmountKhr,0)}} រៀល</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($reAmountUsd,2)}}</span> </td>
                                        </tr>
                                    </tr> --}}
                                 @endif
                    </table>
                    <table style="border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px; width: auto; margin-left: auto; margin-right: 0;">
                                     <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            ប្រាក់សរុប
                                        </td>
                                        <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                           <span style="text-align:left;">$</span> <span style="float: right;">{{ number_format($totalPodUsd,2) }} / {{ number_format($totalPodKhr,0) }} រៀល</span>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            សេវាដឹក
                                        </td>
                                        <td colspan="2" style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                            <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalServicefee,2)}}</span>
                                        </td>
                                        
                                    </tr>
                                    <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                        <td style="padding: 5px; text-align: right; font-weight: bold;">
                                            ប្រាក់ត្រូវបានទទួល
                                        </td>
                                            <td colspan="2" style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                              <span style="text-align:left;color:rgb(221, 30, 30)">$</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">  {{ number_format((float) $amountPaidUsd, 2) }}/{{ number_format((float) $amountPaidKhr, 0) }} រៀល
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                </div>
            </div>
        {{-- @endif --}}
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
                end_date: "{{old('end_date',$end_date)}}",
                clients: clients,
                currency_id:parseInt("{{old('currency_id',2)}}"),  
                client_id: Number("{{ old('client_id', @$client_id) }}") || null, 
                 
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
