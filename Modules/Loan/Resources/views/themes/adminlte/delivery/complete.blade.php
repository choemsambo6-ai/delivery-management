@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.complete_delivery', 2) }}
@endsection
<style>
    @media screen and (max-width: 600px) {
        #hidden {
            visibility: hidden;
            clear: both;
            float: left;
            margin: 10px auto 5px 20px;
            width: 28%;
            display: none;
        }
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                {{-- <div class="col-sm-6">
                    <h6>ធ្វើប្រតិបត្ដិការបញ្ចប់កញ្ចប់អីវ៉ាន់
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                        </a>
                    </h6>
                </div> --}}
                <div class="col-sm-12" id="hidden">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><i class="fas fa-home"></i> <a href="{{ url('dashboard') }}">សង្ខេបប្រតិបត្ដិការ</a>
                        </li>
                       
                        <li class="breadcrumb-item"><a
                                href="{{ url('report/loan') }}"><i class="fas fa-eye"></i> ធ្វើប្រតិបត្ដិការបញ្ចប់កញ្ចប់អីវ៉ាន់</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="card card-bordered card-preview">
            <div class="card-body">
                <form method="get" action="#">
                    {{ csrf_field() }}
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="control-label">{{ trans_choice('core::general.date', 1) }}
                                    (Date)</label>
                                <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror"
                                    name="date"
                                    :config="{ maxDate: 'today', minDate: new Date(new Date().getFullYear(), new Date()
                                        .getMonth(), 1) }"
                                    required>
                                </flat-pickr>
                                @error('date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="users_id" class="control-label">អ្នកដឹក៖</label>
                                <v-select label="name" :options="users" :reduce="user => user.id"
                                    v-model="users_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('users_id') is-invalid @enderror"
                                            v-bind="attributes" v-bind:required="!users_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="users_id" v-model="users_id">
                                @error('users_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i
                                        class="fa fa-filter"></i> {{ trans_choice('core::general.filter', 1) }}</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        
        <div class="card card-bordered card-preview">
            <div class="card-body">
                <?php
                if (empty($_GET['date'])) {
                    $date = Date('Y-m-d');
                } else {
                    $date = $_GET['date'];
                }
                ?>
                <form method="post" action="{{ url('delivery/storecomplete') }}">
                    {{ csrf_field() }}
                    <br />
                    {{-- <?php
                    use KhmerDateTime\KhmerDateTime;
                    $dateTime = KhmerDateTime::parse(Now());
                    use Modules\Loan\Entities\Loan;
                    
                    ?> --}}
                    <!-- /.box -->
                    <div class="card"
                        style="     
                                        padding:10px;
                                        page-break-before: always;
                                                ">
                        <?php
                        $delivery_officer = $driver_id;
                        $delivery_list = DB::table('users')
                            ->join('delivery', 'delivery.delivery_officer_id', 'users.id')
                            // ->where('loans.status','active')
                            ->when($delivery_officer, function ($query) use ($delivery_officer) {
                                $query->where('delivery.delivery_officer_id', $delivery_officer);
                            })
                            ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                            ->distinct()
                            ->get();
                        ?>
                        <input type="hidden" name="date" value="{{ $date }}">
                         <input type="hidden" v-model="users_id" name="users_id">
                        <textarea type="text" style="display:none" id="is_checked" name="is_checked" v-model="is_checked"></textarea>
                        <div class="card-body table-responsive p-0">
                            <table>
                                <tr>
                                    <td>
                                        <?php $auto = 1;
                                        $totalOutstaing = 0;
                                        $totalAmountDue = 0;
                                        ?>

                                        <table id="repayment-data" style="width:100%">
                                            <thead>
                                                <tr
                                                    style="background-color: #d3dee3;font-size:14px;white-space: nowrap;border:1px solid;padding:10px;">
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;border:1px solid;text-align:center;">ល.រ
                                                    </th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;text-align:center;border:1px solid;padding:10px;">
                                                        លេខqrcode
                                                    </th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;text-align:center;border:1px solid;padding:10px;">
                                                        លេខកូដ
                                                    </th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;">អតិថិជន
                                                    </th>
                                                    <th rowspan="2"
                                                        style="text-align:center;white-space: nowrap;border:1px solid;padding:10px;">
                                                        លេខអ្នកទទួល</th>
                                                    <th rowspan="2"
                                                        style="text-align:center;white-space: nowrap;border:1px solid;padding:10px;">
                                                        កាលបរិច្ឆេទ</th>
                                                    <th rowspan="2"
                                                        style="text-align:center;white-space: nowrap;border:1px solid;padding:10px;">
                                                        កាលបរិច្ឆេទបញ្ចប់</th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;text-align:center;border:1px solid;padding:10px;">
                                                        ទីតាំង</th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;text-align:center;border:1px solid;padding:10px;">
                                                        សេវាដឹក</th>
                                                    <th colspan="2"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;">
                                                        ទឹក្រប្រាក់ត្រូវទូទាត់</th>
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;">ជ្រើសរើស
                                                    </th>
                                                    <td colspan="2"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;text-align:center;font-weight:bold">
                                                        សាច់ប្រាក់</th>
                                                    {{-- <td colspan="3"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;text-align:center;font-weight:bold">
                                                        QR Bank</th> --}}
                                                    <th rowspan="2"
                                                        style="white-space: nowrap;border:1px solid;padding:10px;">
                                                        វិធីសាស្ត្រទូទាត់</th>
                                                </tr>
                                                <tr
                                                    style="background-color: #d3dee3;font-size:14px;font-family: 'Khmer OS Content';white-space: nowrap,border:1px solid;padding:10px;">
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        សាច់ប្រាក់ KHR</th>
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        សាច់ប្រាក់ USD</th>
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        សាច់ប្រាក់ KHR</th>
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        សាច់ប្រាក់ USD</th>
                                                    {{-- <th style="text-align:center;white-space: nowrap;border:1px solid;">QR
                                                        Bank KHR</th>
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">QR
                                                        Bank USD</th>
                                                    <th style="text-align:center;white-space: nowrap;border:1px solid;">
                                                        ប្រភេទ</th> --}}
                                                </tr>
                                            </thead>
                                             <?php
                                                $i = 1;
                                                ?>
                                            @foreach ($delivery_list as $offi)
                                                <tbody id="myTable">
                                                    <?php
                                                    $datas = DB::select("
                                                                        SELECT
                                                                            CONCAT(clients.first_name, ' ', clients.last_name) AS client,
                                                                            CONCAT(users.first_name, ' ', users.last_name) AS delivery_by,
                                                                            delivery.id, delivery.delivery_officer_id,
                                                                            delivery.client_id,delivery.cod,delivery.cod_usd,delivery.cod_khr,delivery.service_feekhr,delivery.service_feecar,delivery.service_feecar_khr,
                                                                            delivery.qrcode_number,delivery.service_fee,delivery.delivery_number,delivery.zone_id,delivery.barcode_number,
                                                                            delivery.destination_phone, delivery.currency_id,delivery.date,delivery.submitted_on_date,
                                                                            delivery.status, delivery.decimals,branches.name AS branch,zone.zone_name_kh AS zone_name,delivery.account_number, clients.client_code, delivery.auto_num,clients.photo,
                                                                            clients.gis_code
                                                                        FROM
                                                                            delivery
                                                                        INNER JOIN branches ON branches.id = delivery.branch_id
                                                                        INNER JOIN clients ON clients.id = delivery.client_id
                                                                        LEFT JOIN users ON users.id = delivery.delivery_officer_id
                                                                        LEFT JOIN zone ON zone.id = delivery.zone_id
                                                                        WHERE
                                                                            delivery.delivery_officer_id='$offi->id' and (delivery.status = 'Delivery' OR delivery.status = 'Cancel')  
                                                                        ORDER BY
                                                                        delivery.id DESC;
                                                                    ");
                                                    ?>
                                                   
                                                    @foreach ($datas as $item => $key)
                                                        <tr
                                                            style="font-size:12px;font-family: 'Khmer OS Content';border:1px solid;padding:2px;ont-size:14px;">
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:center;vertical-align: middle;">
                                                                {{ $i++ }}
                                                            </td>
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:left;vertical-align: middle;padding:5px;">
                                                                {{ $key->qrcode_number }}
                                                            </td>
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:left;vertical-align: middle;padding:5px;">
                                                                {{ $key->delivery_number }}
                                                            </td>
                                                            <td
                                                                style="border:1px solid;text-align:center;white-space: nowrap;vertical-align: middle;">
                                                                {{ $key->client }}</td>
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:left;vertical-align: middle;padding:5px;">
                                                                {{ $key->destination_phone }}</td>
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:center;vertical-align: middle;">
                                                                {{ $key->submitted_on_date }}</td>
                                                            <td
                                                                style="border:1px solid;white-space: nowrap;text-align:center;vertical-align: middle;padding:5px;">
                                                                <div class="form-group" style="width:120px;margin-top:10px">
                                                                    <flat-pickr value="{{ date('Y-m-d') }}"
                                                                        class="form-control form-control-sm  @error('complete_date') is-invalid @enderror"
                                                                        name="complete_date[]" id="complete_date"
                                                                        required>
                                                                    </flat-pickr>
                                                                    @error('complete_date')
                                                                        <span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $message }}</strong>
                                                                        </span>
                                                                    @enderror
                                                                </div>
                                                            </td>
                                                            <td
                                                                style="border:1px solid;text-align:left;padding:5px;white-space: nowrap;vertical-align: middle;">
                                                                {{ $key->zone_name }}</td>
                                                            <td
                                                                style="border:1px solid;text-align:center;padding:5px;white-space: nowrap;vertical-align: middle;">
                                                                {{ $key->service_fee }}$</td>
                                                            <td
                                                                style="border:1px solid;padding:5px;white-space: nowrap;text-align:right;padding:2px;vertical-align: middle;">
                                                                {{ number_format($key->cod_khr, 0) }} KHR
                                                            </td>
                                                            <td
                                                                style="border:1px solid;padding:5px;white-space: nowrap;text-align:right;padding:2px;vertical-align: middle;">
                                                                {{ number_format($key->cod_usd, 2) }} USD
                                                            </td>
                                                            <td style="border:1px solid;padding:5px;white-space: nowrap;vertical-align: middle;">
                                                                <label class="container"
                                                                    style="margin-right:-20px;margin-top:-14px;">
                                                                    <input type="checkbox" :id="{{ $item }}"
                                                                        :value="{{ $item }}" v-model="is_checked"
                                                                        @change="checkUserBeforeSelect($event, {{ $key->id }})">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                                 <input type="text"  value="{{ $key->id  }}"  style="display:none" name="id_delivery[]">
                                                            </td>
                                                            <td style="border:1px solid;white-space: nowrap;vertical-align: middle;padding:5px;">
                                                                <input type="text"
                                                                    class="form-control form-control-sm amount_khr{{ $i }}"
                                                                    onchange="formatAmountKhr({{ $i }})"
                                                                    value="{{ number_format(round($key->cod_khr, 0), 0) }}"
                                                                    name="amount_khr[]"
                                                                    id="amount_khr{{ $i }}">
                                                            </td>
                                                            <td style="border:1px solid;white-space: nowrap;vertical-align: middle;padding:5px;">
                                                                <input type="text"
                                                                    class="form-control form-control-sm amount_usd{{ $i }}"
                                                                    value="{{ number_format(round($key->cod_usd, 2), 0) }}"
                                                                    name="amount_usd[]"
                                                                    id="amount_usd{{ $i }}">
                                                            </td>
                                                              {{--<td style="border:1px solid;white-space: nowrap;">
                                                               <input type="text"
                                                                    class="form-control qrbank_khr{{ $i }}"
                                                                    readonly value="0" name="qrbank_khr[]"
                                                                    id="qrbank_khr{{ $i }}">
                                                            </td>
                                                            <td style="border:1px solid;white-space: nowrap;vertical-align: middle;padding:5px;">
                                                                <input type="text"
                                                                    class="form-control form-control-sm qrbank_usd{{ $i }}"
                                                                    readonly value="0" name="qrbank_usd[]"
                                                                    id="qrbank_usd{{ $i }}">
                                                            </td> --}}
                                                            {{-- <td style="border:1px solid;white-space: nowrap;text-align:center;">
                                                                <input type="checkbox" name="qrbank[]"class="qrshop{{ $i }}"
                                                                    id="qrshop{{ $i }}" disabled
                                                                    value="1"> <span
                                                                    style="font-weight:bold">QRហាង</span>
                                                                <input type="checkbox" name="qrbank[]"
                                                                    class="qrcompany{{ $i }}"
                                                                    id="qrcompany{{ $i }}" disabled
                                                                    value="2"> <span
                                                                    style="font-weight:bold">QRក្រុមហ៊ុន</span>
                                                            </td> --}}
                                                            <td style="border:1px solid;white-space: nowrap;vertical-align: middle;padding:5px;">
                                                                <div class="form-group" style="width:150px;margin-top:15px">
                                                                    <select name="payment_at_id[]"
                                                                        data-id="{{ $i }}"
                                                                        class="form-control form-control-sm payment_at_id{{ $i }}"
                                                                        id="payment_at_id{{ $i }}">
                                                                        @foreach ($payment_types as $row)
                                                                            <option value="{{ $row->id }}">
                                                                                {{ $row->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @endforeach
                                            <tfoot style="display:none">
                                                <tr
                                                    style="border:1px solid;padding:2px;background-color: #d3dee3;font-size:12px;font-family: 'Khmer OS Content';white-space: nowrap;">
                                                    <td style="border:1px solid;padding:2px;white-space: nowrap;text-align:center; font-weight:bold"
                                                        colspan="6">សរុបទឹកប្រាក់</td>
                                                    <td
                                                        style="border:1px solid;padding:2px;white-space: nowrap;text-align:right;">
                                                        {{ number_format($totalOutstaing, 2) }}</td>
                                                    <td
                                                        style="border:1px solid;padding:2px;white-space: nowrap;text-align:right;">
                                                        {{ number_format($totalAmountDue, 2) }}</td>
                                                    <td style="border:1px solid;padding:2px;white-space: nowrap"></td>
                                                    <td style="border:1px solid;padding:2px;white-space: nowrap"></td>
                                                    <td style="border:1px solid;padding:2px;"></td>
                                                    <td style="border:1px solid;padding:2px;"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </td>
                                </tr> 
                            </table>
                        </div>
                    </div>
                    <br />
                    <div class="card-footer border-top ">
                        <button type="button" class="btn btn-primary  float-right " data-toggle="modal"
                            data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"
                            id="savebtn">{{ trans_choice('core::general.save', 1) }}</button>
                    </div>
                    <div class="modal fade" id="confrim_approve_loan_modal">
                        <div role="document" class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 id="exampleModalLabel" class="modal-title">ធ្វើការបញ្ចប់អីវ៉ាន់</h5>
                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                                        <i class="fa fa-close">Close</i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row gy-4">
                                        <div class="col-md-12">
                                            <div style="margin-top:20px;">
                                                សួមធ្វើការពិនិត្យទឹកប្រាក់អោយបានត្រឹមត្រូវ!
                                                <div id="total_client"></div>
                                            </div>
                                            <!-- Spinner (hidden by default) -->
                                            <div id="loadingSpinner" class="text-center mt-3" style="display:none;">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                                <p>កំពុងរក្សាទុក...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer border-top">
                                    <button type="submit" id="saveBtn" class="btn btn-primary float-right" style="margin-top:30px;">
                                        {{ trans_choice('core::general.save', 1) }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-body">
                            <div class="load-wrapp">
                                <div class="load-2">
                                    <p
                                        style="white-space: nowrap;font-size:14px">
                                        សូមមេត្តារងចាំប្រព័ន្ធកំពុងរក្សាទុកប្រតិបត្ដិការ</p>
                                    <div class="line"></div>
                                    <div class="line"></div>
                                    <div class="line"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div><!-- .card-preview -->
    </section>
@endsection
<style>
    
    /* The container */
    .container {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 22px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Hide the browser's default checkbox */
    .container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 25px;
        width: 25px;
        background-color: #17a2b8;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input~.checkmark {
        background-color: #5a6a7d;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked~.checkmark {
        background-color: #2196F3;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .container input:checked~.checkmark:after {
        display: block;
    }

    /* Style the checkmark/indicator */
    .container .checkmark:after {
        left: 9px;
        top: 5px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 3px 3px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }

    /* Loanding */
    .load-wrapp {
        float: left;
        width: 500px;
        height: 100px;
        margin: 0 10px 10px 0;
        padding: 20px 20px 20px;
        border-radius: 5px;
        text-align: center;
        background-color: #d8d8d8;
    }

    .load-wrapp p {
        padding: 0 0 10px;
    }

    .load-wrapp:last-child {
        margin-right: 0;
    }

    .line {
        display: inline-block;
        width: 15px;
        height: 15px;
        border-radius: 15px;
        background-color: #4b9cdb;
    }

    .ring-2 {
        position: relative;
        width: 45px;
        height: 45px;
        margin: 0 auto;
        border: 4px solid #4b9cdb;
        border-radius: 100%;
    }

    .load-2 .line:nth-last-child(1) {
        animation: loadingB 1.5s 1s infinite;
    }

    .load-2 .line:nth-last-child(2) {
        animation: loadingB 1.5s 0.5s infinite;
    }

    .load-2 .line:nth-last-child(3) {
        animation: loadingB 1.5s 0s infinite;
    }

    .l-2 {
        animation-delay: 0.6s;
    }

    @keyframes loadingA {
        0 {
            height: 15px;
        }

        50% {
            height: 35px;
        }

        100% {
            height: 15px;
        }
    }

    @keyframes loadingB {
        0 {
            width: 15px;
        }

        50% {
            width: 35px;
        }

        100% {
            width: 15px;
        }
    }

    @keyframes loadingC {
        0 {
            transform: translate(0, 0);
        }

        50% {
            transform: translate(0, 15px);
        }

        100% {
            transform: translate(0, 0);
        }
    }

    @keyframes loadingD {
        0 {
            transform: rotate(0deg);
        }

        50% {
            transform: rotate(180deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes loadingE {
        0 {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes loadingF {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes loadingG {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }

        50% {
            transform: translate(70px, 0) rotate(360deg);
        }

        100% {
            transform: translate(0, 0) rotate(0deg);
        }
    }

    @keyframes loadingH {
        0% {
            width: 15px;
        }

        50% {
            width: 35px;
            padding: 4px;
        }

        100% {
            width: 15px;
        }
    }

    @keyframes loadingI {
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes bounce {

        0%,
        100% {
            transform: scale(0);
        }

        50% {
            transform: scale(1);
        }
    }

    @keyframes loadingJ {

        0%,
        100% {
            transform: translate(0, 0);
        }

        50% {
            transform: translate(80px, 0);
            background-color: #f5634a;
            width: 25px;
        }
    }
</style>
@section('scripts')
    <script>
        function formatAmountKhr(index) {
                let input = document.getElementById('amount_khr' + index);
                let val = input.value;
                let cleaned = val.replace(/[^\d]/g, '');
                let num = parseInt(cleaned, 10);
                input.value = isNaN(num) ? '' : num.toLocaleString('en-US');
        }
        $(document).ready(function() {
            $("#myTable tr select").change(function() {

                var dataId = $(this).data("id");
                var payment_at = $(this).val();

                if (payment_at == 2) {
                    $('.qrshop' + dataId).prop("checked", false);
                    $('.qrcompany' + dataId).prop("checked", false);
                    $('.qrshop' + dataId).attr("disabled", "disabled");
                    $('.qrcompany' + dataId).attr("disabled", "disabled");
                    $('.qrbank_khr' + dataId).removeAttr('readonly');
                    $('.qrbank_usd' + dataId).removeAttr('readonly');
                    $('.amount_khr' + dataId).attr("readonly", "readonly");
                    $('.amount_usd' + dataId).attr("readonly", "readonly");




                } else if (payment_at == 3) {
                    $('.qrshop' + dataId).prop("checked", false);
                    $('.qrcompany' + dataId).prop("checked", false);
                    $('.qrshop' + dataId).attr("disabled", "disabled");
                    $('.qrcompany' + dataId).attr("disabled", "disabled");
                    $('.qrbank_khr' + dataId).removeAttr('readonly');
                    $('.qrbank_usd' + dataId).removeAttr('readonly');
                    $('.amount_khr' + dataId).attr("readonly", "readonly");
                    $('.amount_usd' + dataId).attr("readonly", "readonly");



                } else if (payment_at == 1) {
                    $('.qrshop' + dataId).prop("checked", false);
                    $('.qrcompany' + dataId).prop("checked", false);
                    $('.qrshop' + dataId).attr("disabled", "disabled");
                    $('.qrcompany' + dataId).attr("disabled", "disabled");
                    $('.amount_khr' + dataId).removeAttr('readonly');
                    $('.amount_usd' + dataId).removeAttr('readonly');
                    $('.qrbank_khr' + dataId).attr("readonly", "readonly");
                    $('.qrbank_usd' + dataId).attr("readonly", "readonly");



                } else {


                    $('.amount_khr' + dataId).removeAttr('readonly');
                    $('.amount_usd' + dataId).removeAttr('readonly');
                    $('.qrbank_khr' + dataId).removeAttr('readonly');
                    $('.qrbank_usd' + dataId).removeAttr('readonly');



                    $('.qrshop' + dataId).prop("checked", true);
                    $('.qrshop' + dataId).removeAttr('disabled');
                    $('.qrcompany' + dataId).removeAttr('disabled');
                    $('#qrshop' + dataId).change(function() {
                        if ($(this).is(':checked')) {
                            $('#qrcompany' + dataId).prop("checked", false);
                        } else {
                            $('#qrcompany' + dataId).prop("checked", true);
                            $('#qrshop' + dataId).prop("checked", false);
                        }
                    });
                    $('#qrcompany' + dataId).change(function() {
                        if ($(this).is(':checked')) {
                            $('#qrshop' + dataId).prop("checked", false);
                        } else {
                            $('#qrshop' + dataId).prop("checked", true);
                            $('#qrcompany' + dataId).prop("checked", false);
                        }
                    });

                }
            });
            
            $('.payment_at_id').click(function() {
                alert("Hello")
                var arr = $(this).val();

                if (arr == 2) {




                }
            });
            
        });
    </script>
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{ old('branch_id', Auth::user()->branch_id) }}",
                currency_id: 2,
                debit: "{{ old('debit') }}",
                credit: "{{ old('credit') }}",
                amount: "{{ old('amount') }}",
                reference: "{{ old('reference') }}",
                date: "{{ old('date', @$date) }}",
                payment_type_id: "{{ old('payment_type_id', 1) }}",
                routing_code: "{{ old('routing_code') }}",
                account_number: "{{ old('account_number') }}",
                receipt: "{{ old('receipt') }}",
                users_id: parseInt("{{ old('users_id',@$driver_id) }}"),
                bank_name: "{{ old('bank_name') }}",
                notes: "{{ old('notes') }}",
                users: users,
                payment_types: payment_types,
                data: {!! json_encode(@$datas) !!},
                url: '',
                amount_paid: [],
                is_checked: [],
                penalty: [],
                payment_at_id: [],
                amount_khr: [],
            },
            methods: {
                checkUserBeforeSelect(event, id) {
                    if (!this.users_id) {
                       Swal.fire({
                        toast: true,                // 👈 បង្ហាញជា toast
                        position: 'top',            // 'top', 'top-start', 'top-end'
                        icon: 'warning',
                        title: 'សូមជ្រើសអ្នកដឹកជាមុនសិន!',
                        text: 'អ្នកត្រូវជ្រើសអ្នកដឹក មុនពេលជ្រើសកញ្ចប់!',
                        // showConfirmButton: false,   // មិនបង្ហាញប៊ូតុង
                        // timer: 3000,                // បិទដោយស្វ័យប្រវត្តិ (3s)
                        // timerProgressBar: true,
                        customClass: {
                            popup: 'swal2-small-popup'
                        }
                    });
                        event.target.checked = false; 
                        this.is_checked = this.is_checked.filter(val => val !== id);
                    }
                },
                
            },
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#repayment-data').DataTable({
                "pageLength": 1000000,
                "aoColumnDefs": [{
                    "bSearchable": false,
                    "aTargets": [0, 2, 3, 4, 5, 6, 7, 8, 9]
                }],
            });

            $(function() {
                var $form = $("#repayment-data");
                var $id = $("#repayment-data #amount_khr");
                var $input = $id.find("input");

                $input.on("keyup", function(event) {
                    // When user select text in the document, also abort.
                    var selection = window.getSelection().toString();
                    if (selection !== '') {
                        return;
                    }
                    // When the arrow keys are pressed, abort.
                    if ($.inArray(event.keyCode, [38, 40, 37, 39]) !== -1) {
                        return;
                    }
                    var $this = $(this);
                    // Get the value.
                    var input = $this.val();

                    var input = input.replace(/[\D\s\._\-]+/g, "");
                    input = input ? parseInt(input, 10) : 0;

                    $this.val(function() {
                        return (input === 0) ? "0" : input.toLocaleString("en-US");
                    });
                });
            });
            const formatter = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'KHM',
            });

            $("#savebtn").click(function() {
                //Create an Array.
                var selected = new Array();
                var amount_paid = new Array();
                var penalty = new Array();
                //Reference the CheckBoxes and insert the checked CheckBox value in Array.

                $("#repayment-data input[type=checkbox]:checked").each(function() {
                    rowindex = $(this).closest('tr').index();
                    selected.push(this.value);
                    amount_paid.push(parseFloat($('#repayment-data tbody tr:nth-child(' + (
                        rowindex + 1) + ') #amount_paid').val().replaceAll(",", "")));
                    penalty.push(parseFloat($('#repayment-data tbody tr:nth-child(' + (rowindex +
                        1) + ') #penalty').val().replaceAll(",", "")));
                });

                let sum = 0;
                let total_client = 1;
                let sum1 = 0;
                //Display the selected CheckBox values.
                if (selected.length > 0) {
                    for (let i = 0; i < amount_paid.length; i++) {
                        sum += amount_paid[i];
                        if (isNaN(penalty[i]) == true) {
                            sum1 += 0;
                        } else {
                            sum1 += penalty[i];
                        }



                        total_client += i;
                    }
                    $("#runningTotal").text(formatter.format(sum));

                    $("#running").text(formatter.format(sum1));
                    $("#total_client").text((selected.length));

                }

                // $('#exampleModal').modal('show'); 
                // $('#savebtn').hide();
            });

           document.getElementById("saveBtn").addEventListener("click", function () {
            document.getElementById("loadingSpinner").style.display = "block";
            this.disabled = true;
            // this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> កំពុងរក្សាទុក...';

            // ✅ Let the form submit normally
            this.form.submit();
        });


        });

    </script>
@endsection
