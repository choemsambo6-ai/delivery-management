
@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> កែប្រែប្រត្ដិបត្ដិការលក់ថ្មី
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="contianer-fluid p-2">
        <div class="card">
            <div class="m-3">
                <form action="{{ url('delivery/edit_booking/'. $Sale->id) }}" method="POST" enctype="multipart/form-data">
                    
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">កាលបរិច្ឆេទ <span class="text-danger">*</span></label>
                                <flat-pickr v-model="sale_date"
                                    class="form-control  @error('sale_date') is-invalid @enderror" name="sale_date"
                                    id="sale_date" required>
                                </flat-pickr>
                                @error('sale_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label>ឃ្លាំង <span class="text-danger">*</span></label>
                            <v-select :options="warehouse" label="name" :reduce="b => b.id"
                                v-model="warehouse_id"
                                v-on:input="changeCustomer"
                                ></v-select>
                            <input type="hidden" name="warehouse_id" v-model="warehouse_id">
                            @error('warehouse_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">អតិថិជន <span class="text-danger">*</span></label>
                                <v-select :options="clients" label="names" :reduce="clients => clients.id"
                                    v-model="client_id"></v-select>
                                    <input type="hidden" name="client_id" v-model="client_id">
                                    @error('client_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>
                        </div>
                       
                    </div>
                    <div class="row mb-3 g-3">
                        <div class="form-group col-md-12">
                            <label>ជ្រើសរើសផលិតផល <sup
                                    class="req text-danger">*</sup></label>
                            <v-select label="name" :options="product_list" :reduce="b => b.id"
                                v-model="product_id" class="v-select-sm"
                                v-on:input="addProductToTable">
                                <template #search="{attributes, events}">
                                    <input autocomplete="off"
                                        class="vs__search @error('product_id') is-invalid @enderror"
                                        v-bind="attributes" v-on="events" />
                                </template>
                            </v-select>
                            <input type="hidden" name="product_id" v-model="product_id">
                            @error('product_id')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <h6 class="mb-3"><i class="fa fa-cogs" aria-hidden="true"></i> តារាងបញ្ជាទិញ</h6>
                        <table class="table table-bordered table-sm align-middle">
                            <thead>
                                <tr>
                                    <th style="text-align:center">ល.រ</th>
                                    <th style="text-align:center">ឈ្មោះអង់គ្លេស</th>
                                    <th style="text-align:center">កូដ</th>
                                    <th style="text-align:center">ចំនួន</th>
                                    <th style="text-align:center">ឯកតា</th>
                                    <th style="text-align:center">ផ្លៃដើមឯកតាសុទ្ធ</th>
                                    <th style="text-align:center">ចុះថ្លៃ</th>
                                    <th style="text-align:center">ពន្ធ</th>
                                    <th style="text-align:center">សរុបរង</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <tr v-for="(row, index) in tableRows" :key="index">
                                    <td class="align-middle" style="text-align:center">@{{ index + 1 }}</td>
                                    <td class="align-middle" style="width:20%">
                                        <input type="hidden" name="product_id[]" v-model="row.id">
                                        @{{ row.name }}
                                    </td>

                                    <td class="align-middle" style="text-align:center">
                                    @{{ row.code }}
                                    </td>

                                    <td class="align-middle" style="text-align:center;width:10%">
                                        <input type="number" class="form-control" 
                                            name="qty[]"
                                            @input="updateSubtotal(index)"
                                            v-model="row.qty" step="any" style="text-align:center">
                                    
                                    </td>
                                    <td class="align-middle" style="text-align:center">
                                        <v-select label="name" :options="unit_list"
                                            :reduce="unit_list => unit_list.id" v-model="row.unit_id"
                                            name="unit_id[]"
                                            class="v-select-sm p-0 m-0" style="line-height: 1.2;" >
                                            <template #search="{attributes, events}">
                                                <input autocomplete="off"
                                                    class="vs__search @error('unit_id') is-invalid @enderror"
                                                    v-bind="attributes" ref="refselected_fee" v-on="events"
                                                    style="padding: 2px; height: 28px;" />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="unit_id[]" v-model="row.unit_id">
                                        @error('unit_id')
                                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </td>
                                    <td class="align-middle" style="text-align:right;width:15%">
                                        <input type="text" class="form-control" 
                                            name="unit_price[]"
                                            @input="updateSubtotal(index)"
                                            v-model="row.unit_price" step="any" style="text-align:center">
                                    
                                    </td>

                                    <td class="align-middle" style="text-align:center">
                                        0
                                    </td>

                                    <td class="align-middle" style="text-align:center">
                                    0
                                    </td>
                                    <td class="align-middle" style="text-align:right">
                                    @{{ formatNumber(row.qty * removeComma(row.unit_price)) }}
                                    </td>

                                    <td class="align-middle">
                                        <div class="d-flex gap-1 p-0 m-0" style="text-align:center">
                                            <button class="btn btn-danger btn-sm p-1" type="button"
                                                @click="deleteRow(index, row)" style="margin-left:5px;">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">សរុប:</th>
                                    <th class="text-center">@{{ totalQty }}</th>
                                    <th class="text-right"></th>
                                    <th class="text-center">@{{ formatNumber(totalUnitPrice.toFixed(2)) }}</th>
                                    <th class="text-center">0</th>
                                    <th class="text-center">0</th>
                                    <th class="text-right">@{{ formatNumber(totalSubtotal.toFixed(2)) }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_fee"
                                    class="control-label">សេវាដឹក $<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="service_fee" id="service_fee"
                                    class="form-control @error('service_fee') is-invalid @enderror numeric"
                                    v-model.number="service_fee" required>
                                @error('service_fee')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feekhr"
                                    class="control-label">សេវាដឹក ៛<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="service_feekhr" id="service_feekhr"
                                    class="form-control @error('service_feekhr') is-invalid @enderror numeric"
                                    v-model.number="service_feekhr" required>
                                @error('service_feekhr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feecar"
                                    class="control-label">សេវាខេត្ត $<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="service_feecar" id="service_feecar"
                                    class="form-control @error('service_feecar') is-invalid @enderror numeric"
                                    v-model.number="service_feecar" required>
                                @error('service_feecar')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="service_feecar_khr"
                                    class="control-label">សេវាខេត្ត ៛<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="service_feecar_khr" id="service_feecar_khr"
                                    class="form-control @error('service_feecar_khr') is-invalid @enderror numeric"
                                    v-model.number="service_feecar_khr" required>
                                @error('service_feecar_khr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 d-none">
                            <div class="form-group">
                                <label for="currency_id"
                                    class="control-label">{{ trans_choice('loan::general.currency', 1) }} <span
                                        class="text-danger">*</span> </label>
                                <v-select label="name" :options="currencies" :reduce="currency => currency.id"
                                    v-model="currency_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('currency_id') is-invalid @enderror"
                                            v-bind="attributes" v-bind:required="!currency_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="currency_id" v-model="currency_id">
                                @error('currency_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="zone_id" class="control-label">{{ trans_choice('loan::general.zone', 1) }}
                                    <span class="text-danger">*</span> </label>
                                <v-select label="zone_name_kh" :options="zone" :reduce="zones => zones.id"
                                     v-model="zone_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('zone_id') is-invalid @enderror"
                                            v-bind="attributes" v-bind:required="!zone_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="zone_id" v-model="zone_id">
                                @error('zone_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                           <div class="form-group">
                                <label for="destination_phone"
                                    class="control-label">{{ trans_choice('loan::general.recipient_number', 1) }}</label>
                                <input type="text" name="destination_phone" id="destination_phone"
                                    class="form-control @error('destination_phone') is-invalid @enderror numeric"
                                    v-model="destination_phone" required>
                                @error('destination_phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="cod_amount"
                                    class="control-label">{{ trans_choice('loan::general.amount_cod', 1) }} $<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="cod_amount" id="cod_amount"
                                    class="form-control @error('cod_amount') is-invalid @enderror numeric"
                                    v-model.number="cod_amount" required>
                                @error('cod_amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="cod_amount_khr"
                                    class="control-label">{{ trans_choice('loan::general.amount_cod', 1) }} ៛<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="cod_amount_khr" id="cod_amount_khr"
                                    class="form-control @error('cod_amount_khr') is-invalid @enderror numeric"
                                    v-model.number="cod_amount_khr" required>
                                @error('cod_amount_khr')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 d-none">
                            <div class="form-group">
                                <label for="pickup_id"
                                    class="control-label">អ្នក{{ trans_choice('loan::general.pickup', 1) }}</label>
                                <v-select label="full_name" :options="users" :reduce="user => user.id"
                                    v-model="pickup_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('pickup_id') is-invalid @enderror" 
                                            v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="pickup_id" v-model="pickup_id">
                                @error('pickup_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes"
                                    class="control-label">{{ trans_choice('core::general.note', 2) }}</label>
                                <textarea type="text" name="notes" v-model="notes" id="notes"
                                    class="form-control @error('notes') is-invalid @enderror"></textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2 p-2">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-save"></i> Save</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var clients = @json($clients);
        var currencies = @json($currencies);
        var users = @json($users);
        var zone = @json($zones);
        new Vue({
            el: '#app',
            data: {
                discountType: 'amount', // default selected option
                discountAmount: "{{ old('discountAmount', $Sale->discount_fix_amount) }}",
                discountPercent: "{{ old('discountPercent', $Sale->discount_percentage) }}",
                branches: @json($branches),
                suppliers: @json($suppliers),
                purchase_status: @json($purchase_status),
                payment_status: payment_status,
                pay_mentMethods: pay_mentMethods,
                product_list: product_list,
                warehouse: warehouse,
                unit_list: unit_list,
                tableRows: product_sale,
                currencies: currencies,
                zone:zone,
                users:users,
                clients:clients,
                cash_receive: 0,
                cash_paid: 0,
                currency_id: parseInt("{{ old('currency_id',$delivery->currency_id) }}"),
                service_fee: {{ (float) $delivery->service_fee }},
                service_feekhr: {{ (float) $delivery->service_feekhr }},
                service_feecar: {{ (float) $delivery->service_fee }},
                service_feecar_khr: {{ (float) $delivery->service_feekhr }},
                zone_id: parseInt("{{ old('zone_id',$delivery->zone_id) }}"),
                pickup_id: parseInt("{{ old('pickup_id',$delivery->pickup_by_id) }}")|| null,
                destination_phone: "{{ old('destination_phone', $delivery->destination_phone) }}",
                notes: "{{ old('notes', $delivery->notes) }}",
                cod_amount: {{ (float) $delivery->cod_usd }},
                cod_amount_khr: {{ (float) $delivery->cod_khr }},
                pay_mentMethod_id: parseInt("{{ old('pay_mentMethod_id',$Sale->pay_mentMethod_id) }}"),
                payment_status_id: parseInt("{{ old('payment_status_id',$Sale->payment_status) }}"),
                warehouse_id: parseInt("{{ old('warehouse_id',$Sale->warehouse_id) }}"),
                client_id: parseInt("{{ old('client_id',$Sale->customer_id) }}"),
                sale_date: "{{ old('sale_date', $Sale->sale_date) }}",
                purchase_status_id:  parseInt("{{ old('purchase_status_id',2) }}"),
                branch_id: parseInt("{{ old('branch_id') }}"),
                product_id:'',
                unit_id: [],
                delivery_reference_no: "{{ old('delivery_reference_no') }}",
                order_tax: "{{ old('order_tax') ?? 0 }}",
                order_discount: "{{ old('order_discount') ?? 0 }}",
                shipping_cost: "{{ old('shipping_cost',$Sale->shipping_cost) ?? 0 }}",
                note: "{{ old('note') }}",
            },
            computed: {
                totalQty() {
                return this.tableRows.reduce((sum, row) => sum + (Number(row.qty) || 0), 0);
                },
                totalUnitPrice() {
                return this.tableRows.reduce((sum, row) => sum + (Number(this.removeComma(row.unit_price)) || 0), 0);
                },
                totalSubtotal() {
                    this.cash_paid = this.formatNumber(this.tableRows.reduce((sum, row) => sum + (Number(row.subtotal) || 0), 0));
                    return this.tableRows.reduce((sum, row) => sum + (Number(row.subtotal) || 0), 0);
                },
            },
            methods: {
                formatNumber(value) {
                    return new Intl.NumberFormat().format(value);
                },
                removeComma(value) {
                    return value.replace(/,/g, "");
                },
                changeCustomer(){
                    this.tableRows = [];
                },
                addProductToTable(productId) {
                    const product = this.product_list.find(p => p.id === productId);
                    if (!product) return;

                    // prevent duplicate add
                    const exists = this.tableRows.some(r => r.id === product.id);
                    if (exists) {
                        alert('ផលិតផលនេះត្រូវបានជ្រើសរួចហើយ!');
                        this.product_id = null;
                        return;
                    }

                    this.tableRows.push({
                        id: product.id,
                        name: product.name,
                        code: product.code,
                        qty: 1,
                        unit_id: product.purchase_unit_id,
                        unit_price: this.formatNumber(product.price),
                        discount: 0,
                        tax: 0,
                        subtotal: product.price * 1
                    });

                    this.product_id = null; // reset select
                },
                updateSubtotal(index) {
                    const row = this.tableRows[index];
                    const qty = Number(row.qty) || 0;
                    const price = Number(this.removeComma(row.unit_price)) || 0;
                    const discount = Number(row.discount) || 0;
                    const tax = Number(row.tax) || 0;

                    // Calculate subtotal
                    let subtotal = qty * price - discount + tax;
                    this.tableRows[index].subtotal = subtotal;
                },
                deleteRow(index) {
                    this.tableRows.splice(index, 1);
                },
                change_payment_type(){
                    if(this.payment_status_id == 3) {
                        this.cash_receive = this.cash_paid;
                    }else{
                        this.cash_receive = 0;
                    }
                }
            }
        });
    </script>
@endsection