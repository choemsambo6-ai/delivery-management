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
    ?>
    <style>
       body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 38cm;          
            margin: auto;
            background: rgb(204,204,204); 
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
            size: A4 landscape;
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
            width: 29.7cm !important;
            }
            @media print {
            html, body {
                width: 29.7cm !important;
                height: auto;                 
                page-break-after: always;   
                page-break-after: avoid;
                page-break-before: avoid;   
                display: block;         
                }
            }  
        </style>
    </head>
    <body>
        <?php 
            if($loan_officer_id_array==null){                               
                $loan_officer_id_arrays = '';
            }else{
                $loan_officer_id_arrays = json_encode($loan_officer_id_array);
            }
            $repayment_frequency_type_id  = @$_GET['repayment_frequency_type_id'];
        ?>
        <page size="A4 landscape" style="padding:10px;">                    
        <!-- /.box -->
        @if(!empty($start_date))
        <?php 
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','written_off')    
                ->where('loans.branch_id',$branch_id) 
                ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                    $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                })    
                ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','written_off')
                    ->where('loans.branch_id',$branch_id) 
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            
        ?>
            <table style="width:100%;">
                <tr>
                    <td>
                        <table style="width:100%;">                                    
                            <tr style="font-family: 'Battambang', 'Roboto', sans-serif !important">
                                <td>   
                                    <table style="width:100%;">  
                                    <tr style="margin-top:-10px;">
                                        <td colspan="11" style="text-align:center;">      
                                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                                {{$company_name}}
                                            </span>
                                        </td>                               
                                    </tr>
                                    <tr>              
                                        <td colspan="11" style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                            {{$company_name_eng}}
                                        </td>                    
                                    </tr>  
                                    <tr>
                                        <td colspan="11" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                            របាយការណ៍ ប្រមូលប្រាក់ប្រចាំថ្ងៃ (WO)                 
                                        </td>
                                    </tr>                                         
                                    <tr>
                                        <td colspan="11">   
                                            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                            @endif 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="11">
                                            <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="11"> សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="11"> 
                                            រូបិយប័ណ្ណ៖  <span>All Currency</span>                    
                                        </td>
                                    </tr>  
                                    @foreach($officer_list as $offi)   
                                        <tr>
                                            <td colspan="11"> 
                                                <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                            </td>                                               
                                        </tr>
                                        <table style="width:100%">
                                            <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <th class="border" style="text-align:center;margin:0;padding:5px;border:2px solid;">ល.រ</th>
                                                <th class="border" style="white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;">{{trans_choice('core::general.mobile',1)}}</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;">អាសយដ្ឋាន</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;">គណនី</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">#យឺត</th>                                           
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ដើមខ្ចី</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                <th class="border" style="margin:0;padding:5px;border:2px solid;white-space: nowrap">សំគាល់</th>
                                            </tr>
                                                    
                                            <?php
                                                $end_date = $_GET['end_date'];
                                                $data = DB::select(
                                                    "SELECT 
                                            l.id,
                                            CONCAT(c.first_name,' ',c.last_name) AS client,
                                            c.mobile,
                                            c.id AS client_id,
                                            v.name_kh AS villages_name,
                                            com.name_kh  as communes_name, 
                                            dis.name_kh  as dis_name, 
                                            pro.name_kh  as provinces_name, 
                                            l.currency_id,
                                            l.approved_amount,
                                            l.disbursed_on_date,
                                            `GetMatDate`(`l`.`id`)AS MatDate,
                                            l.id as loan_id,
                                            RIGHT(l.account_number, 8) as account_number,
                                            IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                            IFNULL(GetEndingBalanceWrittenOff(l.id),0) AS writtenoff_balance,
                                            GetBalAmt(l.id) as principle_balance
                                            FROM loans l
                                            INNER JOIN clients c ON c.id = l.client_id
                                            LEFT JOIN villages v ON v.village_id = c.village_id
                                            LEFT JOIN communes com ON com.commune_id =v.commune_code
                                            LEFT JOIN districts dis ON dis.district_id =com.district_code
                                            LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                            WHERE l.loan_officer_id ='".$offi->id."'
                                            AND l.status='written_off'");
                                            ?> 
                                                                
                                            <?php
                                                $principal_approved = 0;
                                                $principle_balanceTotal = 0;
                                                $total_arrears_amount = 0;
                                                $i=1;
                                                $ending_balance = 0;
                                                $Total_writtenoff_balance = 0;
                                            ?>
                                            @foreach($data as $key)
                                            <?php
                                                $principal_approved = $principal_approved + $key->approved_amount;
                                                $Total_writtenoff_balance = $Total_writtenoff_balance + $key->writtenoff_balance;
                                                $principle_balanceTotal = $principle_balanceTotal + $key->principle_balance;
                                            ?>
                                                <tr style="font-size:12px;border:2px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <td class="border" style="text-align:center">{{ $i++ }} </td>
                                                    <td class="border">{{$key->client}}</td>
                                                    <td class="border">{{ $key->mobile }}</td>     
                                                    <td class="border" style="font-size:10px;white-space: nowrap">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                    <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                    <td class="border" style="white-space: nowrap;text-align:center">{{ $key->disbursed_on_date }}</td>
                                                    <td class="border" style="white-space: nowrap;text-align:center">{{ $key->MatDate }}</td>
                                                    <td class="border" style="white-space: nowrap;text-align:center">{{number_format($key->approved_amount,2)}}</td>  
                                                    <td class="border" style="text-align:center">{{number_format($key->writtenoff_balance,2)}}</td>
                                                    <td class="border"></td>
                                                </tr>
                                            @endforeach
                                            <tr style="font-size:12px;border:2px solid;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <td class="border" colspan="7" style="text-align:right"><b>{{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                <td class="border" style="text-align:center;">{{number_format($principal_approved,2)}}</td>
                                                <td class="border" style="text-align:center">{{number_format($Total_writtenoff_balance,2)}}</td> 
                                                <td class="border"></td>
                                            </tr>
                                        </table>
                                @endforeach
                                    </table>
                                </td>
                            </tr>  
                        </table>             
                    </td>
                </tr>                                    
            </table>   
        @endif 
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
