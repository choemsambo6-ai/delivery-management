@extends('core::layouts.master')

@section('title', 'Create Purchase')
 <style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
</style>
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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/item_store') }}"><i class="fas fa-cogs"></i>
                                {{ trans_choice('inventory::general.list_stock_in', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('inventory::general.create_stock_in', 1) }}</li>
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

    <div class="container-fluid p-2">
        <div class="card p-3" id="purchaseForm">
            <form action="{{ url('inventory/purchaseStore') }}" method="POST" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="row p-2">
                    <div class="col-md-8">
                        <label>{{ trans_choice('inventory::general.customer', 1) }} <span class="text-danger">*</span></label>
                        <v-select :options="clients" label="names" :reduce="b => b.id"
                            v-model="client_id"
                            v-on:input="changeCustomer"
                            ></v-select>
                        <input type="hidden" name="client_id" v-model="client_id">
                        @error('client_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label>{{ trans_choice('inventory::general.date', 1) }} <span class="text-danger">*</span></label>
                        <flat-pickr v-model="purchase_date"
                            class="form-control  @error('purchase_date') is-invalid @enderror" name="purchase_date"
                            id="purchase_date" required>
                        </flat-pickr>
                        @error('purchase_date')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                       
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
                    <div class="col-md-4" style="display:none">
                        <label>អ្នកផ្គត់ផ្គង់ <span class="text-danger">*</span></label>
                        <v-select :options="suppliers" label="name" :reduce="s => s.id"
                            v-model="supplier_id"></v-select>
                        <input type="hidden" name="supplier_id" :value="supplier_id">
                        @error('supplier_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row p-2">
                    <div class="col-md-3" style="display:none">
                        <label>Purchase Status <span class="text-danger">*</span></label>
                        <v-select :options="purchase_status" label="status" :reduce="s => s.id"
                            v-model="purchase_status_id"></v-select>
                        <input type="hidden" name="purchase_status_id" :value="purchase_status_id">
                        @error('purchase_status_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                     <div class="col-md-6" style="display:none">
                        <label>Delivery Reference No</label>
                        <input type="text" name="delivery_reference_no" v-model="delivery_reference_no"
                            class="form-control">
                    </div>
                </div>
                <div class="row mb-3 g-3 p-2">
                    <div class="form-group col-md-12">
                        <label>{{ trans_choice('inventory::general.choose_product', 1) }} <sup
                                class="req text-danger">*</sup></label>
                        <v-select label="name" :options="filterProduct" :reduce="b => b.id"
                            v-model="product_ids" class="v-select-sm"
                            v-on:input="addProductToTable">
                            <template #search="{attributes, events}">
                                <input autocomplete="off"
                                    class="vs__search @error('product_ids') is-invalid @enderror"
                                    v-bind="attributes" v-on="events" />
                            </template>
                        </v-select>
                        <input type="hidden" name="product_ids" v-model="product_ids">
                        @error('product_ids')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                 <div class="mb-3 p-2">
                    <h6 class="mb-3"><i class="fa fa-cogs" aria-hidden="true"></i> {{ trans_choice('inventory::general.order_table', 1) }}</h6>
                    <table class="table table-bordered table-sm align-middle">
                        <thead>
                            <tr>
                                <th style="text-align:center">{{ trans_choice('inventory::general.no', 1) }}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.english_name', 1) }}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.code', 1) }}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.quantity', 1) }}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.units', 1) }}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.net_unit_cost', 1)}}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.discount', 1)}}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.tax', 1)}}</th>
                                <th style="text-align:center">{{ trans_choice('inventory::general.subtotal', 1)}}</th>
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
                                <th colspan="3" class="text-right">{{ trans_choice('inventory::general.total', 1)}}:</th>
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
                  <div class="row mt-2 p-2 d-none">
                    <div class="col-md-3">
                        <label>Order Tax</label>
                        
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
                    <div class="col-md-3"><label>Order Discount</label><input type="number" step="0.01"
                            name="order_discount" v-model="order_discount" class="form-control"></div>
                    <div class="col-md-3"><label>Shipping Cost</label><input type="number" step="0.01"
                            name="shipping_cost" v-model="shipping_cost" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Attach Document</label>
                        <input type="file" name="document" class="form-control">
                        @error('document')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col-md-12"><label>{{ trans_choice('inventory::general.note', 1)}}</label>
                        <textarea name="note" v-model="note" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="row p-2 d-none">
                    <div class="col-md-3">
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
                    <div class="col-md-3" v-if="payment_status_id==2 || payment_status_id==3">
                        <label>បង់ដោយ <span class="text-danger">*</span></label>
                        <v-select :options="pay_mentMethods" label="name" :reduce="b => b.id"
                            v-model="pay_mentMethod_id"></v-select>
                        <input type="hidden" name="pay_mentMethod_id" v-model="pay_mentMethod_id">
                        @error('pay_mentMethod_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                  
                    <div class="col-md-3" v-if="payment_status_id==2 || payment_status_id==3">
                        <label>ចំនួនទឹកប្រាក់ដែលទទួលបាន <span class="text-danger">*</span></label>
                        <input type="text" name="cash_receive" v-model="cash_receive"
                            class="form-control" :readonly="payment_status_id == 3">
                        @error('cash_receive')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-3" v-if="payment_status_id==2 || payment_status_id==3">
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
                <div class="row mt-2 p-2">
                    <div class="col-md-12 text-right">
                        <button type="submit" class="btn btn-success btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-save"></i> {{ trans_choice('inventory::general.save',1)}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        new Vue({
            el: '#purchaseForm',
            data: {
                formatLang: 'en-EN',
                formatStyle: 'currency',
                formatCurrency: 'USD',
                branches: @json($branches),
                purchase_status: @json($purchase_status),
                payment_status: payment_status,
                pay_mentMethods: pay_mentMethods,
                product_list: product_list,
                clients: clients,
                warehouse: warehouse,
                unit_list: unit_list,
                suppliers:suppliers,
                tableRows: [],
                cash_receive: 0,
                cash_paid: 0,
                pay_mentMethod_id: parseInt("{{ old('pay_mentMethod_id') }}"),
                payment_status_id: parseInt("{{ old('payment_status_id') }}"),
                client_id: parseInt("{{ old('client_id') }}"),
                warehouse_id: parseInt("{{ old('warehouse_id') }}"),
                
                product_ids: parseInt("{{ old('product_ids') }}"),
               
                purchase_date: "{{ old('purchase_date', date('Y-m-d')) }}",
                purchase_status_id:  parseInt("{{ old('purchase_status_id',2) }}"),
                branch_id: parseInt("{{ old('branch_id') }}"),
                supplier_id: "{{ old('supplier_id') }}",
                unit_id: [],
                delivery_reference_no: "{{ old('delivery_reference_no') }}",
                order_tax: "{{ old('order_tax') ?? 0 }}",
                order_discount: "{{ old('order_discount') ?? 0 }}",
                shipping_cost: "{{ old('shipping_cost') ?? 0 }}",
                note: "{{ old('note') }}",
            },
             watch: {
                client_id(newCustomerId) {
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
                //         if (item.client_id == this.client_id) {
                        
                //             return true;
                //         }
                //         return false;
                //     });
                // },
                 filteredStore() {
                    return this.warehouse.filter(item => item.client_id == this.client_id);
                },
                
                filterProduct(){
                     return this.product_list.filter(item => {
                        if (item.client_id == this.client_id) {
                            return true;
                        }
                        return false;
                    });
                },
                filterSuppliers(){
                    return this.suppliers.filter(item => item.client_id == this.client_id);

                },
                filterUnit(){
                     return this.unit_list.filter(item => {
                        if (item.client_id == this.client_id) {
                            return true;
                        }
                        return false;
                    });
                }
            },
            methods: {
                changeCustomer(){
                    this.tableRows = [];
                },
                formatNumber(value) {
                    return new Intl.NumberFormat().format(value);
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
