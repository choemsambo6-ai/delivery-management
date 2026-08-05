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
                        <li class="breadcrumb-item"><a href="{{ url('inventory/categoty') }}"><i class="fas fa-cogs"></i>
                                បញ្ជីសម្ភារះផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតប្រតិបត្ដិការផ្ទេរ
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
        <div class="card card-primary">
            <div class="card-head p-3">
                <h6 style="font-weight: bold;"><i class="fa fa-cogs"></i> បង្កើតប្រតិបត្ដិការផ្ទេរ</h6>
            </div>
            <div class="card-body">

                <form action="{{ url('inventory/add_stock_transferCreate') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Transfer Date -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transfer_date">កាលបរិច្ឆេទផ្ទេរ <span class="text-danger">*</span></label>
                                <flat-pickr v-model="transfer_date"
                                    class="form-control  @error('transfer_date') is-invalid @enderror" name="transfer_date"
                                    id="transfer_date" required>
                                </flat-pickr>
                                @error('transfer_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Branch From -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="branch_from">ផ្ទេរពីឃ្លាំង <span class="text-danger">*</span></label>
                                <v-select label="name" :options="warehouse" :reduce="b => b.id"
                                    v-model="warehouse_from_id" class="v-select-sm"
                                    >
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('warehouse_from_id') is-invalid @enderror"
                                            v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="warehouse_from_id" v-model="warehouse_from_id">
                                @error('warehouse_from_id')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Branch To -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="branch_to">ផ្ទេរទៅឃ្លាំង <span class="text-danger">*</span></label>
                                <v-select label="name" :options="warehouse" :reduce="b => b.id"
                                    v-model="warehouse_to_id" class="v-select-sm"
                                    >
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('warehouse_to_id') is-invalid @enderror"
                                            v-bind="attributes" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="warehouse_to_id" v-model="warehouse_to_id">
                                @error('warehouse_to_id')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Shipping Cost -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipping_cost">ថ្លៃដឹកជញ្ជូន</label>
                                <input type="number" step="0.01" name="shipping_cost" id="shipping_cost"
                                    class="form-control @error('shipping_cost') is-invalid @enderror"
                                    value="{{ old('shipping_cost') }}">
                                @error('shipping_cost')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Delivery Note -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="delivery_note">ឯកសារដឹកជញ្ជូន <span class="text-danger">*</span></label>
                                <input type="text" name="delivery_note" id="delivery_note"
                                    class="form-control @error('delivery_note') is-invalid @enderror"
                                    value="{{ old('delivery_note') }}" required>
                                @error('delivery_note')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Document -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="document">Attach Document</label>
                                <input type="file" name="document" id="document"
                                    class="form-control @error('document') is-invalid @enderror">
                                @error('document')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        
                    </div>

                    <!-- Note -->
                    <div class="row mb-3 g-3">
                        <div class="col-md-12">
                            <label for="note">ចំណាំ</label>
                            <textarea name="note" id="note" class="form-control @error('note') is-invalid @enderror" rows="1">{{ old('note') }}</textarea>
                            @error('note')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Items -->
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
                                <th>សកម្មភាព</th>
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

                    <!-- Submit -->
                    <div class="row mt-3">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-save"></i> Save
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        new Vue({
            el: '#app',
            data: {
                formatLang: 'en-EN',
                formatStyle: 'currency',
                formatCurrency: 'USD',
                branches: @json($branches),
                suppliers: @json($suppliers),
                purchase_status: @json($purchase_status),
                payment_status: payment_status,
                pay_mentMethods: pay_mentMethods,
                product_list: product_list,
                warehouse: warehouse,
                unit_list: unit_list,
                tableRows: [],
                cash_receive: 0,
                cash_paid: 0,
                pay_mentMethod_id: parseInt("{{ old('pay_mentMethod_id') }}"),
                payment_status_id: parseInt("{{ old('payment_status_id') }}"),
                warehouse_from_id: parseInt("{{ old('warehouse_from_id') }}"),
                warehouse_to_id: parseInt("{{ old('warehouse_to_id') }}"),
                product_id: parseInt("{{ old('product_id') }}"),
                transfer_date: "{{ old('transfer_date', date('Y-m-d')) }}",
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