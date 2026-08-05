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
                    
                <table style="width:100%;"> 
                   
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
                            របាយការណ៍ផលិតភាពការងាររបស់មន្រ្តីឥណទានប្រចាំខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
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
                    <tr>
                        <td>                            
                        <table style="width:100%;">
                                <thead>    
                                <tr style="background-color: #D1F9FF;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ការិយាល័យកណ្ដាល</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">លទ្ធផលចាប់ពី</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;" colspan="2"><b>{{ @$_GET['start_date']}}</b> ដល់ <b>{{ @$_GET['end_date']}}</b></th>

                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;" colspan="9"></th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">ថ្ងៃទាញរបាយការណ៍</th>
                                    <?php 
                                       $currentdate = date("Y-m-d");
                                     ?>
                                    <th style="white-space: nowrap;">
                                     {{$currentdate}}
                                    </th>
                                    
                                </tr>                                                 
                                <tr style="background-color: #D1F9FF;border: 1px solid #00000085 !important;">                                  
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;padding:5px;">មន្ត្រីឥណទាន</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ចំនួនសកម្ម</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់សកម្ម</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត១ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត១ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត១ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត៧ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត៧ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត៧ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត១៥ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត១៥ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត១៥ថ្ងៃជា%</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">អតិថិជនយឺត៣០ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">ទឹកប្រាក់យឺត៣០ថ្ងៃ</th>
                                    <th style="white-space: nowrap;border: 1px solid #00000085 !important;text-align:center;padding:5px;">យឺត៣០ថ្ងៃជា%</th>
                                    <!-- <th style="white-space: nowrap;">ភាគរយៈយឺត</th>                                    
                                    <th style="white-space: nowrap;">ប្រាក់ដើមប្រមូល</th> -->
                                    <!-- <th style="white-space: nowrap;">ការប្រាក់ប្រមូល</th>
                                    <th style="white-space: nowrap;">ប្រមូលសេវាផ្សេងៗ</th> -->
                                    <!-- <th style="white-space: nowrap;">ប្រាក់ពិន័យប្រមូល</th> -->
                                </tr>
                                </thead>
                                <tbody>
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
                                        <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">

                                            <td style="padding:5px;white-space: nowrap;text-align:left;border: 1px solid #00000085 !important;">{{ $key->loan_officer }}</td>

                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->client_active,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Outstanding,0) }}</td>

                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;text-align:center">{{ number_format($key->client_arrea1day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea1day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea1day) }} %</td>
                                            
                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea7day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea7day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea7day) }} %</td>

                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea15day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;text-align:right">{{ number_format($key->Amount_arrea15day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea15day) }} %</td>

                                            <td style="padding:5px;text-align:center;border: 1px solid #00000085 !important;">{{ number_format($key->client_arrea30day,0) }}</td>
                                            <td style="padding:5px;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->Amount_arrea30day,0) }}</td>
                                            <td style="padding:5px;text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">{{ number_format($key->percentage_clientarrea30day) }} %</td>
                                           
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot>
                                <tr style="text-align:center;white-space: nowrap;border: 1px solid #00000085 !important;">
                                    <td colspan="1" style="text-align:right;border: 1px solid #00000085 !important;"><b>សរុប</b></td>
                                    <td style="border: 1px solid #00000085 !important;">{{ number_format($client_active,0) }}</td>
                                    <td style="border: 1px solid #00000085 !important;text-align:right">{{ number_format($Outstanding,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center;">{{ number_format($client_arrea1day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea1day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center;padding:5px;">{{ number_format($Amount_arrea1day/$Outstanding,2) }} %</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea7day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea7day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea7day/$Outstanding,2) }} %</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea15day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:right;padding:5px;">{{ number_format($Amount_arrea15day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea15day/$Outstanding,2) }} %</td> 
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($client_arrea30day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;padding:5px;">{{ number_format($Amount_arrea30day,0) }}</td>     
                                    <td style="border: 1px solid #00000085 !important;text-align:center">{{ number_format($Amount_arrea30day/$Outstanding,2) }} %</td>                                       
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
