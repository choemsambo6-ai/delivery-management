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
        <!-- <table style="width:100%;">
                    <tr>
                        
                        <td >
                            <p>@if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:13%;margin-left:75px; border-radius: 10px;"/>
                                @endif 
                            </p>
                            <p style="text-align:center; margin-top:-120px;" >
                                <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:25px !important;">
                                {{$company_name}}
                                </span>
                            </p>
                    
                            
                        </td> 
                    </tr>
              
            </table>     -->
            <table style="width:100%;"> 
     
                        
                        
                    
                <tr>
                    
                    <td style="text-align: justify;text-justify: inter-word;font-size:18px;">

                       <p>
                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{ asset('uploads/'.$logo) }}" 
                                    alt="logo" 
                                    class="text-center" 
                                    style="width: 120px; height: 120px; margin-left: 75px; border-radius: 50%; object-fit: cover;" />
                            @endif 
                        </p>

                        <p style="text-align:center; margin-top:-120px;" >
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:25px !important;">
                            {{$company_name}}
                            </span>
                        </p> 

                        <p>
                            
                            <span style="float:left;margin-top:-8px;margin-left:51px;">
                            <p class="table table-bordered" style="width:150px;height:200px;margin-left:870px; border:solid black 2px;"></p>
                        </p>
                       

                        <p style="text-align:center;margin-top:-90px;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                ពាក្យសុំបម្រើការងារ
                            </span>
                        </p>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:23px !important;">
                                🙞🙞🙞❃🙜🙜🙜
                            </span>
                        
                        </p>

                    
                        
                        <br/>
                        <table class="table table-bordered table-condensed table-striped table-hover body;margin-top:130px;">
                            <tr>
                                <td style="text-align:right; width:185px;">*មុខតំណែង</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ប្រាក់បៀវត្សរំពឹងទុក</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">*កន្លែងធ្វើការ/សាខា</td>
                                <td colspan="3" style="text-align:left">១ - សាខា_____________________ 	 ២ - សាខា_____________________ 	 ៣ - សាខា_____________________</td>
                            </tr>
                            <tr>
                                <th colspan="4" style="text-align:left"><h6><b>១- ពត៌មានផ្ទាល់ខ្លួន</b></h6></th>
                            </tr>

                            <tr>
                                <td style="text-align:right">*ឈ្មោះបុគ្គលិក</td>
                                <td style="text-align:right; width:350px;"></td>
                                <td style="text-align:right">*ឈ្មោះជាភាសាឡាតាំង</td>
                                <td style="text-align:right"></td>
                            </tr>

                            <tr>
                                <td style="text-align:right">ឈ្មោះហៅក្រៅ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">*ស្ថានភាពគ្រួសារ</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - នៅលីវ <input type="checkbox" name="vehicle2" value="Car"> - រៀបការ <input type="checkbox" name="vehicle2" value="Car"> - មេ/ពោះម៉ាយ</td>
                            </tr>

                            <tr>
                                <td style="text-align:right">*ថ្ងៃ/ខែ/ឆ្នាំកំណើត</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ភេទ</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ប្រុស <input type="checkbox" name="vehicle2" value="Car" style="margin-left:13px"> - ស្រី</td>
                            </tr>

                            <tr>
                                <td style="text-align:right">អត្ថសញ្ញាណប័ណ្ណលេខ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">កាលបរិច្ឆេទផុតកំណត់</td>
                                <td style="text-align:right"></td>
                            </tr>
                        </table>
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td rowspan="3" style="text-align:right; width:185px;padding-top:68px">*អាស័យដ្ឋានអចិន្ដ្រៃយ៏</td>
                                <td style="text-align:right">ផ្ទះលេខ</td>
                                <td style="text-align:right; width:90px;"></td>
                                <td style="text-align:center">ផ្លូវលេខ</td>
                                <td style="text-align:right; width:90px;"></td>
                                <td style="text-align:right">ភូមិ</td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឃុំ</td>
                                <td colspan="3" style="text-align:right"></td>
                                <td style="text-align:right">ស្រុក</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ខេត្ដ</td>
                                <td colspan="3" style="text-align:right"></td>
                                <td style="text-align:right">ប្រទេស</td>
                            </tr> 
                            <tr>
                                <td rowspan="3" style="text-align:left; padding-top:68px">*អាស័យដ្ឋានទំនាក់ទំនង</td>
                                <td style="text-align:right">ផ្ទះលេខ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:center">ផ្លូវលេខ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right; width:202px;">ភូមិ</td>
                                <td style="text-align:right; width:353px;"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឃុំ</td>
                                <td colspan="3" style="text-align:right"></td>
                                <td style="text-align:right">ស្រុក</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ខេត្ដ</td>
                                <td colspan="3" style="text-align:right"></td>
                                <td style="text-align:right">ប្រទេស</td>
                            </tr> 
                        </table>
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td style="text-align:right;width:185px;">*លេខទូរស័ព្ទផ្ទាល់ខ្លួន</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">លេខទូរស័ព្ទគេហដ្ឋាន</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">*ឱពុកឈ្មោះ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">មុខរបរ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">*ម្ដាយឈ្មោះ</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">មុខរបរ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ចំនួនបងប្អូនបង្កើត</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right; width:202px;">សៀវភៅគ្រួសារលេខ</td>
                                <td style="text-align:right;width:353px;"></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align:left">តើអ្នកមានបងប្អូន ឬសាច់ញាតិកំពុងធ្វើការនៅ សហគ្រិនភាព  ដែរឬទេ? <input type="checkbox" name="vehicle2" value="Car"> - មិនមាន <input type="checkbox" name="vehicle2" value="Car"> - មាន (បើមាន សូមរៀបរាប់)</td>
                            </tr>
                        </table> 
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td style="text-align:center">១-ឈ្មោះ</td>
                                <td style="text-align:center; width:260px;"></td>
                                <td style="text-align:center">មុខតំណែងក្នុង សហគ្រិនភាព</td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center">ត្រូវជា</td>
                                <td style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center;width:120px;">២-ឈ្មោះ</td>
                                <td style="text-align:center;"></td>
                                <td style="text-align:center; width:260px;">មុខតំណែងក្នុង សហគ្រិនភាព</td>
                                <td style="text-align:center;width:256px;"></td>
                                <td style="text-align:center;width:110px;">ត្រូវជា</td>
                                <td style="text-align:center; width:330px;"></td>
                            </tr>
                        </table> 
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td colspan="9" style="text-align:left"><h6><b>២- ប្រវត្ដិនៃការសិក្សា</b></h6></td>
                            </tr>
                            <tr>
                                <td colspan="3" rowspan="2" style="text-align:center; width:275px;padding-top:40px">ឈ្មោះសាលា/សាកលវិទ្យាល័យ</td>
                                <td colspan="2"style="text-align:center;width:200px;">កាលបរិច្ឆេទ</td>
                                <td rowspan="2"style="text-align:center;padding-top:30px">កំរិត<br>សញ្ញាប័ត្រ</td>
                                <td colspan="3"rowspan="2" style="text-align:center;padding-top:40px">ជំនាញ/ឯកទេស</td>
                            </tr>
                            <tr>
                                <td style="text-align:center">ពីឆ្នាំ</td>
                                <td style="text-align:center">ដល់ឆ្នាំ</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:center;height: 50px;"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td colspan="3" style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:center;height: 50px;"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td colspan="3" style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:center;height: 50px;"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td colspan="3" style="text-align:center;width:275px;"></td>
                            </tr>
                        </table>
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ទុតិយភូមិ</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ឆ្នំាទី១</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ឆ្នំាទី២</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - បរិញ្ញាប័ត្ររង</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ឆ្នំាទី៣</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - ឆ្នំាទី៤</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - បរិញ្ញាប័ត្រ</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - អនុបណ្ឌិត</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - បណ្ឌិត</td>
                            </tr>
                        </table>  
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                                <tr>
                                    <td colspan="4" style="text-align:left"><h6><b>៣ - ការបណ្ដុះបណ្ដាលវគ្គខ្លីៗ</b></h6></td>
                                </tr>
                                <tr>
                                    <td style="text-align:center">ឈ្មោះសាលា/សាកលវិទ្យាល័យ</td>
                                    <td style="text-align:center">ឈ្មោះវគ្គសិក្សា</td>
                                    <td style="text-align:center">ឈ្មោះវគ្គសិក្សា</td>
                                    <td style="text-align:center">កាលបរិច្ឆេទបញ្ចប់</td>
                                </tr>
                                <tr>
                                    <td style="text-align:center;height: 50px;"></td>
                                    <td style="text-align:center"></td>
                                    <td style="text-align:center"></td>
                                    <td style="text-align:center"></td>
                                </tr>
                                <tr>
                                    <td style="text-align:center;height: 50px;"></td>
                                    <td style="text-align:center"></td>
                                    <td style="text-align:center"></td>
                                    <td style="text-align:center"></td>
                                </tr>
                        </table>   
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="17" style="text-align:left"><h6><b>៤ - ភាសាបរទេស</b></h6></th>
                            </tr>
                            <tr>
                                <td colspan="17" style="text-align:left">ចំណេះដឹងផ្នែកភាសាបរទេស, ល្អណាស់( Ex ),    ល្អ ( G ),      មធ្យម( F ),    ខ្សោយ ( P )</td>
                            </tr>
                            <tr>
                                <td rowspan="2"style="text-align:center">ភាសាបរទេស</td>
                                <td colspan="4"style="text-align:center">ការសរសេរ</td>
                                <td colspan="4"style="text-align:center">ការនិយាយ</td>
                                <td colspan="4"style="text-align:center">ការអាន</td>
                                <td colspan="4"style="text-align:center">ការស្ដាប់</td>
                            </tr>
                            <tr>
                                <td style="text-align:center">Ex</td>
                                <td style="text-align:center">G</td>
                                <td style="text-align:center">F</td>
                                <td style="text-align:center">P</td>
                                <td style="text-align:center">Ex</td>
                                <td style="text-align:center">G</td>
                                <td style="text-align:center">F</td>
                                <td style="text-align:center">P</td>
                                <td style="text-align:center">Ex</td>
                                <td style="text-align:center">G</td>
                                <td style="text-align:center">F</td>
                                <td style="text-align:center">P</td>
                                <td style="text-align:center">Ex</td>
                                <td style="text-align:center">G</td>
                                <td style="text-align:center">F</td>
                                <td style="text-align:center">P</td>
                            </tr>
                            <tr>
                                <td style="text-align:center;height: 50px;"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center;height: 50px;"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                            </tr>
                        </table>  
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="4" style="text-align:left"><h6><b>៥ - ប្រវត្ដិនៃការបំរើការងារ</b></h6></th>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align:left">ស្ថាប័ន/ក្រុមហ៊ុនចុងក្រោយ (សូមភ្ជាប់ជាមួយលិខិតបញ្ជាក់អំពីការងារ បើមាន)</td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឈ្មោះក្រុមហ៊ុន</td>
                                <td style="text-align:right;width:350px;"></td>
                                <td style="text-align:right">មុខតំណែង</td>
                                <td style="text-align:right;width:350px;"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">កាលបរិច្ឆេទចាប់ផ្ដើម</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">កាលបរិច្ឆេទចាកចេញ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ប្រាក់ខែចាប់ផ្ដើម</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ប្រាក់ខែចុងក្រោយ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឈ្មោះអ្នកគ្រប់គ្រងផ្ទាល់</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ឈ្មោះអ្នកគ្រប់គ្រងផ្ទាល់</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">មូលហេតុនៃការចាកចេញ</td>
                                <td colspan="4" style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align:left">ស្ថាប័ន/ក្រុមហ៊ុនបន្ទាប់ ទី១ (សូមភ្ជាប់ជាមួយលិខិតបញ្ជាក់អំពីការងារ បើមាន)</td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឈ្មោះក្រុមហ៊ុន</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">មុខតំណែង</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">កាលបរិច្ឆេទចាប់ផ្ដើម</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">កាលបរិច្ឆេទចាកចេញ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ប្រាក់ខែចាប់ផ្ដើម</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ប្រាក់ខែចុងក្រោយ</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឈ្មោះអ្នកគ្រប់គ្រងផ្ទាល់</td>
                                <td style="text-align:right"></td>
                                <td style="text-align:right">ឈ្មោះអ្នកគ្រប់គ្រងផ្ទាល់</td>
                                <td style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">មូលហេតុនៃការចាកចេញ</td>
                                <td colspan="4" style="text-align:right"></td>
                            </tr>
                        </table>
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="2" style="text-align:left"><h6><b>៦ - ពត៌មានផ្សេងៗទៀត</b></h6></th>
                            </tr>
                            <tr>
                                <td style="text-align:left">*តើលោកអ្នកធ្លាប់មានជំងឺធ្ងន់ធ្ងរ ដែរឬទេ? ប្រសិនបើមាន សូមផ្ដល់នូវប្រវត្ដិនៃការព្យាបាល។</td>
                                <td style="text-align:left;width:350px;"><input type="checkbox" name="vehicle2" value="Car"> - មាន <input type="checkbox" name="vehicle2" value="Car"> - ទេ</td>
                            </tr>
                            <tr>
                                <td style="text-align:left">*តើលោកអ្នកធ្លាប់មានជាប់ពិរុទ្ធ ដែរឬទេ? ប្រសិនបើមាន តើជាពិរុទ្ធប្រភេទណា ហើយកើតឡើងនៅពេលណា?</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - មាន <input type="checkbox" name="vehicle2" value="Car"> - ទេ</td>
                            </tr>
                        </table>  
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td style="text-align:left;width:330px;">តើអ្នកដឹងព័ត៌មានពីការជ្រើសរើសនេះតាមរយៈអ្វី?</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> កាសែត <input type="checkbox" name="vehicle2" value="Car" style="margin-left:11px"> ស្នាក់ការសហគ្រិនភាព <input type="checkbox" name="vehicle2" value="Car" style="margin-left:11px"> តាមសាកលវិទ្យាល័យ <input type="checkbox" name="vehicle2" value="Car" style="margin-left:11px"> វេបសាយ <input type="checkbox" name="vehicle2" value="Car" style="margin-left:11px"> មិត្ដភ័ក្ដិ   <input type="checkbox" name="vehicle2" value="Car" style="margin-left:11px"> ផ្សេងៗ..............</td>
                            </tr>
                            <tr>
                                <td style="text-align:left">តើអ្នកអាចធ្វើដំណើរឆ្ងាយដោយម៉ូតូបានឬទេ?</td>
                                <td style="text-align:left"><input type="checkbox" name="vehicle2" value="Car"> - បាន <input type="checkbox" name="vehicle2" value="Car" style="margin-left:20px"> - មិនបាន</td>
                            </tr>
                        </table>     
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="8" style="text-align:left"><h6><b>៧ - អ្នកធានា</b></h6></th>
                            </tr>
                            <tr>
                                <td style="text-align:center;width:80px;">ឈ្មោះ</td>
                                <td style="text-align:center;width:280px;"></td>
                                <td style="text-align:center">អាយុ</td>
                                <td style="text-align:center;width:90px;"></td>
                                <td style="text-align:center">ឈ្មោះប្ដី/ប្រពន្ធ</td>
                                <td style="text-align:center;width:280px;"></td>
                                <td style="text-align:center">អាយុ</td>
                                <td style="text-align:center;width:100px;"></td>
                            </tr> 
                        </table> 
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <td style="text-align:right;width:230px;">មុខងារ/ក្រុមហ៊ុន ឬស្ថាប័ន</td>
                                <td colspan="7" style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">អាស័យដ្ឋានទំនាក់ទំនង</td>
                                <td colspan="7"style="text-align:right"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">លេខទូរស័ព្ទ</td>
                                <td colspan="3" style="text-align:right;width:235px;"></td>
                                <td style="text-align:center">ទំនាក់ទំនងជាមួយអ្នក</td>
                                <td colspan="3" style="text-align:right;width:325px;"></td>
                            </tr> 
                        </table> 
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="4"style="text-align:left"><h6><b>៨. សេចក្ដីបញ្ជាក់អះអាង</b></h6></th>
                            </tr>
                            <tr>
                                <td style="text-align:right;width:190px;">ហត្ថលេខា</td>
                                <td colspan="3"style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:right">ឈ្មោះ</td>
                                <td style="text-align:center;width:325px;"></td>
                                <td style="text-align:right;width:155px;">កាលបរិច្ជេទ</td>
                                <td style="text-align:center;width:440px;"></td>
                            </tr>
                        </table>  
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <tr>
                                <th colspan="6"style="text-align:left">៩- ការណែនាំរបស់បេក្ខជនដាក់ពាក្យ</th>
                            </tr>
                            <tr>
                                <td style="text-align:center;width:70px;">ល.រ</td>
                                <td style="text-align:center;width:240px;">ឈ្មោះ</td>
                                <td style="text-align:center;width:70px;">ភេទ</td>
                                <td style="text-align:center">កំរិតសិក្សា</td>
                                <td style="text-align:center">ជំនាញឯកទេស</td>
                                <td style="text-align:center">លេខទូរស័ព្ទ</td>
                            </tr>
                            <tr>
                                <td style="text-align:center">១</td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center">២</td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center">៣</td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center">៤</td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
                                <td style="text-align:center"></td>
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
