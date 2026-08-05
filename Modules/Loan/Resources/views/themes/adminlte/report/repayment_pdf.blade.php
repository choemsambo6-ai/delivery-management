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
            use Illuminate\Support\Facades\Auth;
            $i=1;
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 34cm;          
            margin: auto;
            background: rgb(204,204,204); 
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
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;           
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                 
                page-break-after: always;   
                page-break-after: avoid;
                page-break-before: avoid;   
                display: block;         
                }
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            }  
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}       
    </style>
    </head>
    <body>
            <page size="A4 landscape" style="padding:10px;">   
                <table style="width:100%;">          
                    <tr>
                        <td>     
                           <table style="width:100%">
                            <tr>
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>                    
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                        {{$company_name_eng}}
                                    </span>
                                    <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍បានទូទាត់សងប្រចាំថ្ងៃ               
                                    </span>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>   
                                    @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                    @endif 
                                </td>
                            </tr>    
                            <tr>
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                                <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                            @elseif($_GET['start_date']==$_GET['end_date'])
                                                <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                            @else
                                                <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                            @endif
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                </td>
                            </tr>       
                            </table>
                            <table class="table table-bordered table-condensed table-hover body">
                                
                            
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center;">{{trans_choice('loan::general.officer',1)}}</th>
                                    <th style="text-align:center;">{{trans_choice('client::general.client',1)}}</th>
                                    <!-- <th>{{trans_choice('loan::general.loan',1)}}#</th> -->                           
                                    <th style="text-align:center;">{{trans_choice('loan::general.principal',1)}}</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.interest',1) }}</th>
                                    <th style="text-align:center;">សេវាប្រតិបត្ដិការ</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.total',1) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('core::general.date',1) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('core::general.type',1) }}បង់ប្រាក់</th>
                                </tr>
                                <tbody>
                                <?php
                                $total_principal = 0;
                                $total_interest = 0;
                                $total_fees = 0;
                                $total_penalties = 0;
                                $total_amount = 0;
                                $i=1;
                                ?>
                                @foreach($data as $key)
                                    <?php
                                     $gl_penalties = get_repayment_penalty($key->loan_id, $key->client_id, $key->submitted_on,$_GET['branch_id']);
                                    $total_principal = $total_principal + $key->principal_repaid_derived;
                                    $total_interest = $total_interest + $key->interest_repaid_derived;
                                    $total_fees = $total_fees + $key->fees_repaid_derived;
                                    $total_penalties = $total_penalties + $gl_penalties;
                                    ?>
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;text-align:center">{{ $i++ }}</td>
                                        <td style="margin:0;padding:5px;">{{ $key->loan_officer }}</td>
                                        <td style="margin:0;padding:5px;">
                                            {{$key->client}}
                                        </td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format( $gl_penalties,2) }}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{ number_format( round_up($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$gl_penalties,2),2) }}</td>
                                        <td style="margin:0;padding:5px;text-align:center">{{ $key->submitted_on }}</td>
                                        <td style="margin:0;padding:5px;text-align:center">{{ $key->payment_type }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="3" style="margin:0;padding:5px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_principal,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_interest,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_fees,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_penalties,2),2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:right">{{number_format(round_up($total_principal+$total_interest+$total_fees+$total_penalties,2),2)}}</td>
                                        <td colspan="2" style="margin:0;padding:5px;text-align:right"></td>
                                    </tr>
                            </table>               
                        </td>
                    </tr>       
                    <tr>
                        <td  style="margin:0;padding:5px;border:0px solid;" colspan="11">
                            <div style="float: left; width: 40%;padding-left:20px">
                                <table cellspacing="0" cellpadding="0">
                                    <tr>
                                        <td style="text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;font-size:16px;">បានឃើញនិងឯកភាព</td>
                                    </tr>
                            
                                    <tr>
                                        <td style="text-align:center;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:23px;">
                                            <br/> 
                                            <br/> 
                                                                                    
                                            .....................
                                            
                                        </td>
                                    </tr>            
                                </table>
                            </div>
                            <div style="float: left; width: 40%;">
                                <table >
                                    <tr>
                                        <td style="font-size:16px;text-align:center;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">ត្រួតពិនិត្យមើលដោយ</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:16px;text-align:center;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:23px;">
                                            <br/> 
                                            <br/> 
                                                                                    
                                            .....................
                                            
                                        </td>
                                    </tr>            
                                </table>
                            </div>
                            <div style="float: right; width: 20%;">
                                <table>
                                    <tr>
                                        <td style="font-size:16px;text-align:right;font-family: Khmer OS Muol,'Roboto', sans-serif !important;">រៀបចំដោយ</td>
                                    </tr>

                                    <tr>
                                        <td style="font-size:16px;text-align:right;font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:23px;">
                                            <br/> 
                                            <br/> 
                                                                                    
                                            .....................
                                            
                                        </td>
                                    </tr>            
                                </table>
                            </div>
                        </td>
                    </tr>        
                    
                </table>           
            </page>
             <br class="pagebreak" />  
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
