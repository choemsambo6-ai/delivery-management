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
            use Modules\Loan\Entities\Loan;
            use KhmerDateTime\KhmerDateTime;
                $dateTime = KhmerDateTime::parse(Now());
                $company_address=$datas->branch->address;
                $company_ower=$datas->branch->owner_name;   
        ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 21cm;
            min-height: 29.7cm;             
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
            font-size:18px !important;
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
            size: A4;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm;
                min-height: 29.7cm;  
                height: auto;                 
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            /* ... the rest of the rules ... */
            }           
    </style>
    </head>
    <body>

            <page size="A4" style="padding:10px;">                
                <table style="width:100%;margin-top:-10px;">
                    <tr>
                        <td>
                            <table width="100%" style="margin-top: 0px; float: left; margin-bottom: 20px;">
                                <tr>
                                    <td width="200px">
                                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:60%;margin-top:10px;margin-left:15px; margin-bottom: 15px;"/>
                                        @endif  
                                    </td>
                                    <td>
                                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;"> {{ @$datas->branch->name_kh }} ({{ @$datas->branch->name }})</div>
                                        <div style="text-align:left;text-justify: inter-word;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">អាស័យដ្ឋាន៖ @if(!empty(@$company_address)) {{@$company_address}} @endif</div>
                                        <div style="text-align:left;text-justify: inter-word;font-size:17px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទំនាក់ទំនង: {{ @$datas->branch->branch_number }}, Email: lcdccashcoltd@gmail.com</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr style="border-top: 2px solid #EBA24D;  width: 100%;">
                        <td>
                            <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:8px;"><span style="font-weight:bold">Number ៖</span> @if(!empty(@$datas->reference)) PV{{trim(sprintf("%'.03d",@$datas->reference))}} @else @endif</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                            Payment Voucher             
                        </td>
                    </tr>  
                    <tr>
                        <td>      
                            <p style="margin-top:6px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                                Brnch Code: <span style="font-style: italic;">{{ @$datas->branch->brcode }}</span>
                            </p>                    
                        </td>
                    </tr> 
                    <tr>
                        <td>      
                            <p style="margin-top:-17px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                                Section/Dept: Finance: <span style="font-style: italic;">
                                    @if(!empty(@$data->first()->created_by))
                                        {{@$data->first()->created_by->first_name}} {{@$data->first()->created_by->last_name}}
                                    @else
                                        {{ trans_choice('core::general.system',1) }}
                                    @endif
                            </span>
                            </p>                    
                        </td>
                    </tr> 
                    <tr>
                        <td>      
                            <p style="margin-top:-17px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                                Paid To: 
                                    <span style="font-style: italic;">
                                    @if(!empty(@$datas->supplier))
                                        {{ @$datas->supplier->full_name }}
                                    @endif</span>
                            </p>                    
                        </td>
                    </tr>    
                    <!-- <tr>
                        <td>      
                            <p style="margin-top:-17px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                                Supplier: 
                                <span style="font-style: italic;">
                                    @if(!empty(@$datas->supplier))
                                        {{ @$datas->supplier->full_name }}
                                    @endif
                                </span>
                            </p>                    
                        </td>
                    </tr>           -->
                    <tr>
                        <td>
                            <table class="table table-bordered body">
                                <tr style="background-color: #eef0f2;">
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">No.</td>
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Description</td>   
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Debit</td>                                     
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">Credit</td>                                     
                                </tr>
                                <tr>
                                    <td style="text-align:center;margin:0;padding:5px;"></td>
                                    <td style="text-align:left;margin:0;padding:5px;">
                                        @if(!empty($datas->notes))
                                            {{ $datas->notes }}
                                        @else
                                            <p style="height:15px"></p>
                                        @endif
                                    </td>
                                    <td style="margin:0;padding:5px;text-align:center"></td>
                                    <td style="margin:0;padding:5px;text-align:center"></td>
                                </tr>
                                <?php 
                                    $i= 1;
                                    $Debit = 0;
                                    $Credit = 0;
                                ?>
                                 @foreach($data as $key)
                                <?php 
                                    $Debit = $Debit + $key->debit;
                                    $Credit = $Credit + $key->credit;
                                ?>
                                <tr>
                                    <td style="text-align:center;margin:0;padding:5px;">{{$i++ }}</td>
                                    <td style="text-align:left;margin:0;padding:5px;"> 
                                        @if(!empty($key->chart_of_account))
                                            {{$key->chart_of_account->gl_code}} - {{$key->chart_of_account->name}}
                                        @endif
                                    </td>
                                    <td style="margin:0;padding:5px;text-align:center">
                                        @if(!empty($key->debit))
                                            {{number_format($key->debit,2)}}
                                        @endif
                                    </td>
                                    <td style="margin:0;padding:5px;text-align:center">
                                        @if(!empty($key->credit))
                                            {{number_format($key->credit,2)}}
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td colspan="2" style="text-align:center;margin:0;padding:5px;">Total amount</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{number_format($Debit,2)}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{number_format($Credit,2)}}</td>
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
                                                <div style="padding-top: 60px;font-size:16px;">Date........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">Preoared by:</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                                <h6 style="font-weight:600;font-size:16px;">Teller/ACC</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">Date........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">Received by:</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                                <h6 style="font-weight:600;font-size:16px;">Received</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">Date........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">Verified by:</h6>
                                                <div style="padding-top: 60px;font-size:16px;">...............................</div>
                                                <h6 style="font-weight:600;font-size:16px;">ACC/DHOF/HOF</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">Date........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">Approved by:</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                                <h6 style="font-weight:600;font-size:16px;">BM/CEO</h6>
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
                // var url = "{{ route('accounting.end_off_days.print_fees') }}";
                // window.location.href=url;
            };
            
        });
    </script>
</html>
