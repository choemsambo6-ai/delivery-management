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
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតថ្នាក់សិក្សា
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
    <section class="container-fluid">
        <div class="card p-3">
            <form action="{{ url('inventory/adjustmentCreate') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Adjustment Date -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="adjustment_date">Adjustment Date <span style="color:red;">*</span></label>
                            <input type="date" name="adjustment_date" value="{{ old('adjustment_date') }}"
                                class="form-control" required>
                            @error('adjustment_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Branch -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="branch_id">Branch <span style="color:red;">*</span></label>
                            <select name="branch_id" id="branch_id" class="form-control" required>
                                <option value="">Select Branch</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Delivery Note & Document -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="invoice_no">Invoice</label>
                            <input type="text" name="invoice_no" value="{{ old('invoice_no') }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="document">Attach Document</label>
                            <input type="file" name="document" id="document" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Note -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="note">Note</label>
                            <textarea name="note" rows="3" class="form-control">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Quantity</th>
                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.items" :key="index">
                                    <td><input type="text" v-model="item.name" class="form-control"
                                            :name="'items[' + index + '][name]'"></td>
                                    <td><input type="text" v-model="item.code" class="form-control"
                                            :name="'items[' + index + '][code]'"></td>
                                    <td><input type="number" v-model.number="item.qty" class="form-control"
                                            :name="'items[' + index + '][qty]'"></td>
                                    <td><button type="button" @click="removeItem(index)"
                                            class="btn btn-danger btn-sm">X</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" @click="addItem" class="btn btn-primary btn-sm">Add Product</button>
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-group text-right">
                    <button type="submit" class="btn btn-primary">Save Adjustment</button>
                </div>
            </form>
        </div>
    </section>
@endsection
