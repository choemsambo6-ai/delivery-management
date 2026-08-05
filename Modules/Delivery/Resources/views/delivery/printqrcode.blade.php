
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
         @import url('https://fonts.googleapis.com/css2?family=Battambang&family=Roboto&display=swap');
           body {
                font-family: 'Battambang', Roboto !important;
                margin: 0;
                padding: 0;
            }

            table {
                width: 100%;
                margin: 0;
                font-size: 13px;
            }

            h2, h3 { margin: 0 }

            .text-center { text-align: center }
            .text-right { text-align: right }

            .col-md-6, .col-sm-6 {
                font-size: 13px;
                overflow-wrap: break-word;
            }

            .col-sm-6 { width: 50%; float: left; }

            #printThisDivIdOnButtonClick {
                width: 85mm;      /* label width */
                height: 100mm;     /* label height */
                margin: 0 auto;
                background: #fff;
                border-radius: 5px;
                font-size: 13px;
                padding: 5px;
            }

            @media print {
                @page {
                    size: 85mm 100mm;   /* exact label size */
                    margin: 0;         /* remove printer default margins */
                }
                html, body {
                    width: 85mm;
                    height: 100mm;
                    margin: 0;
                    padding: 0;
                    font-size: 13px;
                }
                #printThisDivIdOnButtonClick {
                    width: 85mm;
                    height: 100mm;
                    margin: 0 auto;
                    padding: 5px;
                    background: #fff;
                    border-radius: 5px;
                }
            }
            .table > thead > tr > th,
            .table > tbody > tr > th,
            .table > tfoot > tr > th,
            .table > thead > tr > td, .table > tbody > tr > td,
                .table > tfoot > tr > td{ border: 0px !important; }
              .col-lg-12{
                  width: 100%;
              }
              .re,
              .col-sm-12{
                  width: 100%;
                  float: left;
              }
     </style>


</head>

