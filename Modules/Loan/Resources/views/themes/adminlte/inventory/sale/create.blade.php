@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
@endsection
@section('styles')
    <style>
        .sidebar-menu .nav-link {
            color: #333;
            padding: 6px 12px;
            display: block;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .sidebar-menu .nav-link:hover {
            background-color: #f0f0f0;
            text-decoration: none;
        }

        .sidebar-menu .nav-link.active {
            background-color: #007bff;
            color: #fff !important;
            font-weight: bold;
        }
    </style>
@stop

@section('content')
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
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បន្ថែមប្រត្ដិបត្ដិការលក់ថ្មី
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
      <div class="container-fluid">
        <!-- Main content -->
        <div class="row">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success w-100">{{ session('success') }}</div>
            @endif
            @include('loan::themes.adminlte.inventory.sale.menu_sale')
            <div class="col-md-10">
                
                <section class="contianer-fluid p-2">
                    <div class="card">
                        <div class="m-3">
                            <form action="{{ url('delivery/addSale') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">អតិថិជន <span class="text-danger">*</span></label>
                                            <v-select :options="customerList" label="names" :reduce="b => b.id"
                                                v-model="customer_id"
                                                v-on:input="changeCustomer"
                                                required
                                                ></v-select>
                                                <input type="hidden" name="customer_id" v-model="customer_id">
                                                @error('customer_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4" style="display:none">
                                        <label>ឃ្លាំង <span class="text-danger">*</span></label>
                                        <v-select :options="filteredStore" label="name" :reduce="b => b.id"
                                            v-model="warehouse_id"></v-select>
                                        <input type="hidden" name="warehouse_id" v-model="warehouse_id">
                                        @error('warehouse_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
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
                                </div>
                                <div class="row mb-3 g-3">
                                    <div class="form-group col-md-12">
                                        <label>ជ្រើសរើសផលិតផល <sup
                                                class="req text-danger">*</sup></label>
                                        <v-select label="name" :options="filterProduct" :reduce="b => b.id"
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
                                    <h6 class="mb-3"><i class="fa fa-cogs" aria-hidden="true"></i> តារាងរៀបចំឥវ៉ាន់</h6>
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
                                                    <v-select label="name" :options="filterUnit"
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
                                <div class="row" style="display:none">
                                    <!-- <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">ពន្ធបន្ថែម</label>
                                            <select name="tax_id" class="form-control" required>
                                                <option value="0" selected>No Tax</option>
                                                @foreach ($taxes as $tax)
                                                    <option value="{{ $tax->id }}"
                                                        {{ old('tax_id') == $tax->id ? 'selected' : '' }}>
                                                        {{ $tax->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('tax_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div> -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span>
                                            <input type="radio" value="amount" v-model="discountType" />
                                            </span>
                                            <label>បញ្ចុះតម្លៃ (ទឹកប្រាក់)</label>
                                            <input type="text"
                                                class="form-control"
                                                :disabled="discountType !== 'amount'"
                                                v-model="discountAmount" />
                                        </div>
                                    </div>
                                    <!-- Discount by Percent -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span>
                                            <input type="radio" value="percent" v-model="discountType" />
                                            </span>
                                            <label>បញ្ចុះតម្លៃ (%)</label>
                                            <input type="text"
                                                class="form-control"
                                                :disabled="discountType !== 'percent'"
                                                v-model="discountPercent" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">ថ្លៃឈ្នួលដឹកជញ្ជូន</label>
                                            <input type="text" name="shipping_cost" v-model="shipping_cost" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Attach Document</label>
                                            <input type="file" name="document" id="" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 g-3">
                                    <div class="col-md-3" style="display:none">
                                        <label>ស្ថានភាពការទូទាត់ <span class="text-danger">*</span></label>
                                        <v-select :options="payment_status" label="name" :reduce="b => b.id"
                                            v-model="payment_status_id"
                                            @input="change_payment_type"
                                            >
                                            <template #search="{attributes, events}">
                                                <input autocomplete="off"
                                                    class="vs__search @error('payment_status_id') is-invalid @enderror"
                                                    v-bind="attributes" ref="refselected_fee" v-on="events"
                                                    style="padding: 2px; height: 28px;" />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="payment_status_id" v-model="payment_status_id">
                                        @error('payment_status_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-3" style="display:none" v-if="payment_status_id==2 || payment_status_id==3">
                                        <label>បង់ដោយ <span class="text-danger">*</span></label>
                                        <v-select :options="pay_mentMethods" label="name" :reduce="b => b.id"
                                            v-model="pay_mentMethod_id"></v-select>
                                        <input type="hidden" name="pay_mentMethod_id" v-model="pay_mentMethod_id">
                                        @error('pay_mentMethod_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                           <h6 class="mb-3"><i class="fa fa-cogs" aria-hidden="true"></i> ព័ត៌មានដឹកជញ្ជូន</h6>

                                    </div>
                                    <div class="col-md-6">
                                        <label>ទីតាំង <span class="text-danger">*</span></label>
                                        <v-select :options="zone_list" label="name" :reduce="b => b.id"
                                            v-model="zone_id"
                                            required
                                            >
                                            <template #search="{attributes, events}">
                                                <input autocomplete="off"
                                                    class="vs__search @error('zone_id') is-invalid @enderror"
                                                    v-bind="attributes" ref="refselected_fee" v-on="events"
                                                    style="padding: 2px; height: 28px;" />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="zone_id" v-model="zone_id">
                                        @error('zone_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>លេខអ្នកទទួល <span class="text-danger">*</span></label>
                                        <input type="text" name="phone_receive" v-model="phone_receive"
                                            class="form-control" required>
                                        @error('phone_receive')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6" >
                                        <label>ទឹកប្រាក់ទទួល KHR <span class="text-danger">*</span></label>
                                        <input type="text" name="cash_receive" v-model="cash_receive"
                                            class="form-control" >
                                        @error('cash_receive')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6" >
                                        <label>ទឹកប្រាក់ទទួល USD <span class="text-danger">*</span></label>
                                        <input type="text" name="cash_receive_usd" v-model="cash_receive_usd"
                                            class="form-control" >
                                        @error('cash_receive_usd')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>សេវាដឹក KHR <span class="text-danger">*</span></label>
                                        <input type="text" name="service_feekhr" v-model="service_feekhr"
                                            class="form-control">
                                        @error('service_feekhr')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>សេវាដឹក USD <span class="text-danger">*</span></label>
                                        <input type="text" name="service_fee" v-model="service_fee"
                                            class="form-control">
                                        @error('service_fee')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                     <div class="col-md-6">
                                        <label>សេវាខេត្ត KHR <span class="text-danger">*</span></label>
                                        <input type="text" name="service_feecar_khr" v-model="service_feecar_khr"
                                            class="form-control">
                                        @error('service_feecar_khr')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>សេវាខេត្ត USD <span class="text-danger">*</span></label>
                                        <input type="text" name="service_feecar" v-model="service_feecar"
                                            class="form-control">
                                        @error('service_feecar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="notes" class="control-label">ចំណាំ (Notes)</label>
                                            <textarea
                                                name="notes"
                                                id="notes"
                                                class="form-control"
                                                rows="2"
                                                placeholder="សូមបញ្ចូលចំណាំ..."
                                            ></textarea>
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
                    {{-- checkStockProductModal --}}
                    <div class="modal fade" id="checkStockProductModal" aria-hidden="true" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content">
                                <div class="modal-header bg-warning">
                                    <div class="modal-title w-100 text-center text-xl d-flex justify-content-center" style="font-weight: bold;">
                                        <i class="fa fa-dont'n-know"></i>
                                    </div>
                                </div>
                                <div class="modal-body">
                                    <h6 class="text-center">{{ trans_choice('inventory::general.product_stock', 1) }}!</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
      </div>
@endsection
@section('scripts')
    <script>
        new Vue({
            el: '#app',
            data: {
                discountType: 'amount', // default selected option
                discountAmount: '',
                discountPercent: '',
                zone_list:zone_list,
                users:users,
                branches: @json($branches),
                suppliers: @json($suppliers),
                purchase_status: @json($purchase_status),
                payment_status: payment_status,
                pay_mentMethods: pay_mentMethods,
                product_list: product_list,
                warehouse: warehouse,
                unit_list: unit_list,
                phone_receive:'',
                service_fee: 0,
                service_feekhr: 0,
                service_feecar_khr: 0,
                service_feecar: 0,
                qrcode_number:'',
                currency_id: parseInt("{{ old('currency_id',1) }}"),
                currencies: currencies,
                service_fee_type_shop: 'fee_shop',
                zone_id: parseInt("{{ old('zone_id') }}"),
                delivery_officer_id:parseInt("{{ old('delivery_officer_id') }}"),
                tableRows: [],
                cash_receive: 0,
                cash_receive_usd:0,
                cash_paid: 0,
                customerList: customerList,
                pay_mentMethod_id: parseInt("{{ old('pay_mentMethod_id',1) }}"),
                payment_status_id: parseInt("{{ old('payment_status_id',3) }}"),
                warehouse_id: parseInt("{{ old('warehouse_id') }}"),
                product_id: [],
                sale_date: "{{ old('sale_date', date('Y-m-d')) }}",
                purchase_status_id:  parseInt("{{ old('purchase_status_id',2) }}"),
                branch_id: parseInt("{{ old('branch_id') }}"),
                customer_id: parseInt("{{ old('customer_id') }}"),
                unit_id: [],
                delivery_reference_no: "{{ old('delivery_reference_no') }}",
                order_tax: "{{ old('order_tax') ?? 0 }}",
                order_discount: "{{ old('order_discount') ?? 0 }}",
                shipping_cost: "{{ old('shipping_cost') ?? 0 }}",
                note: "{{ old('note') }}",
                notes: "{{ old('notes') }}",
                
            },
            watch: {
                customer_id(newId) {
                    const customer = this.customerList.find(fee => fee.id === newId);
                    this.service_fee = customer ? customer.service_fee : '0';
                },

                customer_id(newCustomerId) {
                    if (!newCustomerId) {
                        this.warehouse_id = "";
                        return;
                    }

                    const matchedWarehouses = this.warehouse.filter(
                        item => item.client_id === newCustomerId
                    );
                    // ✅ Auto-select the first warehouse when a customer is chosen
                    if (matchedWarehouses.length > 0) {
                        this.warehouse_id = matchedWarehouses[0].id;
                    } else {
                        this.warehouse_id = "";
                    }
                }
                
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
                // filteredStore() {
                //     this.warehouse_id = "";
                //     return this.warehouse.filter(item => {
                //         if (item.client_id == this.customer_id) {
                //             return true;
                //         }
                //         return false;
                //     });
                // },
                filteredStore() {
                    return this.warehouse.filter(item => item.client_id == this.customer_id);
                },
                filterProduct(){
                     return this.product_list.filter(item => {
                        if (item.client_id == this.customer_id) {
                            return true;
                        }
                        return false;
                    });
                },
                filterUnit(){
                     return this.unit_list.filter(item => {
                        if (item.client_id == this.customer_id) {
                            return true;
                        }
                        return false;
                    });
                }
            },

            methods: {
                formatNumber(value) {
                    return new Intl.NumberFormat().format(value);
                },
                
                changeCustomer(){
                    this.tableRows = [];
                },
                removeComma(value) {
                    return value.replace(/,/g, "");
                },
                addProductToTable(productId) {
                    // រកមើលផលិតផលក្នុងបញ្ជីដែលមានស្រាប់
                    const product = this.product_list.find(p => p.id === productId);
                    if (!product) return;

                    // ១. បង្ការការបញ្ចូលផលិតផលដដែល
                    const exists = this.tableRows.some(r => r.id === product.id);
                    if (exists) {
                        alert('ផលិតផលនេះត្រូវបានជ្រើសរួចហើយ!');
                        this.product_id = null;
                        return;
                    }

                    // ២. ហៅ API ទៅឆែកស្តុក
                    axios.post('/inventory/check-product-stock', {
                        product_id: productId,
                        client_id: this.customer_id,
                        sale_date: this.sale_date
                    })
                    .then(res => {
                        if (res.data.success) {
                            const stockAvailable = res.data.available;

                            // ៣. បើអស់ស្តុក (តម្លៃ ០ ឬតិចជាង)
                            if (stockAvailable <= 0) {
                                const stockModal = new bootstrap.Modal(document.getElementById('checkStockProductModal'));
                                stockModal.show();
                            } else {
                                // ៤. បើមានស្តុក ទើបបញ្ចូលទៅក្នុង Table
                                this.tableRows.push({
                                    id: product.id,
                                    name: product.name,
                                    code: product.code,
                                    qty: 1,
                                    unit_id: product.sale_unit_id,
                                    unit_price: product.price,
                                    discount: 0,
                                    tax: 0,
                                    subtotal: product.price,
                                    max_stock: stockAvailable // រក្សាទុកចំនួនស្តុកអតិបរមាទុកសម្រាប់ Validate ពេលវាយចំនួន
                                });
                            }
                        }
                        this.product_id = null; // Reset selection
                    })
                    .catch(error => {
                        console.error("Stock Check Error:", error.response?.data || error.message);
                        alert('មានបញ្ហាក្នុងការត្រួតពិនិត្យស្តុក!');
                    });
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