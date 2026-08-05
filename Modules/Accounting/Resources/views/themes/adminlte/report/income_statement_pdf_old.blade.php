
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
            if($_GET['start_date'] == $_GET['end_date']){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else if($_GET['start_date'] != $_GET['end_date']){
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
            width: 21cm;
            min-height: 29.7cm;        
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
            font-size:12px !important;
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
                height: auto;                 
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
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
                   
                <table style="width:100%;">
                    <tr>
                        <td>
                        <table style="width:100%">
                                <tr style="margin-top:-10px;">
                                    <td style="text-align:left;">                       
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                            Profit && Loss
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>                    
                                    <td style="text-align:left;">
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                        @if($_GET['branch_id']!="") សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name }}</span>  @else All Branch @endif                                                   
                                        </span>
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td>      
                                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                            Currency All Currencies                
                                        </p> 
                                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                    </td>
                                </tr>          
                                <tr>
                                    <td>
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖​ </span> {{ date("d-M-Y",strtotime($_GET['start_date'])) }} To {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        
                                    </td>
                                </tr>   
                            </table>
                                <table style="width:100%">
                                    <thead >                                           
                                        <tr style="background-color: #D1F9FF">
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{trans_choice('accounting::general.gl_code',1)}}</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;width:60%;">Description</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Current Month</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">YTD</th>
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
                                            <?php
                                        
                                            $debit_total_ex = 0;
                                            $debit_total_YTDex = 0;

                                            $credit_total_in = 0;
                                            $credit_total_YTDin = 0;
                                            ?>
                                            @foreach($income as $key)
                                                <?php
                                                $dr = 0;
                                                $cr = get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->credit;
                                                $credit_total_in = $credit_total_in + get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->credit;
                                                $class = 'text-success';
                                                $credit_total_YTDin = $credit_total_YTDin + get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->credit;

                                                ?>
                                                @if(!empty($cr))
                                                    <tr>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $key->gl_code }}</td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            {{$key->name}}
                                                        </td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            @if(!empty($dr))
                                                                {{ number_format($dr,0) }}
                                                            @else
                                                                {{ number_format($cr,0) }}
                                                            @endif
                                                        </td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            {{ number_format(get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->credit,0) }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            @if($credit_total_in>0)
                                                <tr>
                                                    <td colspan="2" style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>Total Income</b></td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($credit_total_in,0)}}</td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($credit_total_YTDin,0)}}</td>
                                                </tr>
                                            @endif

                                            @foreach($expense as $key)
                                                <?php
                                            
                                                $cr = 0;
                                                $dr = get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->debit;                                         
                                                $class = 'text-danger';
                                                $debit_total_ex = $debit_total_ex+get_incomecurrectMonth($key->gl_code,$start_date,$end_date,$branch_id)->debit;                                         
                                                $debit_total_YTDex  = $debit_total_YTDex + get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->debit;
                                                ?>
                                                @if(!empty($dr))
                                                    <tr>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $key->gl_code }}</td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            {{$key->name}}
                                                        </td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                @if(!empty($dr))
                                                                    {{ number_format($dr,0) }}
                                                                @else
                                                                    {{ number_format($cr,0) }}
                                                                @endif
                                                        </td>
                                                        <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                {{ number_format(get_incomeyeartodate($key->gl_code,$end_date,$branch_id)->debit,0) }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            @if($debit_total_ex>0)
                                            <tr>
                                                <td colspan="2"style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>Total Expense</b></td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($debit_total_ex,0)}}</td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($debit_total_YTDex,0)}}</td>
                                            </tr>
                                            @endif
                                            <?php 
                                                $netIncome_usd=DB::select("select fn_netIncome('".$branch_id."',1,'".$end_date."') as netIncome");
                                                $netIncome_khr=DB::select("select fn_netIncome('".$branch_id."',2,'".$end_date."') as netIncome");
                                            ?>
                                            <tr>
                                                <td colspan="2" style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>{{trans_choice('accounting::general.net_income',1)}}</b></td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($credit_total_in-$debit_total_ex)<0) ({{ number_format(-($credit_total_in-$debit_total_ex),0)}}) @else {{ number_format($credit_total_in-$debit_total_ex,0) }} @endif</td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if(($credit_total_YTDin-$debit_total_YTDex)<0) ({{ number_format(-($credit_total_YTDin-$debit_total_YTDex),0) }}) @else {{ number_format($credit_total_YTDin-$debit_total_YTDex,0) }} @endif</td>
                                                
                                            </tr>
                                        </tfoot>
                                
                                </table>
                        </td>
                    </tr>                          
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:25%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">បានឃើញនឺងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:12px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:12px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:12px;margin-top:-15px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">គណនេយ្យករ</h6>
                                                
                                                <div style="padding-top: 60px;;font-size:12px;">......................</div>
                                            </div>
                                        </div>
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
