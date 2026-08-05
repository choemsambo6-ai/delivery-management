
<table>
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
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="11">របាយការណ៍ទូទាត់ប្រាក់ជាមួយហាង</td>
    </tr>
    <tr>
       {{-- <tr>
            <td colspan="11" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;">
                <div>
                    ឈ្មោះហាង៖ <strong><em>{{$shop_infor->names ?? 'All'}}</em></strong>
                </div>
            </td>
        </tr> --}}
     <tr>
    {{-- <td colspan="11" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;">
        <div>
            ទូរស័ព្ទ៖ <strong>{{ $shop_infor->mobile ?? ''}}</strong>
            <br>
            កាលបរិច្ឆេទ  <strong> {{Date("d/m/y")}}</strong>
        </div>
    </td> --}}
    </tr>
    <tr>
        <td colspan="11" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;">
            <div>
                កាលបរិច្ឆេទ  <strong> {{Date("d/m/y")}}</strong>
            </div>
        </td>
    </tr>
    
        @if(!empty($end_date))    
          @foreach($reports as $shop) 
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
                <tr style=" font-style: italic;color:;font-weight:bold;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td colspan="11" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">
                        <span>ឈ្មោះហាង ៖ {{ $shop['client']->name }}</span><br>
                        <span>ទូរស័ព្ទ ៖ {{ $shop['client']->mobile }}</span>
                    </td>
                </tr>   
                <tr>
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;" rowspan="2">ល.រ</td>
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" rowspan="2">កាលបរិច្ឆេទ</td>
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" rowspan="2">តំបន់</td> 
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" rowspan="2">លេខទូរស័ព្ទ</td> 
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="2">តម្លៃឥវ៉ាន់</td>  
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="2"> សេវាដឹក</td>   
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="2"> សេវាផ្ញើខេត្ត</td>   
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" rowspan="2"> ផ្សេងៗ</td>                                        
                </tr>
                <tr>
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ដុល្លារ</td>                                        
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">រៀល</td>  
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ដុល្លារ</td>                                        
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">រៀល</td> 
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ដុល្លារ</td>                                        
                    <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">រៀល</td>                                       
                </tr>
                <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
                </tr>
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
                        <tr>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> {{$item->zone_name_kh}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->destination_phone}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="float:right;">
                                {{ $item->payment_type_id != 2 ? '$' . number_format($item->amount_usd, 2) : '$0.00' }}
                            </span>
                            </td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> {{ $item->payment_type_id != 2 ? number_format($item->amount_khr, 0) . ' ៛' : '0 ៛' }}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_fee,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left">{{ getRemark($item->remark_id)}}</span>
                                <span>{{getReason($item->reason_id)}}  {{ $item->payment_type_id == 2 ? $item->way_pay : '' }} </span>
                                <span style="float:right;">{{(@$item->notes)}}</span>
                                </td>
                        </tr>
                    @endforeach
                    <tr>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;" colspan="4">សរុប</td>                            
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalPodUsd,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($totalPodKhr,0)}} ៛</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalServicefee,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;">{{number_format($totalServicefeeKHR,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($totalCarfeeUSD,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;">{{number_format($totalCarfeeKHR,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;"></span> <span style="float:right;"></span></td>

                    </tr>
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
                    @foreach($shop['inprogress'] as $item)
                            <?php
                            $inpAmountUsd += $item->amount_usd;
                            $inpAmountKhr += $item->amount_khr;
                            $inpAmountfee += $item->service_fee;
                            ?>
                        <tr>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$i++}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->zone_name_kh}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->destination_phone}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($item->amount_khr,0)}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left">{{ getRemark($item->remark_id)}}</span>
                                <span>{{getReason($item->reason_id)}} </span>
                                <span style="float:right">{{(@$item->notes)}}</span>
                        </td>
                        @endforeach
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
                
                        @foreach($shop['cancel'] as $item)
                        <?php
                        $canAmountUsd += $item->amount_usd;
                        $canAmountKhr += $item->amount_khr;
                        $canAmountfee += $item->service_fee;
                        ?>
                        <tr>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$i++}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->zone_name_kh}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->destination_phone}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($item->amount_khr,0)}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left">{{getRemark($item->remark_id)}}</span>
                                <span>{{getReason($item->reason_id)}} </span>
                                <span style="float:right">{{ (@$item->notes)}}</span>
                        </tr>
                        @endforeach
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
                        @foreach($shop['return'] as $item )
                        <?php
                        $reAmountUsd += $item->amount_usd;
                        $reAmountKhr += $item->amount_khr;
                        $reAmountfee += $item->service_fee;
                        ?>
                        <tr>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{Date("d/m/y",strtotime($item->submitted_on_date)) }}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> {{$item->zone_name_kh}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->destination_phone}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->amount_usd,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($item->amount_khr,0)}}</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($item->service_fee,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feekhr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">$</span> <span style="float:right;"> {{number_format($item->service_feecar,2)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($item->service_feecar_khr,)}}</span></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left">{{getRemark($item->remark_id)}}</span>
                                <span>{{getReason($item->reason_id)}} </span>
                                <span style="float:right">{{ (@$item->notes)}}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tr>
                @endif
               
                @if($shop['ProductsReport']->count())
                    <tr style="border:1px solid;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="11">របាយការណ៍ស្តុក</td>
                    </tr>
                    <tr>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ល.រ</td>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">កាលបរិច្ឆេទ</td>
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ផលិតផល</td> 
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ស្តុកដើមគ្រា</td> 
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ស្តុកចូល</td>  
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> ស្តុកចេញ</td>   
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> ស្តុកចុងគ្រា</td>  
                                                        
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
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"> {{ isset($shop_success[0]) ? isset($shop_success[0]) ? $shop_success[0]->closed_date : '' : '' }}</td>
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{$item->name_khr}}</td>
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{getProductsBeginReports($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0 }}</td>
                        <td colspan="2" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{getStockInByUnitString($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0}}</td>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{getStockOutByUnitString($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0}}</td>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{getProductsEndingReports_new($item->id,isset($shop_success[0]) ? $shop_success[0]->closed_date : '',$item->client_id) ?? 0 }}</td>
                        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"></td>
                    </tr>
                    @endforeach
                @endif

       
        <tr>
           
            <div style="width:100%; display:flex; justify-content:flex-end;width: 50%;">
                <table style="border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px;">
                    <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="3" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                តារាងទូទាត់ប្រាក់ជាមួយអតិថិជន
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">បរិយាយ</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ដុល្លារ</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ខ្មែរ</td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                ប្រាក់សរុប
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span> <span style="float: right;">{{ number_format($totalPodUsd,2) }}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            <span style="text-align:left;">៛</span> <span style="float: right;"> {{ number_format($totalPodKhr,0) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សេវាដឹក
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalServicefee,2)}}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalServicefeeKHR,0)}}</span>
                            </td>
                            
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សេវាផ្ញើតាមខេត្ត
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalCarfeeUSD,2)}}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalCarfeeKHR,0)}}</span>
                            </td>
                            
                        </tr>

                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សរុបទឹកប្រាក់ត្រូវបានទូទាត់
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;color:rgb(221, 30, 30)">$</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">  {{ number_format((float) $amountPaidUsd, 2) }}
                                </span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;color:rgb(221, 30, 30)">៛</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">{{ number_format((float) $amountPaidKhr, 0) }}
                                </span>
                            </td>
                        </tr>
                </table>
            </div>
          
        </tr>
            @endforeach
        @endif
