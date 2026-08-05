@extends('core::layouts.master')
@section('title')
  របាយការណ៍ទូទាត់ប្រាក់ជាមួយហាង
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
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> របាយការណ៍ទូទាត់ប្រាក់ជាមួយហាង
                            <a href="{{ url('report/clear_payment_customer') }}" 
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
            ->join("payment_types", "payment_types.id", "=", "delivery_transactions_detail.payment_type_id")
            ->leftJoin("zone","zone.id","=","delivery_transactions_detail.zone_id")
            ->whereIn("delivery_transactions_detail.client_id", $clientarray)
            ->where("delivery_transactions_detail.closed_date", $end_date)
            ->where("delivery_transactions_detail.status", "closed")
            ->selectRaw("
                delivery_transactions_detail.*,
                zone.zone_name_kh,
                payment_types.name as way_pay,
                payment_transactions_details.khr,
                payment_transactions_details.usd
            ")
            ->orderby('submitted_on_date','asc')
            ->get()
            ->groupBy('client_id');;
            $inprogress = DB::table("delivery_transactions_detail")
                ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
                ->whereIn('delivery_transactions_detail.client_id',$clientarray)
                ->where("delivery_transactions_detail.closed_date", $end_date)
                ->where('delivery_transactions_detail.status','Delivery')
                ->selectRaw("
                    delivery_transactions_detail.*,
                    zone.zone_name_kh
                ")
                ->orderby('submitted_on_date','asc')
                ->get()
                ->groupBy('client_id');;
            $cancel = DB::table("delivery_transactions_detail")
                ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
                ->whereIn('delivery_transactions_detail.client_id',$clientarray)
                ->where("delivery_transactions_detail.closed_date", $end_date)
                ->whereIn('delivery_transactions_detail.status',['Cancel','ReturnToStock'])
                ->selectRaw("
                        delivery_transactions_detail.*,
                        zone.zone_name_kh
                     ")
                ->orderby('submitted_on_date','asc')
                ->get()
                ->groupBy('client_id');
            $return = DB::table("delivery_transactions_detail")
                ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
                ->whereIn('delivery_transactions_detail.client_id',$clientarray)
                ->where("delivery_transactions_detail.closed_date", $end_date)
                ->where('delivery_transactions_detail.status','ReturnToShop')
                ->selectRaw("
                    delivery_transactions_detail.*,
                    zone.zone_name_kh
                    ")
                ->orderby('submitted_on_date','asc')
                ->get()
                ->groupBy('client_id');;
            $instock = DB::table("delivery_transactions_detail")
                ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
                ->whereIn('delivery_transactions_detail.client_id',$clientarray)
                ->where("delivery_transactions_detail.closed_date", $end_date)
                ->whereIn('delivery_transactions_detail.status',['Booking','active','Dispatch'])
                ->selectRaw("
                            delivery_transactions_detail.*,
                            zone.zone_name_kh
                        ")
                ->orderby('submitted_on_date','asc')
                ->get()
                ->groupBy('client_id');;
           
            $shop_infor = DB::table("clients")
            ->selectRaw("CONCAT(first_name,' ',last_name) as names, mobile, created_date")
            ->where('id', $client_id)
            ->first();

            $ProductsReport = DB::table('products')
                            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
                            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                            ->join('clients', 'clients.id', '=', 'products.client_id')
                            ->select(
                                'products.id',
                                'products.name',
                                'products.name_khr',
                                'products.code',
                                'products.image',
                                'products.price',
                                'products.cost',
                                'products.qty',
                                'brands.name as brand',
                                'units.unit_name',
                                'categories.name as item_category',
                                'clients.first_name as client_name',
                                'clients.id as client_id',
                                'products.updated_at'
                            )->whereIn('products.client_id',$clientarray)
                            ->GroupBy('products.id')->get()
                            ->groupBy('products.client_id');

                           $reports = collect($clientarray)->mapWithKeys(function ($client_id) use ($shop_success, $inprogress, $cancel, $return, $ProductsReport) {
                    $client = DB::table('clients')
                        ->where('id', $client_id)
                        ->selectRaw("id, CONCAT(first_name,' ',last_name) as name, mobile")
                        ->first();

                    return [
                        $client_id => [
                            'client'         => $client,
                            'shop_success'   => $shop_success[$client_id] ?? collect(),
                            'inprogress'     => $inprogress[$client_id] ?? collect(),
                            'cancel'         => $cancel[$client_id] ?? collect(),
                            'return'         => $return[$client_id] ?? collect(),
                            'ProductsReport' => $ProductsReport[$client_id] ?? collect(),
                        ]
                    ];
                })->filter(function ($shop) {
                    // Only keep clients with at least 1 record
                    return $shop['shop_success']->isNotEmpty()
                        || $shop['inprogress']->isNotEmpty()
                        || $shop['cancel']->isNotEmpty()
                        || $shop['return']->isNotEmpty()
                        || $shop['ProductsReport']->isNotEmpty();
                });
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
                                        <a href="{{url('report/clear_payment_customer?download=1&type=excel&end_date='.$end_date.'&client_id='.$client_id.'&branch_id='.$branch_id)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                        <a href="{{url('report/clear_payment_customer?download=1&type=pdf&end_date='.$end_date.'&client_id='.$client_id.'&branch_id='.$branch_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>  {{trans_choice('core::general.pdf_format',1)}}</a>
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
        
       
            <div class="card">
                <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">      
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                       របាយការណ៍ទូទាត់ប្រាក់ជាមួយហាង          
                                    </p>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr> 
                </table>
            @if(!empty($end_date))
                 
                    <div class="card-body table-responsive p-2">
                        @foreach($reports as $shop)
                            <table class="table table-bordered table-condensed table-hover" style="width:100%;" >
                                
                                <thead>
                                    <tr style=" font-style: italic;color:;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="11" style="border-bottom:1px solid;">
                                           <span>ឈ្មោះហាង ៖ {{ $shop['client']->name }}</span><br>
                                           <span>ទូរស័ព្ទ ៖ {{ $shop['client']->mobile }}</span>
                                        </td>
                                    </tr>
                                <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-bottom:1px solid;border-top:1px solid;">
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:10px !important;" rowspan="2">ល.រ</td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:30px !important;" rowspan="2">កាលបរិច្ឆេទ</td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;vertical-align: middle;width:200px !important;" rowspan="2">តំបន់</td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;vertical-align: middle;width:100px !important;" rowspan="2">លេខទូរស័ព្ទ</td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;width:100px !important;" colspan="2">តម្លៃឥវ៉ាន់</td>  
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;width:100px !important;" colspan="2"> សេវាដឹក</td>   
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;width:100px !important;" colspan="2"> សេវាផ្ញើខេត្ត</td>   
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;width:250px !important;" rowspan="2"> ផ្សេងៗ</td>                                        
                                </tr>
                                <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:120px !important;">ដុល្លារ</td>                                        
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:150px !important;">រៀល</td>  
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:120px !important;">ដុល្លារ</td>                                        
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:100px !important;">រៀល</td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:100px !important;">ដុល្លារ</td>                                        
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;width:100px !important;">រៀល</td>                                       
                                </tr>
                                {{-- data success --}}
                              
                                <tr style="border:1px solid;font-size:14px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
                                </tr>
                                <?php 
                                    $totalPodUsd=0;
                                    $totalPodKhr=0;
                                    $totalServicefee=0;
                                    $amountPaidUsd = 0;
                                    $amountPaidKhr = 0;
                                    $totalServicefeeKHR=0;
                                    $totalCarfeeUSD=0;
                                    $totalCarfeeKHR=0;
                                ?>
                                </thead>
                                <tbody>
                                    @foreach ($shop['shop_success'] as $item)
                                    <?php 
                                        $totalPodUsd += ($item->payment_type_id != 2) ? $item->amount_usd : 0;
                                        $totalPodKhr += ($item->payment_type_id != 2) ? $item->amount_khr : 0;
                                        $totalServicefee += $item->service_fee;
                                        $totalServicefeeKHR += $item->service_feekhr;
                                        $totalCarfeeUSD += $item->service_feecar;
                                        $totalCarfeeKHR += $item->service_feecar_khr;
                                        $amountPaidUsd = $item->usd;
                                        $amountPaidKhr = $item->khr;
                                    ?>
                                    
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->destination_phone}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="float:right;">
                                                {{ $item->payment_type_id != 2 ? '$' . number_format($item->amount_usd, 2) : '$0.00' }}
                                            </span>
                                            </td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;"> {{ $item->payment_type_id != 2 ? number_format($item->amount_khr, 0) . ' ៛' : '0 ៛' }}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_fee,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                <span style="text-align:left">{{ getRemark($item->remark_id)}}</span>
                                                <span>{{getReason($item->reason_id)}}  {{ $item->payment_type_id == 2 ? $item->way_pay : '' }} </span>
                                                <span style="float:right;">{{(@$item->notes)}}</span>
                                                </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfooter>
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="4">សរុប</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalPodUsd,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">{{number_format($totalPodKhr,0)}} ៛</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalServicefee,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">{{number_format($totalServicefeeKHR,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalCarfeeUSD,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">{{number_format($totalCarfeeKHR,2)}}</span></td>
                                    </tr>
                                </tfooter>
                                {{-- data ingrogress --}}
                                <?php 
                                $i=1;
                                $inpAmountUsd=0;
                                $inpAmountKhr=0;
                                $inpAmountfee=0;
                                    ?> 
                                  @if($shop['inprogress']->count())
                                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">ឥវ៉ាន់កំពុងដឹក</td>
                                    </tr>
                                    <tr>
                                        @foreach($shop['inprogress'] as $item)
                                                <?php
                                                $inpAmountUsd += $item->amount_usd;
                                                $inpAmountKhr += $item->amount_khr;
                                                $inpAmountfee += $item->service_fee;
                                                ?>
                                                <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->zone_name_kh}}</td>
                                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->destination_phone}}</td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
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
                                            @if($shop['cancel']->count())
                                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">ឥវ៉ាន់សល់</td>
                                            </tr>
                                                <tr>
                                                   @foreach($shop['cancel'] as $item)
                                                    <?php
                                                    $canAmountUsd += $item->amount_usd;
                                                    $canAmountKhr += $item->amount_khr;
                                                    $canAmountfee += $item->service_fee;
                                                    ?>
                                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$i++}}</td>
                                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->zone_name_kh}}</td>
                                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$item->destination_phone}}</td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;border:1px solid;">{{number_format($item->amount_khr,0)}}</td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;border:1px solid;">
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
                                           
                                             @if($shop['return']->count())
                                                <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ត្រឡប់</td>
                                                </tr>
                                                <tr>
                                                @foreach($shop['return'] as $item)
                                                    <?php
                                                    $reAmountUsd += $item->amount_usd;
                                                    $reAmountKhr += $item->amount_khr;
                                                    $reAmountfee += $item->service_fee;
                                                    ?>
                                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;"> {{$item->zone_name_kh}}</td>
                                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$item->destination_phone}}</td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">{{number_format($item->amount_khr,0)}}</td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">
                                                                    <span style="text-align:left">{{getRemark($item->remark_id)}}</span>
                                                                    <span>{{getReason($item->reason_id)}} </span>
                                                                    <span style="float:right">{{ (@$item->notes)}}</span>
                                                                </td>
                                                                
                                                    </tr>
                                                    @endforeach
                                                    
                                                </tr>
                                            @endif


                                            {{-- data instock --}}
                                                <?php 
                                                    $i=1;
                                                    
                                                $stoAmountUsd=0;
                                                $stoAmountKhr=0;
                                                $stoAmountfee=0;
                                            ?> 
                                        {{-- @if(count($instock)>0)
                                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ក្នុងស្តុក</td>
                                            </tr>
                                            <tr>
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
                                            </tr> 
                                        @endif --}}



                                      
                                        @if($shop['ProductsReport']->count())
                                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">របាយការណ៍ស្តុក</td>
                                            </tr>
                                            <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;;border-bottom:1px solid;">
                                                <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">ល.រ</td>
                                                <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;vertical-align: middle;">កាលបរិច្ឆេទ</td>
                                                <td colspan="2" style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;">ផលិតផល</td> 
                                                <td colspan="2" style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;">ស្តុកដើមគ្រា</td> 
                                                <td colspan="2" style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center;" >ស្តុកចូល</td>  
                                                <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> ស្តុកចេញ</td>   
                                                <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;vertical-align: middle;text-align:center;"> ស្តុកចុងគ្រា</td>  
                                                                                
                                            </tr>
                                            <?php 
                                                $i=1;
                                                $total_stockbegin=0;
                                                $total_stockending=0;
                                                $total_stockin=0;
                                                $total_stockout=0;
                                            ?>
                                            @foreach($shop['ProductsReport'] as $item)
                                            <tr>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;white-space: nowrap;">{{isset($shop_success[0]) ? $shop_success[0]->closed_date : ''}}</td>
                                                <td colspan="2" style="text-align:left;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$item->name_khr}}</td>
                                                <td colspan="2" style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getProductsBeginReports($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0 }}</td>
                                                <td colspan="2" style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getStockInByUnitString($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0}}</td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getStockOutByUnitString($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0}}</td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{getProductsEndingReports_new($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0 }}</td>
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;"></td>
                                            </tr>
                                            @endforeach
                                        @endif
                            </table>
                            <br>
                            <table style="padding:20px ;border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px; width: auto; margin-left: auto; margin-right: 0;">
                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td colspan="3" style="padding: 5px; text-align:center; font-weight: bold;">
                                                    តារាងទូទាត់ប្រាក់ជាមួយអតិថិជន
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td  style="padding: 5px; text-align: right; font-weight: bold;border: 1px solid ;">បរិយាយ</td>
                                                <td  style="padding: 5px; text-align: right; font-weight: bold;border: 1px solid ;">ដុល្លារ</td>
                                                <td  style="padding: 5px; text-align: right; font-weight: bold;border: 1px solid ;">ខ្មែរ</td>
                                            </tr>
                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td style="padding: 5px; text-align: right; font-weight: bold;">
                                                    ប្រាក់សរុប
                                                </td>
                                                <td  style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                <span style="text-align:left;">$</span> <span style="float: right;">{{ number_format($totalPodUsd,2) }}</span>
                                                </td>
                                                <td  style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                <span style="text-align:left;">៛</span> <span style="float: right;"> {{ number_format($totalPodKhr,0) }}</span>
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td style="padding: 5px; text-align: right; font-weight: bold;">
                                                    សេវាដឹក
                                                </td>
                                                <td  style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalServicefee,2)}}</span>
                                                </td>
                                                <td  style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalServicefeeKHR,0)}}</span>
                                                </td>
                                                
                                            </tr>
                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td style="padding: 5px; text-align: right; font-weight: bold;">
                                                    សេវាផ្ញើតាមខេត្ត
                                                </td>
                                                <td  style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalCarfeeUSD,2)}}</span>
                                                </td>
                                                <td  style=";border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalCarfeeKHR,0)}}</span>
                                                </td>
                                                
                                            </tr>

                                            <tr style="border: 1px solid ; border-bottom: 1px solid;">
                                                <td style="padding: 5px; text-align: right; font-weight: bold;">
                                                    សរុបទឹកប្រាក់ត្រូវបានទូទាត់
                                                </td>
                                                <td  style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;color:rgb(221, 30, 30)">$</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">  {{ number_format((float) $amountPaidUsd, 2) }}
                                                    </span>
                                                </td>
                                                <td  style="border-left: 1px solid ; border-right: 1px solid ; border-bottom: 1px solid; padding: 5px; font-weight: bold;">
                                                    <span style="text-align:left;color:rgb(221, 30, 30)">៛</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">{{ number_format((float) $amountPaidKhr, 0) }}
                                                    </span>
                                                </td>
                                            </tr>
                            </table>
                        @endforeach
                    </div>
                @else
                <div  style="text-align:center"> 
                    <p  style="text-align:center;">No Data</p>    
                </div>
                @endif
            </div>
        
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
                branches: branches,
                currency_id:parseInt("{{old('currency_id',2)}}"),  
                client_id: Number("{{ old('client_id', @$client_id) }}") || null, 
                branch_id: Number("{{ old('branch_id', @$branch_id) }}") || null, 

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
