@php
    use KhmerDateTime\KhmerDateTime;
    use Illuminate\Support\Carbon;
    use Modules\Loan\Entities\DeliveryTransactionDetail;
    $dateTime = \KhmerDateTime\KhmerDateTime::parse(now());
    $today = date('Y-m-d');
   
    $i=1;
    $shop_success = DeliveryTransactionDetail::query()
        ->join("payment_transactions_details", "payment_transactions_details.reference", "=", "delivery_transactions_detail.reference")
        ->join("payment_types", "payment_types.id", "=", "delivery_transactions_detail.payment_type_id")
        ->leftJoin("zone","zone.id","=","delivery_transactions_detail.zone_id")
        ->where("delivery_transactions_detail.client_id", $client_id)
        ->where("delivery_transactions_detail.reference", $reference)
        // ->where("delivery_transactions_detail.created_on", $end_date)
        ->whereIn("delivery_transactions_detail.status", ['Completed','closed'])
        ->selectRaw("
            delivery_transactions_detail.*,
            zone.zone_name_kh,
            payment_types.name as way_pay,
            payment_transactions_details.khr,
            payment_transactions_details.usd
        ")
        ->orderby('submitted_on_date','asc')
        ->get();
    

    $inprogress = DB::table("delivery_transactions_detail")
        ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
        ->where("client_id", $client_id)
        ->where("reference", $reference)
        ->where("delivery_transactions_detail.status", "Delivery")
        ->selectRaw("
            delivery_transactions_detail.*,
            zone.zone_name_kh
        ")
        ->orderby('submitted_on_date','asc')
        ->get();
    $cancel = DB::table("delivery_transactions_detail")
        ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
        ->where('client_id',$client_id)
        ->where("reference", $reference)
        ->whereIn('delivery_transactions_detail.status',['Cancel','ReturnToStock'])
        ->selectRaw("
            delivery_transactions_detail.*,
            zone.zone_name_kh
        ")
        ->orderby('submitted_on_date','asc')
        ->get();
    $return = DB::table("delivery_transactions_detail")
        ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
        ->where('client_id',$client_id)
        ->where("reference", $reference)
        ->where('delivery_transactions_detail.status','ReturnToShop')
        ->selectRaw("
            delivery_transactions_detail.*,
            zone.zone_name_kh
        ")
        ->orderby('submitted_on_date','asc')
        ->get();
    $instock = DB::table("delivery_transactions_detail")
        ->leftJoin("zone", "zone.id", "=", "delivery_transactions_detail.zone_id")
        ->where('client_id',$client_id)
        ->where("reference", $reference)
        ->whereIn('delivery_transactions_detail.status',['Booking','active','Dispatch'])
        ->selectRaw("
            delivery_transactions_detail.*,
            zone.zone_name_kh
        ")
        ->orderby('submitted_on_date','asc')
        ->get();
        $totalPodUsd=0;
        $totalPodKhr=0;
        $totalServicefee=0;
        $amountPaidUsd = 0;
        $amountPaidKhr = 0;
        $shop_infor = DB::table("clients")
        ->selectRaw("CONCAT(first_name,' ',last_name) as names, mobile, created_date")
        ->where('id', $client_id)
        ->first();

    $reportDate = $shop_success->isNotEmpty() && !empty($shop_success->first()->update_status_date)
        ? \Carbon\Carbon::parse($shop_success->first()->update_status_date)->format('d/m/y')
        : \Carbon\Carbon::today()->format('d/m/y');

    $fontStack = "font-family:Battambang; mso-font-alt:Battambang;";
    $border = 'border:1px solid #000000;';
    $headerCell = $fontStack . $border . ' font-size:12px; font-weight:bold; text-align:center; vertical-align:middle; background-color:#d9d9d9;';
    $cell = $fontStack . $border . ' font-size:12px; vertical-align:top;';
    $sectionCell = $fontStack . $border . ' font-size:12px; font-weight:bold; font-style:italic; background-color:#dbd8d7;';
@endphp

<style>
    table, td, th, span, div, strong, em {
        font-family: Battambang !important;
        mso-font-alt: Battambang;
    }
</style>

<table style="width:100%; border-collapse:collapse; {{ $fontStack }}">
    <tr>
        <td colspan="7" style="{{ $fontStack }} font-size:16px; font-weight:bold; text-align:center;">
            របាយការណ៍ឥវ៉ាន់ប្រចាំថ្ងៃ
        </td>
    </tr>
    <tr>
        <td colspan="4" style="{{ $fontStack }} font-size:12px; vertical-align:top;">
            <strong><em>{{ $company_name ?? '' }}</em></strong><br>
            អាស័យដ្ឋាន៖ <em>{{ $company_address ?? '' }}</em><br>
            ទូរស័ព្ទ៖ <em>{{ $company_phone ?? '' }}</em>
        </td>
        <td colspan="3" style="{{ $fontStack }} font-size:12px; vertical-align:top; text-align:right;">
            ឈ្មោះហាង៖ <strong><em>{{ optional($shop_infor)->names }}</em></strong><br>
            ទូរស័ព្ទ៖ <strong>{{ optional($shop_infor)->mobile }}</strong><br>
            កាលបរិច្ឆេទ៖ <strong>{{ $reportDate }}</strong>
        </td>
    </tr>
    <tr>
        <td colspan="7"></td>
    </tr>

    <tr>
        <td style="{{ $headerCell }} width:60px;">ល.រ</td>
        <td style="{{ $headerCell }} width:100px;">កាលបរិច្ឆេទ</td>
        <td style="{{ $headerCell }} width:260px;">បរិយាយ</td>
        <td style="{{ $headerCell }} width:110px;">ទឹកប្រាក់ទទួលបាន ($)</td>
        <td style="{{ $headerCell }} width:120px;">ទឹកប្រាក់ទទួលបាន (៛)</td>
        <td style="{{ $headerCell }} width:100px;">សេវាដឹក</td>
        <td style="{{ $headerCell }} width:220px;">ផ្សេងៗ</td>
    </tr>

    <tr>
        <td colspan="7" style="{{ $sectionCell }}">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
    </tr>
    @php($i = 1)
    @foreach ($shop_success as $item)
    <?php 
            $totalPodUsd += ($item->payment_type_id != 2) ? $item->amount_usd : 0;
            $totalPodKhr += ($item->payment_type_id != 2) ? $item->amount_khr : 0;
            $totalServicefee += $item->service_fee;
            $amountPaidUsd = $item->usd;
            $amountPaidKhr = $item->khr;
        
        ?>
        <tr>
            <td style="{{ $cell }} text-align:center;">{{ $i++ }}</td>
            <td style="{{ $cell }} text-align:center; white-space:nowrap;">{{ date('d/m/y', strtotime($item->submitted_on_date)) }}</td>
            <td style="{{ $cell }}">{{ $item->zone_name_kh }} ({{ $item->destination_phone }})</td>
            <td style="{{ $cell }} text-align:right;">{{ $item->payment_type_id != 2 ? number_format($item->amount_usd, 2) . ' $' : number_format(0, 2) . ' $' }}</td>
            <td style="{{ $cell }} text-align:right;">{{ $item->payment_type_id != 2 ? number_format($item->amount_khr, 0) . ' ៛' : number_format(0, 0) . ' ៛' }}</td>
            <td style="{{ $cell }} text-align:right;">{{ number_format($item->service_fee, 2) . ' $' }}</td>
            <td style="{{ $cell }}">
                {{ trim(($item->remark_id ? getRemark($item->remark_id) : '') . ' ' . ($item->reason_id ? getReason($item->reason_id) : '') . ' ' . $item->way_pay . ' ' . ($item->notes ?? '')) }}
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="3" style="{{ $cell }} font-weight:bold; text-align:right;">សរុប</td>
        <td style="{{ $cell }} font-weight:bold; text-align:right;">{{ number_format($totalPodUsd, 2) . ' $' }}</td>
        <td style="{{ $cell }} font-weight:bold; text-align:right;">{{ number_format($totalPodKhr, 0) . ' ៛' }}</td>
        <td style="{{ $cell }} font-weight:bold; text-align:right;">{{ number_format($totalServicefee, 2) . ' $' }}</td>
        <td style="{{ $cell }}"></td>
    </tr>

    @if ($inprogress->isNotEmpty())
        <tr>
            <td colspan="7" style="{{ $sectionCell }}">ឥវ៉ាន់កំពុងដឹក</td>
        </tr>
        @php($i = 1)
        @foreach ($inprogress as $item)
            <tr>
                <td style="{{ $cell }} text-align:center;">{{ $i++ }}</td>
                <td style="{{ $cell }} text-align:center; white-space:nowrap;">{{ date('d/m/y', strtotime($item->submitted_on_date)) }}</td>
                <td style="{{ $cell }}">{{ $item->zone_name_kh }} ({{ $item->destination_phone }})</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_usd, 2) . ' $' }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_khr, 0) . ' ៛' }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->service_fee, 2) . ' $' }}</td>
                <td style="{{ $cell }}">
                    {{ trim((!empty($item->remark_id) ? getRemark($item->remark_id) : '') . ' ' . (!empty($item->reason_id) ? getReason($item->reason_id) : '') . ' ' . ($item->notes ?? '')) }}
                </td>
            </tr>
        @endforeach
    @endif

    @if ($cancel->isNotEmpty())
        <tr>
            <td colspan="7" style="{{ $sectionCell }}">ឥវ៉ាន់បោះបង់</td>
        </tr>
        @php($i = 1)
        @foreach ($cancel as $item)
            <tr>
                <td style="{{ $cell }} text-align:center;">{{ $i++ }}</td>
                <td style="{{ $cell }} text-align:center; white-space:nowrap;">{{ date('d/m/y', strtotime($item->submitted_on_date)) }}</td>
                <td style="{{ $cell }}">{{ $item->zone_name_kh }} ({{ $item->destination_phone }})</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_usd, 2) }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_khr, 0) }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->service_fee, 2) }}</td>
                <td style="{{ $cell }}">
                    {{ trim((!empty($item->remark_id) ? getRemark($item->remark_id) : '') . ' ' . (!empty($item->reason_id) ? getReason($item->reason_id) : '') . ' ' . ($item->notes ?? '')) }}
                </td>
            </tr>
        @endforeach
    @endif

    @if ($return->isNotEmpty())
        <tr>
            <td colspan="7" style="{{ $sectionCell }}">ឥវ៉ាន់ត្រឡប់</td>
        </tr>
        @php($i = 1)
        @foreach ($return as $item)
            <tr>
                <td style="{{ $cell }} text-align:center;">{{ $i++ }}</td>
                <td style="{{ $cell }} text-align:center; white-space:nowrap;">{{ date('d/m/y', strtotime($item->submitted_on_date)) }}</td>
                <td style="{{ $cell }}">{{ $item->zone_name_kh }} ({{ $item->destination_phone }})</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_usd, 2) . ' $' }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->amount_khr, 0) . ' ៛' }}</td>
                <td style="{{ $cell }} text-align:right;">{{ number_format($item->service_fee, 2) . ' $' }}</td>
                <td style="{{ $cell }}">
                    {{ trim((!empty($item->remark_id) ? getRemark($item->remark_id) : '') . ' ' . (!empty($item->reason_id) ? getReason($item->reason_id) : '') . ' ' . ($item->notes ?? '')) }}
                </td>
            </tr>
        @endforeach
    @endif

    @if ($instock->isNotEmpty())
        <tr>
            <td colspan="7" style="{{ $sectionCell }}">ឥវ៉ាន់ក្នុងស្តុក</td>
        </tr>
    @endif
