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
            <form action="{{ url('inventory/adjustmentEdit/' . $adjustment->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <label>Adjustment Date <span style="color:red">*</span></label>
                        <input type="date" name="adjustment_date"
                            value="{{ old('adjustment_date', $adjustment->adjustment_date) }}" class="form-control"
                            required>
                        @error('adjustment_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label>Branch <span style="color:red">*</span></label>
                        <select name="branch_id" class="form-control" required>
                            <option value="">Select Branch</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ old('branch_id', $adjustment->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label>Invoice</label>
                        <input type="text" name="invoice_no" value="{{ old('invoice_no', $adjustment->invoice_no) }}"
                            class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Attach Document</label>
                        <input type="file" name="document" class="form-control">
                        @if ($adjustment->document)
                            <a href="{{ asset('storage/' . $adjustment->document) }}" target="_blank"> </a>
                        @endif
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <label>Note</label>
                        <textarea name="note" class="form-control" rows="3">{{ old('note', $adjustment->note) }}</textarea>
                    </div>
                </div>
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
                <div class="mt-3 text-right">
                    <a href="{{ url('inventory/adjustmentList') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Update Adjustment</button>
                </div>
            </form>
        </div>
    </section>
@endsection
