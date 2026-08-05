@extends('core::layouts.master')
@section('title')
    កញ្ចប់អីវ៉ាន់មានបញ្ហា
@endsection
@section('styles')
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
    </style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> កញ្ចប់អីវ៉ាន់មានបញ្ហា</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="col-md-4">
                <form method="get" action="{{ Request::url() }}" class="">
                    <div class="row gy-4">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="client_id"
                                    class="control-label">{{ trans_choice('client::general.client', 1) }}</label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                    v-on:input="change_client" v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('client_id') is-invalid @enderror" v-bind="attributes"
                                            v-bind:required="!client_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i
                                        class="fa fa-filter"></i> {{ trans_choice('core::general.filter', 1) }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <form method="get" action="{{ url('delivery/invoice_return') }}">
            <div class="card">
                <div class="card-header">
                    <div class="row gy-4">
                        <div class="col-md-1">
                            <div class="form-group" style="margin-top:30px;">
                                <label class="container">
                                    <input type="checkbox" v-model="allSelected" @click="checkAll()"> All
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                        <input type="hidden" v-model="client_id_all" name="client_id_all">
                        <input type="hidden" v-model="client_check" name="client_check">

                        <div class="col-md-2" v-if="client_id_all!='' && client_check >0" style="margin-top:30px;">
                            <a href="#" class="btn bg-olive btn-sm btn-flat" data-toggle="modal"
                                data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false"><i
                                    class="fa fa-window-restore" aria-hidden="true"></i> Confirm Approval</a>
                        </div>
                    </div>
                </div>
                <br />
                <div class="card-body p-0 table-responsive">
                    <table id="data-table" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>
                                <th>
                                    <span>{{ trans_choice('core::general.id', 1) }}</span>
                                </th>
                                <th style="white-space:nowrap;">
                                    <span>ជ្រើសរើស</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>Delivery Number</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.date', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;width:100px">
                                    <span>{{ trans_choice('client::general.client', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.zone', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>លេខអ្នកទទួល</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.amount', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.delivery_by', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.status', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>ហេតុផលបោះបង់</span>
                                </th>
                                <th>{{ trans_choice('core::general.action', 1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            ?>
                            @foreach ($data as $key)
                                <tr>
                                    <td>
                                        <span>{{ $i++ }}</span>
                                    </td>
                                    <td style="">

                                        <label class="container" style="margin-right:-25px;">
                                            <input type="checkbox" :id="{{ $key->id }}" :value="{{ $key->id }}"
                                                v-model="client_id_all" @change="check()" v-bind:checked="selected">
                                            <span class="checkmark"></span>
                                        </label>

                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->delivery_number }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->date }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->client }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->zone_name }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->destination_phone }}</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">{{ $key->cod }}
                                            @if ($key->currency_id == 1)
                                                (USD)
                                            @else
                                                (KHR)
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">
                                            @if (!empty($key->delivery_by))
                                                <span style="white-space: nowrap;">{{ $key->delivery_by }}</span>
                                            @else
                                                <span class="badge badge-info" style="white-space: nowrap;">មិនទាន់ធ្វើការ
                                                    assign អ្នកដឹក</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        @if ($key->status == 'Dispatch')
                                            <span
                                                class="badge badge-secondary">{{ trans_choice('loan::general.dispatch', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Booking')
                                            <span
                                                class="badge badge-secondary">{{ trans_choice('loan::general.booking', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'PickUp')
                                            <span
                                                class="badge badge-info">{{ trans_choice('loan::general.pickUp', 1) }}</span>
                                        @endif

                                        @if ($key->status == 'active')
                                            <span
                                                class="badge badge-info">{{ trans_choice('loan::general.active', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Delivery')
                                            <span
                                                class="badge badge-info">{{ trans_choice('loan::general.delivery', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'closed')
                                            <span
                                                class="badge badge-danger">{{ trans_choice('loan::general.closed', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Completed')
                                            <span
                                                class="badge badge-success">{{ trans_choice('loan::general.completed', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Cancel')
                                            <span
                                                class="badge badge-warning">{{ trans_choice('loan::general.cancel', 1) }}</span>
                                        @endif
                                        @if ($key->status == 'Return')
                                            <span
                                                class="badge badge-danger">{{ trans_choice('loan::general.return', 1) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;"
                                            class="badge badge-danger">{{ $key->name_kh }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="d-none" href="{{ url('loan/' . $key->id . '/show') }}"
                                                    class="dropdown-item">
                                                    <i class="far fa-eye"></i>
                                                    <span>{{ trans_choice('core::general.detail', 2) }}</span>
                                                </a>

                                                <!-- <a data-hint="Print Invoice"  data-toggle="modal" data-target="" class="dropdown-item" href="'.route('delivery.qrcode',$DeliveryModel->id).'?sid= 2""><i class="fa fa-print "></i>បោះពុម្ព</a> -->

                                                {{-- <a href=" {{url('delivery/' . $key->id . '/printQrcode')}}?sid=2" data-toggle="modal" data-target="" class="dropdown-item">
                                        <i class="fas fa-print"></i>
                                            <span>បោះពុម្ព</span>
                                        </a> --}}

                                                <a class="d-none"
                                                    href=" {{ url('delivery/' . $key->id . '/print_cancelList') }}"class="dropdown-item">
                                                    <i class="fas fa-print"></i>
                                                    <span>បោះពុម្ព</span>
                                                </a>

                                                <button data-toggle="modal" data-target="#modalCancel"
                                                    class="dropdown-item" @click="cancelget({{ $key->id }})">
                                                    <i class="fas fa-times"></i>
                                                    បោះបង់</button>

                                                @if (($key->status == 'submitted' || $key->status == 'pending') && Auth::user()->can('loan.loans.edit'))
                                                    <a href="{{ url('loan/' . $key->id . '/edit') }}"
                                                        class="dropdown-item">
                                                        <i class="far fa-edit"></i>
                                                        <span>{{ trans_choice('core::general.edit', 1) }}</span>
                                                    </a>
                                                @endif
                                                <div class="divider"></div>
                                                @if (($key->status == 'submitted' || $key->status == 'pending') && Auth::user()->can('loan.loans.destroy'))
                                                    <a href="{{ url('loan/' . $key->id . '/destroy') }}"
                                                        class="dropdown-item confirm">
                                                        <i class="fas fa-trash"></i>
                                                        <span>{{ trans_choice('core::general.delete', 1) }}</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4">
                            <div>{{ trans_choice('core::general.page', 1) }} {{ $data->currentPage() }}
                                {{ trans_choice('core::general.of', 1) }} {{ $data->lastPage() }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-center">
                                {{ $data->links() }}
                            </div>
                        </div>
                        <div class="col-md-4">

                        </div>
                    </div>
                </div>
                <div class="modal fade" id="confrim_approve_loan_modal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                    ធ្វើប្រតិបត្ដិការត្រឡប់អីវ់ាន់!</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>

                            <div class="modal-body" style="text-align:center">
                                <div class="swal2-icon-content"></div>
                                <h6>តើលោកអ្នកប្រាកដទេ មុនពេលប្រតិបត្ដិការនេះ?</h6>
                                <div class="preload" v-if="is_load==true">
                                    <img src="{{ asset('uploads/loading-loading-forever.gif') }}" style="width:50px" />
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default float-left" data-dismiss="modal">
                                    <i class="fa fa-window-close" aria-hidden="true"></i>
                                    {{ trans_choice('core::general.close', 1) }}
                                </button>
                                <button type="button" class="btn btn-primary" :disabled='true' id='is_show'
                                    style="display:none">
                                    <i class="fa fa-bookmark" aria-hidden="true"></i>
                                    រក្សាទុក
                                </button>

                                <button type="submit" class="btn btn-primary" @click="is_loads(true)" id="is_confrim">
                                    <i class="fa fa-bookmark" aria-hidden="true"></i>
                                    រក្សាទុក
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </from>

    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                selectAll: false,
                approved_amount: 0,
                client_id: 0,
                data: data['data'],
                allSelected: false,
                selectedRecords: [],
                client_id_all: [],
                clients: clients,
                is_load: false,
                client_id: parseInt("{{ old('client_id', @$_GET['client_id']) }}"),
                client_check: parseInt("{{ old('client_check', @$_GET['client_id']) }}"),
            },
            methods: {
                check() {
                    client_id_all = this.client_id_all;
                },
                checkAll() {
                    this.client_id_all = [];
                    if (!this.allSelected) {
                        for (delivery in this.data) {
                            this.client_id_all.push(this.data[delivery].id);

                        }
                    }

                },
                is_loads() {
                    this.is_load = true;
                    $("#is_confrim").hide();
                    $("#is_show").show();
                    $("#is_close").hide();
                },
            },
            created() {
                this.allSelected = false;
            },
            computed: {
                selected() {
                    return true;
                },
            }
        });

        $(document).ready(function() {

            $('#loan-approval-data').DataTable({
                "pageLength": 1000000,
                "aoColumnDefs": [{
                    "bSearchable": false,
                    "aTargets": [0, 1, 2, 5, 6, 7, 8]
                }],
            });
        });
    </script>

@endsection
