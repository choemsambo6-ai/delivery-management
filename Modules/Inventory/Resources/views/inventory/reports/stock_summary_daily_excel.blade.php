
<table>
     <?php 
        use KhmerDateTime\KhmerDateTime;
        use Modules\Loan\Entities\Delivery;
        if($_GET['start_date'] == $_GET['end_date']){
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        }else if($_GET['start_date'] != $_GET['end_date']){
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        }else{
            $dateTime = KhmerDateTime::parse(NOW());
        }
        
   
    ?>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="4"> របាយការណ៍បញ្ជីស្តុកទំនិញប្រចាំថ្ងៃ </td>
    </tr>
    <tr>
        <td colspan="4"> 
            <p style="text-align:left;font-size:16px;margin-top:-16px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                                                   
        </td>
    </tr>  
    <tr>
        <td colspan="4">
            <p style="text-align:left;font-size:14px;margin-top:-12px;">ឈ្មោះហាង ៖ @if(count($clientarray ) ==1) @php $client = DB::table('clients')->whereIn('id', $clientarray)->first();  @endphp    {{ $client->first_name }} {{ $client->last_name }} @else All @endif</p>
        </td>
    </tr>  
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះទំនិញ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួន (ឯកតា)</td>
    </tr>
    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ស្តុកចុងគ្រា</td>
    </tr>
    <?php 
        $i=1;
        $total_stock=0;
    ?>
    @foreach($ProductsReport as $data)

    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$i++}}</td>
        <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->code}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->name_khr}}</td>
        <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td> -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{getProductsEndingReports_new($data->id,$end_date,$data->client_id) ?? 0 }}</td>
    </tr>
    @endforeach
       <?php 
        $i=1;
        $total_stock_in=0;
    ?> 
    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ចំនួនស្តុកចូលប្រចាំថ្ងៃតាមហាង</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះទំនិញ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួន (ឯកតា)</td>
    </tr>
        @foreach($StockInReport as $data)
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$i++}}</td>
        <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->code}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->name_khr}}</td>
        <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td>   -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{getStockInByUnitString($data->id,$end_date,$data->client_id)}}</td>
    </tr>
    @endforeach
    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="4">ចំនួនស្តុកចេញប្រចាំថ្ងៃតាមហាង</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">លេខកូដ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះទំនិញ</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួន (ឯកតា)</td>
    </tr>
    <?php 
    $i=1;
    $total_stock_out=0;
    ?>
    @foreach($StockOutReport as $data)
    <?php 
        $total_stock_out +=getProductStockOutReports($data->id,$end_date);
    ?>
    <tr>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$i++}}</td>
        <!-- <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td> -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->code}}</td>
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data->name_khr}}</td>
        <!-- <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:center;">{{$data->unit_name}}</td>   -->
        <td style="font-size:10px;font-family:'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{getStockOutByUnitString($data->id,$end_date,$data->client_id)}}</td>
    </tr>
    @endforeach
   
</table>
        
