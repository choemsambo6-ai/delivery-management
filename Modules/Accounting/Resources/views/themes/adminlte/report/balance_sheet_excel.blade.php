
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
        
            <table style="width:100%;">                                              
                <tr>
                    <td>
              
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:left;" colspan="4">                       
                                    <span style="font-family: 'Khmer OS Content';font-size:18px !important;">
                                        Balance Sheet
                                    </span>
                                </td>                               
                            </tr>
                            <tr>                    
                                <td style="text-align:left;" colspan="4">
                                    <span style="font-family: 'Khmer OS Content';font-size:16px !important;margin-top:-15px;">
                                    @if($_GET['branch_id']=="All" || $_GET['branch_id']=="")  All Branch Branch @else {{ get_branchName($_GET['branch_id'])->name }}  @endif                                               
                                    </span>
                                </td>                    
                            </tr>  
                            <tr>
                                <td colspan="4">      
                                    <span  style="margin-top:10px;text-align:left;font-weight:bold;font-family: 'Khmer OS Content';font-size:10px;">
                                        Currency All Currencies                
                                    </span> 
                                                        
                                </td>
                            </tr>          
                            <tr>
                                <td colspan="4">
                                    <span style="text-align:left;font-size:10px;font-family: 'Khmer OS Content';margin-top:-12px;"><span style="font-weight:bold">AS OF៖</span> {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</span>
                                </td>
                            </tr>
                        </table>
                        <table style="width:100%;">
                            <thead>
                                <tr style="border:1px solid;background-color: #eef0f2;font-family: 'Khmer OS Content';font-size:10px;margin:0;padding:5px;">
                                    <th style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:300px;"><span style="margin-left:10px;font-size:10px;font-family: 'Khmer OS Content';width:300px;">DESCRIPTION</span></th>
                                    <!-- <th style="margin:0;padding:5px;"><span style="margin-left:10px;font-size:10px;font-family: 'Khmer OS Content';">CCY</span></th> -->
                                    <th style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:100px;"><span style="margin-left:10px;font-size:10px;font-family: 'Khmer OS Content';width:100px;">USD BALANCE</span></th>
                                    <th style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:100px;"><span style="margin-left:10px;font-size:10px;font-family: 'Khmer OS Content';width:100px;">KHR BALANCE</span></th>
                                    <th style="border: 2px solid #00000085 !important;padding:5px;margin:0;padding:5px;border-right:1px solid;width:100px;"><span style="margin-left:10px;font-size:10px;font-family: 'Khmer OS Content';width:100px;">BASED BALANCE</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            //group the results
                            $rate = DB::table("exchange_rate_history")->latest('id')->first();
                        
                            $buys_rate = $rate->rate_buy;
                            $sale_rate = $rate->rate_sale;
                            $nbc_rate = $rate->nbc_rate;
                            ?>
                            <!-- <tr style="font-family: 'Khmer OS Content';font-size:10px;margin:0;padding:5px;">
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
                                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:10px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">@if(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate)<0) ({{ number_format(-($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),0) }}) @else {{ number_format(($netIncome_usd[0]->netIncome+$netIncome_khr[0]->netIncome/$nbc_rate),0) }} @endif</td>
                                                                
                                                            </tr>
                                                            @elseif($row->reptype==5 && $row->repkey=="0005")
                                                            <?php 
                                                                $LIABILITIESEQUITY=get_TOTALLIABILITIESEQUITY($row->reptype,$end_date,$branch_id,$currency_id);
                                                                
                                                            ?>
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span>{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3"> {{ number_format($LIABILITIESEQUITY[0]->credit_USD - $LIABILITIESEQUITY[0]->debit_USD + (($LIABILITIESEQUITY[0]->credit_KHR - $LIABILITIESEQUITY[0]->debit_KHR)/$nbc_rate) + $total_netIncome,0) }}</td>
                                                            </tr>
                                                            @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;margin-left:10px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span>{{ $row->caption}}<span></td>
                                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;" colspan="3">
                                                                    @if($total_assets<0) 
                                                                        ({{ number_format(-$total_assets,0) }}) 
                                                                    @else 
                                                                        @if($total_assets!=0)
                                                                            {{ number_format($total_assets,0) }} 
                                                                        @endif 
                                                                    @endif
                                                                </td>
                                                               
                                                            </tr>
                                                            @endif
                                                        @else
                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:10px;">{{ $row->caption}}<span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif boto', sans-serif !imp!important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:16px;border:1px solid;font-family: 'Battambang', 'Roortant;"></td>
                                                            </tr>
                                                       

                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $val->name}}</span></td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"> </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endif

                                                    @elseif($row->PrintLevel==2) 
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:15px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                        </tr>
                                                        @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                            @if($val->account_type=="asset")
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} ) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                </tr>
                                                            @else                                                                       
                                                                <tr>
                                                                    <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                    <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_USD-$val->debit_USD<0))  ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_KHR-$val->debit_KHR<0))  ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }} @endif</td>
                                                                    <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ( {{ number_format(-($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_KHR - $val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }} @endif</td>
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
                                                                <td style="font-weight:bold;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:25px;">{{ $row->caption}}</span></td>                                                              
                                                                <td style="margin:0;padding:5px;text-align:right;border:1px solid;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">
                                                              
                                                                @if($total_assets<0) ({{ number_format(-$total_assets,0) }}) @else @if($total_assets!=0){{ number_format($total_assets,0) }} @endif @endif 
                                                                @if($total_liabilities<0) ({{ -$total_liabilities }}) @else  @if($total_liabilities!=0){{ number_format($total_liabilities,0)  }} @endif @endif
                                                                @if($total_equities <0) ({{ -($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate) }}) @else  @if($total_equities!=0){{ number_format($total_equities+$re_usd[0]->RetainedEarnings+$re_khr[0]->RetainedEarnings/$nbc_rate,0) }} @endif @endif
                                                                </td>
                                                            </tr>       

                                                        @else

                                                            <tr>                                                            
                                                                <td style="font-weight:bold;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:25px;">{{ $row->caption}}</span></td>
                                                                <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                                <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            </tr>
                                                           
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    </tr>

                                                                @else
                                                                        
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD)<0)  ({{ number_format(-($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR)/$nbc_rate + ($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif

                                                    @elseif($row->PrintLevel==4)
                                                        <tr>                                                            
                                                            <td style="font-weight:bold;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:35px;">{{ $row->caption}}</span></td>
                                                            <!-- <td style="margin:0;padding:5px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td> -->
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                            <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                        </tr>

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_USD - $val->credit_USD)<0) ({{ number_format(-($val->debit_USD - $val->credit_USD),0) }}) @else {{ number_format(($val->debit_USD - $val->credit_USD),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->debit_KHR - $val->credit_KHR)<0) ({{ number_format(-($val->debit_KHR - $val->credit_KHR),0) }}) @else {{ number_format(($val->debit_KHR - $val->credit_KHR),0) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"></td>
                                                                    </tr>
                                                                @else                                                                  
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;">{{ $val->name}}</span></td>
                                                                        <!-- <td></td> -->
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_USD-$val->debit_USD),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_KHR-$val->debit_KHR)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR),0) }}  @endif</td>
                                                                        <td style="margin:0;padding:5px;border:1px solid;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD)<0) ({{ number_format(-($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }}) @else {{ number_format(($val->credit_KHR-$val->debit_KHR)/$nbc_rate + ($val->credit_USD-$val->debit_USD),0) }} @endif</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @else

                                                        @if($row->totaltf!="T")
                                                            @foreach(get_accountNumber($row->reptype,$row->repkey,$end_date,$branch_id,$currency_id) as $key=>$val)
                                                                @if($val->account_type=="asset")
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit))}} @endif </td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td style="margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;"><span style="margin-left:45px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $val->name}}</span></td>
                                                                        <!-- <td style="margin:0;padding:5px;text-align:center;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($val->ccy_type==1) USD @else KHR @endif</td> -->
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==1 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit))) }} @else {{ number_format(($val->credit - $val->debit)) }} @endif</td>
                                                                        <td style="margin:0;padding:5px;text-align:right;font-size:10px;font-family: 'Khmer OS Content';vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">@if($val->ccy_type==2 || ($val->credit - $val->debit)<0) {{ (number_format(-($val->credit - $val->debit) / $nbc_rate)) }}  @else {{ number_format(($val->credit - $val->debit))}} @endif </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        @endif


                                                    @endif

                                                @endforeach
                            
                            </tbody>
                        </table>
                    
                    </td>
                </tr>               
            </table>           