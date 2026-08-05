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
        <table style="width:100%;">
                <td>
                    <p>
                        @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{ asset('uploads/'.$logo) }}" 
                                alt="logo" 
                                class="text-center" 
                                style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit: cover;" />
                        @endif 
                    </p>

                    <p style="text-align:center; margin-top:-100px;" >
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
                        កិច្ចសន្យាសាកល្បងការងារ
                        </span>
                    </p>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            🙞🙞🙞❃🙜🙜🙜
                        </span>
                    </p>
                    <p style="text-align:center;" >
                        កិច្ចព្រមព្រៀងនេះធ្វើឡើង និងមានសុពលភាពគិតចាប់ពី ថ្ងៃទី {{ $contract->contract_start_date }} នេះតទៅ៖
                    </p>
                    <p style="text-align:center">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                            រវាង
                        </span>
                    </p>
                    <p class="center">
                        អេស អ៊ិន ប៊ី​ អិចប្រេសអាសយដ្ឋាន:#១៩៩០ ផ្លូវ ០៧ ភូមិត្បូងវត្ត ឃុំមេមត់  ស្រុកមេត់ ខេត្តត្បូងឃ្ម ដែលមាន <b >លោក ជឹម​ សំបូរ </b> កើតថ្ងៃទី ១៤ ខែ សីហា ឆ្នាំ ១៩៩១ កាន់ អត្តសញ្ញាណប័ណ្ណសញ្ញាតិខែ្មរលេខ ០៦១៦៧០៧២៩ ចុះថ្ងៃទី ២៧ ខែ វិច្ឆិកា ឆ្នាំ ២០១៤ ដល់ថ្ងៃទី ២៦ ខែ​ វិច្ឆិកា ឆ្នាំ ២០២៤ 
                        អត្តលេខការងារ ............... តួនាទី ................. ជាតំណាង ហៅកាត់ថាភាគី <b>"ក"</b> (និយោជក)។
                    </p>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                            និង
                        </span>
                    </p>
                    <p class="center">
                        <span class="center3">
                        ឈ្មោះ {{ $contract->employee_name }} ភេទ <span class="bold_text"> {{ $contract->gender == 'male' ? 'ប្រុស' : 'ស្រី' }} </span> កើតថ្ងៃទីខែឆ្នាំ {{ $contract->dob }} សញ្ជាតិ ខ្មែរ អាស័យដ្ឋានផ្ទះលេខ....................
                        ភូមិ {{ $contract->villages_name }} ឃុំ/សង្កាត់ {{ $contract->communes_name }} ស្រុក/ខណ្ឌ {{ $contract->district_name }} ខេត្ដ/ក្រុង {{ $contract->provinces_name }}
                        កាន់អត្ដសញ្ញាណប័ណ្ណសញ្ញាតិខ្មែរលេខ {{ $contract->staff_id }} ចុះថ្ងៃទី 2025-10-02 ដែលត្រូវបានហៅកាត់ថា ភាគី(ខ)
                        និយោជិក ។
                    </p>
                    <p style="text-align:center;">
                        <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important">
                            បុព្វកថា
                        </span>
                    </p>
                    <p class="center">
                        <span class="center" style="text-align:center">
                            និយោជក ភាគី <b>"ក"</b> និង និងយោកជិក ភាគី <b>"ខ"</b> បានយល់ព្រមចុះកិច្ចសន្យារយះពេលសាកល្បងការងារ ដូចមានចែងក្នុងប្រការខាងក្រោមនេះ៖  
                        </span>
                    </p>
                    <p>
                        <span class="center5" style="text-align:center">
                            ប្រការ ១ : រយ:ពេលនៃកិច្ចសន្យាការងារ <br>
                        </span>
                        <span class="center6" style="text-align:center">
                            ១.១ :  
                        </span>
                        <span class="center7">
                            កិច្ចសន្យាការងារនេះធ្វើឡើងសម្រាប់រយះពេល ............... ខែ ដោយគិតចាប់ពីថ្ងៃទី​ {{ $contract->contract_start_date }} ដល់ថ្ងៃទី  2025-10-02 ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ២ : តួនាទីការងារ
                        </span>
                        <span class="center6" style="text-align:center">
                            ២.១ : និយោជិក បំពេញការងារជូន <b> លោក ជឹម​ សំបូរ</b> ក្នុងតំណែងជា អ្នកដឹក ទីស្នាក់ការិយាល័យ ដែលមានកាតសំគាល់ខ្លួនលេខ: {{ $contract->staff_id }} ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៣ : ការសាកល្បងការងារ <br>
                        </span>
                        <span class="center6" style="text-align:center">
                            ៣.១ : និយោជិក ត្រូវស្ថិតនៅក្រោមការសាកល្បងរយះពេល...............ដោយគិតចាប់ពីថ្ងៃចាប់ផ្តើមចូលបម្រើការងារនៅក្នុង<b> លោក ជឹម​ សំបូរ </b>។ 
                            នៅក្នុងរយះពេលសាកល្បងនេះប្រសិនពិនិត្យឃើញថា ភាគី <b>"ខ"</b>ពំុមានសមត្ថភាពគ្រប់គ្រាន់ក្នុងការបំពេញការងារនោះ ភាគី <b>"ក"</b>មានសិទ្ធបញ្ចប់កិច្ចសន្យាជាមួយ ភាគី <b>"ខ"</b>ឬអនុញ្ញាតឲ្យភាគី 
                            <b>"ខ"</b> បន្តការសាកល្បងបន្ថែមទៀត។ ប៉ុន្តែក្រោយពេលអនុញ្ញាតឲ្យបន្តការសាកល្បងភាគី<b>"ខ"</b> នៅតែពំុមានសមត្តភាពគ្រប់គ្រាន់ក្នុងបំពេញភារ:កិច្ចនោះ ភាគី <b>"ក"</b> និងបញ្ចាប់កិច្ចសន្យានេះ។ ទាំងស្រុងតែម្តងជូនដំណឹងរយះពេលមួយសប្តាហ៍ ដើម្បីការទូទាត់ 
                            ប្រាក់ខែដែលនិយោជិក ត្រូវទទួល បានក្នុងអំឡុងពេលសាកល្បង ។
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៣.២ : និយោជក នឹងចេញជាលិខិតបញ្ជាក់ ជាបុគ្គលិកពេញ សិទ្ធិ បន្ទាប់ពីការសាកល្បងរយះពេល .................​ខែ ទទួលបានជោគជ័យ ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៤ : ប្រាក់បៀវត្ស និង ពន្ធលើប្រាក់បៀវត្ស 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៤.១ : ក្នុងរយះពេលសាកល្បងការងារ ភាគី "ខ" និងទទួលបានប្រាក់បៀវត្សចំនួន ០០០០០ ខ្មែរ ក្នុងមួយខែ ។<br>
                            បន្ទាប់ពីទទួលបានជោគជ័យ ការសាកល្បងរយះពេល ................ ខែ ក្លាយជាបុគ្គលិក ពេញសិទ្ធិ ភាគី "ខ" និងទទួល បៀវត្សចំនួន ........................ខ្មែរ ក្នងមួយខែ ។
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៤.២ : ប្រាក់បៀវត្សត្រូវបានទូទាត់ជូននិយោជិករៀងរាល់ថ្ងៃទី 30 នៃមួយៗ ។ 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៤.៣ : ការបង់ពន្ធលើប្រាក់បៀវត្ស គឺការទទួលខុសត្រូវរបស់ ភាគីនិយោជិក ប៉ុន្តែ ភាគីនិយោជក អាចដើរតួនាទីបង់ពន្ធជំនួសទៅតាមតម្លៃពន្ធដែលរដ្ឋបានកំណត់ ហើយការបង់ពន្ធនេះត្រូវកាត់ពីប្រាក់ខែរបស់ និយោជិក ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៥ : ម៉ោងធ្វើការ
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៥.១ : ក្នុងពេលបំពេញការងាររបស់ខ្លួន និយោជិក ត្រូវធ្វើការរយះពេល 8 ម៉ោងក្នុងមួយថ្ងៃ និង ..................ថ្ងៃ ក្នុង មួយ សប្ភាហ៍ ពីថ្ងៃ ................... ដល់ ថ្ងៃ ................... ម៉ោង ................... ព្រឹក ដល់ ................... ល្ងាច
                            សំរាកមួយម៉ោងសំរាប់ថ្ងៃត្រង់ (ពីម៉ោង ...................ព្រឹក ដល់ ...................ល្ងាចរឺ ...................ល្ងាច ដល់ ...................ល្ងាច) ។ និយោជិក អាចផ្លាស់ប្ដូរ ពេលវេលា គ្នាបានបើគិតថាចាំបាច់ចំពោះប្រតិបត្តិរបស់ខ្លួន ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៦ : ការឈប់សម្រាក 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៦.១ : និយោជិក កម្មកររដែលស្ថិតនៅក្នុងរយះពេលសាកល្បងការងារគ្មានសិទ្ធិឈប់សំរាកដោយមានប្រាក់ឈ្មួលទេ ។ ក្នុងករណីបន្ទាន់ ចាំបាច់ដែលមិនអាចជៀសវាងបាន និយោជិក កម្មករ អាចត្រូវបានឲ្យឈប់សម្រាករយះ ពេលខ្លីដោយគ្មានប្រាក់ឈ្នូល ។
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៦.២ : ភាគីនិយោជិក  អាចឈប់សម្រាកទៅតាមថ្ងៃឈប់សាធារណ:ដែលកំណត់ដោយរដ្ឋ​ ដែលអនុលោមតាម ច្បាប់ស្ដីពីការកាងារនិង ច្បាប់ផ្សេងៗទៀតនៃព្រះរាជាណាចក្រកម្ពុជា ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៧ : ការលាឈប់មុនកិច្ចសន្យា 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៧.១ : ភាគីនិយោជិក អាចលាឈប់មុនការបញ្ចាប់កិច្ចសន្យានេះបាន ដោយត្រូវធ្វើការជូនដំណឹងជាមុនលាយ លក្ខណ៍អក្សរទៅ ភាគីនិយោជក ក្នុងរយះពេល ..............ខែ នឹងព្រមតាមកិច្ចសន្យាការងារ ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៨ : ការគោរពវិន័យ 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៨.១ : អំឡុងពេលបំពេញការងារ និយោជិកត្រូវគោរពទៅតាមបទបញ្ជាផ្ទៃក្នុង និង បទបញ្ញត្តិផ្សេងរបស់ក្រុមហ៊ុន ដែលបានចែង ។
                        </span><br>
                        <span class="center5" style="text-align:center">
                            ប្រការ ៩ : បញ្ញាត្តិផ្សេងៗ 
                        </span><br>
                        <span class="center6" style="text-align:center">
                            ៩.១ : ភាគីនិយោជិក បានអាន និងព្រមព្រៀង គោរពគ្រប់ (ខ) តាមខ្លឹមសារនៃកិច្ចសន្យាទាំងស្រុងនេះ ។
                        </span>
                        <span class="center6" style="text-align:center">
                            ៩.២ : កិច្ចសន្យានេះ ចូលជាធរមានបញ្ញត្តិ បន្ទាប់ពីបានចុះហត្ថលេខា ផ្តល់សុពភាពដោយ ភាគីនិយោជក ។ 
                        </span>
                        <br>
                        <br>
                    </p>
                </td>
            </tr> 
        </table>
        <table style="text-align:center;margin-top:-33px;margin-left: 70px" class="table table-borderless">
            <tr>
                <td style="width:50%; " align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:19px !important;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;">លោក ជឹម​ សំបូរ</h6>
                            <span style="font-size:20px !important;">(អ្នកតំណាង)</span><br>
                            <span style="font-size:20px !important;"><b>ប្រធានផ្នែកធនធានមនុស្ស</b></span><br>
                            <span style="font-size:20px !important;">ហត្ថលេខា និងត្រាក្រុមហ៊ុន</span>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                        </div>
                    </div>
                </td>
                <td style="width:50%" align="center">
                    <div>
                        <div class="text-center">
                            <h6 style="font-size:20px !important;">ហត្ថលេខា និងស្នាមមេដៃស្តាំ</h6>
                            <span style="font-size:20px !important;">និយោជក</span>
                            <br/>
                            <br/>
                            <br/>
                            <span></span>
                        </div>
                    </div>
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
