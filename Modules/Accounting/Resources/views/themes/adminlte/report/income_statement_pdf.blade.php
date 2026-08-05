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
            width: 21cm;
            min-height: 29.7cm;        
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
            font-size:12px !important;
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
                   
                <table style="width:100%;">
                    <tr>
                        <td>
                        <table style="width:100%">
                                <tr style="margin-top:-10px;">
                                    <td style="text-align:left;">                       
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                           របាយការណ៍ ចំណេញ ខាត   
                                        </span>
                                    </td>                               
                                </tr>
                                <tr>                    
                                    <td style="text-align:left;">
                                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                        @if($branch_id!="") សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name }}</span>  @else All Branch @endif                                                   
                                        </span>
                                    </td>                    
                                </tr>  
                                <tr>
                                    <td>      
                                        <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                            Currency All Currencies                
                                        </p> 
                                        <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                    </td>
                                </tr>          
                                <tr>
                                    <td>
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">Period៖</span> {{ date("d-M-Y",strtotime($_GET['start_date'])) }} To {{ date("d-M-Y",strtotime($_GET['end_date'])) }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        
                                    </td>
                                </tr>   
                            </table>
                                <table style="width:100%">
                                    <thead >                                           
                                        <tr style="background-color: #D1F9FF">
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ល.រ</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;width:60%;">កាលបរិច្ឆេទ</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">បរិយាយ</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទឹកប្រាក់ USD</th>
                                            <th style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ទឹកប្រាក់ KHR</th>
                                        </tr>
                                        
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td  colspan="5" style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំណូល</td>
                                        </tr>
                                           <?php 
                                            $i=1;
                                            $total_income_usd = 0 ;
                                            $total_income_khr = 0 ;
                                            $total_usd = 0 ;
                                            $total_khr = 0 ;
                                        ?>
                                        @foreach($data_income as $row)
                                            <?php 
                                                if( $row->currency_id ==1){
                                                    $total_income_usd =$total_income_usd + $row->amount;
                                                }else{
                                                    $total_income_khr = $total_income_khr + $row->amount;
                                                }
                                            ?>
                                            <tr>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $i++ }}</td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ $row->date }}
                                                </td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ $row->type_name }}
                                                </td>
                                                @if($row->currency_id ==1)
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ number_format($row->amount,2) }}
                                                </td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ number_format(0,2) }}
                                                </td>
                                                @else
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ number_format(0,2) }}
                                                </td>
                                                  <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    {{ number_format($row->amount,2) }}
                                                </td>
                                                @endif
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <td colspan="3" style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>សរុប ចំណូល</b></td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($total_income_usd,2)}}</td>
                                                <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($total_income_khr,2) }}</td>
                                            </tr>
                                            <!-- Expence -->
                                             <tr>
                                            <td  colspan="5" style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំណាយ</td>
                                            </tr>
                                            <?php 
                                                $i=1;
                                                $total_expence_usd = 0 ;
                                                $total_expence_khr = 0 ;
                                            ?>
                                            @foreach($data_expense as $row)
                                                <?php 
                                                    if( $row->currency_id ==1){
                                                        $total_expence_usd =$total_expence_usd + $row->amount;
                                                    }else{
                                                        $total_expence_khr = $total_expence_khr + $row->amount;
                                                    }
                                                ?>
                                                <tr>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:center;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ $i++ }}</td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ $row->date }}
                                                    </td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:left;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ $row->type_name }}
                                                    </td>
                                                    @if($row->currency_id ==1)
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ number_format($row->amount,2) }}
                                                    </td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ number_format(0,2) }}
                                                    </td>
                                                    @else
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ number_format(0,2) }}
                                                    </td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                        {{ number_format($row->amount,2) }}
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="3" style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>សរុប ចំណាយ</b></td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($total_expence_usd,2)}}</td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{number_format($total_expence_khr,2) }}</td>
                                                </tr>
                                                <?php 
                                                $total_usd = $total_income_usd -  $total_expence_usd;
                                                $total_khr = $total_income_khr - $total_expence_khr;
                                                
                                                ?>
                                                <tr>
                                                    <td colspan="3" style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><b>ចំណេញ​ ខាត</b></td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($total_usd >=0) {{ number_format($total_usd,2) }} @else {{ number_format($total_usd,2) }} @endif</td>
                                                    <td style="margin:0;padding:5px;font-weight:bold;text-align:right;border:1px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">@if($total_khr >=0) {{ number_format($total_khr,2) }} @else {{ number_format($total_khr,2) }} @endif</td>
                                                </tr>
                                        </tfoot>
                                
                                </table>
                        </td>
                    </tr>                          
                    <tr>
                        <td>
                            <table style="text-align:center;" class="table table-borderless">
                                <tr>
                                    <td style="width:25%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">បានឃើញនឺងឯកភាព</h6>
                                                <div style="padding-top: 60px;font-size:12px;">..................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">ត្រួតពិនិត្យដោយ</h6>
                                                <div style="padding-top: 60px;font-size:12px;">...................</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:50%" align="center">
                                        <div class="text-right" style="font-size:12px;margin-top:-15px;">
                                            ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                        </div>
                                        <div>
                                            <div class="text-center">
                                                <h6 style="font-weight:600;font-size:12px;">គណនេយ្យករ</h6>
                                                
                                                <div style="padding-top: 60px;;font-size:12px;">......................</div>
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
