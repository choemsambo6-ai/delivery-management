@extends('core::layouts.master')

@section('title')
    {{ trans_choice('loan::general.qrcode_scanner', 1) }}
@endsection

@section('styles')
    <style>
        .required {
            color: red;
        }
    </style>
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('loan') }}"><i class="fas fa-info"></i> ប្រតិបត្ដិការ</a></li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{ trans_choice('loan::general.qrcode_scanner', 1) }}
                            <a href="#" onclick="window.history.back()" class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-info">
                    <h5 class="mb-0 text-dark">{{ trans_choice('loan::general.create_delivery', 1) }}</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url('delivery/store') }}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            {{-- <label for="product">{{ trans_choice('core::general.select_product', 1) }} <span class="required">*</span></label> --}}
                            <label for="product"> ជ្រើសរើស  <span class="required">*</span></label>
                            <input type="text" name="product" id="product" class="form-control" placeholder="Search Product Name / Barcode">
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-align-item-center">ល.រ</th>
                                        <th class="text-align-item-center">ទីតាំង</th>
                                        <th class="text-align-item-center">សេវាដឹក</th>
                                        <th class="text-align-item-center">លេខអ្នកទទួល</th>
                                        <th class="text-align-item-center">រូបិយប័ណ្ណ (Currency)</th>
                                        <th class="text-align-item-center">ទឹកប្រាក់ COD</th>
                                        <th class="text-align-item-center">ចំណាំ</th>
                                        <th class="text-align-item-center">Select</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><input type="text" name="customer[]" class="form-control" readonly></td>
                                        <td><input type="text" name="destination_zone[]" class="form-control"></td>
                                        <td><input type="text" name="destination_phone[]" class="form-control"></td>
                                        <td><input type="text" name="service_fee[]" class="form-control"></td>
                                        <td><input type="text" name="amount_usd[]" class="form-control" required></td>
                                        <td><input type="text" name="amount_khr[]" class="form-control" required></td>
                                        <td><input type="text" name="note[]" class="form-control"></td>
                                        
                                    </tr>
                                </tbody>
                                
                            </table>
                            <div class="text-dark float-right">
                                    <button type="submit" class="btn" style="background-color: blue; color:white;">{{ trans_choice('core::general.save', 1) }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    
@endsection