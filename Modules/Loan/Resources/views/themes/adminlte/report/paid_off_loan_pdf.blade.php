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
            width: 100%;          
            margin: auto;
            background: rgb(204,204,204); 
            padding:10px;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;   
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 5;
            margin-right: 5;
            margin-top:5;            
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                   
                margin-bottom: 5;
                margin-left: 5;
                margin-right: 5;
                margin-top:5;   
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
                <table style="width:100%;padding:10px;  ">
                    <tr>
                        <td>    
                            <table style="width:100%;">
                                <tr style="margin-top:-10px;">
                                    <td colspan="13" style="text-align:center;">      
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                            {{$company_name}}
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>              
                                    <td colspan="13" style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td colspan="13" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍អតិថិជនបង់ផ្ដាច់              
                                    </td>
                                </tr>                                         
                                <tr>
                                    <td colspan="13">   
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
                                 @if(!empty($data))             
                                    <table class="table table-bordered table-striped table-condensed table-hover body">
                                        <thead>                                                         
                                        <tr style="background-color: #D1F9FF">
                                            <th>ល.រ</th>
                                            <th style="white-space: nowrap;">{{trans_choice('loan::general.officer',1)}}</th>
                                            <th style="white-space: nowrap;">{{trans_choice('client::general.client',1)}}</th>
                                            <th style="white-space: nowrap;">{{trans_choice('core::general.mobile',1)}}</th>
                                            <th style="white-space: nowrap;">{{trans_choice('loan::general.disbursed',1)}}</th>
                                            <th style="white-space: nowrap;">បរិច្ឆេទបង់ផ្ដាច់</th>
                                            <th style="white-space: nowrap;">{{trans_choice('loan::general.principal',1)}}</th>
                                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th>
                                            <th style="white-space: nowrap;">{{trans_choice('loan::general.fee',2)}}</th>
                                            <th style="white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                            <th style="white-space: nowrap;">ប្រាក់បង់សរុប</th>      
                                            <th style="white-space: nowrap;">ប្រាក់លើកលែងសរុប</th>                      
                                            <th style="white-space: nowrap;">ផ្សេងៗ</th>
                                            
                                        </tr>
                                        </thead>
                                        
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
                                                $total_penalties = $total_penalties +$gl_penalties;
                                                ?>
                                                
                                                <tr style="white-space: nowrap;">
                                                    <td>{{ $i++}}</td>
                                                    <td>{{ $key->loan_officer }}</td>
                                                    <td>
                                                        {{$key->client}}
                                                    </td>
                                                    <td>{{ $key->mobile }}</td>
                                                    <td>{{ $key->disbursed_on_date }}</td>
                                                    <td>{{ $key->paidoff_date }}</td>
                                                    <td>{{ number_format($key->principal_repaid_derived,2) }}</td>
                                                    <td>{{ number_format($key->interest_repaid_derived,2) }}</td>
                                                    <td>{{ number_format($key->fees_repaid_derived,2) }}</td>
                                                    <td>{{ number_format($gl_penalties,2) }}</td>
                                                    <td>
                                                    {{ number_format(round_up($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$gl_penalties,2),2) }}  
                                                    </td>
                                                    <td></td>
                                                    
                                                </tr>
                                            @endforeach
                                            </tbody>
                                           
                                            <tfoot>
                                                <tr class="text-right">
                                                    <td colspan="6"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                    <td>{{number_format($total_principal,2)}}</td>
                                                    <td>{{number_format($total_interest,2)}}</td>
                                                    <td>{{number_format($total_fees,2)}}</td>
                                                    <td>{{number_format($total_penalties,2)}}</td>
                                                    <td>{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                    </table>
                                    @endif
                        </td>
                    </tr>               
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:25%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញនឺងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ....
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:16px;">រៀបចំដោយ</h6>
                                                
                                                <div style="padding-top: 60px;;font-size:16px;">......................</div>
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
