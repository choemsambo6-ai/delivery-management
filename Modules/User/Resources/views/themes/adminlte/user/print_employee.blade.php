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
        .center{
            margin-left: 60px;

            font-size:23px;
            white-space:nowrap;
        }
        .center1{
            margin-left: 100px;
        
            font-size:23px;
            white-space:nowrap;
        }

        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:18px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin-top:20px;
          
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
            /* ... the rest of the rules ... */
            }   
            .bold_text {
                font-family: 'Battambang', 'Roboto', sans-serif !important;font-size:18px;font-weight:bold;
            }        
    </style>
    </head>
    <body>
        <page size="A4" style="padding:10px; margin-top:188px;" >
        <table style="width:100%;">
                    <tr>
                        
                        <td >
                            <p>
                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                <img src="{{ asset('uploads/'.$logo) }}" 
                                    alt="logo" 
                                    class="text-center" 
                                    style="width:120px; height:120px; margin-left:75px; border-radius:50%; object-fit:cover;"/>
                            @endif
                        </p>
                    
                            
                        </td> 
                    </tr>
              
            </table>
            <br/>  
            <table style="width:100%;margin-top:-88px;">
                <tr>
                    <td>
                        <p style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:25px !important;">
                            សំណើសុំតែងតាំង
                            </span>
                        </p>
                        <br/>
                        <p class="center" >
                                ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ.....................................................................មានតួនាទីជា:....................................................................<br>
                                ស្នើសុំតែងតាំងបុគ្គលិកឈ្មោះ...............................................................................................................................................<br>
                                ដែលមានតួនាទីបច្ចុប្បន្នៈ..............................................................នាយកដ្ឋាន/សាខាៈ...........................................................<br>
                                តួនាទីថ្មីៈ....................................................................................នាយកដ្ឋាន/សាខាៈ...........................................................<br>
                                ប្រាក់បៀរវត្សរ៍គោលបច្ចុប្បន្នៈ.......................................................ប្រាក់បៀរវត្សថ្មីៈ.................................................................<br>
                                មានប្រសិទ្ធិភាពចាប់ពីថ្ងៃទីៈ.................................................................................................................................................<br>
                                មូលហេតុនៃការស្នើសុំតែងតាំងៈ...........................................................................................................................................<br>
                        </p>
                            <br>

                        <p class="center">
                            មូលហេតុនៃការស្នើសុំបុគ្គលិកៈ............................................<span style="margin-left:50px;">អនុម័តដោយ</span><br>
                            កាលបរិច្ឆេទៈ.....................................................................<span style="margin-left:50px;">លោកប្រធាននាយិកាប្រតិបត្ដិ</span>.............................................<br>
                            <span style="margin-left:515px;">កាលបរិច្ឆេទៈ..................................................................</span><br>
                        </p>
                        <br>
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
