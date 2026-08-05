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
                $maturity_date = KhmerDateTime::parse($loan->expected_maturity_date);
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
            width: 27cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            margin: 0 auto;
        }
        thead{text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 16px;}
        tr > td{ vertical-align: top;}
        .footer-print td{padding: 5px;}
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
            font-size:16px !important; 
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:16px !important;
                margin-top:10px;
                padding:5px;        
                }
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
            }     
            .bold_text_c{
               
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
            }  
            .table-area{width: 100%;}
            .table-area tr th,
            .table-area tr td{
                border: 1px solid #000;
                padding: 3px 8px;
            } 
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <table style="width:100%;">
                <tr>
                    <td>
                        <table>
                            <tr style="text-align:center">
                                <td>ព្រះរាជាណាចក្រកម្ពុជា</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>ជាតិ សាសនា ព្រះមហាក្សត្រ</td>
                            </tr>
                            <tr style="text-align:center">
                                <td>------🙟------</td>
                            </tr>
                            <tr style="text-align:center">
                                <td><b>កិច្ចព្រមព្រៀងនេះ</b></td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important; ">
                                <td style="text-align:center">
                                <b>ធ្វើនៅរាជធានីភ្នំពេញ ថ្ងៃទី ២៥ ខែ វិច្ឆិកា ឆ្នាំ ២០២៤</b> <span class="bold_text"><span class="bold_text"></span></span>
                                </td>
                            </tr>
                            <tr style="text-align:center">
                                <td><b>រវាង</b></td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="">
                                ក្រុមហ៊ុន <u>សហ្វគ្រីអេដទីវ ថេកណឡជី</u>  ដែលត្រូវបានបង្កើតឡើងដោយច្បាប់នៃព្រះរាជាណាចក្រកម្ពុជា  មានទីស្នាក់ ការក្រុមហ៊ុនតាំងនៅ ផ្ទះលេខ៣ ផ្លូវលេខ៣៩៦ សង្កាត់ ស្ទឹងមានជ័យ ខណ្ឌមានជ័យ រាជធានីភ្នំពេញ  ប្រទេសកម្ពុជា ចាប់ពីពេលនេះតទៅហៅកាត់ថា “អ្នកផ្គត់ផ្គង់សេវា” ។
                                </td>
                            </tr>
                            <tr>
                                <td style="text-align:center"><b>ជាមួយនឹង</b></td>                                        
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            </tr>

                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important; text-align:center">
                                <td><b>ក្រុមហ៊ុន សហគ្រាស អេសអ៊ិនប៊ីអិចប្រេស</b> តំណាងដោយលោក ហ៊ាង សុធារ៉ា កើតថ្ងៃទី១៤ ខែ សីហា <br>ឆ្នាំ១៩៩១ សញ្ជាតិខ្មែរ កាន់អត្តសញ្ញាណប័ណ្ណលេខ <b>០៦១៦៧០៧២៩</b> ដែលមានអាសយដ្ឋាន ភូមិបឹង <br>បាសាក់ សង្កាត់ សម្បូរមាស ក្រុងកំពង់ចាម ខេត្តកំពង់ចាម ដែលចាប់ពីពេលនេះតទៅហៅកាត់ថាភា គី <b>“ខ”</b>។</td>                                        
                            </tr>

                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px; text-align:center">
                              <b> គូភាគីបានព្រមព្រៀងគ្នាតាមប្រការដូចខាងក្រោមៈ </b>
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <td style="padding-left:40px; ">
                                    <span class="bold_text" style="padding-left:50px;">ប្រការ ១: កម្មវត្ថុនៃកិច្ចព្រមព្រៀង្យ</span>
                                    <table class="table-area" >
                                    <table style="padding-left:70px;">
                                        <tr>
                                            <td style="padding-left:70px;">
                                            ដោយហេតុថា អតិថិជនបានអនុវត្តន៍ការអភិវឌ្ឍប្រព័ន្ធគ្រប់គ្រងឥណទាន ដូចមានរៀបរាប់នៅក្នុងលក្ខខណ្ឌនៃកិច្ច <br>ព្រម ព្រៀងនេះ ហើយអ្នកផ្គត់ផ្គង់ ប្រព័ន្ធ និងសូហ្វែរ គឺជាអ្នកផលិត ព្រមទាំងផ្តល់សេវាដល់អតិថិជន បានយល់ <br>ព្រមឱ្យ មានការអភិវឌ្ឍគម្រោងនេះ។

                                            </td>
                                        </tr>
                                     
                                       
                            <tr >
                                <td style="padding-left:60px;">
                               <b> ប្រការ ២: រយៈពេលនៃកិច្ចព្រមព្រៀង</b>
                                </td>
                            </tr>
                            <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                             
                            </tr>
                            
                            <tr>
                                <td style="padding-left:70px;">កិច្ចព្រមព្រៀងនេះនឹងចាប់ផ្តើមទៅតាមកាលបរិច្ឆេទចុះនៅលើកិច្ចសន្យានេះ និងបន្តសម្រាប់រយៈពេលអប្បបរមា <br>០៥ឆ្នាំ ចាប់ពីកាលបរិច្ឆេទប្រគល់ និងផ្តល់សេវា លើកលែងតែការបញ្ចប់កិច្ចព្រមព្រៀងមុនកាលកំណត់ដោយភាគី <br>ណាម្នាក់។ ដូច្នេះ កិច្ចព្រមព្រៀងនេះនឹងត្រូវបន្តរហូតដល់មានភាគីណាម្នាក់ធ្វើការជូនដំណឹងរយៈពេល ០៣ខែ <br>ជាមុនទៅកាន់ភាគីម្ខាងទៀតអំពីចេតនាក្នុងការបញ្ចប់ កិច្ចព្រមព្រៀងនេះ ឬដរាបណាកិច្ចព្រមព្រៀងនេះត្រូវបានបញ្ចប់ <br> មុនកាលកំណត់ស្របតាមប្រការ៩ ។</td>
                            </tr>
                            
                           
                            <tr>
                                <td>ប្រការ ៣: អំពីសេវា</td>
                            </tr>
                            <tr>
                                <td>
                                <br/> 
                                <table  style="width:100%;margin-top:-15px"> 
                                    <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <!-- <td style="text-align:center;height:200px">
                                            <span>ស្នាមមេដៃអ្នកស្នើសុំខ្ចីប្រាក់ ភាគី <span class="bold_text">(ខ)</span></span>
                                            <br/><span style="margin-left:30px;">អ្នកខ្ចី</span> <span style="padding:50px;">អ្នករួមកម្ចី</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ....<span class="bold_text">{{ $loan->client->first_name }} {{ $loan->client->last_name }}</span>..</span> <span>ឈ្មោះ....<span class="bold_text">{{ @$loan->next_of_kins[0]->first_name }} {{ @$loan->next_of_kins[0]->last_name }}</span>.....</span>
                                        </td> -->
                                        <!-- <td style="width:50%;text-align:center">ស្នាមមេដៃអ្នកធានាកម្ចី
                                            <br/><span style="margin-left:50px;">អ្នកទី១</span> <span style="padding:50px;">អ្នកទី២</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/><span>ឈ្មោះ....<span class="bold_text">{{ @$loan->guarantors[0]->first_name }} {{ @$loan->guarantors[0]->last_name }}</span>...</span> <span>ឈ្មោះ...<span class="bold_text">{{ @$loan->guarantors[1]->first_name }} {{ @$loan->guarantors[1]->last_name }}</span>..</span>
                                        </td> -->
                                        <!-- <td style="text-align:center">
                                            <span>តំណាងអ្នកអោយខ្ចីប្រាក់ ភាគី <span class="bold_text"><span class="bold_text">(ក)</span></span></span>
                                            <br/><span>ហត្ថលេខា និងត្រា</span>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                           
                                            <br/><span>..............</span>
                                        </td> -->


                                        <p>៣.១. ប្រព័ន្ធសូហ្វែរ គ្រប់គ្រងឥណទាន ផ្តល់ជូនព្រមទាំងអនុវត្តដោយអ្នកផ្តល់សេវាកម្មចំពោះអតិថិជនដូចខាងក្រោម៖</p>
                                        <h6>៣.១.១ ដែនអនុវត្ត</h6>
                                        <ul>
                                        <p>ក) សេវាគ្រប់គ្រងគម្រោងសម្រាប់រយៈពេលនៃការការអនុវត្តគម្រោង</p>
                                        <p>ខ) ការតម្លើងប្រព័ន្ធឥណទាន និង ការកំណត់ប្រព័ន្ធដំណើរការ</p>
                                        <p>គ) ការអនុវត្តន៍ដំណោះស្រាយ និងការទាញយកទិន្នន័យ</p>
                                        <p>ឃ) ការធ្វើតេស្តសាកល្បង</p>
                                        <p>ង) ការធ្វើតេស្តសាកល្បងសម្រាប់អ្នកប្រើប្រាស់ (UAT) (ការជួសជុល Defect)</p>
                                        <p>ច) ការផ្តល់សេវាកម្មគាំទ្រចំពោះផលិតផល</p>
                                        <p>ឆ) ការផ្តល់សេវាកម្មគាំទ្រក្រោយការអនុវត្តន៍សេវាកម្ម</p>
                                        <p>ជ) ការផ្ទេរ និងការបណ្ដុះបណ្ដាលទៅឱ្យខាងក្រុមការងារពាណិជ្ជកម្ម និងបច្ចេកវិទ្យា</p>
                                        <p>ឈ)ការប្រគល់សេវាជូនអតិថិជន។</p>
                                        </ul>




                                    </tr>
                                </table>

                                </td>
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
