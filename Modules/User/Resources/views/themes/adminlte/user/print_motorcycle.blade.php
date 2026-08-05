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
        <page size="A4" style="padding:50px">   
            <table style="width:100%;">
                <tr>
                    <td>
                        <p>
                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{ asset('uploads/'.$logo) }}" 
                                    alt="logo" 
                                    class="text-center" 
                                    style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit: cover;" />
                            @endif 
                        </p>

                        <p style="text-align:center; margin-top:-80px;" >
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            ព្រះរាជាណាចក្រកម្ពុជា
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            ជាតិ សាសនា ព្រះមហាក្សត្រ
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            កិច្ចសន្យាជួលម៉ូតូ
                            </span>
                            <br>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-size:20px !important;">
                            <b>កិច្ចសន្យានេះធ្វើឡើងរវាង៖</b>
                            </span>
                            <br>
                        </p>
                        <p class="center">
                            អេស អ៊ិន ប៊ី​ អិចប្រេសអាសយដ្ឋាន:#១៩៩០ ផ្លូវ ០៧ ភូមិត្បូងវត្ត ឃុំមេមត់  ស្រុកមេត់ ខេត្តត្បូងឃ្ម តំណាងដោយ <b>លោក ហ៊ាង សុធារ៉ា</b> អត្តសញ្ញាណប័ណ្ណសញ្ញាតិខែ្មរលេខ ០៦១៦៧០៧២៩ <b>ជាអ្នកជួលម៉ូតូ</b> (ចាប់ពីពេលនេះតទៅហៅកាត់ថា ភាគី <b>ក</b>) ។ 
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                                និង
                            </span>
                        </p>
                        <p class="center">
                            <span class="center3">
                            ១.ឈ្មោះ {{ $contract->employee_name }} ភេទ <span class="bold_text"> {{ $contract->gender == 'male' ? 'ប្រុស' : 'ស្រី' }} </span> កើតថ្ងៃទីខែឆ្នាំ {{ $contract->dob }} កាន់អត្តសញ្ញាណប័ណ្ណសញ្ជាតិខ្មែរលេខ {{ $contract->staff_id }}
                            មានអស័យដ្ឋានផ្ទះលេខៈ....................... ផ្លូវលេខ ................ ភូមិ {{ $contract->villages_name }} ឃុំ/សង្កាត់ {{ $contract->communes_name }} ស្រុក/ខណ្ឌ {{ $contract->district_name }} ខេត្ដ/ក្រុង {{ $contract->provinces_name }} ជាម្ចាស់ម៉ូតូ (ចាប់ពីពេលនេះតទៅហៅកាត់ថា ភាគី ខ) ។ 
                        </p>
                        <p class="center">
                            <span class="center">
                                ភាគី ក និង ភាគី ខបានព្រមព្រៀងគ្នាតាមប្រការ និងលក្ខ័ណដូចតទៅ៖
                            </span>
                        </p>
                        <p>
                        <span class="center5" style="text-align:center">
                            ប្រការ ១ ៖  
                        </span>
                        <span class="center7">
                            ភាគី ក យល់ព្រមជួលម៉ូតូពីភាគី ខ ហើយភាគី ខ ក៏យល់ព្រមជួលម៉ូតូអោយភាគី ក ដែលមានម៉ាក .................. ឆ្នាំផលិត .................. ពណ៌.......................ស្លាកលេខសម្គាល់......................................... ។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ២ ៖  
                        </span>
                        <span class="center7" style="text-align:center">
                            ការជួលគិតចាប់ពីថ្ងៃទី...........ខែ...........ឆ្នាំ...............នេះតទៅ រហូតដល់មានការជូនដំណឹងពីការឈប់ជួល។<br>
                        </span>
                        <span class="center8" >
                            ទីស្នាក់ការិយាល័យកណ្ដាល <b>ខេត្តត្បូងឃ្មុំ</b> ដែលមានកាតសំគាល់ខ្លួនលេខ: .........................<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៣ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគីទាំង២បានព្រមព្រៀងតម្លៃជួលប្រចាំខែគឺ..............(..............)ដោយរួមបញ្ចូលពន្ឋកាត់ទុក...............។ដូច្នេះ<br>
                        </span>
                        <span class="center70">
                            ថ្លៃឈ្នួលប្រចាំខែបន្ទាប់ពីកាត់ពន្ឋហើយភាគី ខ អាចទទួលបាន.........................។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៤ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគី ខ ត្រូវទទួលខុសត្រូវទាំងស្រុង លើម៉ូតូដែលបានដាក់ជូលជូនភាគី ក ថាពិតជាម៉ូតូដែលស្របច្បាប់ត្រឹមត្រូវ។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៥ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគី ខ ត្រូវធ្វើបច្ចុប្បន្នភាពឡើងវិញនៅពេលមានការផ្លាស់ប្ដូរម៉ូតូ។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៦ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគី ខ អាចប្រើប្រាស់ម៉ូតូខាងលើដើម្បីបំពេញការងារជូនភាគី ក រឺ ប្រើប្រាស់ផ្ទាល់ខ្លួនទាំងក្នុងម៉ោងធ្វើការនិងក្រៅម៉ោងធ្វើការ<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៧ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគី ខ ត្រូវទទួលខុសត្រូជួសជុលប្រសិនបើមានការខូចខាតម៉ូតូខាងលើ។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៨ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            ភាគី ខត្រូវទទួលខុសត្រូវចំពោះមុខច្បាប់ប្រសិនបើភាគី ខ យកម៉ូតូខាងលើប្រើប្រាស់ខុសច្បាប់។<br>
                        </span>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៩ ៖    
                        </span>
                        <span class="center7" style="text-align:center">
                            កិច្ចសន្យានេះធ្វើឡើងជាភាសាខ្មែរ ចំនួន ០២ (ពីរ) ច្បាប់ ហើយមានប្រសិទ្ធិភាពចាប់ពីថ្ងៃ ផ្ដិតមេដៃលើកិច្ចសន្យានេះតទៅ ។<br>
                        </span>
                        <span class="center010">
                            ភាគីទាំងពីរសន្យាថាក្នុងករណីដែលភាគីណាមួយរំលោភលើកិច្ចសន្យានេះ ភាគីនោះត្រូវទទួលខុសត្រូវ ចំពោះ<br>
                        </span>
                        <span class="center50" style="text-align:center">
                            មុខ ច្បាប់នៃព្រះរាជាណាចក្រកម្ពុជា ។ ។<br> 
                        </span>
                        <p style="text-align:center;">
                            <span style="font-size:20px !important;">
                                ក្រែងពុំប្រាកដ យើងខ្ញុំទាំងអស់គ្នាសូមផ្ដិតមេដៃស្ដាំទុកជាភស្ដុតាង ។
                            </span>
                        </p>
                        <p>
                            <span class="center" style="text-align:center;margin-left:558px;">
                                ធ្វើនៅថ្ងៃទី..............ថ្ងៃទី............ខែ...............ឆ្នាំ.............  
                            </span>
                            <br>
                            <br>
                        </p>
                    </td>
                </tr> 
            </table>
            <table style="text-align:center;margin-top:-33px;margin-left: 70px" class="table table-borderless">
                <tr>
                    <td style="width:25%; " align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:19px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ភាគី “ក”</span>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span >..............</span>
                            </div>
                        </div>
                    </td>
                    <td style="width:25%" align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">សាក្សីទី១</span>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span>..............</span>
                            </div>
                        </div>
                    </td>

                    <td style="width:25%; " align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:19px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">សាក្សីទី២</span>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span >..............</span>
                            </div>
                        </div>
                    </td>
                    <td style="width:25%" align="center">
                        <div>
                            <div class="text-center">
                                <span style="font-size:20px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">ភាគី “ខ”</span>
                                <br/>
                                <br/>
                                <br/>
                                <br/>
                                <span>..............</span>
                            </div>
                        </div>
                    </td>
                </tr>
            </table> 
            </table>
            <table style="text-align:center;margin-top:-3px;   margin-left: -450px;" class="table table-borderless">
                <tr>
                    <td>
                        <span style="text-align:left">
                            ឯកសារភ្ជាប់ <br>
                            - កាតគ្រីម៉ូតូ
                        </span><br>
                        <span style="margin-left:30px">- លិខិតទិញលក់</span>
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