<body class="c-app">
    <div class="container-fluid" id="printThisDivIdOnButtonClick">
        <div class="row  justify-content-center">
            <div class="col-12">
                <div class="card">
                @foreach($data as $delivery)
                    <div class="card-body">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="white-bg ibox-content" style="border:none !important; padding-top: 0px !important;">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table" style="position: relative;">
                                                <tr>
                                                    <td>
                                                        <div>
                                                            @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                                                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" width=85px  style="margin-top: 50px; margin-right: 18px; "/>                                        
                                                            @endif
                                                             <div style="float: right; position: absolute; right: 0;top: 50px; padding-right:12px">
                                                                <?php $complete = $delivery->id.'-complete'; ?>
                                                                {!! QrCode::size(80)->generate($complete); !!}
                                                             </div>
                                    
                                                        </div>
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="text-center col-lg-12" style="float: left;margin-top:-20px">
                                                            <h3>INVOICE : {{ $delivery->delivery_number}} </h3>
                                                            <hr style="border-color: #333; border-bottom: 1px solid #333; margin: 0px 0px;">
                                                        </div>

                                                        <div class="row re">
                                                            <div class="col-sm-6">
                                                                <div class="text-left">
                                                                    <div class="m-b-xs"><strong>អ្នកផ្ញើ : </strong> {{  $delivery->mobile }} </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="text-right">
                                                                    <?php
                                                                // $deliveryName = strtoupper(str_replace(' ', '_', $employee->first_name_en.$employee->last_name_en));
                                                                    ?>
                                                                    <div class="m-b-xs"><strong> អតិថិជន: </strong> {{  $delivery->firt_name }} </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <hr style="border-color: #333; margin: 0px;">
                                                            </div>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-md-6" style="border-right: 1px solid #000; width: 49%; float: left;">
                                                                <table id="data-zone" class="table table-striped text-right">
                                                                    <thead>
                                                                        <tr>
                                                                            <th> អ្នកទទួល</th>
                                                                            <td>:</td>
                                                                            <td>{{ $delivery->destination_phone }}</td>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr>
                                                                            <th>តំបន់ </th>
                                                                            <td>:</td>
                                                                            <td> {{ $delivery->zone_name_kh }}    
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>

                                                                </table>

                                                            </div>
                                                            <div class="col-md-6" style="width: 50%; float: left;">
                                                                <table id="data-zone" class="table table-striped text-right">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>តម្លៃឥវ៉ាន់</th>
                                                                            <td>:</td>
                                                                            <td> @if ($delivery->currency_id == 1)
                                                                                    $
                                                                                @else
                                                                                    ៛
                                                                                @endif
                                                                                @if($delivery->service_fee_type=="fee_client")
                                                                                {{ number_format($delivery->cod+$delivery->service_fee,$delivery->decimals) }}
                                                                                @else
                                                                                 {{ number_format($delivery->cod,$delivery->decimals) }}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                        <tr>
                                                                            <th>កាលបរិច្ឆេទ</th>
                                                                            <td>:</td>
                                                                            <td>
                                                                            {{ $delivery->submitted_on_date }}    

                                                                            </td>
                                                                        </tr>


                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                             
                                                            <div class="text-center col-lg-12" >
                                                                <h3 style="font-size:10px;text-align:left"> {{ $delivery->notes}} </h3>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <table id="data-zone" class="table table-striped text-right"  style="background: #d8dbe0;color: #000;font-weight: bold;border: 1px solid #000;margin-top: 10px;">
                                                                    <thead style="background-color: #d8dbe0">
                                                                        <tr>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td>ក្រុមហ៊ុនមិនទទួលបញ្ញើដែលច្បាប់ហាមឃាត់</td>

                                                                            <td> តម្លៃសរុប </td>
                                                                            <td>:</td>
                                                                            <td>$
                                                                                @if ($delivery->currency_id == 1)
                                                                                    {{ number_format($delivery->cod,$delivery->decimals) }}
                                                                                @else
                                                                                
                                                                                @endif
                                                                                
                                                                            <div style="border-top: 1px solid #000">
                                                                                ៛
                                                                                @if ($delivery->currency_id == 2)
                                                                                    {{ number_format($delivery->cod,$delivery->decimals) }}
                                                                                @else
                                                                                
                                                                                @endif
                                                                            </div>
                                                                            </td>
                                                                        </tr>
                                                                       
                                                                    </thead>
                                                                </table>
                                                               
                                                            </div>
                                                            {{-- <div class="col-md-12">
                                                                <table id="data-zone" class="table table-striped text-left" style="display: none">
                                                                    <thead>
                                                                        <tr>
                                                                            <td rowspan="10">
                                                                                <?php $get_product = $delivery->id.'-get_product'; ?>
                                                                                {!! QrCode::size(80)->generate($get_product); !!}
                                                                                <div>ស្កែនយកអីវ៉ាន់ </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="vertical-align: top">
                                                                            <td>
                                                                                
                                                                            </td>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                                 
                                                            </div> --}}


                                                        </div>

                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            </div>

        </div>
    </div>



</body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">
   
//     $(document).ready(function () {
//     let deliveryIds = @json($data->pluck('id'));

//     $("#printBtn").on("click", function () {
//         // Open print dialog
//         window.print();

//         // After printing
//         $(window).one("afterprint", function () {
//             // Call AJAX to update status
//             $.ajax({
//                 url: "{{ url('delivery/update_print_status') }}",
//                 type: "POST",
//                 data: {
//                     _token: "{{ csrf_token() }}",
//                     ids: deliveryIds
//                 },
//                 success: function (res) {
//                     console.log("Status updated:", res);
//                     // Redirect after success
//                     window.location.href = "{{ url('delivery') }}";
//                 },
//                 error: function (err) {
//                     console.error("Failed to update status", err);
//                 }
//             });
//         });
//     });
// });
$(document).ready(function() {
    window.print();
     window.onafterprint = function() {
        // Go back to previous page
        window.location.replace("{{ route('delivery.list_print_qrcode') }}");
       // window.location.href = "{{ route('delivery.list_print_qrcode') }}";
        // OR: window.location.href = "{{ url()->previous() }}";
    };
});

</script>

    </html>

