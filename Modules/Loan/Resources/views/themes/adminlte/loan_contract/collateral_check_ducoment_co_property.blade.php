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

        .main-border{
            width:100%;
            height: 323px;
            
        }
        .main-border .main-left{
            width:70%;
            height:100%;
            float:left;
        }
        .main-border .main-right{
            width:29.5%;
            height:304px;
            float:right;
            border:1px solid black;

        }
        .main-border .main-left .sub-top{
            width:100%;
            height: 150px;
            border:1px solid black;
        }
        .main-border .main-left  .sub-buttom{
            width:100%;
            height: 300px;
            margin-top:4.5px;
        }
        .main-border .main-left  .sub-border{
            width:32.8%;
            height:150px;
            float:left;
            border:1px solid black;
        }
        .main-border h5{
            font-weight: 900;
            font-size: 18px;
        }
        .sub-buttom .sub-border .the{
            border-left: 1px solid blue;
            height: 68%;
            margin-left: 86px;
        }
        .sub-buttom .sub-border .why{
            border-bottom:1px solid blue;
        }
        .sub-buttom .sub-border .why p{
            font-weight: 900;
            font-size: 16px;
            padding-top: 10px;
            text-align: center;
        }
        .text {
            border:1px solid black;
        }
        table tr td{ vertical-align: top;}
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:16px !important;
            width: 27cm;           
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
            font-size:16px !important; 
            background: white;
            }
            @media print {
            html, body {
                width: 29.7cm;
                height: 21cm;
                font-family: Battambang,'Roboto','Moul' sans-serif !important;
                font-size:16px !important;
                margin-top:10px;
                padding:5px;     
                background: white;   
                }
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:16px;font-weight:bold;
            }      
            
            body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:16px !important;
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
            margin: 0 auto;
        }
        thead{text-align: center;}
        .decription tr > th{ text-align: center;}
        .decription tr > th,
        .decription tr > td{padding: 5px; font-size: 16px;}
        .table-bordered-food td, .table-bordered-food th{border: 0px !important;}
        .bold_text_c{
                float: left;
                padding-right: 10px;
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:15px;font-weight:bold;
                font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;
            }   
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px;">
            <table style="width:100%; padding-right:10px">
                <tr>
                    <td>
                            <tr>
                                <table style="width: 100%;">
                                    <tr>
                                        <td>
                                            <p style="margin-top: 18px;text-align:center;font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:22px;">
                                                <span style="padding-left:110px;">ទម្រង់ត្រួតពិនិត្យសំណុំឯកសារឥណទាន</span>
                                                </br>
                                                <span style="padding-left:110px;">(Document Check-List)</span>
                                                <br/>
                                                <span style="padding-left:110px;">🙞🙞🙞🟔🙜🙜🙜</span>

                                                <br/>
                                            </p>      
                                    
                                        </td>                                        
                                    </tr>
                                    <tr>
                                        <td>
                                            <div style="float:right;margin-top:-75px;text-justify: inter-word;font-size:11.9px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                លេខសម្គាល់អតិថិជនៈ............................<br>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                <td colspan="2">
                                   
                                    <table style="width:100%;margin-top:5px">
                                        <tr style="font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td>
                                                <p style="margin-left:80px">មន្រ្តីឥណទាន ត្រូវប្រើប្រាស់ទម្រង់ត្រួតពិនិត្យសំណុំឯកសារឥណទាន នៅមុនពេលបញ្ចេញឥណទាន ឬក្នុងកំឡុងបញ្ចេញឥណទាន ដើម្បីធានាថា </p>
                                                <p style="margin-left:40px">រាល់ការប្រើប្រាស់ទម្រង់គំរូឥណទាន បានត្រឹមត្រូវស្របតាមលក្ខខណ្ឌឥណទាន និងមានឯកសារផ្សេងៗ ភ្ជាប់មកជាមួយ គ្រប់គ្រាន់តាមលក្ខខណ្ឌកំណត់។  </p>
                                                <p style="margin-left:80px">មន្រ្តីឥណទាន <span><b>ត្រូវគូសសញ្ញា “&#x2713;” ក្នុងប្រអប់ “កំណត់សំគាល់”</b></span>ចំពោះទម្រង់គំរូឥណទាន និងឯកសារផ្សេងៗ ដែលមានភ្ជាប់មកជាមួយនៅក្នុងសំណុំ </p>
                                                <p style="margin-left:40px">ឯកសារឥណទាន ក្នុងតារាងខាងក្រោមនេះ ៖</p>


                                            </td>
                                        </tr>
                                    </table>
                                    <br/>
                                    <table style="margin-top:-20px;border:1px solid black;margin-left:80px;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <thead>
                                            <th style="border:1px solid black;padding:5px 10px;text-align:center;">ល.រ</th>
                                            <th style="border:1px solid black;padding:5px 10px;text-align:center">បរិយាយ</th>
                                            <th style="border:1px solid black;padding:5px 10px;text-align:center">កំណត់សំគាល់</th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">១</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-01_សម្រង់ព័ត៌មានអតិថិជនខ្ចីប្រាក់</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">

                                                    <input value="1" type="checkbox" style="margin-top:2px;">

                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">២</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-02_កិច្ចសន្យាខ្ចីបរិភោគ</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">

                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">៣</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-03_កិច្ចសន្យាដាក់បញ្ចាំ </td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">៤</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-04_ពាក្យស្នើសុំរក្សាទុកឯកសារកម្មសិទ្ធ (ករណីមានទ្រព្យដាក់ធានា ជាប្លង់ដី-ផ្ទះ) </td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">៥</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-05_បង្កាន់ដៃតម្កល់ទ្រព្យ /  ទ្រព្យធានា</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">៦</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-06_លិខិតបញ្ជាក់កម្មសិទ្ធិលើចលនទ្រព្យ (ម៉ូតូ/ឡាន) (ប្រើប្រាស់ក្នុងការករណីកាតគ្រីម៉ូតូ/ឡាន </br> ដែលដាក់ធានា មិនទាន់បានផ្ទេរឈ្មោះកម្មសិទ្ធិ ឬមិនមានកិច្ចសន្យាទិញ-លក់ លើកលែង</br> ករណីការដាក់ធានាជំនួស)</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">៧</td>
                                                <td style="border:1px solid black;padding:5px 10px;">ARO_LF-07_ ទម្រង់ត្រួតពិនិត្យសំណុំឯកសារឥណទាន</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="1" style="padding:5px 10px;">ឯកសារផ្សេងៗ ៖</td>
                                                
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center"></td>
                                                <td style="border:1px solid black;padding:5px 10px;">- អត្តសញ្ញាណប័ណ្ណ</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center"></td>
                                                <td style="border:1px solid black;padding:5px 10px;">- សៀវភៅគ្រួសារ </td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center"></td>
                                                <td style="border:1px solid black;padding:5px 10px;">- សៀវភៅស្នាក់នៅ</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center"></td>
                                                <td style="border:1px solid black;padding:5px 10px;">- ផ្សេងៗ ................................................................................................</td>
                                                <td style="border:1px solid black;padding:5px 10px;text-align:center">
                                                    <input value="1" type="checkbox" style="margin-top:2px;">
                                                </td>
                                            </tr>
                                            
                                        </tbody>
                                    </table> 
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
        // window.print();
    })();
</script>
</html>
