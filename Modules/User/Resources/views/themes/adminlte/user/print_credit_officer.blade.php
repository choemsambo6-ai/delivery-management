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
            font-size:18px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            background: rgb(204,204,204); 
        }
        page {
        background: white;
        display: block;
        margin-bottom: 5px;
        margin-top:20px;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        padding:5px;
        font-size:20px !important; 
        }
        @media print {
        footer {page-break-after: always;}
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:20px;
            padding:5px;
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:18px !important; 
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:18px !important;
                margin-top:10px;
                padding:5px;        
                }
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }        
    </style>
    </head>
    <body>
    <page size="A4" style="padding:50px;">   
       
                   
            <table style="width:100%;margin-top:53px;" >
                        
              
                    <td>
                         <p>
                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{ asset('uploads/'.$logo) }}" 
                                    alt="logo" 
                                    class="text-center" 
                                    style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit: cover;" />
                            @endif 
                        </p>
                        <p style="text-align:center; margin-top:-130px;" >
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:24px !important;">
                            {{$company_name}}
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            ទម្រង់ផ្ទេរមន្រ្តីឥណទាន
                            </span>
                        </p>
                        
                        <p style="text-align:center;">
                            <span style="font-size:20px !important;">
                            <b>ទីស្នាក់ការិយាល័យកណ្ដាល ៖</b>.............................................
                            </span>
                            <br>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-size:20px !important;">
                            <b>រយៈពេលផ្ទេរ ៖ ចាប់ពីថ្ងៃទី.............................................ដល់ថ្ងៃទី.............................................៖</b>
                            </span>
                            <br>
                        </p>
                    </td>
                </tr> 
               
            </table>

            <table class="table table-bordered table-condensed table-striped table-hover body ;">
                
                <tr style="text-align:center;">
                    <th style="text-align:center;">ល.រ</th>
                    <th style="text-align:center;">បរិយាយ</th>
                    <th style="text-align:center;">ចំនួនអតិថិជន</th>
                    <th style="text-align:center;">ចំនួនកម្ចី</th>
                    <th style="text-align:center;">ប្រាក់ដើមនៅសល់</th>
                    <th style="text-align:center;">ការប្រាក់</th>
                    <th style="text-align:center;">ការប្រាក់ហួសកាលកំណត់</th>
                    <th style="text-align:center;">ប្រាក់ពិន័យ</th>
                </tr>
                <tr style="border: 1px solid black;border-collapse: collapse;">
                    <td style="text-align:center;">1</td>
                    <td style="text-align:center;">អតិថិជននៅក្នុងប្រព័ន្ធ</td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                </tr>
                <tr style="border: 1px solid black;border-collapse: collapse;">
                    <td style="text-align:center;">2</td>
                    <td style="text-align:center;">អតិថិជនលុបចេញពីបញ្ជី</td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                </tr>
                <tr style="border: 1px solid black;border-collapse: collapse;">
                    <td colspan="2" style="text-align:center;">សរុប</td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                </tr>
              
            </table>

            </table style="width:100%;"> 
                <tr>
                    <td> 
                        <p>
                            <span class="center" style="text-align:center;margin-left:650px;">
                                ធ្វើនៅទី.................ថ្ងៃទី.................ខែ.................ឆ្នាំ................ 
                            </span>
                            <br>  
                            <br/> 
                        </p>
                    </td>
                </tr> 
            </table> 

            <table style="text-align:center;margin-left: 0px" class="table table-borderless">
                <tr>

                    <td style="width:25%; " align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:19px !important;"><b>ហត្ថលេខាអ្នកត្រួតពិនិត្យ</b></span><br>
                                <span style="font-size:20px !important;">ប្រធានសាខា</span><br>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                    
                                <span >.......................</span>
                            </div>
                        </div>
                    </td>
                    <td style="width:25%" align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;"><b>ហត្ថលេខាអ្នកចុះត្រួតពិនិត្យផ្ទាល់</b></span><br>
                                <span style="font-size:20px !important;"><b>និង ទទួលខុសត្រូវក្នុងការផ្ទេរ</b></span><br>
                                <span style="font-size:20px !important;">សវនករ/ប្រធានសាខា/ប្រធានឥណទានសាខា</span><br>
                                <br/>
                                <br/>
                                <span>.......................</span>
                            </div>
                        </div>
                    </td>

                    <td style="width:25%; " align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;"><b>ហត្ថលេខាអ្នកទទួល</b></span> <br/>
                                <span style="font-size:20px !important;">មន្រ្តីឥណទាន</span> <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span >.......................</span>
                            </div>
                        </div>
                    </td>
                    <td style="width:25%" align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;"><b>ហត្ថលេខាអ្នកប្រគល់</b></span> <br/>
                                <span style="font-size:20px !important;">មន្រ្តីឥណទាន</span> <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span>.......................</span>
                            </div>
                        </div>

                    </td>
                    
                </tr>
            </table> 

            <table style="width:100%;">
                <tr>
                    <td>
                    <p class="center">
                            <span class="center">
                                <b>ដើម្បីបញ្ជាក់ភាពត្រឹមត្រូវ និង ច្បាស់លាស់ទៅតាមគោលការណ៍របស់ស្ថាប័ន ៖</b><br>
                            </span>
                        </p>
                        <p class="center">
                            <span class="center3">
                                1.	ខ្ញុំបាទ / នាងខ្ញុំ ឈ្មោះ ៖.........................................សូមធានាថា ខ្ញុំបាទ / នាងខ្ញុំ បានប្រគល់ បានពន្យល់ និងបានណែនាំការងារ សម្ភារៈ<br>
                            </span>
                            <span class="center30">
                            ប្រើប្រាស់របស់ស្ថាប័ននិងអតិថិជនទាំងអស់ដែលខ្ញុំទទួលខុសត្រូវអោយទៅឈ្មោះ ៖..........................................រួចរាល់ហើយ ។ បើករណី<br>
                             </span>
                             <span class="center30">
                                 ខ្ញុំបាទ / នាងខ្ញុំ ប្រគល់ ពន្យល់ និង ណែនាំមិនអស់ខ្ញុំនឹងទទួលខុសត្រូវតាមច្បាប់ និង សងការខូចខាតនានាដល់ស្ថាប័ន។<br>
                            </span>
                           
                        </p>
                
                        <p class="center">
                            <span class="center03">
                                2.	ខ្ញុំបាទ / នាងខ្ញុំ ឈ្មោះ ៖.........................................សូមធានាថា ខ្ញុំបាទ / នាងខ្ញុំ បានទទួល បានយល់ និងបានស្គាល់ច្បាស់ពីការងារស<br>
                                 <span class="center30">
                                        ម្ភារៈប្រើប្រាស់របស់ស្ថាប័ននិងអតិថិជនទាំងអស់ដែល ឈ្មោះ ៖ ..........................................បានប្រគល់ បានពន្យល់ និងបានណែនាំរួចរា<br>
                                   <span class="center30">
                                   ល់ហើយ ។បើមានករណីខ្ញុំមិនយល់ មិនស្គាល់ពី ការងារសម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន និងអតិថិជនទាំងអស់ដែលទទួលខាងលើខ្ញុំនឹងទទួល<br>
                                   </span>
                                   <span class="center30">
                                   ខុសត្រូវតាមច្បាប់ និងសងការខូចខាតនានាដល់ស្ថាប័ន។<br>
                                   </span>
                            </span>
                        </p>
                        <p class="center">
                            <span class="center3">
                            3.   ខ្ញុំបាទ / នាងខ្ញុំ ឈ្មោះ ៖.........................................សូមធានាថា ៖<br>
                            </span>
                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                            	ពិតជាបានចុះត្រួតពិនិត្យផ្ទាល់ រាល់ការផ្ទេរការងារ សម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន និងអតិថិជនទាំងអស់  របស់ឈ្មោះ ៖ ................<br>
                            </span>
                            <span class="center107" >
                                និង ឈ្មោះ ៖  ..........................................។ <br>
                            </span>
                            

                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                            	ឈ្មោះ ........................................... ពិតជាបានផ្ទេរការងារ សម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន  និងអតិថិជនទាំងអស់របស់ខ្លួនអោយ<br>
                            </span>
                            <span class="center107" >
                                 ទៅឈ្មោះ ៖ ......................... ហើយ <br>
                            </span>

                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                                ឈ្មោះ ៖ ............................................ ពិតជាបានទទួលការងារ សម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន និងអតិថិជនទាំងអស់ ពីឈ្មោះ<br>
                            </span>
                            <span class="center107" >
                                 ៖ ............................................ ពិតប្រាកដមែន។<br>
                            </span>
                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                            	ឈ្មោះ ............................................. ពិតជាបានទទួល បានយល់ និងបានស្គាល់ច្បាស់ពីការងារ សម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន<br>
                            </span>
                            <span class="center107" >
                                 និងអតិថិជនទាំងអស់ដែលបានទទួលពីឈ្មោះ ៖.............................................. ។ បើខុសពីការពិតខ្ញុំសុខចិត្តទទួលខុសត្រូវតាម<br>
                            </span>
                            
                            <span class="center107" >
                                ច្បាប់និងសងការខូចខាតនានាដល់ស្ថាប័ន។<br>
                            </span>
                        </p>
                        <p class="center">
                            <span class="center3">
                            4.   ខ្ញុំបាទ / នាងខ្ញុំ ឈ្មោះ ៖.........................................សូមធានាថា ៖<br>
                            </span>
                            <span class="center5" style="text-align:center">
                                 -  
                            </span>

                            <span class="center07" >
                                ឈ្មោះ ៖ ........................................... ពិតជាបានចុះត្រួតពិនិត្យផ្ទាល់ និងទទួលខុសត្រូវក្នុងការផ្ទេរការងារ សម្ភារៈប្រើប្រាស់រប<br>
                            </span>

                            <span class="center107" >
                                ស់ស្ថាប័ននិងអតិថិជនទាំងអស់របស់ឈ្មោះ ៖ ...........................................និងឈ្មោះ ៖............................................ពិតប្រា<br>
                            </span>

                            <span class="center107" >
                                កដមែន ។ <br>
                            </span>

                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                                ឈ្មោះ ៖បានពន្យល់ បានណែនាំ និងបានបង្រៀនរាល់គោលការណ៍ និតិវិធី សេចក្តីសម្រេចផ្សេងៗ ដែលពាក់ព័ន្ធនឹងតួនាទី ភារ<br>
                            </span>

                            <span class="center107" >
                                កិច្ចរបស់ឈ្មោះ .............................................<br>
                            </span>

                            <span class="center5" style="text-align:center">
                                -  
                            </span>
                            <span class="center07" >
                             	ឈ្មោះ ............................................. ពិតជាបានទទួល បានយល់ និងបានស្គាល់ច្បាស់ពីការងារ <br>
                            </span>
                            <span class="center107" >
                                ទាំងសម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន និងអតិថិជនទាំងអស់ដែលបានទទួលពី<br>
                            </span>
                            <span class="center5" style="text-align:center">
                                 -  
                            </span>
                            <span class="center07" >
                            	ឈ្មោះ ............................................. ពិតជាបានទទួល បានយល់ និងបានស្គាល់ច្បាស់ពីការងារសម្ភារៈប្រើប្រាស់របស់ស្ថាប័ន<br>
                            </span>
                            <span class="center107" >
                                និង អតិថិជនទាំងអស់ដែលបានទទួលពីឈ្មោះ.............................................ច្បាប់ និងសងការខូចខាតនានាដល់ស្ថាប័ន។ <br>
                            </span>
                        </p>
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
