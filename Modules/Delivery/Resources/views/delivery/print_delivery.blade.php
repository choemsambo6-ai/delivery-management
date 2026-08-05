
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
           
              .col-lg-12{
                  width: 100%;
              }
              .re,
              .col-sm-12{
                  width: 100%;
                  float: left;
              }
             .font_text{
                font-size: 11px;
                
              }
              
     </style>
</head>
<?php 
use Illuminate\Support\Facades\DB;
?>

<body class="c-app">
    @foreach($data as $delivery)
    <div class="container-fluid" id="printThisDivIdOnButtonClick">
        <div class="row  justify-content-center">
            <div class="col-12">
                <div class="card">
           
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="white-bg ibox-content" style="border:none !important; padding-top: 0px !important;">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table" style="position: relative;">
                                                <tr>
                                                    <td>
                                                        <div style="display: flex; align-items: center;">
                                                            {{-- Logo --}}
                                                            @if(!empty($logo = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_logo')->first()->setting_value))
                                                                <img src="{{ asset('uploads/'.$logo) }}" 
                                                                    alt="logo" 
                                                                    width="80px" 
                                                                    style="border-radius: 50%; object-fit: cover; margin-right: 15px;" />
                                                            @endif

                                                            {{-- Address + Phone --}}
                                                            <div style="display: flex; flex-direction: column; line-height: 1.4;">
                                                                
                                                                @if(!empty($company_name = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_name')->first()->setting_value))
                                                                    <p style="margin: 0; font-size: 14px;text-align:center">
                                                                        <strong></strong> {{ $company_name }}
                                                                    </p>
                                                                @endif
                                                                @if(!empty($company_address = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_address')->first()->setting_value))
                                                                    <p style="margin: 0; font-size: 14px;">
                                                                        <strong></strong> {{ $company_address }}
                                                                    </p>
                                                                @endif

                                                                @if(!empty($company_phone = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_phone')->first()->setting_value))
                                                                    <p style="margin: 0; font-size: 14px;">
                                                                        <strong>+855 :</strong> {{ $company_phone }}
                                                                    </p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>


                                                </tr>
                                                <tr>
                                                   
                                                    <td style="border-top: 2px solid #000; border-bottom: 1px solid #000;">
                                                        <div style="margin-top:10px;">
                                                            <div class="col-sm-6">
                                                                <div class="text-left" style="font-size:14px;font-weight:bold">
                                                                   <div class="m-b-xs font_text" style="font-size:14px;font-weight:bold"><strong>ហាង : </strong> {{  $delivery->client_name }} </div>
                                                                   <div class="m-b-xs font_text" style="font-size:14px;font-weight:bold"><strong >អ្នកទទួល : </strong>{{ $delivery->destination_phone }}</div>
                                                                    <div class="m-b-xs font_text" style="font-size:14px;font-weight:bold"><strong> កាលបរិច្ឆេទ : </strong> {{ $delivery->submitted_on_date }}    </div>
                                                                   
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="text-left">
                                                                    <div style="margin-left:80px">
                                                                        <?php $complete = $delivery->id; ?>
                                                                        {!! QrCode::size(70)->generate('DO'.$complete); !!}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-md-12">
                                                                <table  id="data-zone" class="table table-striped font_text"  style="background: ;color: #000;border-top: 1px solid #000; border-bottom: 1px solid #000;font-size:14px;font-weight:bold">
                                                                    <thead style="background-color: ">
                                                                        <tr>
                                                                            <td><strong>វិក្កយបត្រ</strong></td>
                                                                            <td><strong>ទីតាំង</strong></td>
                                                                            <td><strong>តម្លៃ</strong></td>
                                                                           
                                                                        </tr>
                                                                       
                                                                    </thead>
                                                                        <tr>
                                                                            <td>{{ $delivery->delivery_number }}</td>
                                                                            <td>{{  $delivery->zone_name }}</td>
                                                                            <td>@if($delivery->currency_id == 1) 
                                                                                $ {{ number_format($delivery->cod,2) }}
                                                                                 @else
                                                                                ៛ {{ number_format($delivery->cod,0) }}
                                                                                 @endif 
                                                                            </td>
                                                                            
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <table id="data-zone" class="table table-striped text-right font_text"  style="background: #d8dbe0;color: #000;font-weight: bold;border: 1px solid #000;margin-top: 10px;font-size:14px;font-weight:bold">
                                                                    <thead style="background-color: #d8dbe0">
                                                                        <tr>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td> តម្លៃសរុប </td>
                                                                            <td>:</td>
                                                                            <td>$
                                                                                @if ($delivery->currency_id == 1)
                                                                                    {{ number_format($delivery->cod,2) }}
                                                                                @else

                                                                                @endif
                                                                                
                                                                            <div style="border-top: 1px solid #000">
                                                                                    <?php 
                                                                                        $total_fee = $delivery->service_fee * 4000;
                                                                                        
                                                                                    ?> ៛
                                                                                    @if ($delivery->currency_id == 2)
                                                                                 
                                                                                        {{ number_format($delivery->cod,0) }}
                                                                                    @else
                                                                                    @endif
                                                                            </div>
                                                                            </td>
                                                                        </tr>
                                                                       
                                                                    </thead>
                                                                </table>
                                                               
                                                            </div>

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
              
                </div>
            </div>

        </div>
    </div>
    @endforeach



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