</table>



<table style="width:100%; border-collapse:collapse; margin-top:14px; {{ $fontStack }}">
    <tr>
        <td colspan="4" style="border:none;"></td>
        <td style="{{ $cell }} font-weight:bold;">ប្រាក់សរុប</td>
        <td colspan="2" style="{{ $cell }} font-weight:bold; text-align:right;">{{ number_format($totalPodUsd, 2) . ' $' }} / {{ number_format($totalPodKhr, 0) }} រៀល</td>
    </tr>
    <tr>
        <td colspan="4" style="border:none;"></td>
        <td style="{{ $cell }} font-weight:bold;">សេវាដឹក</td>
        <td colspan="2" style="{{ $cell }} font-weight:bold; text-align:right;">{{ number_format($totalServicefee, 2) . ' $' }}</td>
    </tr>
    <tr>
        <td colspan="4" style="border:none;"></td>
        <td style="{{ $cell }} font-weight:bold;">ប្រាក់ត្រូវបានទទួល</td>
        <td colspan="2" style="{{ $cell }} font-weight:bold; color:#960f0f; text-align:right;">
           {{ number_format((float) $amountPaidUsd, 2) }}/{{ number_format((float) $amountPaidKhr, 0) }}  រៀល
        </td>
    </tr>
    <tr>
        <td colspan="4" style="border:none;"></td>
        <td colspan="3" style="{{ $fontStack }} font-size:12px; text-align:left; padding-top:8px; border:none;">
            ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
        </td>
    </tr>
</table>

<table style="width:100%; border-collapse:collapse; margin-top:30px; {{ $fontStack }}">
    <tr>
        <td colspan="3" style="{{ $fontStack }} font-size:12px; text-align:center; vertical-align:top;">
            បានឃើញ និងឯកភាព
        </td>
        <td colspan="4" style="border:none;"></td>
    </tr>
    <tr>
        <td colspan="3" style="{{ $fontStack }} font-size:12px; text-align:center; height:70px; vertical-align:bottom;">
            ..................
        </td>
        <td colspan="4" style="border:none;"></td>
    </tr>
</table>
