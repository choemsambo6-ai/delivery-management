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
            size: landscape;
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
                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:14px;">
                                សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                            </p>  
                            <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                            </p>            
                            @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif      
                           
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    <tr>
                        <td>
                            <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                              List Accrued Ceremony for March 2023                          
                            </p>   
                     
                        </td>
                    </tr>
                    <tr>
                        <td>
                            
                        </td>
                    </tr>            
                    <tr>
                        <td>
                            <table class="table table-bordered body" style="font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px !important;">
                                <tr style="background-color: #eef0f2;">
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ID</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Name</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Sex</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Position</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Date Of Service</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Basic Salary</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Accrued Ceremony Per Month</td> 

                                </tr>
                                <?php 
                                    $i=1;
                                    $total_amount = 0 ;
                                ?>
                                @foreach($data as $row)
                                <?php $total_amount = $total_amount + $row->amount; ?>
                                <tr>
                                    <td style="text-align:center">{{ $i++ }}</td>
                                    <td style="text-align:center">{{ $row->staff_code }}</td>
                                    <td style="text-align:center">{{ $row->first_name }} {{ $row->last_name }}</td>
                                    <td style="text-align:center">{{ $row->Gender }}</td>
                                    <td style="text-align:center">N/A</td>
                                    <td style="text-align:center">{{ $row->date }}</td>
                                    <td>{{ number_format($row->amount,2) }}</td>
                                    <td>{{ number_format($row->amount,2) }}</td>

                                </tr>
                                @endforeach
                                <tr>
                                    <td colspan="7" style="text-align:right;font-weight:bold">សរុប</td>
                                    <td style="font-weight:bold">{{ number_format($total_amount,2) }}</td>                                            
                                </tr>
                            </table>
                        </td>
                    </tr>               

                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:50%" align="center">
                                        <div class="text-left" style="font-size:16px;margin-top:-15px;">
                                            Date ........../........../..........
                                        </div>
                                        <div>
                                            <br/>
                                            <div class="text-left">
                                                <h6 style="font-weight:600;font-size:16px;">Approved by</h6>
                                                <div style="padding-top: 60px;font-size:12px;">..................</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                            Date ........../........../..........
                                        </div>
                                        <div>
                                            <br/>
                                            <div class="text-right">
                                                <h6 style="font-weight:600;font-size:16px;margin-top:-10px;">Prepared by</h6>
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
