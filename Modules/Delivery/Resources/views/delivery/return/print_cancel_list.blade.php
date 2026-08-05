@extends('core::layouts.master')

@section('title')
    {{ trans_choice('loan::general.print_delivery', 1) }}
@endsection

@section('content')
    <section class="content" id="app">
        <div class="container-fluid" id="printThisDivIdOnButtonClick">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="ibox-content d-none" style="border: none; padding: 0;">
                                <div class="row mb-3">
                                    <div class="col-12 position-relative text-center d-flex justify-content-between">
                                        <div>
                                            <img class="image mt-3"
                                                src="https://imgs.search.brave.com/cbhC-M_qsPEeA4fAJbbUHVCFJm4jCMKFndwtmeKKGvM/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pLnBp/bmltZy5jb20vb3Jp/Z2luYWxzL2U1LzJi/LzY1L2U1MmI2NWY5/Y2U3YWEyM2U3MjA0/MzczZGE3YjYyM2Qx/LmpwZw"
                                                width="160px" alt="Company Logo">
                                        </div>
                                        <div style="position: absolute; right: 0; top: 10px;">
                                            {!! QrCode::size(85)->generate($delivery->id . '-complete') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-3 d-none">
                                <p>{{ \Carbon\Carbon::parse($delivery->created_at)->format('d/M/Y g:i:s A') }}</p>
                                <p>អត្រាប្តូរប្រាក់: 4000៛</p>
                            </div>
                            <div class="d-none">
                                <p>លេខបុង: {{ $delivery->client_code }}</p>
                            </div>
                            <p style="border: 1px solid black; display: none;"></p>
                            <div class="mb-2 d-none">
                                <h5 class="fw-bold">អ្នកទទួល</h5>
                                <p><strong>លេខទូរស័ព្ទ:</strong> {{ $delivery->destination_phone }}</p>
                                <p><strong>ទីតាំង:</strong> {{ $delivery->zone_name }}</p>
                                <p><strong>ចំណាំ:</strong> {{ $delivery->notes ?? 'N/A' }}</p>
                                <hr>
                            </div>

                            <div class="mb-2">
                                <h5 class="fw-buld">អ្នកផ្ញើ</h5>
                                <p><strong>លេខទូរស័ព្ទ:</strong> {{ $delivery->mobile }}</p>
                                <p><strong>ឈ្មោះអតិថិជន:</strong> {{ $delivery->client_name }}</p>
                                <hr>
                            </div>

                            <div class="row d-flex justify-content-between">
                                <div class="col-6">
                                    <p><strong>តម្លៃ:</strong> ${{ number_format($delivery->cod, 2) }}
                                        <span>({{ number_format($delivery->cod * 4000) }}៛)</span></p>
                                    <p><strong>សេវាដឹក:</strong> ${{ number_format($delivery->service_fee, 2) }}
                                        <span>({{ number_format($delivery->service_fee * 4000) }}៛)</span></p>
                                    <p>លេខទំនាក់ទំនង: 000000</p>
                                </div>
                                <div class="col-6 text-center">
                                    {!! QrCode::size(85)->generate($delivery->id . '-get_product') !!}
                                    <div style="margin-top: 10px;">ស្កែនយកអីវ៉ាន់</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection

<style>
    @import url('https://fonts.googleapis.com/css2?family=Battambang&family=Roboto&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@100..900&display=swap');

    body {
        font-family: 'Battambang', Roboto, sans-serif !important;
        font-size: 13px;
        background-color: #fff;
    }

    .section-title {
        font-family: 'Khmer OS Muol Light', 'Roboto', sans-serif;
        font-size: 12px;
    }

    #printThisDivIdOnButtonClick {
        width: 500px;
        margin: auto;
        padding: 15px;
        background: #fff;
        border-radius: 10px;
        font-size: 13px;
    }

    .table {
        font-size: 13px;
    }

    .image {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 50%;
        overflow: hidden;
    }

    @media print {

        html,
        body {
            padding: 0 !important;
            font-size: 9px;
        }

        #printThisDivIdOnButtonClick {
            width: 320px;
            margin: 0 auto;
            padding-top: 80px;
            font-size: 9px;
        }

        .card,
        .card-body {
            border: none !important;
        }
    }
</style>


@section('scripts')
    <script>
        $(document).ready(function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            };
        });
    </script>
@endsection
