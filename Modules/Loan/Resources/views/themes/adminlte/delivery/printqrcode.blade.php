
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
                                                                <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-left" style="width:80px;height:80px;object-fit:cover;border-radius:50%;margin-top:px;"/>                                        
                                                            @endif
                                                             <div style="float: right; position: absolute; right: 20px;top: 0px;">
                                                                <?php $complete = $delivery->delivery_number; ?>
                                                                {!! QrCode::size(70)->generate($complete); !!}
                                                             </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        {{-- <div class="text-center col-lg-12" style="float: left;margin-top:-30px;font-size:12px">
                                                            <h3>INVOICE : {{ $delivery->delivery_number}} </h3>
                                                        </div> --}}
                                                        <div style="margin-top:-10px;">
                                                            <div class="col-sm-6">
                                                                <div class="text-left" style="font-size:16px;font-weight:bold">
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong>វិក្កយបត្រ : </strong>{{ $delivery->delivery_number }}</div>
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong>ហាង: </strong> {{  $delivery->first_name }} </div>
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong>សេវាដឹក: </strong> 
                                                                        @if ($delivery->currency_id == 1)
                                                                            $ {{$delivery->service_fee}}
                                                                        @else
                                                                            ៛ {{$delivery->service_fee}}
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="text-left">
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong >អ្នកទទួល : </strong>{{ $delivery->destination_phone }}</div>
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong> តំបន់: </strong> {{  $delivery->zone_name_kh }} </div>
                                                                    <div class="m-b-xs font_text" style="font-size:16px;font-weight:bold"><strong> កាលបរិច្ឆេទ: </strong> {{ $delivery->submitted_on_date }}    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-md-12">
                                                                <table  id="data-zone" class="table table-striped font_text"  style="background: ;color: #000;border-top: 1px solid #000; border-bottom: 1px solid #000;font-size:16px;font-weight:bold">
                                                                    <thead style="background-color: ">
                                                                        <tr>
                                                                            <td><strong>ល.រ</strong></td>
                                                                            <td><strong>រាយមុខទំនិញ</strong></td>
                                                                            <td><strong>ចំនួន</strong></td>
                                                                            <td><strong>តម្លៃ</strong></td>
                                                                            <td><strong>សរុប</strong></td>
                                                                        </tr>
                                                                       
                                                                    </thead>
                                                                     <?php 
                                                                        $dataProducts = DB::table('sales') // delivery → sale
                                                                        ->Join("product_sales", "product_sales.sale_id", "sales.id")     // product_sales → same sale
                                                                        ->Join("products", "products.id", "product_sales.product_id")  
                                                                        ->where('sales.id', $delivery->sale_id)
                                                                        ->select('products.name_khr',
                                                                                'product_sales.qty',
                                                                                'product_sales.net_unit_price')->get();
                                                                                $i=1;
                                                                                $total_qty=0;
                                                                                $total_unitprice=0;
                                                                                $total_Amount=0;
                                                                        
                                                                        ?>
                                                                    @if(!empty($dataProducts))
                                                                    <tbody>
                                                                        @foreach($dataProducts as $item)
                                                                        <?php 
                                                                            $total_qty=$total_qty + $item->qty;
                                                                            $total_unitprice=$total_unitprice + $item->net_unit_price;
                                                                            $total_Amount=$total_Amount + ($item->qty * $item->net_unit_price);
                                                                        
                                                                        ?>
                                                                        <tr style="padding: 8px 0;">
                                                                            <td style="padding: 0px 0px;">{{ $i++ }}</td>
                                                                            <td style="padding: 0px 0px;">{{ $item->name_khr }}</td>
                                                                            <td style="padding: 0px 0px;">{{ number_format($item->qty, 0) }}</td>
                                                                            <td style="padding: 0px 0px;">$ {{ number_format($item->net_unit_price, 2) }}</td>
                                                                            <td style="padding: 0px 0px;">$ {{ number_format($item->qty * $item->net_unit_price, 2) }}</td>
                                                                        </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                    <tfoot >
                                                                        <tr>
                                                                            <td colspan="5" style="border-top: 1px solid #000; "></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="2"><strong>សរុបទំនិញ</strong></td>
                                                                            <td><strong>{{$total_qty}}</strong></td>
                                                                            <td><strong>$ {{number_format($total_unitprice,2)}}</strong></td>
                                                                            <td><strong>$ {{number_format($total_Amount,2)}}</strong></td>
                                                                        </tr>

                                                                    </tfoot>
                                                                    @endif
                                                                </table>
                                                               
                                                            </div>
                                                            {{-- <div class="text-center col-lg-12" >
                                                                <h3 style="font-size:10px;text-align:left"> {{ $delivery->notes}} </h3>
                                                            </div> --}}
                                                            <div class="col-md-12">
                                                                <table id="data-zone" class="table table-striped text-right font_text"  style="background: #d8dbe0;color: #000;font-weight: bold;border: 1px solid #000;margin-top: 10px;font-size:16px;font-weight:bold">
                                                                    <thead style="background-color: #d8dbe0">
                                                                        <tr>
                                                                           
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td> តម្លៃសរុប </td>
                                                                            <td>:</td>
                                                                            <td>$
                                                                                @if (!empty($delivery->cod_usd))
                                                                                    {{ number_format($delivery->cod_usd) }}
                                                                                @else
                                                                                
                                                                                @endif
                                                                                
                                                                            <div style="border-top: 1px solid #000">
                                                                                <?php 
                                                                                  $total_fee = $delivery->service_fee * 4000;
                                                                                    ?>
                                                                                ៛
                                                                                @if (!empty($delivery->cod_khr))
                                                                                    {{ number_format($delivery->cod_khr) }}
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

