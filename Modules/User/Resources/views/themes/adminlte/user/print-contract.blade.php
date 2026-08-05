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
        //$dateTime = KhmerDateTime::parse($contract->dob);
        //$dateTimes = KhmerDateTime::parse($contract->contract_start_date);
         $dateTime = KhmerDateTime::parse(NOW());
        $dateTimes = KhmerDateTime::parse(NOW());
        

    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:14px !important;
            width: 29.7cm;
            height: 21cm;
            page-break-after: avoid;
            page-break-before: avoid;
            padding:5px;         
            background: white;
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;
            padding:5px;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
            
        }
        
        @media print {
        footer {page-break-after: always;}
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
        <center>
        <page size="A4">   
            <table style="width:100%;margin-top:-35px">
                <tr>
                    <td>  
                        <p>
                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{ asset('uploads/'.$logo) }}" 
                                    alt="logo" 
                                    class="text-center" 
                                    style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit:cover;margin-top:10px" />
                            @endif 
                        </p>

                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:22px !important;">
                                ព្រះរាជាណាចក្រកម្ពុជា
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:22px !important;">
                                ជាតិ សាសនា ព្រះមហាក្សត្រ
                            </span>
                        </p>
                        <p  style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            <u>កិច្ចសន្យាការងារមានថេរវេលាកំណត់</u>                    
                        </p>
                        <p style="text-align:left;text-align: justify;text-justify: inter-word;padding-right:15px;font-size:19px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        <span style="margin-left:45px;font-size:19px;">កិច្ចសន្យាការងារមានថេរវេលាកំណត់ នេះ ហៅកាត់ថា “កិច្ចសន្យា” ធ្វើឡើងដោយ៖</span>
                        </p>
                        <p style="margin-top:-10px;text-align:left;text-align: justify;text-justify: inter-word;padding-right:15px;font-size:19px !important;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        សហគ្រាស : ប៊ី​ អ៊ិន អិចប្រេសអាសយដ្ឋាន:#1990 ផ្លូវ07 ភូមិត្បូងវត្ត ឃុំមេមត់  ស្រុកមេត់ ខេត្តត្បូងឃ្មុំ តំណាង ដោយឈ្មោះ...ម៉ាន់ សារ៉ុម…ភេទ ប្រុស សញ្ជាតិ ខ្មែរ ថ្ងៃខែឆ្នាំកំណើត ១១ ឧសភា ១៩៩០ ជានិយោជកហៅកាត់ថា ភាគី “ក” ។​ 
                        </p>
                        <p style="margin-top:-10px;text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            និង                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                        ឈ្មោះ {{ $contract->employee_name }} ភេទ <span class="bold_text">{{ $contract->gender == 'male' ? 'ប្រុស' : 'ស្រី' }}</span> កើតថ្ងៃទីខែឆ្នាំ {{ $dateTime->day() }}-{{ $dateTime->fullMonth() }}-{{ $dateTime->year() }} សញ្ជាតិ ខ្មែរ អាសយដ្ឋានផ្ទះលេខ................ 
                        ភូមិ {{ $contract->villages_name }} ឃុំ/សង្កាត់ {{ $contract->communes_name }} ស្រុក/ខណ្ឌ {{ $contract->district_name }} ខេត្ដ/ក្រុង {{ $contract->provinces_name }} កាន់អត្ដសញ្ញាណប័ណ្ណសញ្ញាតិខ្មែរលេខ {{ $contract->id_card }} ចុះថ្ងៃទី {{ $dateTimes->day() }}-{{ $dateTimes->fullMonth() }}-{{ $dateTimes->year() }} ដែលត្រូវបានហៅកាត់ថា 
                        <span style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">ភាគី(ខ)</span>។
                        </p>
                        <p style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ភាគីទាំងពីរបានព្រមព្រៀងគា្នចុះកិច្ចសន្យាការងារតាមប្រការដូចខាងក្រោម៖                
                        </p>
                        <p style="margin-top:-10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ប្រការ	១	:	ការតែងតាំងមុខងារតួនាទី                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <table style="margin-left:45px;">
                                <tr>
                                    <td style="vertical-align: top;">-	</td>
                                    <td style="padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        ភាគីនិយោជកយល់ព្រមជួលភាគីនិយោជិតឲ្យធើ្វជាបុគ្គលិកតួនាទីជា អ្នកដឹក ដែលមានប្រាក់ខែគោលក្នុងពេលសាកល្បងចំនួន( 000 រៀល) ប្រាក់ខែបញ្ចប់ការសាកល្បងចំនួន (...............................រៀល) កនែ្លងបម្រើការងារ សាខា {{ $contract->branch }} ។
                                    </td>
                                </tr>
                            </table>    
                        </p>
                        <p style="margin-top:-10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ប្រការ	២	:	ថេរវេលាកិច្ចសន្យាការងារ                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <table style="margin-left:45px;">
                                <tr>
                                    <td style="vertical-align: top;">-	</td>
                                    <td style="padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        កិច្ចសន្យាការងារនេះមានប្រសិទ្ធភាពចាប់ពីថៃ្ងទី 2025-10-02 រហូតដល់ 2025-10-02 ប្រសិនភាគី “ខ”ចង់លាឈប់មុនកាលកំណត់ភាគី“ខ”ត្រូវសងសំណងថ្លៃចំណាយបណ្តុះបណ្តាលមកភាគី“ក”វិញចំនួនស្មើនិង០២ដងនៃប្រាក់ខែគោល។
                                    </td>
                                </tr>
                            </table> 
                        </p>
                        <p style="margin-top:-10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ប្រការ	៣	:	លក្ខខណ្ឌការងារក្នុងការសាកល្បង                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <table style="margin-left:45px;">
                                <tr>
                                    <td style="vertical-align: top;">-	</td>
                                    <td style="padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        និយោជិត ត្រូវបំពេញការងារអោយបានល្អនិងមានប្រសិទ្ធភាពនៅក្នុងការសាកល្បងការងាររយះពេល...............ខែ បើសិនដល់រយះពេល .................ខែ និយោជិតបំពេញការងារអត់គ្រប់ផែនការនៃការសាកល្បងស្ថាប័ននិងវាយតម្លៃលទ្ធផលការងារជាក់ស្ដែងថាតើបន្ដការសាល្បង រឺ រំលាយកិច្ចសន្យាការងារដោយផ្អែកលើការប្រជុំសម្រេចអនុម័តពីគណៈគ្រប់គ្រង។
                                    </td>
                                </tr>
                            </table>      
                        </p>
                        <p style="margin-top:-10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ប្រការ	៤	:	លក្ខខណ្ឌការងារ                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <table style="margin-left:45px;">
                                <tr>
                                    <td style="vertical-align: top;">-	</td>
                                    <td style="padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        និយោជិតត្រូវខិតខំបំពេញការងារឲ្យមានលក្ខណៈល្អប្រសើរតាមលក្ខខណ្ឌរបស់ស្ថាប័នតម្រូវ។
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: top;">-	</td>
                                    <td style="padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                    បុគ្គលិកអាចលាឈប់ពីការងារបានដោយនិយោជិតអាចធ្វើសេចកី្ដជូនដំណឹងយ៉ាងតិចចំនួន៣០ថៃ្ង(សាមសិបថៃ្ង)ជាមុន។
                                    </td>
                                </tr>
                            </table> 
                        </p>
                        <p style="margin-top:-10px;text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                            ប្រការ	៥	:	ក្រមសីលធម៌                
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <span>ដោយយោងទៅតាមលក្ខខណ្ឌទាំងអស់នៃកិច្ចសន្យាការងារ និយោជិតមានភារកិច្ច៖</span>
                            <table style="width:100%;margin-top:-10px;">
                                <tr>
                                    <td style="vertical-align: top;font-size:19px;">ក៖</td>
                                    <td style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        ត្រូវមានភាពស្មោះត្រង់និងឧស្សាហ៍ព្យាយាមក្នុងការបំពេញភារកិច្ចនិងទទួលខុសត្រូវ អនុវត្តនូវ ការងារដែលស្ថាប័នប្រគល់អោយក្នុងក្របខ័ណ្ឌនៃការទទួលខុសត្រូវនិងខិតខំប្រឹងប្រែងឲ្យអស់លទ្ធភាពដើម្បីអភិវឌ្ឍនិងសែ្វងរកអត្ថប្រយោជន៍ខ្ពស់បំផុតសំរាប់ស្ថាប័ន។
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:19px;vertical-align: top;">ខ៖</td>
                                    <td style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        អនុវត្តនិងប្រតិបត្តិតាមចំណាត់ការនិង ទិសដៅដែលស្ថាប័នប្រគល់ឲ្យនិងត្រូវអនុវត្តឲ្យស្របតាមបទប្បញ្ញតិនិតិវិធី ការអនុវត្ត និងការចាត់ចែងរបស់ស្ថាប័នដើម្បីអោយការគ្រប់គ្រងនិងរក្សាបាននូវក្រមសីលធម៌ល្អរបស់និយោជិត។
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:19px;vertical-align: top;">គ៖</td>
                                    <td style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                    ក្នុងពេលបំពេញការងារជូនស្ថាប័ននិយោជិតមិនត្រូវធើ្វអាជីវកម្ម ឬមិនត្រូវបំពេញការងារផេ្សងដោយផ្ទាល់កី្ដ និង ដោយប្រយោលកី្ដទោះបីក្នុងនាមជាអ្នកឈរឈោ្មះឲ្យគេ ជាភា្នក់ងារ ជាបុគ្គលិកបំរើការងារ ជាឈ្មួញកណា្ដលសិ្ថតក្នុងតួនាទីអី្វក៏ដោយ ដែលនំាឲ្យប៉ះពាល់ដល់ប្រយោជន៍របស់ស្ថាប័នទើ្បយ។
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:19px;vertical-align: top;">ឃ៖</td>
                                    <td style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        និយោជិតមិនត្រូវប្រព្រឹត្តឬធើ្វសកម្មភាពទាំងទ្បាយណាដែលនំាឲ្យប៉ះពាល់ និងខូចខាត ដល់ស្ថាប័ន ពោលគឺអនុវត្ត ឲ្យបានត្រឹមត្រូវតាមក្រមសីលធម៌វិជា្ជជីវៈ និងសេចកី្តថៃ្លថ្នូរ ។
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:19px;vertical-align: top;">ង៖</td>
                                    <td style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                        នៅគ្រប់ពេលវេលាទាំងក្នុងពេលកំពុងបំពេញការងារជាបន្តបន្ទាប់ទាំងក្រោយបញ្ចប់កិច្ចសន្យាការងារនិយោជិតមិនត្រូវផ្សព្វផ្សាយនូវពត៌មានទាំងទ្បាយរបស់ស្ថាប័នរួមបញ្ចូលទំាងការងារអាជីវកម្មរបស់ស្ថាប័នទ្រព្យសម្បតិ្តប្រតិបតិ្តការគោលការណ៍ផេ្សងៗដែលស្ថាប័នបានរៀបចំទោះបីជាការផ្សព្វផ្សាយនោះធើ្វទើ្បងដោយផ្ទាល់កី្ដដោយប្រយោលកី្ដដោយចេតនាកី្ដនិងដោយអចេតនាក្តីលើកលែងតែការផ្សព្វផ្សាយព័ត៌មាននោះ ធើ្វទើ្បងតាមការណែនំារបស់ថ្នាក់គ្រប់គ្រងឬមានការអនុម័តពីគណៈគ្រប់គ្រង។
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="font-size:19px;padding-left:5px;padding-right:5px;text-align: justify;text-justify: inter-word;">
                                    <span>ប្រការរួម៖</span>
                                    ភាគីទាំងពីរត្រូវប្រតិបតិ្ដឲ្យបានត្រឹមត្រូវនិងខ្ជាប់ខ្ជួនតាមខឹ្លមសារនៃកិច្ចសន្យាការងារ ករណីមានប្រធានសកិ្តកើតទើ្បងភាគីទាំងពីរត្រូវពិភាក្សាដោះស្រាយដោយឈរលើគោលការណ៍យោគយល់គ្នាទៅវិញទៅមក។
                                    ក្នុងករណីដោះស្រាយមិនបានឈានដល់ការបឹ្ដងផ្ដល់តាមប្រព័ន្ធតុលាការនោះភាគីដែលចាញ់កី្ដជាអ្នកទទួលរ៉ាប់រងការចំណាយទាំងស្រុង។
                                    ភាគី “ខ”បានអានគ្រប់លក្ខខណ្ឌ នៃកិច្ចសន្យាការងារនិងព្រមព្រៀងគ្រប់លក្ខខណ្ឌទាំងអស់នៃកិច្ចសន្យានេះដោយគ្មានការបង្ខិតបង្ខំឡើយ ហើយកិច្ចសន្យានេះធ្វើឡើងជាពីរច្បាប់។ 	
                                    </td>
                                </tr>
                            </table> 
                        </p>
                        <p style="margin-top:-10px;padding-right:15px;text-align: justify;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                            <span style="margin-left:45px;">កិច្ចសន្យានេះមានសុពលភាពចាប់ពីថ្ងៃចុះហត្ថលេខា <span style="margin-left:30px;">ឬផ្ដិតមេដៃនេះតទៅ</span> <span style="margin-left:10px;">។</span>
                            <span style="margin-left:45px;">កិច្ចសន្យានេះធ្វើឡើងជាភាសាខ្មែរ</span> មានចំនួន០២ (ពីរ) ច្បាប់ដើម មានអានុភាពអនុវត្ដដូចគ្នា ដោយ៖</span>
                            <br><span style="margin-left:90px;">-	ប្រគល់ជូនភាគី (ក) ចំនួនមួយច្បាប់ ។</span>
                            <br><span style="margin-left:90px;">-	ប្រគល់ជូនភាគី (ខ) ចំនួនមួយច្បាប់ ។</span>
                            <p style="margin-right:56px;margin-top:-10px;padding-right:15px;text-align: right;text-justify: inter-word;font-size:19px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                ធ្វើនៅរាជធានីភ្នំពេញ ថ្ងៃទី........ខែ........... ឆ្នាំ២០២....
                            </p>
                            <table style="width:100%">
                                <tr>
                                    <td><span style="margin-left:90px; text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">ភាគី (ក)</span></td>
                                    <td style="text-align:center;"><span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">ភាគី (ខ)</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <br/>
                                        <span style="margin-left:15px; text-align:left;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                                            ............ម៉ាន់ សារ៉ុម............
                                        </span>
                                    </td>
                                        <td style="text-align:center;"> 
                                        <br/>
                                        <span style="text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:19px;">
                                            ............{{ $contract->employee_name }}............
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </p>
                    </td>
                </tr>   
            </table>           
        </page>
        </center>
    </body>
    <script type ="text/javascript">
    (function () {       
        window.print();
    })();
</script>
</html>
