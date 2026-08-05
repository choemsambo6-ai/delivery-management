@extends('core::layouts.master')

@section('title', 'Edit Purchase Return')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-edit"></i> Edit Purchase Return</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div id="app" class="container-fluid">
         <div class="card p-3">
            <form action="{{ url('inventory/purchaseReturnEdit/' . $purchaseReturn->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3 g-3 p-2">
                    <div class="form-group col-md-12">
                        <label>ជ្រើសរើសឯកសារយោងបញ្ជាទិញ <sup class="req text-danger">*</sup></label>
                        <v-select label="reference_no" :options="purchase_list" :reduce="b => b.id" v-model="purchase_id"
                            class="v-select-sm" v-on:input="addProductToTable">
                            <template #search="{attributes, events}">
                                <input autocomplete="off" class="vs__search @error('purchase_id') is-invalid @enderror"
                                    v-bind="attributes" v-bind:required="!purchase_id" v-on="events" />
                            </template>
                        </v-select>
                        <input type="hidden" name="purchase_id" v-model="purchase_id">
                        @error('purchase_id')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="mb-3 p-2">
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
                                        readonly="true"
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>ចំណាំផ្សេង</label>
                            <textarea name="return_note" class="form-control" rows="2">{{ old('return_note',$purchaseReturn->staff_note) }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>បុគ្គលិកចំណាំ</label>
                            <textarea name="staff_note" class="form-control" rows="2">{{ old('staff_note',$purchaseReturn->staff_note) }}</textarea>
                        </div>
                    </div>
                </div>
                <!-- Submit -->
                <div class="form-group text-right mt-3">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-bookmark" aria-hidden="true"></i>
                        រក្សាទុក</button>
                </div>
            </form>
        </div>
        
    </div>
@endsection
@section('scripts')
    <script>
        new Vue({
            el: '#app',
            data: {
                product_purchase_list: product_purchase,
                purchase_list: purchase_list,
                purchase_id:  parseInt("{{ old('purchase_id',$purchaseReturn->purchase_id) }}"),
                unit_list: unit_list,
                tableRows: [],
                product_id: parseInt("{{ old('product_id') }}"),
                unit_id: [],
            },
            mounted() {
                // Run on page/component load
                const defaultProductId = this.purchase_id;
                if (defaultProductId) {
                this.addProductToTable(defaultProductId);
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
            },
            methods: {
                formatNumber(value) {
                    return new Intl.NumberFormat().format(value);
                },
                removeComma(value) {
                    return value.replace(/,/g, "");
                },
               addProductToTable(purchaseId) {
                // Get all matching purchases
                
                const purchases = this.product_purchase_list.filter(p => p.purchase_id === purchaseId);

                if (!purchases.length) return;

                    purchases.forEach(purchase => {
                        // Prevent adding the same product twice
                            const exists = this.tableRows.some(r => r.id === purchase.id);
                            if (exists) {
                                // alert('ផលិតផលនេះត្រូវបានជ្រើសរួចហើយ!');
                                // this.purchase_id = null;
                                return;
                            }

                        // Add to table
                        this.tableRows.push({
                        id: purchase.id,
                        name: purchase.name,
                        code: purchase.code,
                        qty: purchase.qty,
                        unit_id: purchase.unit_id,
                        unit_price: this.formatNumber(purchase.unit_price), // string for display
                        discount: 0,
                        tax: 0,
                        subtotal: purchase.subtotal // keep raw number for calculation
                        });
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