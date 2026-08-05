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
        use Modules\Loan\Entities\Loan;
           
    ?>
    <style>
          /* #table{
            max-width: 2480px;
            width:100%;
        }
        #table td{
            width: auto;
            overflow: hidden;
            word-wrap: break-word;
        } */
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 34cm; 
                     
            margin: auto;
            background: rgb(204,204,204); 
           
        }
  
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        size: A4 landscape;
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
            /* ... the rest of the rules ... */
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                th {
                    white-space: nowrap;
                }
            }  
            th {
                white-space: nowrap;
            }  
            .pagebreak {page-break-after: always;}       
    </style>
    </head>
    <body>
        <page size="A4 landscape" style="padding:10px;">                  
            <table style="width:100%;">            
                <tr>
                    <td>     
                        <table style="width:100%">
                        <tr>
                            <td style="text-align:center;">                       
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name}}
                                </span>
                            </td>                               
                        </tr>
                        <tr>                    
                            <td style="text-align:center;">
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                    {{$company_name_eng}}
                                </span>
                                <br/><span  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    របាការណ៍ប្រាក់បៀវត្ស            
                                </span>  
                            </td>                    
                        </tr>  
                        <tr>
                            <td>   
                                @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                    <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:10%;border-radius: 10px;margin-top:-100px;"/>                                        
                                @endif 
                            </td>
                        </tr>    
                        <tr>
                            <td>      
                                <span  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                </span>                                  
                            </td>
                        </tr>      
                        </table>
                        <table class="table table-bordered table-condensed table-hover body">
                        <thead>
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;">{{trans_choice('core::general.id',1)}}</th>
                                    <td class="border" colspan="2" style="text-align:center"><b>ឈ្មោះ</b></td>                                                  
                                    <th style="text-align:center;">ភេទ</th>
                                    <th style="text-align:center;">ថ្ងៃខែឆ្នាំកំណើត</th>                         
                                    <th style="text-align:center;">តួនាទី</th>
                                    <th style="text-align:center;">ថ្ងៃចូលបំរើការងារ</th>
                                    <th style="text-align:center;">ប្រាក់បៀវត្សរ៍គោល</th>
                                    <th style="text-align:center;">ចំនួនថ្ងៃបានធ្វើការ</th>
                                    <th style="text-align:center;">ប្រាក់បន្ថែមម៉ោង</th>
                                    <th style="text-align:center;">ប្រាក់បុព្វលាភ</th>
                                    <th style="text-align:center;">ប្រាក់លាភការ</th>
                                    <th style="text-align:center;">ប្រាក់បៀវត្សរ៍ត្រូវបង់</th>
                                    <th style="text-align:center;">ប្រភេទការ</th>
                                    <th style="text-align:center;">ស្ថានភាពគ្រួសារ</th>
                                    <th style="text-align:center;">ឈ្មោះប្តី/ប្រពន្ធ</th>
                                    <th style="text-align:center;">មុខរបរ</th>
                                    <td class="border" colspan="3" style="text-align:center"><b>ចំនួនកូនក្នុងបន្ទុក / Number of Children</b></td>
                                    <th style="text-align:center;">ចំណាំ(ស្ថានភាពក្នុងបន្ទុក)</th>
                                </tr>
                            </thead>
                            <thead>
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;">Nº</th>
                                    <th style="text-align:center;">Name Khmer </th>
                                    <th style="text-align:center;">Name English</th>
                                    <th style="text-align:center;">Sex</th> 
                                    <th style="text-align:center;">DOB</th>                        
                                    <th style="text-align:center;">Position</th>
                                    <th style="text-align:center;">Start Date</th>
                                    <th style="text-align:center;">Basic Salary</th>
                                    <th style="text-align:center;">Worked day</th>
                                    <th style="text-align:center;">OT</th>
                                    <th style="text-align:center;">Bonus</th>
                                    <td class="border" colspan="2" style="text-align:center"><b>Salary to be paid</b></td>
                                    <th style="text-align:center;">Type of Work</th>
                                    <th style="text-align:center;">Marital Status</th>
                                    <th style="text-align:center;">Husband/Wife Name</th>
                                    <th style="text-align:center;">Occupation</th>
                                    <th style="text-align:center;">កូនស្រីDaughter</th>                                   
                                    <th style="text-align:center;">កូនប្រុស/Son</th>
                                    <th style="text-align:center;">សរុប/Total</th>
                                    <th style="text-align:center;">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1;
                                ?>
                                @foreach($payroll as $key)
                                <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="margin:0;padding:5px;text-align:center">{{$i++}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->fullName}}</td>  
                                    <td style="margin:0;padding:5px;text-align:center">0</td> 
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->gender}}</td>   
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">{{$key->position_name}}</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                    <td style="margin:0;padding:5px;text-align:center">0</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>               
                    </td>
                </tr>               
            </table>           
        </page>
        <br class="pagebreak"/>  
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