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
           
        use Modules\Loan\Entities\Loan;
            $data = DB::select("
            SELECT 
                concat(u.first_name,' ',u.last_name) AS created_by,
                c.name_khr as acctype,
                SUM(ifnull(j.debit,0)) - sum(ifnull(j.credit,0)) AS amount,
                j.created_at
             FROM journal_entries j 
            INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
            INNER JOIN users u ON u.id = j.created_by_id
            WHERE c.account_type='expense' AND j.reversed=0 AND j.created_at>=CURDATE();");
            $i=1;
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29cm;
            min-height: 29.7cm;            
            background: rgb(204,204,204); 
            font-size:18px !important;
            background: white;
        }
       
        page {
        size: A4;
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        background: white;
        }
        @page {
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;     
            width: 21cm !important;
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm !important;
                min-height: 29.7cm;
                height: auto;       
                background: white;              
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                table.body.sub_tb tr th{
                    border: 1px solid #ffff !important;
                }
                
                th {
                    white-space: nowrap;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>
            <?php 
                $year = $year;
              
            ?>
            <page size="A4" style="padding:10px;">                  
                           
            <table style="width:100%;">     
                <tr>
                    <td>
                    <table style="width:100%;">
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
                                <br/>
                                <span  style="margin-top:-30px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាយការណ៍សង្ខេបប្រតិបត្ដិការបិទបញ្ជីរប្រចាំឆ្នាំ  {{$year}}           
                                </span>
                            </td>                    
                        </tr> 
                        <tr>
                            <td>   
                                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-left:65px;margin-top:-100px;"/>
                                    
                                @endif
                            </td>
                        </tr>     
                        <tr>
                            <td>      
                                <span  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                </span>                   
                                
                                
                            </td>
                        </tr>          
                      
                    </table>
                    <table id="data-table" class="table table-bordered body">
                        <thead>
                        <tr>
                            <th rowspan="2" style="text-align:center;">
                                ល.រ
                            </th>
                            <th  rowspan="2" style="text-align:center;white-space: nowrap;">
                                ប្រភេទប្រតិបត្ដិការប្រចាំខែ
                            </th>
                            <th rowspan="2" style="text-align:center;white-space: nowrap;">
                                ចំណូលប្រចាំខែ
                            </th>
                            <th rowspan="2" style="text-align:center;white-space: nowrap;">
                               ចំណាយប្រចាំខែ
                            </th>
                                         
                        </tr>
                       
                        </thead>
                        <tbody>
                            <?php if(!empty($year)){?>
                                <?php
                                 $total_income = 0;
                                 $total_exspance = 0;
                                 $Month_in_year = DB::select("SELECT * FROM `calendar` c WHERE c.`YearNumber`='".$year."'");
                          
                                foreach($Month_in_year as $month) {
                                    
                                    $date_start =date('Y-m-01',strtotime($month->EOMDate));
                                    $date_end = date('Y-m-d',strtotime($month->EOMDate));
                                    $incomes = DB::select("SELECT 
                                    SUM(fun_totalincomeByGl(id,'".$date_start."','".$date_end."')) AS income
                                    FROM chart_of_accounts WHERE branch_id='".auth::user()->branch_id."' AND account_type ='income'");

                                    $expsances = DB::select("
                                        SELECT 
                                        SUM(fun_totalexpenseByGl(id,'".$date_start."','".$date_end."')) AS exspace
                                        FROM chart_of_accounts WHERE branch_id='".auth::user()->branch_id."' AND account_type ='expense'
                                        ");
                                    
                                    $asset = DB::select("
                                        SELECT 
                                            atp.`name`,
                                            SUM(ad.`depreciation_value`) AS amounts
                                        FROM asset_depreciation ad
                                        INNER JOIN assets a ON a.id = ad.asset_id
                                        INNER JOIN asset_types atp ON atp.id = a.asset_type_id
                                        WHERE eom='".$date_end."' AND depreciation_status IS NULL AND a.branch_id='".auth::user()->branch_id."'
                                        GROUP BY atp.id ");
                                    $dateTime = \KhmerDateTime\KhmerDateTime::parse($month->EOMDate);
                                ?>
                            <tr>
                                <td style="vertical-align: middle;text-align:center">{{$month->MonthNumber}}</td>
                                <td style="font-weight:bold;text-align:center;background-color: #dee2e6;white-space: nowrap;"><span>{{  $dateTime->fullMonth() }}</span></td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">@if(!empty($incomes)) {{number_format($incomes[0]->income,0)}} @else 0 @endif</td>
                                <td style="background-color: #dee2e6;text-align:center;white-space: nowrap;">@if(!empty($expsances)) {{number_format($expsances[0]->exspace,0)}} @else 0 @endif</td>
                               
                            </tr>
                            <?php 
                             $total_income = $total_income + $incomes[0]->income;
                             $total_exspance = $total_exspance + $expsances[0]->exspace;
                            ?>
                               
                            <?php }?>
                             <tr>
                                <td colspan="2" style="vertical-align: middle;text-align:center">សរុប</td>
                                <td style="font-weight:bold;text-align:center;background-color: #dee2e6;white-space: nowrap;"><span>{{number_format($total_income,0)}}</span></td>
                                <td style="font-weight:bold;text-align:center;background-color: #dee2e6;white-space: nowrap;"><span>{{number_format($total_exspance,0)}}</span></td>
 
                            </tr>
                           <?php } ?>
                        </tbody> 
                                   
                        </table>
                    </td>
                </tr>               
                <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <td>
                        <table style="text-align:center;" class="table table-borderless">
                            <tr>
                                <td style="width:25%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:600;font-size:16px;">បានឃើញនឹងឯកភាព</h6>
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
            };
            
        });
    </script>
</html>
