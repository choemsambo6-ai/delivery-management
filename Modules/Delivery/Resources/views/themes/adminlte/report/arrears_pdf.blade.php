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
            $dateTime = KhmerDateTime::parse($_GET['end_date']);
        use Modules\Loan\Entities\Loan;
           
            $i=1;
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
        @if(!empty($end_date))
            <?php 
            if(is_array(json_decode($loan_officer_id_arrays))==true)
            {
               
                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')    
                    ->where('loans.branch_id',$_GET['branch_id']) 
                    ->when($loan_officer_id_arrays, function ($query) use ($loan_officer_id_arrays) {
                        $query->whereIn('loans.loan_officer_id',  json_decode($loan_officer_id_arrays));
                    })    
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                    ->distinct()->get();
            }
            else {
                $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')
                    ->where('loans.branch_id',$_GET['branch_id']) 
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
                                            <td colspan="17" style="text-align:center;">      
                                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                                    {{$company_name}}
                                                </span>
                                            </td>                               
                                        </tr>
                                        <tr>              
                                            <td colspan="17" style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                                {{$company_name_eng}}
                                            </td>                    
                                        </tr>  
                                        <tr>
                                            <td colspan="17" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                                របាយការណ៍អតិថិជនបង់ប្រាក់យឺតប្រចាំថ្ងៃ                  
                                            </td>
                                        </tr>                                         
                                        <tr>
                                            <td colspan="17">   
                                                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                                @endif 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                                            </td>
                                        </tr> 
                                        <tr>
                                            <td colspan="17"> សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>   </td>
                                        </tr>
                                        <tr>
                                            <td colspan="17"> 
                                                រូបិយប័ណ្ណ៖  <b>ខ្មែរ</b>                    
                                            </td>
                                        </tr>  
                                            @if($frequency_types_id!='All')
                                                @foreach($repayment_frequency_types->when($repayment_frequency_type_id, function ($query) use ($repayment_frequency_type_id) 
                                                    {                                
                                                        if($repayment_frequency_type_id!='All')
                                                        {
                                                            $query->where('name', $repayment_frequency_type_id);
                                                        }
                                                    })->get() as $reFrequency)
                                                

                                                        @foreach($officer_list as $offi)   
                                                            <tr>
                                                                <td colspan="17"> 
                                                                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                                                    <br/><span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold;font-style: italic;"> {{ ucwords($reFrequency->name) }} </span></span>                   
                                                                </td>                                                            </tr>
                                                            <table style="width:100%">
                                                                <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                    <th class="border" style="text-align:center;margin:0;padding:5px;border:2px solid;">ល.រ</th>
                                                                    <th class="border" style="white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;">{{trans_choice('core::general.mobile',1)}}</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;">អាសយដ្ឋាន</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;">គណនី</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃប្រមូល</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">#Inst</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃផុតកំណត់</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">#យឺត</th>                                           
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ដើមខ្ចី</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់បង់ទុក</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់យឺតយ៉ាវ</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ពិន័យ</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ពិន័យបានបង់</th>                                           
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ត្រូវបង់</th>
                                                                    <th class="border" style="margin:0;padding:5px;border:2px solid;white-space: nowrap">សំគាល់</th>
                                                                    
                                                                </tr>
                                                             
                                                                <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = $branch_id;
                                                                $end_date = $end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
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
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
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
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and l.repayment_frequency_type = '".$reFrequency->name."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                                                                            <?php
                                                                                
                                                                                $total_principal_overdue = 0;
                                                                                $principal_approved = 0;
                                                                                $total_interest_overdue = 0;
                                                                                $prepaymentAmts_overdue= 0;
                                                                                $total_fees_overdue = 0;
                                                                                
                                                                                $total_penalties_overdue = 0;
                                                                                $total_arrears_amount = 0;
                                                                                $i=1;
                                                                                $ending_balance = 0;
                                                                                ?>
                                                                                @foreach($data as $key)
                                                                                <?php 
                                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                                    $principal_approved = $principal_approved + $key->approved_amount;
                                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                                    $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                                ?>
                                                                                    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                        <td class="border" style="text-align:center">{{ $i++ }} </td>
                                                                                        <td class="border">
                                                                                            {{$key->client}}
                                                                                        </td>
                                                                                        <td class="border">{{ $key->mobile }}</td>     
                                                                                        <td class="border" style="font-size:10px;white-space: nowrap">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                                        <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                                                        <td class="border" style="white-space: nowrap">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                                        <td class="border" style="margin:0;padding:5px;white-space: nowrap;text-align:center">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                                        <td class="border" style="white-space: nowrap">{{ $key->disbursed_on_date }}</td>
                                                                                        <td class="border" style="white-space: nowrap">{{ $key->MatDate }}</td>
                                                                                        <td class="border" style="white-space: nowrap;text-align:center">{{ $key->ageofloan }}</td>
                                                                                        
                                                                                    
                                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                                            {{number_format($key->approved_amount,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="text-align:right">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                                        
                                                                                        <td class="border" style="text-align:right">
                                                                                                @if($_GET['currency_id']=='2')
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @else
                                                                                                    {{number_format($key->ending_balance,0)}}
                                                                                                @endif
                                                                                        
                                                                                        </td>
                                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                                                @if($key->currency_id==2)
                                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @else
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @endif
                                                                                                @else
                                                                                                    {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                @endif
                                                                                        </td>
                                                                                        <td class="border" style="white-space: nowrap;text-align:right">                                                           
                                                                                            {{number_format($key->penalties_overdue,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="white-space: nowrap">0</td>
                                                                                        <td class="border" style="white-space: nowrap;text-align:right">
                                                                                        
                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                                                            
                                                                                        </td>
                                                                                        
                                                                                        <td class="border"></td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                                <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                    <td class="border" colspan="10" style="text-align:right"><b>
                                                                                        {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                                    <td class="border" style="text-align:right">
                                                                                        {{number_format($principal_approved,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="text-align:right">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                                    <td class="border" style="text-align:right">
                                                                                    {{number_format($ending_balance,0)}}
                                                                    
                                                                                    </td>                          
                                                                                    <td class="border" style="text-align:right">
                                                                                        {{number_format($total_arrears_amount,0)}}
                                                                                    </td>  
                                                                                    <td class="border" style="text-align:right">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                    <td class="border" style="text-align:right">
                                                                                        {{number_format($total_penalties_overdue,0)}}
                                                                                    </td>
                                                                                                                                       
                                                                                    <td class="border" style="text-align:right">
                                                                                    {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                    
                                                                                    </td>  
                                                                                    
                                                                                    <td class="border"></td>
                                                                                </tr>
                                                                    
                                                                        </tbody>                                      
                                                            </table>
                                                        </tr>
                                                        @endforeach
                                                    @endforeach
                                            @else
                                                        @foreach($officer_list as $offi)   
                                                            <tr>
                                                                <td colspan="17"> 
                                                                    <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះមន្ត្រីឥណទាន៖</span> {{ $offi->co_name }}</span>                   
                                                                   
                                                                </td>                                                            </tr>
                                                                <table style="width:100%">
                                                                    <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                        <th class="border" style="text-align:center;margin:0;padding:5px;border:2px solid;">ល.រ</th>
                                                                        <th class="border" style="white-space: nowrap;margin:0;padding:5px;border:2px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;">{{trans_choice('core::general.mobile',1)}}</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;">អាសយដ្ឋាន</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;">គណនី</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃប្រមូល</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">#Inst</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃខ្ចីប្រាក់</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center;white-space: nowrap">ថ្ងៃផុតកំណត់</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">#យឺត</th>                                           
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ដើមខ្ចី</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់បង់ទុក</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់យឺតយ៉ាវ</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ពិន័យ</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់ពិន័យបានបង់</th>                                           
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;text-align:center">ប្រាក់បង់ម្តង</th>
                                                                        <th class="border" style="margin:0;padding:5px;border:2px solid;white-space: nowrap">សំគាល់</th>
                                                                        
                                                                    </tr>
                                                                
                                                                        
                                                                        
                                                
                                                                        
                                                                        
                                                                    <?php
                                                                $currentDate = date('Y-m-d');
                                                                $branch_id = @$branch_id;
                                                                $end_date = @$end_date;
                                                                if($start_arrear==0 && $end_arrear==0 ){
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
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                   
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            } else{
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
                                                                    GetPrepayment(l.id,'".$end_date."') as prepaymentAmts_overdue,
                                                                    l.id as loan_id,
                                                                    RIGHT(l.account_number, 8) as account_number,
                                                                    GetMinDateArrea(l.id,'".date('Y-m-d',strtotime($end_date))."') as DateArrea,
                                                                    IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($end_date))."',l.id,0),0) AS ageofloan,
                                                                    IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS principal_overdue,
                                                                    IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS interest_overdue,
                                                                    IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS penalties_overdue,
                                                                    IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS fees_overdue,
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime($end_date))."'),0) AS total_overdue,
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
                                                                    FROM loans l
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN villages v ON v.village_id = c.village_id
                                                
                                                                    LEFT JOIN communes com ON com.commune_id =v.commune_code
                                                                    LEFT JOIN districts dis ON dis.district_id =com.district_code
                                                                    LEFT JOIN provinces pro ON pro.province_id =dis.province_code
                                                                    WHERE l.loan_officer_id ='".$offi->id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(NOW()))."',l.id,0),0)>0
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)>='".$start_arrear."'
                                                                    and GetAgeOfLoanBR('".$currentDate."',l.id,0)<='".$end_arrear."'
                                                                    ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                                );
                                                            }
                                                            ?>
                                                                                <?php
                                                                                    
                                                                                    $total_principal_overdue = 0;
                                                                                    $principal_approved = 0;
                                                                                    $total_interest_overdue = 0;
                                                                                    $prepaymentAmts_overdue= 0;
                                                                                    $total_fees_overdue = 0;
                                                                                    
                                                                                    $total_penalties_overdue = 0;
                                                                                    $total_arrears_amount = 0;
                                                                                    $i=1;
                                                                                    $ending_balance = 0;
                                                                                    ?>
                                                                                    @foreach($data as $key)
                                                                                    <?php 
                                                                                        $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                                        $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                                        $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                                        $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                                        $principal_approved = $principal_approved + $key->approved_amount;
                                                                                        $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                                        $ending_balance = $ending_balance + $key->ending_balance;
                                                                                        $prepaymentAmts_overdue = $prepaymentAmts_overdue + $key->prepaymentAmts_overdue;
                                                                                    ?>
                                                                                        <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                            <td class="border" style="text-align:center">{{ $i++ }} </td>
                                                                                            <td class="border">
                                                                                                {{$key->client}}
                                                                                            </td>
                                                                                            <td class="border">{{ $key->mobile }}</td>     
                                                                                            <td class="border" style="font-size:10px;white-space: nowrap">{{ $key->villages_name }},{{ $key->communes_name }},{{ $key->dis_name}},{{ $key->provinces_name}}</td>                                                                               
                                                                                            <td class="border" style="white-space: nowrap">{{ $key->account_number }}</td>
                                                                                            <td class="border" style="white-space: nowrap">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                                            <td class="border" style="margin:0;padding:5px;white-space: nowrap;text-align:center">{{ get_InstFirstLate($key->id) }} -> {{ get_InstLastLate($key->id) }}</td>

                                                                                            <td class="border" style="white-space: nowrap">{{ $key->disbursed_on_date }}</td>
                                                                                            <td class="border" style="white-space: nowrap">{{ $key->MatDate }}</td>
                                                                                            <td class="border" style="white-space: nowrap;text-align:center">{{ $key->ageofloan }}</td>
                                                                                            
                                                                                        
                                                                                            <td class="border" style="white-space: nowrap;text-align:right">
                                                                                                {{number_format($key->approved_amount,0)}}
                                                                                            </td>
                                                                                            <td class="border" style="text-align:right">{{ number_format($key->prepaymentAmts_overdue,0) }}</td>                                                      
                                                                                            
                                                                                            <td class="border" style="text-align:right">
                                                                                                    @if($_GET['currency_id']=='2')
                                                                                                        {{number_format($key->ending_balance,0)}}
                                                                                                    @else
                                                                                                        {{number_format($key->ending_balance,0)}}
                                                                                                    @endif
                                                                                            
                                                                                            </td>
                                                                                            <td class="border" style="white-space: nowrap;text-align:right">
                                                                                                    @if($key->currency_id==2)
                                                                                                        @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                                            {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                        @else
                                                                                                            {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                        @endif
                                                                                                    @else
                                                                                                        {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                    @endif
                                                                                            </td>
                                                                                            <td class="border" style="white-space: nowrap;text-align:right">                                                           
                                                                                                {{number_format($key->penalties_overdue,0)}}
                                                                                            </td>
                                                                                            <td class="border" style="white-space: nowrap">0</td>
                                                                                            <td class="border" style="white-space: nowrap;text-align:right">
                                                                                            
                                                                                            {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,0)}}
                                                                                                                                                
                                                                                            </td>
                                                                                            
                                                                                            <td class="border"></td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                        <td class="border" colspan="10" style="text-align:right"><b>
                                                                                            {{trans_choice('core::general.total',1)}}</b></td>                                                  
                                                                                        <td class="border" style="text-align:right">
                                                                                            {{number_format($principal_approved,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="text-align:right">{{number_format($prepaymentAmts_overdue)}}</td> 
                                                                                        <td class="border" style="text-align:right">
                                                                                        {{number_format($ending_balance,0)}}
                                                                        
                                                                                        </td>                          
                                                                                        <td class="border" style="text-align:right">
                                                                                            {{number_format($total_arrears_amount,0)}}
                                                                                        </td>  
                                                                                        <td class="border" style="text-align:right">
                                                                                            {{number_format($total_penalties_overdue,0)}}
                                                                                        </td>
                                                                                        <td class="border" style="text-align:right">
                                                                                            {{number_format($total_penalties_overdue,0)}}
                                                                                        </td>
                                                                                                                                        
                                                                                        <td class="border" style="text-align:right">
                                                                                        {{number_format($total_principal_overdue+$total_interest_overdue+$total_penalties_overdue+$total_fees_overdue,0)}}
                                                                        
                                                                                        </td>  
                                                                                        
                                                                                        <td class="border"></td>
                                                                                    </tr>
                                                                        
                                                                            </tbody>                                      
                                                                </table>
                                                            </tr>
                                                        @endforeach
                                            @endif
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
