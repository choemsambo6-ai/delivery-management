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
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('inventory/group') }}"><i class="fas fa-cogs"></i>
                                {{ trans_choice('inventory::general.sale_list', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.add_sale_transaction', 1) }}</li>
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
              @include('inventory::inventory.sale.menu_sale')
            <div class="col-md-10">
                
                <section class="contianer-fluid p-2">
                    <div class="card">
                        <div class="m-3">
                            <form action="{{ url('inventory/addSale') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">{{ trans_choice('inventory::general.customer', 1) }} <span class="text-danger">*</span></label>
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
                                            <label for="">{{ trans_choice('inventory::general.date', 1) }} <span class="text-danger">*</span></label>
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
                                        <label>{{ trans_choice('inventory::general.choose_product', 1) }} <sup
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
                                    <h6 class="mb-3"><i class="fa fa-cogs" aria-hidden="true"></i> {{ trans_choice('inventory::general.item_prepare_table', 1) }}</h6>
                                    <table class="table table-bordered table-sm align-middle">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center">{{  trans_choice('inventory::general.id', 1) }}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.english_name', 1) }}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.code', 1) }}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.quantity', 1) }}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.units', 1) }}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.net_unit_cost',1)}}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.discount',1)}}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.tax',1)}}</th>
                                                <th style="text-align:center">{{ trans_choice('inventory::general.subtotal',1)}}</th>
                                                <th>{{ trans_choice('inventory::general.action',1)}}</th>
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
                                                <th colspan="3" class="text-right">{{trans_choice('inventory::general.total',1)}}:</th>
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
                                        <div class="col-md-8">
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
                                               <div class="col-md-4">
                                                    <label>{{ trans_choice('inventory::general.service_fee',1) }} <span class="text-danger">*</span></label>
                                                    
                                                    <input type="text" name="service_fee" v-model="service_fee" :key="autoServiceFee"
                                                        class="form-control">
                                                        
                                                    @error('service_fee')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4">
                                                <label>{{ trans_choice('inventory::general.currency',1) }} <span class="text-danger">*</span></label>
                                                    <v-select label="name" :options="currencies"
                                                            :reduce="currency => currency.id"
                                                            v-model="currency_id"
                                                            :clearable="false">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search @error('currency_id') is-invalid @enderror"
                                                                    :required="!currency_id"                                           
                                                                    v-bind="attributes"
                                                                    v-on="events"  
                                                            />
                                                        </template>
                                                    </v-select>
                                                    <input type="hidden" name="currency_id"
                                                        v-model="currency_id">
                                                    @error('currency_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-2" style="display:none" v-if="payment_status_id==2 || payment_status_id==3">
                                                    <label>ចំនួនទឹកប្រាក់ទូទាត់ <span class="text-danger">*</span></label>
                                                    <input type="text" name="cash_paid" v-model="cash_paid"
                                                        class="form-control" readonly="true">
                                                    @error('cash_paid')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3" v-if="payment_status_id==1">
                                                    <label>ចំនួនជំពាក់ <span class="text-danger">*</span></label>
                                                    <input type="text" name="cash_paid" v-model="cash_paid"
                                                        class="form-control" readonly="true">
                                                    @error('cash_paid')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                        <label>{{ trans_choice('inventory::general.amount',1) }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="cash_receive" v-model="cash_receive"
                                                            class="form-control" >
                                                        @error('cash_receive')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                </div>
                                                <div class="col-md-4">
                                                        <label>{{ trans_choice('inventory::general.location',1) }} <span class="text-danger">*</span></label>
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
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>{{ trans_choice('inventory::general.receiver_number',1) }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="phone_receive" v-model="phone_receive"
                                                        class="form-control" required>
                                                    @error('phone_receive')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label"
                                                            for="delivery_officer_id">{{trans_choice('inventory::general.driver',1)}}៖</label>
                                                            <v-select label="full_name" :options="users"
                                                                :reduce="user => user.id"                                       
                                                                v-model="delivery_officer_id"
                                                            >
                                                            <template #search="{attributes, events}">
                                                                <input
                                                                        autocomplete="off"
                                                                        class="vs__search @error('delivery_officer_id') is-invalid @enderror"
                                                                        v-bind="attributes"   
                                                                        ref="delivery_officer_id"                                             
                                                                        v-on="events"
                                                                />
                                                            </template>
                                                        </v-select>
                                                        <input type="hidden" name="delivery_officer_id"
                                                            v-model="delivery_officer_id">
                                                            @error('delivery_officer_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label for="notes" class="control-label">ចំណាំ (Notes)</label>
                                                        <textarea
                                                            name="notes"
                                                            id="notes"
                                                            class="form-control"
                                                            rows="2"
                                                            placeholder="{{ trans('inventory::general.pls_enter_note') }}..."
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-2 p-2">
                                                <div class="col-md-8 text-right">
                                                    <button type="submit" class="btn btn-success btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-save"></i> {{ trans('inventory::general.save') }}</button>
                                                </div>
                                            </div>
                                         </div>
                                    </div>
                            </form>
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
                customerList: @json($customerList),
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
                qrcode_number:'',
                currency_id: parseInt("{{ old('currency_id',1) }}"),
                currencies: currencies,
                service_fee_type_shop: 'fee_shop',
                zone_id: parseInt("{{ old('zone_id') }}"),
                delivery_officer_id:parseInt("{{ old('delivery_officer_id') }}")|| null,
                tableRows: [],
                cash_receive: 0,
                cash_paid: 0,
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
                autoServiceFee() {
                    if (!this.customer_id) return 0;
                    
                    // ស្វែងរក customer ក្នុង array
                    const customer = this.customerList.find(c => c.id == this.customer_id);
                    
                    if (customer) {
                        const fee = Number(customer.service_fee) || 0;
                        // ធ្វើបច្ចុប្បន្នភាពទៅកាន់ data property ភ្លាមៗ
                        this.service_fee = fee; 
                        return fee;
                    }
                    
                    this.service_fee = 0;
                    return 0;
                },
    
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