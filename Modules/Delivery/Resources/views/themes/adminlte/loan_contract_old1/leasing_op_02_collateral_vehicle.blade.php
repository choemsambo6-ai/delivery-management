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
            if($loan->disbursed_on_date){
                $dateTime = KhmerDateTime::parse($loan->disbursed_on_date);
                $dd = KhmerDateTime::parse($loan->disbursed_on_date);
            }else{
                $dateTime = KhmerDateTime::parse($loan->created_at);
                $dd = KhmerDateTime::parse($loan->created_at);
            }
           
    ?>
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
        thead{text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 16px;}
        .table-bordered-food td, .table-bordered-food th{border: 0px !important;}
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
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }        
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <table style="border-bottom: 2px solid red;  width: 100%; margin-top: 0px; float: left; margin-bottom: 10px;">
                <tr>
                    <td width="150px">
                        @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:60%;margin-top:10px;margin-left:15px; margin-bottom: 15px;"/>
                        @endif  
                    </td>
                    <td>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">អង្គការ អង្គររុងរឿង</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; font-weight: bold"> {{$company_name_eng}}</div>
                        <div style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; font-weight: bold">Tel: , Email: </div>
                    </td>
                </tr>
            </table>
            
     
            <table style="width:100%;">
            <tr>
                <td>
                    

                    <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    បង្កាន់ដៃប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ (យានយន្ត)       
                    </p>

                  
                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px;">
                    ១. ព័ត៌មានអតិថិជន             
                    </p>


                 

                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>កូដអតិថិជន</th>
                                <th>កិច្ចសន្យា</th>
                                <th>ឈ្មោះអតិថិជន</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><br></td>
                                <td><br></td>
                                <td><br></td>
                            </tr>
                            
                        </tbody>
                    </table>

                    
                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ២. ព័ត៌មានអ្នកដាក់ធានាជំនួស             
                    </p>

                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    ឈ្មោះ.............................................ភេទ............ថ្ងៃខែឆ្នាំកំណើត............/............/.................
                    សញ្ជាតិ............ 
                    <label>ឯកសារអត្តសញ្ញាណ <input type="checkbox"/> </label>
                    <label>សៀវភៅគ្រួសារ <input type="checkbox"/> </label>
                    <label>សៀវភៅស្នាក់នៅ <input type="checkbox"/></label>
                    <label>អត្តសញ្ញាណប័ណ្ណ <input type="checkbox"/></label>
                    <label>ផ្សេងៗ <input type="checkbox"/></label>
                    ....................................លេខប័ណ្ណសម្គាល់ៈ...............................
                    ចុះថ្ងៃទី........................................លេខទូរស័ព្ទ................................................
                    និង ឈ្មោះ....................................................ភេទ............
                    ថ្ងៃខែឆ្នាំកំណើត............/............/.................សញ្ជាតិ.................. 
                    <label>ឯកសារអត្តសញ្ញាណ  <input type="checkbox"/> </label>
                    <label>សៀវភៅគ្រួសារ  <input type="checkbox"/></label>
                    <label>សៀវភៅស្នាក់នៅ  <input type="checkbox"/></label>
                    <label>អត្តសញ្ញាណប័ណ្ណ  <input type="checkbox"/></label>
                    <label>ផ្សេងៗ  <input type="checkbox"/> </label>...........................................................
                    លេខប័ណ្ណសម្គាល់ៈ....................................ចុះថ្ងៃទី...........................
                    លេខទូរស័ព្ទ................................................ត្រូវជា...........
                    អាសយដ្ឋានបច្ចុប្បន្នៈ ផ្ទះលេខ..........ផ្លូវលេខ..........ក្រុមទី.........ភូមិ....................
                    ឃុំ/សង្កាត់.........................ក្រុង/ស្រុក/ខណ្ឌ..........................រាជធានី/ខេត្ត.................... ។
                    </p>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៣. ព័ត៌មានទ្រព្យ និងឯកសារដាក់បញ្ចាំ             
                    </p>


                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th colspan="2">ព័ត៌មានទ្រព្យបញ្ចាំ</th>
                                <th colspan="3">ទ្រព្យ និងឯកសារដាក់បញ្ចាំ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>ម៉ាក/ប្រភេទ</td>
                                <td></td>
                                <td>យានយន្ត</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>ស្លាកលេខ/លេខពន្ធនាំចូល</td>
                                <td></td>
                                <td>កាតគ្រី</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>ឆ្នាំផលិត</td>
                                <td></td>
                                <td>ពន្ធផ្លូវ</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>ពណ៌</td>
                                <td></td>
                                <td>លតាបត្រ</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>លេខម៉ាស៊ីន (Engine Number)</td>
                                <td></td>
                                <td>វិញ្ញាបនប័ត្រត្រួតពិនិត្យលក្ខណៈបច្ចេកទេសយានយន្ត</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>លេខតួ (Frame Number)</td>
                                <td></td>
                                <td>លិខិតទិញ-លក់យានយន្ត</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>ទំហំស៊ីឡាំង</td>
                                <td></td>
                                <td>លិខិតបញ្ជាក់ម្ចាស់កម្មសិទ្ធិ</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>
                            <tr>
                                <td>លេខលតាបត្រ</td>
                                <td></td>
                                <td>មូលប្បទានប័ត្រ</td>
                                <td><input type="checkbox"/></td>
                                <td>១ ច្បាប់</td>
                            </tr>

                            <tr>
                                <td>ថ្ងៃចេញប័ណ្ណ</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>តម្លៃទីផ្សារ (Market Price)</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>តម្លៃលក់បន្ទាន់ (Hot Sale)</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            
                            
                            <tr>
                              <td colspan="5" align="center"><span class="bold_text"> លក្ខខណ្ឌនៃការដាក់បញ្ចាំសែកបន្ថែម</span></td>
                            </tr>
                            <tr>
                                <td>ដាក់បញ្ចាំ</td>
                                <td>ធនាគារ</td>
                                <td>តម្លៃ</td>
                                <td>លេខ</td>
                                <td>ថ្ងៃខែផុតកំណត់</td>
                            </tr>
                            <tr>
                                <td>មូលប្បទានប័ត្រ</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>

                            </tr>
                            
                        </tbody>
                    </table>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៤. ភាពមិនប្រក្រតីនៃទ្រព្យ             
                    </p>
                    
                    <table class="decription" border="1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>1.	រហែក <input type="checkbox"/> </th>
                                <th>2.	កឹប <input type="checkbox"/> </th>
                                <th>3.	ស្នាមឆូត <input type="checkbox"/> </th>
                                <th>4.	ចោះ <input type="checkbox"/> </th>
                                <th>5.	ទ្រួក <input type="checkbox"/> </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5">6.	ផ្សេងៗ.................................................................................................................................................................................។</td>
                               
                            </tr>
                            
                        </tbody>
                    </table>

                    <p style="text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:14px; margin-top: 20px">
                    ៥. ការប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ             
                    </p>


                    
                    <p style="text-align: justify;text-justify: inter-word;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                    <input type="checkbox"/> ម្នាក់ក្នុងចំណោមភាគី<span class="bold_text">«ដាក់បញ្ជាំ»</span>  <input type="checkbox"/> ទាំងអស់គ្នានៃភាគី<span class="bold_text">«ដាក់បញ្ជាំ» </span> <input type="checkbox"/> មានតែឈ្មោះ................................................នៃភាគី <span class="bold_text">«ដាក់បញ្ជាំ»</span>
                    </p>

                </td>
            </tr>   

            <tr>
                <td style="padding:10px;">
                    <table style="text-align:center;border:1px solid" class="table table-bordered">
                        <tr>

                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាតំណាងក្រុមហ៊ុន</span></div>
                          
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាអ្នកទទួល</span></div>
                            
                              
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកប្រគល់</span></div>

                                <br/>
                                <br/>
                                 <br/>
                                 <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                           
                        </tr>  
                        <tr>
                            
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាតំណាងក្រុមហ៊ុន</span></div>
                            
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ហត្ថលេខាអ្នកប្រគល់</span></div>
                          
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                            <th style="width:160px;text-align:center;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            
                                <div>ថ្ងៃទី..........ខែ............ឆ្នាំ.........</div>

                                <div>  <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:15px;">ស្នាមមេដៃអ្នកទទួល</span></div>

                             
                                <br/>
                                <br/>
                                 <br/>
                                 <br/>
                                <br/>
                                <span style="font-weight: bold;font-size:18px;font-family: 'Battambang', 'Roboto', sans-serif !important;">     ឈ្មោះ........................................ </span>

                            </th>
                           
                        </tr>                        
                    </table>
                </td>
            </tr>
           
        </table>           
        </page>
    </body>
    <!-- <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script> -->
</html>
