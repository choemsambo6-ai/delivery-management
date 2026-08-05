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
        <page size="A4" style="padding:10px;">
            <div>
                <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:50px;margin-left:80px;"/>
                   
                @endif           -->
                <table style="width:100%;margin-top:40px;">
                    <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
                            {{$company_name}}
                            </span>
                        </td>                
                    </tr>
                    <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                 {{$company_name_eng}}.
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <br/>
                            <p  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                                ប័ណ្ណបើកប្រាក់កម្ចីរ                 
                            </p>                    
                        </td>
                    </tr>
                    <tr>
                        <td>
                        <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:20%"></td>
                                    <td style="width:30%" align="left">
                                        <div>
                                            <div class="m-b-xs"><strong>លេខកូដអតិថិជន : </strong> {{ $loan->account_number }}</div>
                                            <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $contract->contract_no }}</div>
                                            <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> {{ $loan->client->first_name }} {{ $loan->client->last_name }}</div>
                                            <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>                                            
                                        </div>
                                    </td>
                                    <td style="width:10%"></td>
                                    <td style="width:40%" align="left">
                                        <div>
                                            
                                            <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  number_format($loan->principal,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> {{ number_format($loan->disbursement_charges,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <!-- <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  number_format($loan->principal,2) }} រៀល</div> -->
                                            
                                            <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលទទួលបាន : </strong> {{ number_format($loan->principal- $loan->disbursement_charges,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
                                        
                                        </div>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>
                    <tr>
                        <td>
                        <table style="text-align:center;" class="table table-borderless">
                                <tr>

                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">ប្រធានសាខា</h6>
                                                <span>ហត្ថលេខា នឹងត្រា</span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">ប្រធានគណេយ្យករ</h6>
                                                <span>ហត្ថលេខា</span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table> 
            </div>  
            <hr/>
            <br/>
            <br/>
            <div>
                <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:80px;"/>
                   
                @endif           -->
                <table style="width:100%;">
                    <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:20px !important;">
                            {{$company_name}}
                            </span>
                        </td>                
                    </tr>
                    <tr>
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                 {{$company_name_eng}}.
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <br/>
                            <p  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                                ប័ណ្ណទទួលប្រាក់កម្ចីរ                
                            </p>                    
                        </td>
                    </tr>
                    <tr>
                        <td>
                        <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:20%"></td>
                                    <td style="width:30%" align="left">
                                        <div>
                                            <div class="m-b-xs"><strong>លេខកូដអតិថិជន : </strong> {{ $loan->account_number }}</div>
                                            <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $contract->contract_no }}</div>
                                            <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> {{ $loan->client->first_name }} {{ $loan->client->last_name }}</div>
                                            <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
                                            
                                        </div>
                                    </td>
                                    <td style="width:10%"></td>
                                    <td style="width:40%" align="left">
                                        <div>
                                            <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  number_format($loan->principal,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> {{ number_format($loan->disbursement_charges,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលទទួលបាន : </strong> {{ number_format($loan->principal- $loan->disbursement_charges,2) }} @if($loan->currency_id==1) ដុល្លារ @else រៀល @endif</div>
                                            <!-- <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  number_format($loan->principal,2) }} រៀល</div> -->
                                            <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
                                            
                                        </div>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>

                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">មន្ត្រីបញ្ចាំ / បេឡាករ</h6>
                                                <span>ហត្ថលេខា</span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                .....................
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:bold">ស្នាមមេដៃអតិថិជន</h6>
                                                <span>ហត្ថលេខា</span>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <br/>
                                                <span style="font-weight:bold">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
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
