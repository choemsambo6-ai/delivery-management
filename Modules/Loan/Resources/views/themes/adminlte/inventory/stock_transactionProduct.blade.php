@extends('core::layouts.master')

@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ __('Stock Transaction') }}
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('inventory/stock_transaction') }}">
                                <i class="fas fa-info"></i> ប្រតិបត្ដិការសម្ភារះ
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-eye"></i> បញ្ជីប្រតិបត្តិការផលិតផល
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h4>Add Product</h4>
                <p class="text-muted">The field labels marked with * are required input fields.</p>
            </div>
        </div>

        <form action="{{ url('inventory/stock_transaction') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Product Type -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="type">Product Type *</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="standard">Standard</option>
                            <option value="service">Service</option>
                        </select>
                    </div>
                </div>

                <!-- Product Name English -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="name_en">Product Name English</label>
                        <input type="text" name="name_en" id="name_en" class="form-control">
                    </div>
                </div>

                <!-- Product Name Khmer -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="name_kh">Product Name Khmer *</label>
                        <input type="text" name="name_kh" id="name_kh" class="form-control" required>
                    </div>
                </div>

                <!-- Product Code -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="code">Product Code *</label>
                        <div class="input-group">
                            <input type="text" name="code" id="code" class="form-control" required>
                            <button type="button" class="btn btn-warning"><i class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Barcode Symbology -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="barcode">Barcode Symbology *</label>
                        <select name="barcode" id="barcode" class="form-control" required>
                            <option value="code128">Code 128</option>
                            <option value="ean13">EAN-13</option>
                            <option value="upc">UPC</option>
                        </select>
                    </div>
                </div>

                <!-- Brand -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="brand_id">Brand</label>
                        <select name="brand_id" id="brand_id" class="form-control">
                            <option value="">Select Brand...</option>
                            {{-- @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>

                <!-- Category -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Select Category...</option>
                            {{-- @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>

                <!-- Product Unit -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="unit_id">Product Unit *</label>
                        <select name="unit_id" id="unit_id" class="form-control" required>
                            <option value="">Select Product Unit...</option>
                            {{-- @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Sale Unit -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="sale_unit">Sale Unit</label>
                        <select name="sale_unit" id="sale_unit" class="form-control">
                            <option value="">Nothing selected</option>
                            {{-- @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>

                <!-- Purchase Unit -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="purchase_unit">Purchase Unit</label>
                        <select name="purchase_unit" id="purchase_unit" class="form-control">
                            <option value="">Nothing selected</option>
                            {{-- @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>

                <!-- Product Cost -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="cost">Product Cost *</label>
                        <input type="number" step="0.01" name="cost" id="cost" class="form-control"
                            required>
                    </div>
                </div>

                <!-- Product Price -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="price">Product Price *</label>
                        <input type="number" step="0.01" name="price" id="price" class="form-control"
                            required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Alert Quantity -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="alert_quantity">Alert Quantity</label>
                        <input type="number" name="alert_quantity" id="alert_quantity" class="form-control">
                    </div>
                </div>

                <!-- Product Tax -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tax_id">Product Tax</label>
                        <select name="tax_id" id="tax_id" class="form-control">
                            <option value="">No Tax</option>
                            {{-- @foreach ($taxes as $tax)
                                <option value="{{ $tax->id }}">{{ $tax->name }} ({{ $tax->rate }}%)</option>
                            @endforeach --}}
                        </select>
                    </div>
                </div>

                <!-- Tax Method -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tax_method">Tax Method</label>
                        <select name="tax_method" id="tax_method" class="form-control">
                            <option value="exclusive">Exclusive</option>
                            <option value="inclusive">Inclusive</option>
                        </select>
                    </div>
                </div>

                <!-- Featured -->
                <div class="col-md-3 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="featured" id="featured" class="form-check-input">
                        <label for="featured" class="form-check-label">Featured</label>
                        <small class="text-muted d-block">Featured product will be displayed in POS</small>
                    </div>
                </div>
            </div>

            <!-- Product Image -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <label for="image">Product Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>
            </div>

            <!-- Submit -->
            <div class="row mt-4">
                <div class="col-md-12 text-right">
                    <button type="submit" class="btn btn-success">Save Product</button>
                </div>
            </div>

        </form>
    </div>
@endsection
