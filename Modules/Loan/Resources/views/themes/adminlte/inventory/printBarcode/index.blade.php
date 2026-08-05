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
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> ព្រីនបាកូដ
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
        <div class="card p-4">
            <h6 style="font-weight: bold;"><i class="fa fa-cogs"></i> {{ trans_choice('loan::general.printBarcode', 1) }}
            </h6>
            <p class="text-muted">The field labels marked with * are required input fields.</p>

            <form action="{{ url('inventory/printBarcodePDF') }}" method="">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="product"></label>
                            <div class="input-group mb-3">
                                <span class="input-group-text rounded-0"><i class="fa fa-barcode"></i></span>
                                <input type="text" name="product" id="product" class="form-control"
                                    placeholder="Enter product code or name" required>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="paper_size"> {{ trans_choice('loan::general.paperSize', 1) }}</label>
                            <select name="paper_size" id="paper_size" class="form-control">
                                <option value="24">24 mm (0.94 inch)</option>
                                <option value="36">36 mm (1.41 inch)</option>
                                <option value="48">48 mm (1.89 inch)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label>Print:</label><br>
                    <label><input type="checkbox" name="options[]" value="name"> Product Name</label>
                    <label class="ms-3"><input type="checkbox" name="options[]" value="price"> Price</label>
                    <label class="ms-3"><input type="checkbox" name="options[]" value="promo"> Promotional Price</label>
                </div>
                <button type="submit" class="btn btn-warning">Submit</button>
            </form>
        </div>
    </div>
@endsection
