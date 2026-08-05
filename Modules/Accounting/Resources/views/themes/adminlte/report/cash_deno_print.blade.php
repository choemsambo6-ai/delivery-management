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
            if(!empty($_GET['end_date'])){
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
            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;margin-top:10px;margin-left:25px;"/>
                    
                @endif   
            <table style="width:100%;margin-top:-70px;">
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
                        <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:18px;font-weight:bold">
                            របាយការណ៍សាច់ប្រាក់              
                        </p>   
                    </td>                    
                </tr>           
                <tr>
                    <td>      
                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;font-weight:bold">
                            សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                        </p>                
                        
                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                    </td>
                </tr>          
                <tr>
                    <td>
                        @if(!empty($_GET['end_date']))
                            <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                        @endif
                        <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span>
                        <?php 
                        $user = DB::table('users')->where('id',$loan_officer_id)->first();
                        
                        ?>
                        @if(!empty($user))
                            {{$user->first_name}} {{$user->last_name}}
                        @else
                        All

                        @endif
                        </p>
                    </td>
                </tr>  
                <tr>
                    <td>
                        <div class="row">
                            <div class="col-sm-6 col-lg-6 col-md-6">
                                <table class="table table-bordered body">
                                    <tr style="background-color: #eef0f2;">
                                        <th colspan="4" style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">តារាងផ្ទៀងផ្ទាត់(ប្រាក់រៀល)</td>                                   
                                    </tr>
                                    <tr style="background-color: #eef0f2;">
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទលុយ</td>
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">គុណ</td> 
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួន</td>  
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">សរុប</td>                                     
                                    </tr>
                                    <?php
                                        $data_total_kh = get_total_deno($branch_id,$loan_officer_id,$end_date,2);
                                    ?>
                                    @foreach($denokh as $item)
                                        <?php 
                                            $i=1;
                                            $total_amount = 0 ;
                                            $datakh = get_denocaskh($item->id,$branch_id,$loan_officer_id,$end_date);
                                    
                                        ?>
                                    <tr>
                                        <td style="text-align:center;margin:0;padding:5px;">{{number_format($item->name,0)}}</td>
                                        <td style="text-align:center;margin:0;padding:5px;">x</td>
                                        <td style="text-align:center;margin:0;padding:5px;">@if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif</td>
                                        <td style="text-align:center;margin:0;padding:5px;">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" style="text-align:right;font-weight:bold;margin:0;padding:5px;">សរុប</td>
                                        <td style="font-weight:bold;margin:0;padding:5px;text-align:center">{{$data_total_kh->totalqty}}</td>                                            
                                        <td style="margin:0;padding:5px;text-align:center">{{number_format($data_total_kh->total,0)}}</td>
                                    </tr>
                                </table>   
                            </div>
                            <div class="col-sm-6 col-lg-6 col-md-6">
                                <table class="table table-bordered body">
                                    <tr style="background-color: #eef0f2;">
                                        <th colspan="4" style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">តារាងផ្ទៀងផ្ទាត់(ប្រាក់ដុល្លារ)</td>                                   
                                    </tr>
                                    <tr style="background-color: #eef0f2;">
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">ប្រភេទលុយ</td>
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;text-align:center">គុណ</td> 
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួន</td>  
                                        <th style="font-weight:bold;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">សរុប</td>                                     
                                    </tr>
                                    <?php
                                        $data_total_usd = get_total_deno($branch_id,$loan_officer_id,$end_date,1);
                                    ?>
                                    @foreach($denousd as $item)
                                        <?php 
                                            $i=1;
                                            $total_amount = 0 ;
                                            $datakh = get_denocasusd($item->id,$branch_id,$loan_officer_id,$end_date);
                                    
                                        ?>
                                    <tr>
                                        <td style="text-align:center;margin:0;padding:5px;">{{number_format($item->name,0)}}</td>
                                        <td style="text-align:center;margin:0;padding:5px;">x</td>
                                        <td style="text-align:center;margin:0;padding:5px;">@if(!empty($datakh)) {{$datakh->qty_amount}} @else 0 @endif</td>
                                        <td style="text-align:center;margin:0;padding:5px;">@if(!empty($datakh)) {{number_format($datakh->deno_amount,0) }} @else 0 @endif</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" style="text-align:right;font-weight:bold;margin:0;padding:5px;">សរុប</td>
                                        <td style="font-weight:bold;margin:0;padding:5px;text-align:center">{{$data_total_usd->totalqty}}</td>                                            
                                        <td style="margin:0;padding:5px;text-align:center">{{number_format($data_total_usd->total,0)}}</td>
                                    </tr>
                                </table>   
                            </div>
                        </div>

                    </td>
                </tr>
                
                
                <table style="text-align:center;" class="table table-borderless">
                    <tr>
                        <td style="width:25%" align="center">
                            <div>
                                <div class="text-center">
                                    <h6 style="font-weight:600;font-size:16px;">បានឃើញនឺងឯកភាព</h6>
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
                            <div class="text-right" style="font-size:16px;margin-top:-15px;">
                                ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                            </div>
                            <div>
                                <div class="text-center">
                                    <h6 style="font-weight:600;font-size:16px;">គណនេយ្យករ</h6>
                                    
                                    <div style="padding-top: 60px;;font-size:16px;">......................</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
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
