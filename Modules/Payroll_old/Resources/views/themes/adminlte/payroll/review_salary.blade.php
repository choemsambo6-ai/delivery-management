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
       body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 38cm;          
            margin: auto;
            background: rgb(204,204,204); 
        }

        page {
            background: white;
            display: block;
            margin: 0 auto;
            size: A4 landscape;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            /* background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding: 5px;           
            font-family: Battambang,'Roboto', sans-serif !important; 
            width: 29.7cm !important; */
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
            }  
        </style>
    </head>
    <body>
        <page size="A4 landscape" style="padding:50px;">                  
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
                                    <td style="text-align:center;margin:0;padding:5px;text-align:right;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{trans_choice('core::general.id',1)}}</td>
                                    <td colspan="2" style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះ</td>                                                  
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ភេទ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ថ្ងៃខែឆ្នាំកំណើត</td>                         
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">តួនាទី</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ថ្ងៃចូលបំរើការងារ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បៀវត្សរ៍គោល</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួនថ្ងៃបានធ្វើការ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បន្ថែមម៉ោង</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បុព្វលាភ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់លាភការ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រាក់បៀវត្សរ៍ត្រូវបង់</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ប្រភេទការ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ស្ថានភាពគ្រួសារ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ឈ្មោះប្តី/ប្រពន្ធ</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">មុខរបរ</td>
                                    <td colspan="3" style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំនួនកូនក្នុងបន្ទុក</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ចំណាំ(ស្ថានភាពក្នុងបន្ទុក)</td>
                                </tr>
                            </thead>
                            <thead>
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Nº</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Name Khmer </td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Name English</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Sex</td> 
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">DOB</td>                        
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Position</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Start Date</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Basic Salary</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Worked day</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">OT</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Bonus</td>
                                    <td colspan="2" style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Salary to be paid</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Type of Work</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Marital Status</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Husband/Wife</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Occupation</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Daughter</td>                                   
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Son</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Total</td>
                                    <td style="text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">Remark</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1;
                                    $salary =0;
                                    $salaryGross =0;
                                ?>
                                @foreach($payroll as $key)
                                    <?php 
                                        $salary = $salary+$key->salary ;
                                        $salaryGross = $salaryGross+$key->gross_amount;
                                    ?>
                                    <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$i++}}</td>
                                        <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->fullNamekh}}</td>  
                                        <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->fullNamen}}</td> 
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->gender}}</td>   
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->dob}}</td>
                                        <td style="margin:0;padding:5px;text-align:left;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->position_name}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->contract_start_date}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($key->salary,2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($key->gross_amount,2)}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">ពេញម៉ោង</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->marital_status}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->wife_husband_name}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->daughter_value}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{$key->son_value}}</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                        <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td colspan="7" style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{trans_choice('core::general.total',1)}}</td>

                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($salary,2)}}</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">0</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">{{ number_format($salaryGross,2)}}</td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
                                    <td style="margin:0;padding:5px;text-align:center;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"></td>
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
    <script>
             var app = new Vue({
                el: "#app",
                data: {
                    co_marital_status: "{{old('co_marital_status')}}",
                 },           
                }
            );
            $('.select2').select2();
          
    </script>
</html>
