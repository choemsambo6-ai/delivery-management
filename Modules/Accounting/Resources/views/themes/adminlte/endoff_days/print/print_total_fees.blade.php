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
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
            $data = DB::select("
                SELECT 
                CONCAT(u.first_name,' ',u.last_name) AS loan_offier,
                CONCAT(c.first_name,' ',u.last_name) AS CLIENT_name,
                l.disbursement_charges,
                l.disbursed_on_date
                FROM loans l
                INNER JOIN clients c ON c.id = l.client_id
                INNER JOIN users u ON u.id = l.loan_officer_id
                where l.disbursement_charges>0
                and l.disbursed_on_date>=CURDATE()
                ");
            $i=1;
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29.7cm;           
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
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                 
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>

    <page size="A4 landscape" style="padding:10px;">                  
            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
                            
                        @endif   
            <table style="width:100%;margin-top:-60px;">
               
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
                       
                        <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                              
                    </td>
                </tr>                
                <tr>
                    <td>      
                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                            សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                        </p>                   
                        <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                        របាយការណ៏ចំណូលពីសេវារដ្ឋបាលពេលផ្ដល់ឥណទាន    
                        </p>   
                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                    </td>
                </tr>          
                <tr>
                    <td>
                        <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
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
                        <tr>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ធ្វើប្រតិបត្ដិការដោយ</td> 
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រភេទចំណាយ</td>  
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទឹកប្រាក់</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">កាលបរិច្ឆេទ</td>      
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ផ្សេងៗ</td>                                      
                        </tr>
                        <?php $amount = 0;?>
                       @foreach($data as $key)
                       <?php 
                            $amount = $amount+$key->disbursement_charges;
                       ?>
                        <tr style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="text-align:center">{{ $i++ }}</td>
                            <td>{{ $key->loan_offier }}</td>
                            <td>{{ $key->CLIENT_name}}</td>
                            <td >{{ number_format($key->disbursement_charges,2) }}</td>
                            <td>{{ date('d-m-Y', strtotime($key->disbursed_on_date)) }}</td>
                            <td style="text-align:center"></td>                    
                            
                        </tr>
                        @endforeach
                        <tfooter>
                        <tr style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td style="text-align:right;font-weight:600;" colspan="3">សរុប</td>                            
                            <td style="font-weight:600;">{{ number_format($amount)}}</td>
                            <td></td>
                            <td></td>                                                     
                            
                        </tr>
                        </tfooter>      

                    </table>
                    </td>
                </tr>               
                <tr>
                    <td>
                        <table style="text-align:center;" class="table table-borderless">
                            <tr>

                                <td style="width:50%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រធានសាខា</h6>
                                            <div style="padding-top: 60px;font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ហត្ថលេខា</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="width:50%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រធានគណេយ្យករ</h6>
                                            
                                            <div style="padding-top: 60px;font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ហត្ថលេខា</div>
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
                var url = "{{ route('accounting.end_off_days') }}";
                window.location.href=url;
            };
        });
    </script>
</html>
