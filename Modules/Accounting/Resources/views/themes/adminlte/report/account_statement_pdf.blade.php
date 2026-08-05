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
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>

            <page size="A4" style="padding:10px;">      
                <table style="width:100%;"> 
                    <tr>
                        <td>            
                            <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                </td>                    
                            </tr>  
                                        
                            <tr>
                                <td>      
                                    <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                    </p>                   
                                    <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        របាយការណ៍សង្ខេបប្រតិបត្ដិការ           
                                    </p>   
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                            <tr>
                                
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    
                                </td>
                            </tr>                  
                            <tr>
                                <td>
                                    <table class="table table-bordered">
                                        <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">កាលបរិច្ឆេទ៖</td> 
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">លេខគណនី</td> 
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Debit</td>  
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Credit</td>  
                                            <th style="border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085;font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">បរិយាយលើការប្រើប្រាស់</td>                                     
                                        </tr>
                                        <?php 
                                            $i=1;
                                            $total_amount_debit = 0 ;
                                            $total_amount_credit = 0 ;
                                        ?>
                                        @foreach($data as $row)
                                        <?php 
                                            $total_amount_debit = $total_amount_debit + $row->debit; 
                                            $total_amount_credit = $total_amount_credit + $row->credit; 
                                        ?>
                                        <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ $i++ }}</td>
                                            <td style="text-align:center;margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ $row->date }}</td>
                                            <td style="text-align:left;margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ $row->gl_code }}</td>
                                            <td style="margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ number_format($row->debit,0) }}</td>
                                            <td style="margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085">{{ number_format($row->credit,0) }}</td>
                                            <td style="margin:0;padding:5px;border-right:1px solid #00000085;border-left:1px solid #00000085;border-bottom:1px solid #00000085"> 
                                                @if(get_expenses_note($row->chart_of_account_id,$row->date,$row->reference)!="")
                                                    {{
                                                        get_expenses_note($row->chart_of_account_id,$row->date,$row->reference)->description
                                                    }}
                                                @else
                                                {{ $row->notes }}
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                        <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td colspan="3" style="text-align:right;font-weight:bold">សរុប</td>
                                            <td style="font-weight:bold">{{ number_format($total_amount_debit,0) }}</td>       
                                            <td style="font-weight:bold">{{ number_format($total_amount_credit,0) }}</td>                                             
                                            <td></td>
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
                                                    <br/>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:16px;">បានឃើញ នឹងឯកភាព</h6>
                                                        <br/>
                                                        <br/>
                                                        <br/>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div>
                                                    <br/>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                        <br/>
                                                        <br/>
                                                        <br/>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                                    ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២២
                                                </div>
                                                <div>
                                                    <br/>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:16px;margin-top:-10px;">គណនេយ្យករ</h6>
                                                        <br/>
                                                        <br/>
                                                        <br/>
                                                        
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
