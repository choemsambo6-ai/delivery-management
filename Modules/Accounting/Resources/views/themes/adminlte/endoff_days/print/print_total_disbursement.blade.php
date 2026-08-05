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
            $data = Loan::with("repayment_schedules")
            ->join("branches", "loans.branch_id", "branches.id")
            ->join("funds", "loans.fund_id", "funds.id")
            ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
            ->join("loan_products", "loans.loan_product_id", "loan_products.id")
            ->join("clients", "loans.client_id", "clients.id")
            ->leftJoin("users", "loans.loan_officer_id", "users.id")
            ->where('loans.branch_id',Auth::user()->branch_id)
            ->where('loans.disbursed_on_date',date("Y-m-d"))
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,loans.disbursed_on_date,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.interest_rate,loans.repayment_frequency,loans.repayment_frequency_type")
            ->get();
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
                            របាយការណ៍អតិថិជនបញ្ចេញឥណទានប្រចាំថ្ងៃ       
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
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះមន្ត្រីឥណទាន</td>  
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះអតិថិជន</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួនទឹកប្រាក់</td> 
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">%ការប្រាក់</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ថ្ងៃ​បើកប្រាក់</td>      
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ផ្សេងៗ</td>                                      
                        </tr>
                        <?php $disbursed_on_amount = 0;?>
                       @foreach($data as $key)
                       <?php 
                            $disbursed_on_amount = $disbursed_on_amount+$key->repayment_schedules->sum('principal');
                       ?>
                        <tr>
                            <td style="text-align:center">{{ $i++ }}</td>
                            <td>{{ $key->loan_officer }}</td>
                            <td>{{$key->client}}</td>
                            <td >{{ number_format($key->repayment_schedules->sum('principal'),2) }}</td>
                            <td>{{ $key->interest_rate }}</td>
                            <td style="text-align:center">{{ $key->disbursed_on_date}}</td>                    
                            <td style="text-align:center"></td>
                        </tr>
                        @endforeach
                        <tfooter>
                        <tr>
                            <td style="font-weight:bold;font-size:12px;text-align:right;font-family: 'Battambang', 'Roboto', sans-serif !important;" colspan="3">សរុប</td>                            
                            <td style="font-weight:bold;font-size:12px;text-align:right;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($disbursed_on_amount)}}</td>
                            <td></td>
                            <td></td>                                                      
                            <td style="text-align:center"></td>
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
                var url = "{{ route('accounting.end_off_days.print_collection_sheet') }}";
                window.location.href=url;
            };
            
            });
    </script>
</html>
