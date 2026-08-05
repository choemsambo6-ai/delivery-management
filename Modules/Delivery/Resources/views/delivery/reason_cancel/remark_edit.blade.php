@extends('core::layouts.master')
@section('title')
កែប្រែហេតុផល
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit',1) }} ហេតុផល
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} ហេតុផល</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('delivery/reason_cancel/'.$remark->id.'/update_remark') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_en"
                                       class="control-label">ឈ្មោះជាភាសាអង់គ្លេស</label>
                                <input type="text" name="name_en" id="name_en" v-model="name_en"
                                       class="form-control @error('name_en') is-invalid @enderror" required>
                                @error('name_en')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_kh"
                                       class="control-label">ឈ្មោះជាភាសាខ្មែរ</label>
                                <input type="text" name="name_kh" id="name_kh" v-model="name_kh"
                                       class="form-control @error('name_kh') is-invalid @enderror" required>
                                @error('name_kh')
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
                branch_id: parseInt("{{old('branch_id',$remark->branch_id)}}"),
                name_en: "{{old('name_en',$remark->name_en)}}",
                name_kh: "{{old('name_kh',$remark->name_kh)}}",
                service_fee:  "{{old('service_fee',$remark->service_fee)}}",
               
            }
        })
    </script>
@endsection