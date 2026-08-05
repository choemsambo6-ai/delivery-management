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
            if(!empty($end_date)){
                if(@$_GET['start_date'] ==@$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }else if(@$_GET['start_date'] != @$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse(@$_GET['end_date']);
                }else{
                    $dateTime = KhmerDateTime::parse(NOW());
                }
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
                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:65px;"/>
                            
                        @endif   
                <table style="width:100%;margin-top:-70px;">
                    <tr style="margin-top:-10px;">
                        <td style="text-align:center;">                       
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                {{$company_name}}
                            </span>
                        </td>                               
                    </tr>
                    <tr>                    
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name_eng}}
                            </span>
                        </td>                    
                    </tr>  
                    <tr>
                        <td>
                        
                            <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                
                        </td>
                    </tr>                
                    <tr>
                        <td>      
                            <p  style="margin-top:-5px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                            </p>   
                            <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                            </p>                
                            <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:18px;">
                                របាយការណ៍ Ledger            
                            </p>   
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    <tr>
                        <td>
                            @if($_GET['start_date']!=$_GET['end_date'])
                                <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                            @elseif($_GET['start_date']==$_GET['end_date'])
                                <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                            @else
                                <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                            @endif
                            <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            
                        </td>
                    </tr>            
                    <tr>
                        <td style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                            <table class="table table-bordered table-condensed table-hover table-striped body" style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                <thead>                                
                                <tr style="font-family: Battambang,'Roboto',background-color: #D1F9FF sans-serif !important, sans-serif !important;font-size:16px;">
                                    <th style="text-align:center">{{trans_choice('accounting::general.gl_code',1)}}</th>
                                    <th>{{trans_choice('core::general.account',1)}}</th>
                                    <th>Dr {{trans_choice('accounting::general.balance',1)}}</th>
                                    <th>Cr {{trans_choice('accounting::general.balance',1)}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                //group the results

                                $total_debit = 0;
                                $total_credit = 0;
                                ?>

                                @foreach($data as $key)
                                    <?php
                                    //group the results
                                    if($key->ccy_type==2){

                                        $total_debit = $total_debit + $key->debit;
                                        $total_credit = $total_credit + $key->credit;

                                    }else{

                                        $cr_d = $key->credit;                                
                                        $dr_d = $key->debit;
                            
                                        $total_debit = $total_debit + $dr_d;
                                        $total_credit = $total_credit + $cr_d;
                                    }
                                    
                                    ?>
                                    <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <td style="margin:0;padding:5px;text-align:center">{{ $key->gl_code }}</td>
                                        <td style="margin:0;padding:5px;">
                                            {{$key->name }}
                                        </td>
                                        <td style="margin:0;padding:5px;">
                                            {{ number_format(($key->debit ),2) }}
                                        </td>
                                        <td style="margin:0;padding:5px;">
                                            {{ number_format(($key->credit ),2) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td colspan="2">{{trans_choice('core::general.total',1)}}</td>
                                    <td>{{ number_format($total_debit,2) }}</td>
                                    <td>{{ number_format($total_credit,2) }}</td>
                                </tr>

                                </tbody>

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
                                                <h6 style="font-weight:600;font-size:18px;">បានឃើញនឺងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:18px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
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
                                            <div class="text-center">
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
