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
            
            $i=1;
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
               
            }  
            
            .pagebreak {page-break-after: always;}   
    </style>
    </head>
    <body>
        <?php 
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
        ?>

        
        @if(!empty($start_date))
            <?php 
                if(is_array(json_decode($loan_officer_id_arrays))==true)
                {
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')    
                    ->where('loans.branch_id',$branch_id) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
                }
                else {
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')
                        ->where('loans.branch_id',$branch_id) 
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                        ->distinct()->get();
                }
                
            ?>
            <page size="A4 landscape" style="padding:10px;">                  
                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                        <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:-10px;margin-left:65px;"/>
                        
                    @endif 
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
                    @foreach($officer_list as $offi)  
                        <td>      
                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                            <span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }} </br>    
                            សាខា៖ {{ get_branchName($_GET['branch_id'])->name_kh }}             
                            </p>            
                                                       
                            <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                របាយការណ៍កាលបរិច្ឆេទផុតកំណត់តាម Installment                
                            </p>   
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    
                        @if(!empty($start_date))             
                            <table class="table table-bordered table-striped table-condensed table-hover body">
                                <thead>                                                         
                                <tr style="background-color: #D1F9FF">
                                <th>ល.រ</th>
                             
                                <th>អតិថិជន</th>
                                <th>ទូរស័ព្ទ</th>
                                
                                <th>{{trans_choice('loan::general.disbursed',1)}}</th>
                                <th>ថ្ងៃផុតកំណត់</th>
                                <th>Installment</th>
                                <th style="white-space: nowrap;width:70px;">{{trans_choice('loan::general.principal',1)}}</th>
                                <th style="white-space: nowrap;width:70px;">{{ trans_choice('loan::general.interest',1) }}</th>
                                <th>សេវា</th>
                                <th style="white-space: nowrap;width:70px;">ប្រាក់ជំពាក់សរុប</th>                      
                                <th style="white-space: nowrap;width:200px;">ផ្សេងៗ</th>
                                </tr>
                                </thead>
                                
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
                                    $datas = DB::select("
                                        SELECT
                                            CONCAT(c.first_name,' ',c.last_name) AS client,
                                            CONCAT(s.first_name,' ',s.last_name) AS loan_officer,
                                            c.mobile AS mobile,
                                            lr.installment,
                                            c.id AS acc,
                                            RIGHT(l.account_number, 8) AS account_number,
                                            l.disbursed_on_date,
                                            l.id AS loan_id,
                                            `GetMatDate`(`l`.`id`)AS expected_maturity_date,
                                            GetBalAmt(l.id) AS principal,
                                            GetIntAmt(l.id) AS interest,
                                            GetChangBalAmt(l.id) AS fee,
                                            GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS ending_balance
                                        FROM loans l 
                                        INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                        INNER JOIN clients c ON c.id = l.client_id
                                        INNER JOIN branches b ON b.id = l.branch_id
                                        INNER JOIN users s ON s.id = l.loan_officer_id
                                        WHERE l.`status`='active' AND l.loan_officer_id='$offi->id'  AND lr.installment BETWEEN '".$start_arrear."' AND '".$end_arrear."' AND lr.due_date ='".$start_date."'
                                        GROUP BY l.id
                                    ");
                                    ?>
                                    @foreach($datas as $key)
                                        <?php
                                        $total_principal = $total_principal + ($key->principal);
                                        $total_interest = $total_interest + ($key->interest);
                                        $total_fees = $total_fees + ($key->fee);
                                        ?>
                                        
                                        <tr style="white-space: nowrap;">
                                            <td style="text-align:center">{{ $i++}}</td>
                                            <td>
                                                {{$key->client}}
                                            </td>
                                            <td>{{ $key->mobile }}</td>
                                            
                                            <td>{{ $key->disbursed_on_date }}</td>
                                            <td>{{ $key->expected_maturity_date }}</td>
                                            <td style="text-align:center">{{ $key->installment }}</td>
                                            <td>  {{ number_format($key->principal,2) }}</td>
                                            <td>  {{ number_format($key->interest,2) }}</td>
                                            <td>  {{ number_format($key->fee,2) }}</td>
                                            <td>
                                                {{ get_TotalRequiredToClose($key->loan_id) }}
                                            </td> 
                                            <td style="width:200px;">
                                                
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
                                            <td>{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                                            
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                
                                    
                            </table>
                        @endif
                        @endforeach

                        
                                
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
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ......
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
    @endif
   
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
