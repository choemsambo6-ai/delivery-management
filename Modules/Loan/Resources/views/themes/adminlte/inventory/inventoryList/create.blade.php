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
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតផលិតផលថ្មី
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
    <div class="container-fluid p-2 row">
        @include('loan::themes.adminlte.inventory.inventory_slidebar')
        <div class="col-md-10">
            <div class="card p-3">
                <form action="{{ url('inventory/inventoryListCreate') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Product Type -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="hidden" name="customer_id" v-model="customer_id">
                                <label>ប្រភេទ​ផលិតផល <span class="text-danger">*</span></label>
                                <v-select
                                        :options="producttype" label="name" :reduce="b => b.id"
                                        v-model="product_type_id" name="product_type_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('product_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!product_type_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="product_type_id" v-model="product_type_id">
                                @error('product_type_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                
                            </div>
                        </div>

                        <!-- Product Name English -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ឈ្មោះ​ផលិតផលអង់គ្លេស <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Name Khmer -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ឈ្មោះ​ផលិតផលខ្មែរ <span class="text-danger">*</span></label>
                                <input type="text" name="name_khr" value="{{ old('name_khr') }}" class="form-control"
                                    required>
                                @error('name_khr')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Code -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>លេខកូដផលិតផល <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code') }}" class="form-control" required>
                                @error('code')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Brand -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ម៉ាក </label>
                                <v-select
                                        :options="brands" label="name" :reduce="b => b.id"
                                        v-model="brand_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('brand_id') is-invalid @enderror"
                                                v-bind="attributes"
                                              
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="brand_id" v-model="brand_id">
                                @error('brand_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                      

                        <!-- Category -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ប្រភេទផលិតផល <span class="text-danger">*</span></label>
                                <v-select
                                        :options="categories" label="name" :reduce="b => b.id"
                                        v-model="category_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('category_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!category_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="category_id" v-model="category_id">
                                @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Unit -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ឯកតាផលិតផល <span class="text-danger">*</span></label>
                                <v-select
                                        :options="units" label="name" :reduce="b => b.id"
                                        v-model="unit_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('unit_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!unit_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="unit_id" v-model="unit_id">
                                @error('unit_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>

                        <!-- Sale Unit -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ឯកតាលក់ <span class="text-danger">*</span></label>
                                 <v-select
                                        :options="units" label="name" :reduce="b => b.id"
                                        v-model="sale_unit_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('sale_unit_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!sale_unit_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="sale_unit_id" v-model="sale_unit_id">
                                @error('sale_unit_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                                
                            </div>
                        </div>

                        <!-- Purchase Unit -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ឯកតាទិញ <span class="text-danger">*</span></label>
                                <v-select
                                        :options="units" label="name" :reduce="b => b.id"
                                        v-model="purchase_unit_id">
                                     <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('purchase_unit_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!purchase_unit_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="purchase_unit_id" v-model="sale_unit_id">
                                @error('purchase_unit_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                                
                            </div>
                        </div>

                        <!-- Product Cost -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>ផ្លៃដើម <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="cost" value="{{ old('cost') }}"
                                    class="form-control" required>
                                @error('cost')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Price -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>តម្លៃផលិតផល <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                                    class="form-control" required>
                                @error('price')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Alert Quantity -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>បរិមាណជូនដំណឹង <span class="text-danger">*</span></label>
                                <input type="number" name="alert_quantity" value="{{ old('alert_quantity') }}"
                                    class="form-control" required>
                                @error('alert_quantity')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Tax -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>គ្រប់គ្រងផលិតផល ពន្ធ <span class="text-danger">*</span></label>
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
                        </div>

                        <!-- Tax Method -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>វិធីសាស្រ្តគិតពន្ធ <span class="text-danger">*</span></label>
                                <select name="tax_method" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="1" {{ old('tax_method') == 1 ? 'selected' : 'selected' }}>Exclusive</option>
                                    <option value="2" {{ old('tax_method') == 2 ? 'selected' : '' }}>Inclusive</option>
                                </select>
                                @error('tax_method')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Image -->
                        <div class="col-md-6">
                            <label>Product Image</label>
                            <input type="file" name="image" class="form-control">
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Product Details -->
                        <div class="col-md-12">
                            <label>ព​ត៌​មាន​លម្អិត</label>
                            <textarea name="product_details" class="form-control">{{ old('product_details') }}</textarea>
                            @error('product_details')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="form-group text-right mt-3">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-bookmark" aria-hidden="true"></i> រក្សាទុក</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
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
@endsection
@section('scripts')
    <script>
        new Vue({
            el: '#app',
            data: {
                product_type_id: "{{ old('type_id') }}", // Load old value from Laravel
                producttype: product_typeList, 
                brands: brands,    
                categories:categories,
                customer_id: parseFloat("{{ old('customer_id',$_GET['customer_id']) }}"),
                units:units,
                brand_id: parseFloat("{{ old('brand_id') }}"),
                category_id: parseFloat("{{ old('category_id') }}"),
                unit_id: parseFloat("{{ old('unit_id') }}"),
                sale_unit_id: parseFloat("{{ old('sale_unit_id') }}"),
                purchase_unit_id: parseFloat("{{ old('purchase_unit_id') }}"),
                sale_unit_id: parseFloat("{{ old('sale_unit_id') }}"),
                
            },
            methods: {
                
                
            }
        });
    </script>
@endsection