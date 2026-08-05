

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Battambang&family=Roboto&display=swap');
            body{
                font-family: 'Battambang', Roboto !important;
                width: 100%;
                margin: 0 auto;
            }
            table{
                width: 100%;
                margin: 0px;
                font-size: 12px;
            }
            h2,
            h3{margin: 0px}
            .text-center{text-align: center}
            .text-right{text-align: right}

            .col-md-6{
                font-size: 12px;
                overflow-wrap: break-word;
            }
            .col-sm-6{    
                float: left;
                overflow-wrap: break-word;}
               
         #printThisDivIdOnButtonClick {
                     width: 595px;
                    height: 842px;
                    margin: 0 auto !important;
                    background: #fff;
                    border-radius: 10px !important;
                    font-size: 12px;
                }
            @media print {
                html, body {
                    margin: 0px 0px 10mm 0 !important;
                    padding: 0px !important;
                    font-size: 12px;
                }
                #printThisDivIdOnButtonClick {
                    width: 595px;
                    height: 842px;
                    margin: 0 auto !important;
                    padding: 0px 15px 30px 15px !important;
                    background: #fff;
                    border-radius: 10px !important;
                    padding-top: 105px !important;
                }
                .salary{background-color: red;}
              }


            .table > thead > tr > th,
            .table > tbody > tr > th,
            .table > tfoot > tr > th,
            .table > thead > tr > td, .table > tbody > tr > td,
                .table > tfoot > tr > td{ border: 0px !important;}
              .col-lg-12{
                  width: 100%;
              }
              .re,
              .col-sm-12{
                  width: 100%;
                  float: left;
              }
              .logo{
                  text-align: center;
              }
              h1{
                  margin-bottom: 0px;
              }
     </style>


</head>

<body class="c-app">

    <div class="container-fluid" id="printThisDivIdOnButtonClick">
        <div class="row  justify-content-center">

            <div class="col-12">
                <div class="card">

                    <div class="card-body">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="white-bg ibox-content" style="border:none !important; padding-top: 0px !important;">
                                   
                                    <div class="row">
                                        <div class="col-sm-12 logo">
                                            <div class="row re">
                                                <div class="col-sm-6">
                                                    <div class="text-right" style="padding-right: 25px;">
                                                        <img src="{{ asset('uploads/'.$company_logo) }}" alt="logo" width="100px"/>
                                                        <h3 class="text-center">គុណភាពរីកចំរើនជានិរន្ត៍</h3>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="text-left">
                                                        <h1 style="font-family:Moul">{{$company_name}}</h1>
                                                        <h2 style="margin-top: 0px">KHUNPHEAP PAWN SHOP CO., LTD.</h2>
                                                        <p>ភូមិដំរីជាន់ខ្លា សង្កាត់ដំរីជាន់ខ្លា ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ</p>
                                                    </div>
                                                </div>
                                            </div>
                                          
                                            
                                        </div>
                                    </div>


                                    <div class="text-center col-lg-12"  style="padding: 15px 0px;">
                                        <h2 style="font-family:Moul">ប័ណ្ណបើកប្រាក់កម្ចីរ</h2>
                                    </div>

                                    <div class="row re">
                                        <div class="col-sm-6" style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $payment_detail->receipt }}</div>
                                                <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> ញ៉ែម ណានា</div>
                                                <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ $payment_detail->created_at->format('F d Y') }}</div>
                                                <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> 25000 រៀល</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"  style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  $loan_transaction_je->amount }}</div>
                                                <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  $loan_transaction_je->amount }} </div>
                                                <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong>  {{  $loan_transaction_je->submitted_on }}</div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="row re" style="padding-top: 50px">
                                        <div class="col-sm-6" style="width: 50%">
                                            <div class="text-center">
                                                <h2>ប្រធានសាខា</h2>

                                                <div style="padding-top: 60px">ហត្ថលេខា</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"  style="width: 50%">
                                            <div class="text-center">
                                                <h2>ប្រធានគណេយ្យករ</h2>
                                                
                                                <div style="padding-top: 60px">ហត្ថលេខា</div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row re" style="padding-top: 90px; padding-bottom: 30px">
                                        <div class="col-sm-12">
                                            <hr style="border-color: #333; margin: 0px;">
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-sm-12 logo">
                                            <div class="row re">
                                                <div class="col-sm-6">
                                                    <div class="text-right" style="padding-right: 25px;">
                                                        <img src="{{ asset('uploads/'.$company_logo) }}" alt="logo" width="100px"/>
                                                        <h3 class="text-center">គុណភាពរីកចំរើនជានិរន្ត៍</h3>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="text-left">
                                                        <h1 style="font-family:Moul">{{$company_name}}</h1>
                                                        <h2 style="margin-top: 0px">KHUNPHEAP PAWN SHOP CO., LTD.</h2>
                                                        <p>ភូមិដំរីជាន់ខ្លា សង្កាត់ដំរីជាន់ខ្លា ក្រុងស្ទឹងសែន ខេត្តកំពង់ធំ</p>
                                                    </div>
                                                </div>
                                            </div>
                                          
                                            
                                        </div>
                                    </div>


                                    <div class="text-center col-lg-12" style="padding: 15px 0px;">
                                        <h2 style="font-family:Moul">ប័ណ្ណទទួលប្រាក់កម្ចីរ</h2>
                                    </div>

                                    <div class="row re">
                                        <div class="col-sm-6" style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $payment_detail->receipt }}</div>
                                                <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> ញ៉ែម ណានា</div>
                                                <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ $payment_detail->created_at->format('F d Y') }}</div>
                                                <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> 25000 រៀល</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"  style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  $loan_transaction_je->amount }}</div>
                                                <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  $loan_transaction_je->amount }} </div>
                                                <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong>  {{  $loan_transaction_je->submitted_on }}</div>
                                            </div>
                                        </div>
                                    </div>





                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>

        </div>
    </div>



</body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
    
        $( document ).ready(function() {

            window.print();
            window.onafterprint = function() {
            history.go(-1);
            window.history.back();
            };
            
            });
    </script>

    </html>

