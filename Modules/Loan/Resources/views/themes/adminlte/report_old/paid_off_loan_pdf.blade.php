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
        <?php 
             $loan_officer_id_array = json_decode($_GET['loan_officer_id']);
             if(count(json_decode($_GET['loan_officer_id']))==1 && $loan_officer_id_array[0]>0){
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')
                ->whereIn('loans.loan_officer_id',json_decode($_GET['loan_officer_id']))
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
                
            }else{
                
                $loan_officer_id_array = json_decode($_GET['loan_officer_id']);
               
                if($loan_officer_id_array[0]==0 || count($loan_officer_id_array)>1){
                    if($loan_officer_id_array[0]==0){

                        $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                        ->distinct()->get();

                    }else{

                        $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')    
                        ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                            $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                        })    
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                        ->distinct()->get();

                    }
                }
            }
           
        ?>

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
                        <?php 
                            
                            foreach($officer_list as $offi){

                                $start_date = $_GET['start_date'];
                                $end_date = $_GET['end_date'];
                                $branch_id = $_GET['branch_id'];                
                                $loan_product_id = $_GET['loan_product_id'];
                                $loan_officer_id = $offi->id;
                                

                                $data = Loan::with("repayment_schedules")
                                ->join("branches", "loans.branch_id", "branches.id")
                                ->join("funds", "loans.fund_id", "funds.id")
                                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                                ->join("clients", "loans.client_id", "clients.id")
                                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                                ->where('loans.status', 'Closed')
                                ->where('loans.branch_id', $branch_id)
                                ->where('loans.loan_officer_id',$loan_officer_id )
                                ->when($start_date, function ($query) use ($start_date, $end_date) {
                                    $query->whereBetween('loans.paidoff_date', [$start_date, $end_date]);
                                })
                                ->when($currency_id, function ($query) use ($currency_id) {
                                    if($currency_id!="All"){
                                        $query->where('loans.currency_id', $currency_id);
                                    }
                                })
                                ->when($branch_id, function ($query) use ($branch_id) {
                                    $query->where('loans.branch_id', $branch_id);
                                })
                                
                                
                                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                                    $query->where('loans.loan_product_id', $loan_product_id);
                                })
                                ->when($status, function ($query) use ($status) {
                                    $query->where('loans.status', 'Closed');
                                })
                                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.paidoff_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type,loans.currency_id")
                                ->get();
                                
                                ?>      
                                 @if(count($data)>=1)             
                                    <table class="table table-bordered table-striped table-condensed table-hover body">
                                        <thead>                                                         
                                        <tr style="background-color: #D1F9FF">
                                            <th>ល.រ</th>
                                            <th style="white-space: nowrap;">{{trans_choice('loan::general.officer',1)}}</th>
                                            <!-- <th>{{trans_choice('core::general.branch',1)}}</th> -->
                                            <th style="white-space: nowrap;">{{trans_choice('client::general.client',1)}}</th>
                                            <th style="white-space: nowrap;">{{trans_choice('core::general.mobile',1)}}</th>
                                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.loan',1)}}#</th> -->
                                            <!-- <th style="white-space: nowrap;">{{trans_choice('loan::general.product',1)}}</th> -->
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
                                        
                                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->name }}</p>                                      
                                            <tbody>
                                            <?php
                                            $total_principal = 0;
                                            $total_principal_outstanding = 0;
                                            $total_principal_overdue = 0;
                                            $total_interest = 0;
                                            $total_interest_outstanding = 0;
                                            $total_interest_overdue = 0;
                                            $total_fees = 0;
                                            $total_fees_outstanding = 0;
                                            $total_fees_overdue = 0;
                                            $total_penalties = 0;
                                            $total_penalties_outstanding = 0;
                                            $total_penalties_overdue = 0;
                                            $total_arrears_amount = 0;
                                            $principal_outstanding_Waive = 0;
                                            $i=1;
                                            ?>
                                            @foreach($data as $key)
                                                <?php
                                                $total_principal = $total_principal + $key->repayment_schedules->sum('principal_repaid_derived');
                                                $total_interest = $total_interest + $key->repayment_schedules->sum('interest_repaid_derived');
                                                $total_fees = $total_fees + $key->repayment_schedules->sum('fees_repaid_derived');
                                                $total_penalties = $total_penalties + $key->repayment_schedules->sum('penalties_repaid_derived');

                                                $principal_outstanding = $key->repayment_schedules->sum('principal_repaid_derived') + $key->repayment_schedules->sum('interest_repaid_derived') + $key->repayment_schedules->sum('fees_repaid_derived');
                                                $principal_outstanding_Waive = $principal_outstanding_Waive + $key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived');
                                                
                                                
                                                ?>
                                                
                                                <tr style="white-space: nowrap;">
                                                    <td style="text-align:center">{{ $i++}}</td>
                                                    <td>{{ $key->loan_officer }}</td>
                                                    <!-- <td>{{ $key->branch }}</td> -->
                                                    <td>
                                                        {{$key->client}}
                                                    </td>
                                                    <td>{{ $key->mobile }}</td>
                                                    <!-- <td>{{ $key->id }}</td> -->
                                                    <!-- <td>{{ $key->loan_product }}</td> -->
                                                    <td>{{ $key->disbursed_on_date }}</td>
                                                    <td>{{ $key->paidoff_date }}</td>
                                                    <td>{{ number_format($key->repayment_schedules->sum('principal_repaid_derived'),2) }}</td>
                                                    <td>{{ number_format($key->repayment_schedules->sum('interest_repaid_derived'),2) }}</td>
                                                    <td>{{ number_format($key->repayment_schedules->sum('fees_repaid_derived'),2) }}</td>
                                                    <td>{{ number_format($key->repayment_schedules->sum('penalties_repaid_derived'),2) }}</td>
                                                    <td>
                                                    
                                                        @if($key->currency_id=='2')
                                                            @if(substr($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2)<=49 && substr($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2)>=01)                                        
                                                                {{ number_format(round(
                                                                    (
                                                                        $key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties')
                                                                    )
                                                                    +100,-2),2) }}
                                                            @else
                                                                {{ number_format(round($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),-2),2) }}
                                                            @endif
                                                        @else
                                                                {{ number_format($key->repayment_schedules->sum('principal')+$key->repayment_schedules->sum('interest')+$key->repayment_schedules->sum('fees')+$key->repayment_schedules->sum('penalties'),2) }}
                                                        @endif    
                                                    </td>
                                                    <td>
                                                    
                                                        @if($key->currency_id=='2')
                                                            @if(substr($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2)<=49 && substr($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2)>=01)                                        
                                                                {{ number_format(round(
                                                                    (
                                                                        $key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived')
                                                                    )
                                                                    +100,-2),2) }}
                                                            @else
                                                                {{ number_format(round($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),-2),2) }}
                                                            @endif
                                                        @else
                                                                {{ number_format($key->repayment_schedules->sum('principal_written_off_derived')+$key->repayment_schedules->sum('interest_waived_derived')+$key->repayment_schedules->sum('fees_waived_derived')+$key->repayment_schedules->sum('penalties_waived_derived'),2) }}
                                                        @endif    
                                                    </td>    
                                                
                                                    <td>
                                                        <!-- @if($key->status=='active')
                                                            {{trans_choice('loan::general.active',1)}}
                                                        @endif
                                                        @if($key->status=='closed')
                                                            {{trans_choice('loan::general.closed',1)}}
                                                        @endif
                                                        @if($key->status=='rescheduled')
                                                            {{trans_choice('loan::general.rescheduled',1)}}
                                                        @endif
                                                        @if($key->status=='written_off')
                                                            {{trans_choice('loan::general.written_off',1)}}
                                                        @endif -->
                                                    </td>
                                                    
                                                </tr>
                                            @endforeach
                                            </tbody>
                                           
                                            <tfoot>
                                                <tr>
                                                    <td colspan="6" style="text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                                    <td>{{number_format($total_principal,2)}}</td>
                                                    <td>{{number_format($total_interest,2)}}</td>
                                                    <td>{{number_format($total_fees,2)}}</td>
                                                    <td>{{number_format($total_penalties,2)}}</td>
                                                    <td>{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                                                    <td>{{ $principal_outstanding_Waive}}</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        
                                            
                                    </table>
                                    @endif
                            <?php }?>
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
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២២.
                                        </div>
                                        <div>
                                            <div class="text-center">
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