</table>

    {{-- @if(!empty($end_date))
        @foreach($reports as $shop) 
            <div style="width:100%; display:flex; justify-content:flex-end;">
                <table style="border-collapse: collapse; font-family: 'Battambang', 'Roboto', sans-serif !important; font-size: 14px;">
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="3" style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                តារាងទូទាត់ប្រាក់ជាមួយអតិថិជន
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">បរិយាយ</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ដុល្លារ</td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">ខ្មែរ</td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                ប្រាក់សរុប
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span> <span style="float: right;">{{ number_format($totalPodUsd,2) }}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                            <span style="text-align:left;">៛</span> <span style="float: right;"> {{ number_format($totalPodKhr,0) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សេវាដឹក
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalServicefee,2)}}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalServicefeeKHR,0)}}</span>
                            </td>
                            
                        </tr>
                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សេវាផ្ញើតាមខេត្ត
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">$</span><span style="float: right;">{{number_format($totalCarfeeUSD,2)}}</span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;">៛</span><span style="float: right;">{{number_format($totalCarfeeKHR,0)}}</span>
                            </td>
                            
                        </tr>

                        <tr>
                            <td colspan="8"></td>
                            <td style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                សរុបទឹកប្រាក់ត្រូវបានទូទាត់
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;color:rgb(221, 30, 30)">$</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">  {{ number_format((float) $amountPaidUsd, 2) }}
                                </span>
                            </td>
                            <td  style="font-size:10px;font-family:'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                <span style="text-align:left;color:rgb(221, 30, 30)">៛</span><span style="float: right;color:rgb(221, 30, 30);font-size:16px">{{ number_format((float) $amountPaidKhr, 0) }}
                                </span>
                            </td>
                        </tr>
                </table>
            </div>
        @endforeach
    @endif    --}}


        
