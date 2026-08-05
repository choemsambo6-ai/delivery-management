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
        $data = DB::table("loan_transactions")
        ->join("loans", "loan_transactions.loan_id", "loans.id")
            ->join("branches", "loans.branch_id", "branches.id")
            ->join("clients", "loans.client_id", "clients.id")
            ->leftJoin("users", "loans.loan_officer_id", "users.id")
            ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
            ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->whereBetween('loan_transactions.submitted_on', [Date("Y-m-d"), Date("Y-m-d")])           
            ->where('loan_transaction_type_id', 2)
            ->selectRaw("loans.cycle,concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,loans.client_id,loan_transactions.id,loan_transactions.loan_id,loan_transactions.principal_repaid_derived,loan_transactions.interest_repaid_derived,loan_transactions.fees_repaid_derived,loan_transactions.penalties_repaid_derived,loan_transactions.submitted_on,payment_types.name payment_type")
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
                            របាយការណ៍អតិថិជនប្រមូលបានក្នុងថ្ងៃ   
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
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់ដើម</td> 
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ការប្រាក់</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">សេវារដ្ឋបាល</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ពិន័យ</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">សរុប</td>
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">កាលបរិច្ឆេទ</td>      
                            <td style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទបង់</td>                                      
                        </tr>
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
                            $total_principal = $total_principal + $key->principal_repaid_derived;
                            $total_interest = $total_interest + $key->interest_repaid_derived;
                            $total_fees = $total_fees + $key->fees_repaid_derived;
                            $total_penalties = $total_penalties + $key->penalties_repaid_derived;
                            ?>
                            <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td>{{ $i++ }}</td>
                                <td>
                                     {{ $key->loan_officer }}
                                </td>
                                <td>{{$key->client}}</td>
                                <td>{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                <td>{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                <td>{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                <td>{{ number_format( $key->penalties_repaid_derived,2) }}</td>
                                <td>{{ number_format( $key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived,2) }}</td>
                                <td>{{ $key->submitted_on }}</td>
                                <td>{{ $key->payment_type }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr style="font-weight:bold;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <td colspan="4"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <td>{{number_format($total_principal,2)}}</td>
                            <td>{{number_format($total_interest,2)}}</td>
                            <td>{{number_format($total_fees,2)}}</td>
                            <td>{{number_format($total_penalties,2)}}</td>
                            <td>{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                            <td colspan="2"></td>
                        </tr>
                        </tfoot>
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
                var url = "{{ route('accounting.end_off_days.print_total_expense') }}";
                window.location.href=url;
            };
            
        });
    </script>
</html>
