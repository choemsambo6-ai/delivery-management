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
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:14px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @media print {
        footer {page-break-after: always;}
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm !important;
                height: auto;                 
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>
        <?PHP 
             use Modules\Loan\Entities\Loan;
        ?>
        <page size="A4" style="padding:10px;">
            <div>
                <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:50px;margin-left:80px;"/>
                   
                @endif           -->
                <table style="width:100%;margin-top:40px;">
                    <!-- <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
                            {{$company_name}}
                            </span>
                        </td>                
                    </tr> -->
                    <!-- <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                            {{$company_name_eng}}
                            </span>
                        </td>
                    </tr> -->
                    <tr>
                        <td style="text-align:center">
                           
                            <span  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                                ប័ណ្ណចំណាយខ្ចីប្រាក់រៀល                 
                            </span>                    
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="white-space: nowrap;">លេខទូរសព្ទ័ទំនាក់ទំនង</td>
                                    <td style="text-align:left;white-space: nowrap;font-weight: bold;" colspan="3">{{ get_branchName(Auth::user()->branch_id)->branch_number }}</td>

                                    <td style="text-align:right;"><div style="margin-top:-37px;">លេខប័ណ្ណ</div></td>
                                    <td style="text-align:left"><div style="margin-top:-37px;font-weight: bold;">DV{{ sprintf("%'.06d\n",$loan->loan_contract->contract_no) }}</div></td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">រយៈពេលខ្ចី</td>
                                    <td style="text-align:left;font-weight: bold;">{{$loan->loan_term }} ដង </td>
                                    <td style="white-space: nowrap;">ប្រភេទឥណទាន</td>
                                    <td style="font-weight: bold;">ទោល</td>
                                    <td style="white-space: nowrap;text-align:right">កាលបរិច្ឆេទខ្ចីប្រាក់ៈ</td>
                                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->disbursed_on_date);?>
                                    <td style="white-space: nowrap;text-align:left;font-weight: bold;"> {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                
                                </tr>
                                <tr>
                                    <td style="text-align:right">កិច្ចសន្យាខ្ចីប្រាក់លេខ</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;">{{ sprintf("%'.06d\n",$loan->loan_contract->contract_no) }}</td>
                                    <td style="white-space: nowrap;text-align:right">កាលបរិច្ឆេទកិច្ចសន្យាខ្ចីប្រាក់</td>
                                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->submitted_on_date);?>
                                    <td style="white-space: nowrap;font-weight: bold;"> {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                
                                </tr>
                                <tr>
                                    <td style="text-align:right">ឈ្មោះអតិថិជន</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;"> 
                                    @if(!empty($loan->client))
                                        {{$loan->client->first_name}} {{$loan->client->last_name}} 
                                    @endif</td>
                                    <td style="text-align:right">លេខកូដអតិថិជន</td>
                                    <td style="text-align:left;font-weight: bold;">{{ $loan->client->client_code }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">ចំនួនទឹកប្រាក់ខ្ចី</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;">{{number_format($loan->principal)}}</td>
                                    <td style="text-align:right">លេខគណនី</td>
                                    <td style="text-align:left;font-weight: bold;">{{ $loan->account_number }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">ចំនួនទឹកប្រាក់ខ្ចីជាអក្សរ</td>
                                    <td style="text-align:left;font-weight: bold;">{{ Loan::show(number_format($loan->principal,0))}}</td>
                                </tr>
                               
                            </table>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>

                                   
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">គណនេយ្យក</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">មន្ត្រីឥណទាន</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">អ្នករួមខ្ចី</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                ....<span style="font-weight:bold">{{$data->first_name}} {{$data->last_name}}</span>....
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">អ្នកទទួលប្រាក់</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....<span style="font-weight:bold">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>......
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table> 
            </div>  
            <hr style="border:2px dotted"/>
            <br/>
            <br/>
            <div>
                <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:80px;"/>
                   
                @endif           -->
                <table style="width:100%;">
                    <!-- <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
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
                    </tr> -->
                    <tr>
                        <td style="text-align:center">
                           
                            <span  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                                ប័ណ្ណចំណាយខ្ចីប្រាក់រៀល                 
                            </span>                    
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="white-space: nowrap;">លេខទូរសព្ទ័ទំនាក់ទំនង</td>
                                    <td style="text-align:left;white-space: nowrap;font-weight: bold;" colspan="3">{{ get_branchName(Auth::user()->branch_id)->branch_number }}</td>

                                    <td style="text-align:right;"><div style="margin-top:-37px;">លេខប័ណ្ណ</div></td>
                                    <td style="text-align:left"><div style="margin-top:-37px;font-weight: bold;">DV{{ sprintf("%'.06d\n",$loan->loan_contract->contract_no) }}</div></td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">រយៈពេលខ្ចី</td>
                                    <td style="text-align:left;font-weight: bold;">{{$loan->loan_term }} ដង </td>
                                    <td style="white-space: nowrap;">ប្រភេទឥណទាន</td>
                                    <td style="font-weight: bold;">ទោល</td>
                                    <td style="white-space: nowrap;text-align:right">កាលបរិច្ឆេទខ្ចីប្រាក់ៈ</td>
                                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->disbursed_on_date);?>
                                    <td style="white-space: nowrap;text-align:left;font-weight: bold;"> {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                
                                </tr>
                                <tr>
                                    <td style="text-align:right">កិច្ចសន្យាខ្ចីប្រាក់លេខ</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;">{{ sprintf("%'.06d\n",$loan->loan_contract->contract_no) }}</td>
                                    <td style="white-space: nowrap;text-align:right">កាលបរិច្ឆេទកិច្ចសន្យាខ្ចីប្រាក់</td>
                                    <?php $date_open = \KhmerDateTime\KhmerDateTime::parse($loan->submitted_on_date);?>
                                    <td style="white-space: nowrap;font-weight: bold;"> {{ $date_open->fullDay() }},{{ $date_open->day() }}-{{ $date_open->fullMonth() }}-{{ $date_open->year() }}</td>                
                                </tr>
                                <tr>
                                    <td style="text-align:right">ឈ្មោះអតិថិជន</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;"> 
                                    @if(!empty($loan->client))
                                        {{$loan->client->first_name}} {{$loan->client->last_name}} 
                                    @endif</td>
                                    <td style="text-align:right">លេខកូដអតិថិជន</td>
                                    <td style="text-align:left;font-weight: bold;">{{ $loan->client->client_code }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">ចំនួនទឹកប្រាក់ខ្ចី</td>
                                    <td colspan="3" style="text-align:left;font-weight: bold;">{{number_format($loan->principal)}}</td>
                                    <td style="text-align:right">លេខគណនី</td>
                                    <td style="text-align:left;font-weight: bold;">{{ $loan->account_number }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:right">ចំនួនទឹកប្រាក់ខ្ចីជាអក្សរ</td>
                                    <td style="text-align:left;font-weight: bold;">{{ Loan::show(number_format($loan->principal,0))}}</td>
                                </tr>
                               
                            </table>

                        </td>
                    </tr>
                    <tr>
                        <td>
                        <table style="text-align:center;" class="table table-borderless">
                                <tr>

                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">គណនេយ្យក</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">មន្ត្រីឥណទាន</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">អ្នករួមខ្ចី</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                ....<span style="font-weight:bold">{{$data->first_name}} {{$data->last_name}}</span>....
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">អ្នកទទួលប្រាក់</h6>
                                                <span></span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....<span style="font-weight:bold">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>......
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                    </tr>
                </table> 
            </div>        
        </page>
    </body>
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
