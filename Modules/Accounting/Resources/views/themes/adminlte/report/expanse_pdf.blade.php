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
                                            របាយការណ៍ចំណាយ       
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
                                </td>
                            </tr>          
                            <tr>
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top: 0px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:0px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:0px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                </td>
                            </tr>
                            </table>
                            <table class="table table-bordered body" style="font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px !important;">
                                <tr style="background-color: #eef0f2;">
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">កាលបរិច្ឆេទ</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">បរិយាយ</td>  
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទឹកប្រាក់ USD</td>                                     
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទឹកប្រាក់ KHR</td>                                     
                                </tr>
                                <?php 
                                    $i=1;
                                    $total_usd = 0 ;
                                    $total_khr = 0 ;
                                ?>
                                @foreach($data as $row)
                                <?php 
                                   if( $row->currency_id ==1){
                                        $total_usd =$total_usd + $row->amount;
                                    }else{
                                        $total_khr = $total_khr + $row->amount;
                                    }
                                
                                ?>
                                <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    <td style="text-align:center;margin:0;padding:5px;">{{ $i++ }}</td>
                                    <td style="text-align:center;margin:0;padding:5px;">{{ $row->date }}</td>
                                    <td style="text-align:left;margin:0;padding:5px;">{{ $row->type_name }}</td>
                                     @if( $row->currency_id ==1)
                                    <td style="margin:0;padding:5px;">{{ number_format($row->amount,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format(0,2) }}</td>
                                    @else
                                    <td style="margin:0;padding:5px;">{{ number_format(0,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format($row->amount,2) }}</td>
                                    @endif
                                   
                                </tr>
                                @endforeach
                                <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    <td colspan="3" style="text-align:right;font-weight:bold;margin:0;padding:5px;">សរុប</td>
                                    <td style="font-weight:bold;margin:0;padding:5px;">{{ number_format($total_usd,2) }}</td>                                            
                                    <td style="font-weight:bold;margin:0;padding:5px;">{{ number_format($total_khr,2) }}</td>     
                                </tr>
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
                                                <br/>
                                                <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:16px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <br/>
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                        </div>
                                        <div style="margin-top:-7px;">
                                            <br/>
                                            <div class="text-center;">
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
