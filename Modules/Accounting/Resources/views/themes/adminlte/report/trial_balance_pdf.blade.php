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
                            <tr>
                                <td>
                                    
                                    <div style="text-align:center;">
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                            {{$company_name}}
                                        </span>
                                        <br/><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                            {{$company_name_eng}}
                                        </span>
                                        <br/>
                                        <span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:18px;">
                                            របាយការណ៍តុល្យភាព          
                                        </span>
                                    </div>
                                </td>
                            </tr>
                           
                                          
                            <tr>
                                <td>   
                                     <span style="float:left">
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" style=" border-radius: 5px;margin-top:-100px;width:10%;"/>
                                        @endif 
                                    </span>
                                    <br/>
                                    <span  style="margin-top:-5px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>                
                                    </span>  
                                    <br/>       
                                    <span  style="margin-top:-15px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                                    </span>                 
                                   
                                                        
                                </td>
                            </tr>          
                            <tr>
                                <td style="text-align:left">                                    
                                    <span style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</span>
                                    <br/><span style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                                </td>
                            </tr>
                            </table>
                            <table style="width:100%;">
                                <thead>                                        
                                    <tr style="border:1px solid;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <th style="text-align:center;border-right:1px solid;padding:5px;">{{trans_choice('accounting::general.gl_code',1)}}</th>
                                        <th style="border-right:1px solid;padding:5px;">{{trans_choice('core::general.account',1)}}</th>
                                        <th style="border-right:1px solid;padding:5px;">{{trans_choice('accounting::general.debit',1)}}</th>
                                        <th style="border-right:1px solid;padding:5px;">{{trans_choice('accounting::general.credit',1)}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $credit_total = 0;
                                $debit_total = 0;

                                ?>
                                @foreach($data as $key)
                                    <?php
                                    $dr = 0;
                                    $cr = 0;
                                    if ($key->account_type == 'asset' || $key->account_type == 'expense') {
                                        $dr = $key->debit - $key->credit;
                                    
                                    } else {
                                        $cr = $key->credit - $key->debit;
                                    }
                                    if($key->ccy_type==2){

                                        $credit_total = $credit_total + $cr;
                                        $debit_total = $debit_total + $dr;

                                    }else{

                                        $cr_d = $cr;                                
                                        $credit_total = $credit_total + $cr_d;
                                        $dr_d = $dr;
                                        $debit_total = $debit_total + $dr_d;
                                        
                                    }
                                    // $credit_total = $credit_total + $cr;
                                    
                                    ?>
                                    <tr style="border:1px solid;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <td style="margin:0;padding:5px;text-align:center;border-right:1px solid;padding:5px;">{{ $key->gl_code }}</td>
                                        <td style="margin:0;padding:5px;border-right:1px solid;padding:5px;">
                                            {{$key->name}}
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right;border-right:1px solid;padding:5px;">
                                                @if(!empty($dr))
                                                    @if($dr<0)
                                                        ({{ number_format(-$dr,2) }})
                                                    @else
                                                    {{ number_format($dr,2) }}
                                                    @endif
                                                @endif
                                               
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right;border-right:1px solid;padding:5px;">
                                                @if(!empty($cr))
                                                    @if($cr<0)
                                                    ({{ number_format(-$cr,2) }})
                                                    @else
                                                    {{ number_format($cr,2) }}  
                                                    @endif                                                          
                                                @endif
                                               
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                               
                                <tr style="border:1px solid;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    <td colspan="2" style="border:1px solid;margin:0;padding:5px;text-align:left;font-weight:bold;text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                    <!-- <td style="border:1px solid;margin:0;padding:5px;text-align:right">{{number_format(round($debit_total,-2),2)}}</td>
                                    <td style="border:1px solid;margin:0;padding:5px;text-align:right">{{number_format(round($credit_total,-2),2)}}</td> -->
                                    <td style="border:1px solid;margin:0;padding:5px;text-align:right">{{number_format($debit_total,2)}}</td>
                                    <td style="border:1px solid;margin:0;padding:5px;text-align:right">{{number_format($credit_total,2)}}</td>
                                </tr>
                               
                            </table>
                        </td>
                    </tr>               
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:30%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:18px;">បានឃើញ និងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:18px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:45%" align="center">
                                        <div>
                                            <br/>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:18px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:18px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:18px;margin-top:-15px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                        </div>
                                        <div>
                                            <div class="text-center" style="margin-top:-10px;">
                                                <br/>
                                                <h6 style="font-weight:600;font-size:18px;">គណនេយ្យករ</h6>
                                                
                                                <div style="padding-top: 60px;;font-size:18px;">......................</div>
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
