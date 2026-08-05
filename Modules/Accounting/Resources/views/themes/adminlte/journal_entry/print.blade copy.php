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
                    <tr style="margin-top:-10px;">
                        <td colspan="6" style="text-align:center;">      
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                {{$company_name}}
                            </span>
                        </td>                               
                    </tr>
                    <tr style="margin-top:-10px;">
                        <td colspan="6" style="text-align:center;">      
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                {{$company_name_eng}}
                            </span>
                        </td>                               
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                            ប័ណ្ណទិន្នានុប្បវត្តិ             
                        </td>
                    </tr>   
                    <tr>
                        <td>      
                            <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important;font-size:16px;">
                                សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                            </p> 
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr> 
                    <tr>
                        <td>
                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ថ្ងៃបង្កើតប្រតិបត្តិការ ៖</span> {{$data->first()->date}}</p>
                            <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;"><span style="font-weight:bold">លេខប្រតិបត្តិការ ៖</span>  {{ $datas->transaction_number }}                
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td>      
                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">បរិយាយ ៖ </span>{{ $datas->notes }}</p> 
                            <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;"><span style="font-weight:bold">រូបិយប័ណ្ណ ៖</span>@if($datas->currency_id==1) USD @else KHR @endif
                            </p>                      
                        </td>
                    </tr>          
                    <tr>
                        <td>
                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្តិការដោយ ៖</span> @if(!empty($data->first()->created_by))
                                {{$data->first()->created_by->first_name}} {{$data->first()->created_by->last_name}}
                                @else
                                    {{ trans_choice('core::general.system',1) }}
                                @endif</p>
                            <p style="text-align:right;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-40px;"><span style="font-weight:bold">កាលបរិច្ឆេទព្រីន ៖</span> {{ date('d/m/Y H:i:s A',strtotime(now())) }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            
                        </td>
                    </tr>            
                    <tr>
                        <td>
                            <table class="table table-bordered body">
                                <tr style="background-color: #eef0f2;">
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ល.រ</td>
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទ</td> 
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Account</td>  
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Debit</td>                                     
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Credit</td>                                     
                                    <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Branch</td>                                     
                                </tr>
                                <?php $i = 1; ?>
                                 @foreach($data as $key)
                                <tr>
                                    <td style="text-align:center;margin:0;padding:5px;">{{$i++ }}</td>
                                    <td style="text-align:center;margin:0;padding:5px;">
                                        @if(!empty($key->chart_of_account))
                                            @if($key->chart_of_account->account_type=='asset')
                                                {{trans_choice('accounting::general.asset',1)}}
                                            @endif
                                            @if($key->chart_of_account->account_type=='expense')
                                                {{trans_choice('accounting::general.expense',1)}}
                                            @endif
                                            @if($key->chart_of_account->account_type=='equity')
                                                {{trans_choice('accounting::general.equity',1)}}
                                            @endif
                                            @if($key->chart_of_account->account_type=='liability')
                                                {{trans_choice('accounting::general.liability',1)}}
                                            @endif
                                            @if($key->chart_of_account->account_type=='income')
                                                {{trans_choice('accounting::general.income',1)}}
                                            @endif
                                        @endif
                                    </td>
                                    <td style="margin:0;padding:5px;text-align:center">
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
                                    <td style="margin:0;padding:5px;text-align:center">
                                        {{get_branchName($key->branch_id)->name}}
                                    </td>
                                </tr>
                                @endforeach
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
                                                <div style="padding-top: 60px;font-size:16px;">........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">អនុម័តដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">រៀបចំដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">ប្រគល់ដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:20%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <div style="padding-top: 60px;font-size:16px;">........../........../..........</div>
                                                <br>
                                                <h6 style="font-weight:600;font-size:16px;">ទទួលដោយ</h6>
                                                <div style="padding-top: 60px;font-size:16px;">.......................</div>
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
