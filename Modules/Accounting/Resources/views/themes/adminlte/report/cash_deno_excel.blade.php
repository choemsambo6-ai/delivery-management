<?php 
    use KhmerDateTime\KhmerDateTime;
        if(!empty($_GET['end_date'])){   
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        }else{
            $dateTime = KhmerDateTime::parse(NOW());
        }
    use Modules\Loan\Entities\Loan;
    $i=1;
?>
<table>    
    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <td >   
            <table>
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Khmer OS Content';">
                    <td colspan="4" style="text-align:center;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;">
                        របាយការណ៍សាច់ប្រាក់            
                    </td>
                </tr>  
                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td colspan="4" style="text-align:center;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">                                    
                        <span style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                    </td>
                </tr>
            </table>
            <div style="width:100%">
                <div style="width:100%;float:left">
                    <table>     
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td colspan="4" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">តារាងផ្ទៀងផ្ទាត់(ប្រាក់រៀល)</td>
                        </tr>                                               
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រភេទលុយ</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គុណ</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួន</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុប</td>
                        </tr>
                        <?php
                            $data_total_kh = get_total_deno($branch_id,$loan_officer_id,$end_date,2);
                        ?>
                        @foreach($denokh as $item)
                            <?php 
                                $i=1;
                                $total_amount = 0 ;
                                $datakh = get_denocaskh($item->id,$branch_id,$loan_officer_id,$end_date);
                        
                            ?>
                
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($item->name,0)}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">x</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                        </tr>
                        @endforeach
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>សរុប</b></td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data_total_kh->totalqty}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($data_total_kh->total,0)}}</td>
                        </tr>
                    </table>
                </div>
                <div  style="width:100%;float:left">
                    <table>     
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td colspan="4" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">តារាងផ្ទៀងផ្ទាត់(ប្រាក់ដុល្លារ)</td>
                        </tr>                                               
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រភេទលុយ</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">គុណ</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ចំនួន</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">សរុប</td>
                        </tr>
                        <?php
                            $data_total_usd = get_total_deno($branch_id,$loan_officer_id,$end_date,1);
                        ?>
                        @foreach($denousd as $item)
                            <?php 
                                $i=1;
                                $total_amount = 0 ;
                                $datakh = get_denocasusd($item->id,$branch_id,$loan_officer_id,$end_date);
                        
                            ?>
                
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($item->name,0)}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">x</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                        </tr>
                        @endforeach
                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><b>សរុប</b></td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{$data_total_usd->totalqty}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{number_format($data_total_usd->total,0)}}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
        </td>
    </tr> 
    
</table>  