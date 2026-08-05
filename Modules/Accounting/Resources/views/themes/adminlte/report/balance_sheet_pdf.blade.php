<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/adminlte.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('themes/adminlte/css/custom.css') }}" type="text/css"/>
        <link rel="preload" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Battambang:400,700&amp;subset=khmer"></noscript>
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">   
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
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29cm;
            min-height: 29.7cm;          
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
            font-size:18px !important;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;      
             
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm;
                min-height: 29.7cm;                   
                }
                
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>

            <page size="A4" style="padding:10px;">                  
                    <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:65px;"/>
                            
                        @endif    -->
                        <table style="width:100%;"> 
                            <tr>
                                <td>

                                            <table style="width:100%;">
                                                <tr style="margin-top:-10px;">
                                                    <td style="text-align:left;">                       
                                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                                            Balance Sheet
                                                        </span>
                                                    </td>                               
                                                </tr>
                                                <tr>                    
                                                    <td style="text-align:left;">
                                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                                        @if($_GET['branch_id']=="All" || $_GET['branch_id']=="")  All Branch Branch @else {{ get_branchName($_GET['branch_id'])->name }}  @endif                                               
                                                        </span>
                                                    </td>                    
                                                </tr>  
                                                <tr>
                                                    <td>      
                                                        <span  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                                            Currency All Currencies                
                                                        </span> 
                                                        <hr style="border: 1px solid #19191b;"/>                     
                                                    </td>
                                                </tr>          
                                                <tr>
                                                    <td>
                                                        <span style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">AS OF៖</span> {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</span>
                                                    </td>
                                                </tr>
                                            </table>
                                                <table>
                                                    <tr style="background-color: #eef0f2;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;margin:0;padding:5px;">
                                                        <th style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">DESCRIPTION</span></th>
                                                        <!-- <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">CCY</span></th> -->
                                                        <th style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">USD BALANCE</span></th>
                                                        <th style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">KHR BALANCE</span></th>
                                                        <th style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">BASED BALANCE</span></th>
                                                    </tr>

                                                <tbody>
                                                <?php
                                                //group the results
                                                $rate = DB::table("exchange_rate_history")->latest('id')->first();
                                               
                                                $buys_rate = $rate->rate_buy;
                                                $sale_rate = $rate->rate_sale;
                                                $nbc_rate = $rate->nbc_rate;
                                                ?>
                                                <!-- <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;margin:0;padding:5px;">
                                                    <td colspan="4" class="text-left" style="font-weight:bold;margin:0;padding:5px;"><span style="margin-left:20px;">ASSETS</span>
                                                    </td>
                                                </tr> -->

                                                @foreach($report_captions as $row)
                                                    @if($row->PrintLevel==1)
                                                        @if($row->totaltf=="T")
                                                            <?php 
                                                                $assets = [];
                                                                $liabilities = [];
                                                                $equities = [];
                                                                $total_assets = 0;
                                                                $total_liabilities = 0;
                                                                $total_equities = 0;
                                                                $total_income = 0;
                                                                $re_usd=DB::select("select fn_return_earning('".$branch_id."',1,'".$end_date."') as RetainedEarnings");
                                                                $re_khr=DB::select("select fn_return_earning('".$branch_id."',2,'".$end_date."') as RetainedEarnings");
                                                                
                                                                $netIncome_usd=DB::select("select fn_netIncome('".$branch_id."',1,'".$end_date."') as netIncome");
                                                                $netIncome_khr=DB::select("select fn_netIncome('".$branch_id."',2,'".$end_date."') as netIncome");
                                                                $total_netIncome = $netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate;
                                                               
                                                                foreach (get_TotalGroupByAccountNumber($row->reptype,$end_date,$branch_id,$currency_id) as $key) {
                                                                    
                                                                    if ($key->account_type == 'asset') {
                                                                        array_push($assets, $key);
                                                                        $total_assets = $total_assets + ($key->debit_USD - $key->credit_USD)+($key->debit_KHR - $key->credit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'equity') {                                                                       
                                                                        array_push($equities, $key);
                                                                        $total_equities = $total_equities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                       
                                                                    }
                                                                    if ($key->account_type == 'liability') {                                                                      
                                                                        $total_liabilities = $total_liabilities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                       
                                                                        
                                                                    }
                                                                   
                                                                   // dd($total_equities);
                                                                    
                                                                }
                                                             
                                                               
                                                            ?>
                                                            @if($row->reptype==3 && $row->repkey=="0007")
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">@if(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate)<0) ({{ number_format(-($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),2) }}) @else {{ number_format(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),2) }} @endif</td>
                                                                
                                                            </tr>
                                                            @elseif($row->reptype==5 && $row->repkey=="0005")
                                                            <?php 
                                                                $LIABILITIESEQUITY=get_TOTALLIABILITIESEQUITY($row->reptype,$end_date,$branch_id,$currency_id);
                                                                
                                                            ?>
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3"> {{ number_format($LIABILITIESEQUITY[0]->credit_USD - $LIABILITIESEQUITY[0]->debit_USD + (($LIABILITIESEQUITY[0]->credit_KHR - $LIABILITIESEQUITY[0]->debit_KHR)/$nbc_rate) + $total_netIncome,2) }}</td>
                                                            </tr>
                                                            @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">
                                                                    @if($total_assets<0) 
                                                                        ({{ number_format(-$total_assets,2) }}) 
                                                                    @else 
                                                                        @if($total_assets!=0)
                                                                            {{ number_format($total_assets,2) }} 
                                                                        @endif 
                                                                    @endif
                                                                </td>
                                                               
                                                            </tr>
                                                            @endif
                                                        @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:10px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            </tr>
                                                       

                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                        
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"> </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endif

                                                    @elseif($row->PrintLevel==2) 
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:15px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                        </tr>
                                                        @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                            @if($val->account_type=="asset")
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;text-align:right;border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }} ) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }} @endif</td>
                                                                </tr>
                                                            @else                                                                       
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD-$val->debit_USD<0))  ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR<0))  ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ( {{ number_format(-($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),2) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),2) }} @endif</td>
                                                                </tr>
                                                            @endif

                                                        @endforeach
                                                    
                                                              
                                                    @elseif($row->PrintLevel==3)

                                                        @if($row->totaltf=="T")
                                                            <?php 
                                                                $assets = [];
                                                                $liabilities = [];
                                                                $equities = [];
                                                                $total_assets = 0;
                                                                $total_liabilities = 0;
                                                                $total_equities = 0;
                                                                
                                                                $re_usd=DB::select("select fn_return_earning('".$branch_id."',1,'".$end_date."') as RetainedEarnings");
                                                                $re_khr=DB::select("select fn_return_earning('".$branch_id."',2,'".$end_date."') as RetainedEarnings");
                                                               
                                                               
                                                                foreach (get_accountNumber_group($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key) {
                                                                    if ($key->account_type == 'asset') {
                                                                        array_push($assets, $key);
                                                                        $total_assets = $total_assets + ($key->debit_USD - $key->credit_USD)+($key->debit_KHR - $key->credit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'equity') {                                                                       
                                                                        array_push($equities, $key);
                                                                        $total_equities = $total_equities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'liability') {
                                                                        array_push($liabilities, $key);
                                                                        $total_liabilities = $total_liabilities + ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                    if ($key->account_type == 'income') {
                                                                        array_push($liabilities, $key);
                                                                        $total_liabilities = $total_liabilities +  ($key->credit_USD - $key->debit_USD)+($key->credit_KHR - $key->debit_KHR)/ $nbc_rate;
                                                                        
                                                                    }
                                                                }
                
                                                            ?>

                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:25px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>                                                              
                                                                <td style="margin:0;padding:5px;text-align:right;border:1px solid;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">
                                                              
                                                                @if($total_assets<0) ({{ number_format(-$total_assets,0) }}) @else @if($total_assets!=0){{ number_format($total_assets,2) }} @endif @endif 
                                                                @if($total_liabilities<0) ({{ -$total_liabilities }}) @else  @if($total_liabilities!=0){{ number_format($total_liabilities,2)  }} @endif @endif
                                                                @if($total_equities <0) ({{ -($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate) }}) @else  @if($total_equities!=0){{ number_format($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate,2) }} @endif @endif
                                                                </td>
                                                            </tr>       

                                                        @else

                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:25px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            </tr>

                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                              
                                                                @if($val->account_type=="asset")
                                                                    
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }} @endif</td>
                                                                    </tr>

                                                                @else
                                                                        
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0)  ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),2) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif

                                                    @elseif($row->PrintLevel==4)
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;border:1px solid;"><span style="margin-left:35px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                        </tr>

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}} </span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                    </tr>
                                                                @else                                                                  
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),2) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),2) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @else

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit),2)}} @endif </td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;border:1px solid;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit),2)}} @endif </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @endif

                                                @endforeach
                                                
                                                </tbody>

                                            </table>
                                        </td>
                                        </td>
                                    </tr>               
                                    <tr>
                                        <td>
                                            <table style="text-align:center;" class="table table-borderless">
                                                <tr>
                                                    <td style="width:25%" align="center">
                                                        <div>
                                                            <br/>
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ និងឯកភាព</h6>
                                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="width:50%" align="center">
                                                        <div>
                                                            <br/>
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="width:50%" align="center">
                                                        <div class="text-right" style="font-size:16px;">
                                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                        </div>
                                                        <div style="margin-top:10px;">
                                                            <div class="text-center">
                                                                <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>                                                                
                                                                <div style="padding-top: 60px;;font-size:16px;">......................</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table> 
                                </td>
                            </tr>   

                        
                        </table>    
            </page>
    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
                // var url = "{{ route('accounting.end_off_days.print_fees') }}";
                // window.location.href=url;
            };
            
        });
    </script>
</html>
