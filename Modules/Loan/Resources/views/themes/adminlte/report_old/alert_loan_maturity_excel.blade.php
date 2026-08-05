
    <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 100%;          
            margin: auto;
           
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
 
        <?php 
            if($_GET['loan_officer_id']!='' && count(json_decode($_GET['loan_officer_id']))==1){
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')
                ->whereIn('loans.loan_officer_id',json_decode($_GET['loan_officer_id']))
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
            }else{
                $loan_officer_id_array = json_decode($_GET['loan_officer_id']);
        
                if($_GET['loan_officer_id']=='' || count($loan_officer_id_array)>1){
                    if($_GET['loan_officer_id']==""){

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

                <table style="width:100%;padding:10px;margin-top:-90px;">
                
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
                        
                            <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                
                        </td>
                        
                    </tr>                
                    <tr>
                        <td>      
                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                            </p>            
                            <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                            </p>                               
                            <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                របាយការណ៍កាលបរិច្ឆេទផុតកំណត់                  
                            </p>   
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    <tr>
                        <td>
                            <p style="text-align:right;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                        </td>
                    </tr>
                            
                    <tr>
                        <td>        
                        <?php 
                            
                            foreach($officer_list as $offi){

                                $start_date = $_GET['start_date'];
                                $end_date = $_GET['end_date'];
                                $branch_id = $_GET['branch_id'];                
                                $loan_product_id = $_GET['loan_product_id'];
                                $loan_officer_id = $offi->id;
                                

                                $data = Loan::
                                    join("branches", "loans.branch_id", "branches.id")
                                    ->join("funds", "loans.fund_id", "funds.id")
                                    ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                                    ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                                    ->join("clients", "loans.client_id", "clients.id")
                                    ->leftJoin("users", "loans.loan_officer_id", "users.id")
                                    ->where('loans.branch_id', $branch_id)
                                    ->where('loans.loan_officer_id',$loan_officer_id)
                                    ->whereRaw(DB::raw("GetMatDate(loans.id) between '".$start_date."' and '".$end_date."'"))
                                    ->when($currency_id, function ($query) use ($currency_id) {
                                        $query->where('loans.currency_id', $currency_id);
                                    })
                                    ->when($branch_id, function ($query) use ($branch_id) {
                                        $query->where('loans.branch_id', $branch_id);
                                    })
                                    

                                    ->when($loan_product_id, function ($query) use ($loan_product_id) {
                                        $query->where('loans.loan_product_id', $loan_product_id);
                                    })
                                    ->when($status, function ($query) use ($status) {
                                        $query->where('loans.status', $status);
                                    })
                                    ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,GetMatDate(loans.id) as expected_maturity_date,loan_products.name loan_product,loans.paidoff_date,loans.disbursed_on_date,loans.id,loans.id as loan_id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type,loans.currency_id")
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
                                        <th style="white-space: nowrap;">កាលបរិច្ឆេទផុតកំណត់</th>
                                        <th style="white-space: nowrap;">{{trans_choice('loan::general.principal',1)}}</th>
                                        <th style="white-space: nowrap;">{{ trans_choice('loan::general.interest',1) }}</th>
                                        <th style="white-space: nowrap;">{{trans_choice('loan::general.fee',2)}}</th>
                                        <th style="white-space: nowrap;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                        <th style="white-space: nowrap;">ប្រាក់បង់សរុប</th>      
                                        <th style="white-space: nowrap;">ប្រាក់នៅសល់</th>                      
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
                                            $total_amount_toclose = 0;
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
                                                $total_amount_toclose = $total_amount_toclose + get_TotalRequiredToClose($key->loan_id);
                                                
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
                                                    <td>{{ $key->expected_maturity_date }}</td>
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
                                                        {{ get_TotalRequiredToClose($key->loan_id) }}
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
                                                    <td>{{ number_format($total_amount_toclose,2) }}</td>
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
    
