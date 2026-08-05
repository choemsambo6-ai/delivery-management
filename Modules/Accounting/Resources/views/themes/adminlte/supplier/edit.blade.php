@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} អ្នកផ្គត់ផ្គង់
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        {{ trans_choice('core::general.edit',1) }} អ្នកផ្គត់ផ្គង់
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('user')}}">អ្នកផ្គត់ផ្គង់</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} អ្នកផ្គត់ផ្គង់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('accounting/supplier/'.$supplier->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="branch_id"
                                        class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="full_name"
                                    class="control-label">Full Name</label>
                                <input type="text" name="full_name" v-model="full_name"
                                    id="full_name"
                                    class="form-control @error('full_name') is-invalid @enderror" required>
                                @error('full_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="phone"
                                       class="control-label">Phone</label>
                                <input type="number" name="phone" v-model="phone"
                                       id="phone"
                                       class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type"
                                       class="control-label">ប្រភេទ</label>
                                <select class="form-control @error('type') is-invalid @enderror" name="type"
                                        id="type" v-model="type">
                                    <option value="type">Supplier</option>
                                    <option value="vander">Vander</option>
                                </select>
                                @error('type')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="contract_date"
                                    class="control-label">Contract Date</label>
                                <flat-pickr v-model="contract_date"
                                    class="form-control  @error('contract_date') is-invalid @enderror"
                                    name="contract_date" required>
                                </flat-pickr>
                                @error('contract_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="contract_end"
                                    class="control-label">Contract End</label>
                                <flat-pickr v-model="contract_end"
                                    class="form-control  @error('contract_end') is-invalid @enderror"
                                    name="contract_end" required>
                                </flat-pickr>
                                @error('contract_end')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description"
                                       class="control-label">Description</label>
                                <textarea type="text" name="description" id="description" v-model="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="3"></textarea>
                                @error('description')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                full_name: "{{old('full_name',$supplier->full_name)}}",
                phone: "{{old('phone',$supplier->phone)}}",
                type: "{{old('type',$supplier->type)}}",
                contract_date: "{{old('contract_date',$supplier->contract_date)}}",
                contract_end: "{{old('contract_end',$supplier->contract_end)}}",
                description: `{{old('description',$supplier->description)}}`,
                branch_id: "{{old('branch_id',$supplier->branch_id) }}",
            },
            created: function () {},
            methods: {}
        })
    </script>
@endsection