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
            background: rgb(2040404);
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
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                                 
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>
            <page size="A4 landscape" style="padding:10px;">     
                <table style="width:100%;margin-top:-20px;">  
                    <tr>                    
                        <td style="text-align:center;">                       
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name}}
                            </span>
                        </td>                    
                    </tr>                 
                    <tr style="margin-top:0px;">
                        <td style="text-align:center;">                       
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                {{$company_name_eng}}
                            </span>
                        </td>                               
                    </tr>
                    <tr style="margin-top:-10px;">
                        <td style="text-align:center;">                       
                            <span>
                            របាយការណ៍ប្រមូលទឹកប្រាក់ដើម និង ការប្រាក់ប្រចាំខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}  របស់មន្រ្តីឥណទាន
                            </span>
                        </td>                               
                    </tr>
                    <tr>
                        <td>
                            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:-100px;margin-left:10px;"/>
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
                    <?php 
                        if($loan_officer_id_array==null){                               
                            $loan_officer_id_arrays = '';
                        }else{
                            $loan_officer_id_arrays = json_encode($loan_officer_id_array);
                        }
                    ?>
                    <?php
                        if(is_array(json_decode($loan_officer_id_arrays))==true){
                            $officer_list = DB::table('users')
                                ->join('loans','loans.loan_officer_id','users.id')
                                ->where('loans.status','active')   
                                ->where('loans.branch_id',$_GET['branch_id']) 
                                ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                                    $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                                })    
                                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                                ->distinct()->get();
                        }else{
                            if($branch_id==0){
                                $officer_list = DB::table('users')
                                ->join('loans','loans.loan_officer_id','users.id')
                                ->where('loans.status','active')   
                                ->where('loans.branch_id',$_GET['branch_id']) 
                                ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                                    $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                                })    
                                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                                ->distinct()->get();
                            }else{
                                $officer_list = DB::table('users')
                                ->join('loans','loans.loan_officer_id','users.id')
                                ->where('loans.status','active')
                                ->where('loans.branch_id',$branch_id) 
                                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id,users.branch_id")
                                ->distinct()->get();
                            }
                        }
                    ?>
                    <tr>
                        <td>                            
                            <table style="width:100%;">
                                <thead>     
                                <tr style="background-color: #D1F9FF;text-align:center;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ការិយាល័យកណ្ដាល</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">លទ្ធផលចាប់ពី</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ @$_GET['start_date']}} </th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ @$_GET['end_date']}}</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;"></th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ថ្ងៃទាញរបាយការណ៍</th>
                                    <?php 
                                       $currentdate = date("Y-m-d");
                                     ?>
                                    <th style="white-space: nowrap;">
                                     {{$currentdate}}
                                    </th>
                                 
                                </tr>                                                
                                <tr style="background-color: #D1F9FF;text-align:center;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">SCO</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ចំនួនប័ណ្ណបង់ប្រាក់</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ដើមប្រមូលបាន</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ការប្រាក់ប្រមូល</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">សេវាប្រមូល</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">សេវារៀបចំ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:center">ប្រាក់ពិន័យ</th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                         $principalPaided = 0;
                                         $FeePaid = 0;
                                         $InteratPaid = 0;
                                         $PenaltyPaid = 0;
                                         $feedisburse = 0;
                                         $Receiptcount = 0;
                                         $gl_penalties = 0;
                                    ?>
                                    @foreach($officer_list as $offi)
                                    <?php 
                                        $start_date = $_GET["start_date"];
                                        $end_date = $_GET["end_date"];
                                        $currency_id = $_GET["currency_id"];
                                        $loan = DB::select("SELECT
                                        CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
                                        IFNULL(GetReceipt(u.id,'$start_date','$end_date','$currency_id'),0) AS Receiptcount,
                                        IFNULL(GetPrincipalPaid(u.id,'$start_date','$end_date','$currency_id'),0) AS principalPaided,
                                        IFNULL(GetInteratPaid(u.id,'$currency_id','$start_date','$end_date'),0) AS InteratPaid,
                                        IFNULL(GetPenaltyPaidGL(u.id,'$start_date','$end_date','$currency_id'),0) AS PenaltyPaid,
                                        (SELECT SUM(disbursement_charges) FROM loans WHERE disbursed_on_date BETWEEN '$start_date' AND '$end_date' AND currency_id='$currency_id'  AND loan_officer_id = u.id) AS feedisburse,
                                        IFNULL(GetFeePaid(u.id,'$start_date','$end_date','$currency_id'),0) AS FeePaid,u.id
                                        
                                        FROM users u
                                        where u.id ='".$offi->id."'
                                        and u.branch_id='".$offi->branch_id."'
                                    ");
                                    $gl_penalties = 0;
                                  
                                    ?>
                                        @foreach($loan as $key)
                                        <?php
                                            
                                            $principalPaided =$principalPaided + $key->principalPaided;
                                            $FeePaid =$FeePaid + $key->FeePaid;
                                            $feedisburse =$feedisburse + $key->feedisburse;
                                            $InteratPaid =$InteratPaid + $key->InteratPaid;
                                            $PenaltyPaid =$PenaltyPaid + $key->PenaltyPaid;
                                            $Receiptcount =$Receiptcount + $key->Receiptcount;
                                            $gl_penalties = $gl_penalties + get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']);
                                      
                                        ?>
                                        <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">

                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:left">{{ $key->loan_officer }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">{{ $key->Receiptcount }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($key->principalPaided,0) }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($key->InteratPaid,0) }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($key->FeePaid,0) }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($key->feedisburse,0) }}</td>
                                            <td style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format( get_repayment_penaltyByCO($key->id,$start_date,$end_date,@$_GET['branch_id']),0) }}</td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">
                                    <td colspan="1" style="text-align:right;border: 1px solid #00000085 !important;padding:5px;"><b>សរុប</b></td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:center">{{ number_format($Receiptcount,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($principalPaided,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($InteratPaid,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($FeePaid,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($feedisburse,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;padding:5px;text-align:right">{{ number_format($gl_penalties,0) }}</td>                                  
                                </tr>
                                </tfoot>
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
