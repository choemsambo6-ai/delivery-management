
  
    <?php
 
        if(@$_GET['loan_officer_id']!=''){
            $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','active')
            ->where('loans.loan_officer_id',$_GET['loan_officer_id'])
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
            ->distinct()->get();
        }else{
            $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
            ->where('loans.status','active')               
            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
            ->distinct()->get(); 
        }
    ?>    
    <table style="width:100%;">                
        <tr style="font-family: 'Khmer OS Content';">                    
            <td colspan="17" style="font-family: 'Khmer OS Content';font-size:12px !important;text-align:center;">
                <span style="margin-top:-15px;">
                    របាយការណ៍ផលិតភាពការងារតាមភ្នាក់ងារឥណទាន
                </span>
            </td>                    
        </tr>   
        <tr><td colspan="17"></td></tr>                                                   
        <tr style="background-color: #D1F9FF;">                                  
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">មន្ត្រីឥណទាន</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ចំនួនសកម្ម</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ទឹកប្រាក់សកម្ម</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">អតិថិជនយឺត១ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ទឹកប្រាក់យឺត១ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">យឺត១ថ្ងៃជា%</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">អតិថិជនយឺត៧ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ទឹកប្រាក់យឺត៧ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">យឺត៧ថ្ងៃជា%</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">អតិថិជនយឺត១៥ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ទឹកប្រាក់យឺត១៥ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">យឺត១៥ថ្ងៃជា%</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">អតិថិជនយឺត៣០ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">ទឹកប្រាក់យឺត៣០ថ្ងៃ</th>
            <th style="border: 2px solid #00000085 !important;width:100px !important;white-space: nowrap;border:1px solid;margin:0;padding:5px;font-size:10px;font-family: 'Khmer OS Content';text-align:center;">យឺត៣០ថ្ងៃជា%</th>
        </tr>
        <?php                    
            $client_active = 0;
            $Outstanding = 0;
            $client_arrea = 0;
            $client_arrea1day = 0;
            $client_arrea7day = 0;
            $client_arrea15day = 0;
            $client_arrea30day = 0;
            $Amount_arrea1day = 0;
            $Amount_arrea7day = 0;
            $Amount_arrea15day = 0;
            $Amount_arrea30day = 0;
        ?>
        @foreach($officer_list as $offi)
        <?php 
            $start_date = $_GET["start_date"];
            $end_date = $_GET["end_date"];
            $currency_id = $_GET["currency_id"];
            $loan = DB::select("SELECT
            CONCAT(u.first_name,' ',u.last_name) AS loan_officer,
            IFNULL(GetClientActiveByLoanOfficer(u.id,'$currency_id'),0) AS client_active,
            IFNULL(GetOutstandingbyLoanOfficer(u.id,'$currency_id'),0) AS Outstanding,
            IFNULL(GetLoanArreaByLoanOfficer(u.id,'$currency_id'),0) AS client_arrea,
            IFNULL(GetLoanArrea1day(u.id,'$currency_id'),0) AS client_arrea1day,
            IFNULL(GetLoanAmountArreaByLoanOfficer1day(u.id,'$currency_id'),0) AS Amount_arrea1day,
            IFNULL((GetLoanAmountArreaByLoanOfficer1day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea1day,
            
            IFNULL(GetLoanArrea7day(u.id,'$currency_id'),0) AS client_arrea7day,
            IFNULL(GetLoanAmountArreaByLoanOfficer7day(u.id,'$currency_id'),0) AS Amount_arrea7day,
            IFNULL((GetLoanAmountArreaByLoanOfficer7day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea7day,
           
            IFNULL(GetLoanArrea15day(u.id,'$currency_id'),0) AS client_arrea15day,
            IFNULL(GetLoanAmountArreaByLoanOfficer15day(u.id,'$currency_id'),0) AS Amount_arrea15day,
            IFNULL((GetLoanAmountArreaByLoanOfficer15day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea15day,

            IFNULL(GetLoanArrea30day(u.id,'$currency_id'),0) AS client_arrea30day,
            IFNULL(GetLoanAmountArreaByLoanOfficer30day(u.id,'$currency_id'),0) AS Amount_arrea30day,
            IFNULL((GetLoanAmountArreaByLoanOfficer30day(u.id,'$currency_id') / GetOutstandingbyLoanOfficer(u.id,'$currency_id'))*100,0) AS percentage_clientarrea30day
            
            FROM users u
            where u.id ='".$offi->id."'
            and u.branch_id='".@$_GET['branch_id']."'
            ");  
        ?>
            @foreach($loan as $key)
                <?php
                    $client_active =$client_active + $key->client_active;
                    $Outstanding =$Outstanding + $key->Outstanding;                                            
                    $client_arrea1day = $client_arrea1day + $key->client_arrea1day;
                    $client_arrea7day = $client_arrea7day + $key->client_arrea7day;
                    $client_arrea15day = $client_arrea15day + $key->client_arrea15day;
                    $client_arrea30day = $client_arrea30day + $key->client_arrea30day;
                    $Amount_arrea1day = $Amount_arrea1day + $key->Amount_arrea1day;
                    $Amount_arrea7day = $Amount_arrea7day + $key->Amount_arrea7day;
                    $Amount_arrea15day = $Amount_arrea15day + $key->Amount_arrea15day;
                    $Amount_arrea30day = $Amount_arrea30day + $key->Amount_arrea30day;  
                ?>
                <tr style="text-align:center;white-space: nowrap;">
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ $key->loan_officer }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->client_active,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->Outstanding,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->client_arrea1day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->Amount_arrea1day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->percentage_clientarrea1day) }} %</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->client_arrea7day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->Amount_arrea7day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->percentage_clientarrea7day) }} %</td>
                    
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->client_arrea15day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->Amount_arrea15day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->percentage_clientarrea15day) }} %</td>
                    
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->client_arrea30day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->Amount_arrea30day,0) }}</td>
                    <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';white-space: nowrap;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($key->percentage_clientarrea30day) }} %</td>
                </tr>
            @endforeach
            @endforeach
        <tr style="text-align:center;white-space: nowrap;">
            <td colspan="1" style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';text-align:right;margin:0;padding:5px;border:1px solid;margin:0;padding:5px;"><b>សរុប</b></td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($client_active,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Outstanding,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($client_arrea1day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea1day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea1day/$Outstanding,2) }} %</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($client_arrea7day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea7day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea7day/$Outstanding,2) }} %</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($client_arrea15day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea15day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea15day/$Outstanding,2) }} %</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($client_arrea30day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea30day,0) }}</td>
            <td style="border: 2px solid #00000085 !important;width:100px !important;font-size:10px;font-family: 'Khmer OS Content';margin:0;padding:5px;border:1px solid;margin:0;padding:5px;text-align:center;">{{ number_format($Amount_arrea30day/$Outstanding,2) }} %</td>
        </tr> 
        <tr style="text-align:center;white-space: nowrap;font-size:14px;font-family: 'Khmer OS Content'!important;">
            <td style="width:20%;width:100px !important;font-family: 'Khmer OS Content';text-align:center;" colspan="5"> អនុម័តដោយ</td>
            <td style="width:60%;width:100px !important;font-family: 'Khmer OS Content';text-align:center;" colspan="5"> ​ត្រួតពិនិត្យដោយ</td>
            <td style="width:20%;width:100px !important;font-family: 'Khmer OS Content';text-align:center;" colspan="5">រៀបចំដោយ</td>
        </tr> 
    </table>     