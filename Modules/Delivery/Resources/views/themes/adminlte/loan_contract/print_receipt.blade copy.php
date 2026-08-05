

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;
            font-size:14px !important;
            width: 21cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @media print {
        footer {page-break-after: always;}
        }
        @page {
            size: A4;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;
            padding:5px;
            }
            @media print {
            html, body {
                width: 21cm !important;
                height: auto;                 
                }
            /* ... the rest of the rules ... */
            }           
    </style>
</head>

<body class="c-app">
<page size="A4" style="padding:10px;">
    <div class="container-fluid" id="printThisDivIdOnButtonClick">
        <div class="row  justify-content-center">

            <div class="col-12">
                <div class="card">

                    <div class="card-body">
                        <?php 
                            $provinces = DB::table("provinces")->where('province_id',$loan->client->province_id)->first();
                            $districts = DB::table("districts")->where('district_id',$loan->client->district_id)->first();
                            $communes = DB::table("communes")->where('commune_id',$loan->client->commune_id)->first();
                            $villages = DB::table("villages")->where('village_id',$loan->client->village_id)->first();
                        ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="white-bg ibox-content" style="border:none !important; padding-top: 0px !important;">
                                   
                                    <div class="row">
                                        <div class="col-sm-12 logo">
                                            <div class="row re">
                                                <div class="col-sm-6">
                                                    <div class="text-right" style="padding-right: 25px;">
                                                        <img src="{{ asset('uploads/'.$company_logo) }}" alt="logo" style="width:10%"/>
                                                        <h3 class="text-center">គុណភាពរីកចំរើនជានិរន្ត៍</h3>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="text-left">
                                                        <h1 style="font-family:Moul">{{$company_name}}</h1>
                                                        <!-- <h2 style="margin-top: 0px">KHUNPHEAP PAWN SHOP CO., LTD.</h2> -->
                                                        <p>{{ $villages->name_kh }} {{ $communes->name_kh }} {{ $districts->name_kh }} {{  $provinces->name_kh }}</p>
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
                                                <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $contract->contract_no }}</div>
                                                <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> {{ $loan->client->first_name }} {{ $loan->client->last_name }}</div>
                                                <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
                                                <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> {{ number_format($loan->disbursement_charges,2) }} រៀល</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"  style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  number_format($loan->principal,2) }}</div>
                                                <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  number_format($loan->principal,2) }} </div>
                                                <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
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
                                                        <p>{{ $villages->name_kh }} {{ $communes->name_kh }} {{ $districts->name_kh }} {{  $provinces->name_kh }}</p>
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
                                                <div class="m-b-xs"><strong>លេខកិច្ចសន្យា : </strong> {{ $contract->contract_no }}</div>
                                                <div class="m-b-xs"><strong>ឈ្មោះអតិថិជន : </strong> {{ $loan->client->first_name }} {{ $loan->client->last_name }}</div>
                                                <div class="m-b-xs"><strong>ថ្ងៃកម្ចីរប្រាក់ : </strong> {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
                                                <div class="m-b-xs"><strong>សេវារដ្ឋបាល : </strong> {{ number_format($loan->disbursement_charges,2) }} រៀល</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"  style="width: 50%">
                                            <div class="text-left">
                                                <div class="m-b-xs"><strong>ទឹកប្រាក់ដែលឲ្យកម្ចីរ : </strong> {{  number_format($loan->principal,2) }}</div>
                                                <div class="m-b-xs"><strong>ចំនួនទឹកប្រាក់ដែលទទួលបាន : </strong> {{  number_format($loan->principal,2) }} </div>
                                                <div class="m-b-xs"><strong>កាលបរិច្ឆេទនៃការបើកប្រាក់់ : </strong>  {{ date('d-m-Y', strtotime($loan->disbursed_on_date)) }}</div>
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
</page>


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

