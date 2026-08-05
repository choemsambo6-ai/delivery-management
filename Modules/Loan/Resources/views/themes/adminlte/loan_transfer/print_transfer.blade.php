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
        use Modules\Loan\Entities\Loan;
        use Modules\Client\Entities\Province;
        use Modules\Client\Entities\District;
        use Modules\Client\Entities\Commune;
        use Modules\Client\Entities\Villages;
        use Modules\Client\Entities\Profession;
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 29.7cm;           
            page-break-after: avoid;
            zoom:100%;
            background: white;
            font-size:20px !important;
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        page-break-after: always;
        margin: 0;
        zoom:100%;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        font-size:20px !important; 
        }
        @page {
         
            size: A4 landscape;
            background: white;
            margin: 10px;
            margin-top:10px;
            zoom:100%;
            padding:5px;
            font-size:20px !important; 
            page-break-after: always;
            }
            @media print {
            html, body {
                width: 29.7cm;
                margin-bottom: 5px;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                margin: 0;
                page-break-after: always;
                zoom:100%;  
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
            /* ... the rest of the rules ... */
            }       
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }  
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">  
            <table style="width:100%">  
                <tr>
                    <td style="text-align: justify;text-justify: inter-word;font-size:18px;">
                        <p  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px;">
                            ប្រតិបត្តិការណ៍ផ្ទេរមន្ត្រីឥណទាន             
                        </p> 
                        <table class="table table-bordered table-condensed table-hover">
                            <thead>
                                <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ល.រ</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">{{trans_choice('client::general.client',1)}}</th> 
                                    <th style="text-align:center">                                             
                                        GIS Code
                                    </th> 
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ភូមិ</th>                            
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">លេខទូរស័ព្ទ</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">គណនី</th>                                           
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ប្រាក់ដើម</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ការប្រាក់</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ប្រាក់ពិន័យ</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">សេវារដ្ឋបាល</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">សរុបទឹកប្រាក់ត្រូវបង់</th>
                                    <th style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">ផ្សេងៗ</th>
                                </tr>
                            </thead>   
                            <tbody>
                                <?php
                                    $total_due = 0;
                                    $principal = 0;
                                    $interest = 0;
                                    $penalties = 0;
                                    $fees = 0;
                                    $total_expected_amount = 0;
                                    $i = 1;                                        
                                    ?>
                                    @foreach($data as $key)
                                    <?php                                       
                                        $total_due = $total_due + $key->total_due;
                                        $total_expected_amount = $total_expected_amount + $key->expected_amount;
                                        $principal = $principal + $key->principal;
                                        $interest = $interest + $key->interest;
                                        $penalties = $penalties + $key->penalties;
                                        $fees = $fees + $key->fees;
                                    ?>
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">{{ $i++ }}</td>                           
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{$key->client_name}}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{$key->gis_code }}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">{{$key->villages_name}}</td>                                             
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">{{$key->mobile}}</td>                                             
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">{{ $key->account_number }}</td>                                            
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    {{ number_format( $key->principal,2) }}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    {{ number_format( $key->interest,2) }}                                               
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">                                               
                                    {{ number_format( $key->penalties,2) }}                                                        
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    {{ number_format( $key->fees,2) }}                                           
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    @if($key->currency_id=='2')
                                        @if(substr($key->total_due,-2)<=49 && substr($key->total_due,-2)>=01)                                               
                                        {{number_format(round($key->total_due+100,-2),0)}}
                                        @else
                                        {{number_format(round($key->total_due,-2),0)}}
                                        @endif
                                    @else
                                        {{ number_format( $key->total_due,2) }}
                                    @endif                                                  
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">                                         
                                    </td>
                                    </tr>
                                    @endforeach                                       
                                    <tr>
                                    <td colspan="5" style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    {{number_format($principal,2)}}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{number_format($interest,2)}}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{number_format($penalties,2)}}                                                   
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{number_format($fees,2)}}                                                  
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                        {{number_format($total_due,2)}}
                                    </td>
                                    <td style="text-align:center;border-right:1px solid;padding-left:5px;padding-right:5px">
                                    </td>
                                </tr>
                            </tbody>
                        </table> 
                        <table style="text-align:center;" class="table table-borderless">
                            <tr>
                                <td style="width:35%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:bold">អ្នកត្រួតពិនិត្យ</h6>
                                            <br/>
                                            <br/>
                                        
                                            <br/>
                                            .....................
                                        </div>
                                    </div>
                                </td>
                                
                                <td style="width:30%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:bold">មន្ត្រីឥណទានថ្មី</h6>
                                            <br/>
                                            <br/>
                                        
                                            <br/>
                                            <?php 
                                                $Old=0;
                                                $Old = $oldCos;
                                               
                                            ?>
                                            @if($Old==0)
                                            <span>........................</span>
                                            @elseif($Old !=0)
                                            .....{{$coName->name}}.....
                                            @endif
                                           
                                        </div>
                                    </div>
                                </td>
                               
                                <td style="width:35%" align="center">
                                    <div>
                                        <div class="text-center">
                                            <h6 style="font-weight:bold">មន្ត្រីឥណទានចាស់</h6>
                                            <br/>
                                            <br/>
                                        
                                            <br/>
                                            .....{{$newCos->name}}.....
                                            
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
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
