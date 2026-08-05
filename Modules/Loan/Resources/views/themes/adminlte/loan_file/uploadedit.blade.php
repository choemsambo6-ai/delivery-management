@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.file',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        {{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.file',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} {{ trans_choice('loan::general.file',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/updateqrcode/'.$qrcode->id.'') }}" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">

                <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name_kh"
                                    class="control-label">ឈ្មោះគណនីខ្មែរ</label>
                                <input type="text" name="name_kh" value="{{ old('name_kh') }}"
                                    id="name_kh"
                                    class="form-control @error('name_kh') is-invalid @enderror" v-model="name_kh" >
                                @error('name_kh')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="account_kh"
                                    class="control-label">លេខគណនីខ្មែរ </label>
                                <input type="number" name="account_kh" value="{{ old('account_kh') }}"
                                    id="account_kh"
                                    class="form-control @error('account_kh') is-invalid @enderror" v-model="account_kh" >
                                @error('account_kh')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="qr_kh" class="control-label">QR Code KHR</label>
                                <input type="file" name="qr_kh"
                                    id="qr_kh"
                                    class="form-control @error('qr_kh') is-invalid @enderror" >
                                @error('qr_kh')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name_en"
                                    class="control-label">ឈ្មោះគណនីដុល្លារ</label>
                                <input type="text" name="name_en" value="{{ old('name_en') }}"
                                    id="name_en"
                                    class="form-control @error('name_en') is-invalid @enderror" v-model="name_en" >
                                @error('name_en')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="account_en"
                                    class="control-label">លេខគណនីដុល្លារ </label>
                                <input type="number" name="account_en" value="{{ old('account_en') }}"
                                    id="account_en"
                                    class="form-control @error('account_en') is-invalid @enderror" v-model="account_en" >
                                @error('account_en')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="qr_en" class="control-label">QR Code USD</label>
                                <input type="file" name="qr_en"
                                    id="qr_en"
                                    class="form-control @error('qr_en') is-invalid @enderror" >
                                @error('qr_en')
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
            </div>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                name_kh: "{{ old('name_kh',$qrcode->name_kh) }}",
                name_en: "{{ old('name_en',$qrcode->name_en) }}",
                account_kh: "{{ old('account_kh',$qrcode->account_kh) }}",
                account_en: "{{ old('account_en',$qrcode->account_en) }}",
                qr_kh: "{{ old('qr_kh',$qrcode->qr_kh) }}",
                qr_en: "{{ old('qr_en',$qrcode->qr_en) }}",
            },
            methods: {
                change_charge() {
                    this.amount = charges[this.loan_charge_id].amount;
                },
                onSubmit() {

                }
            }
        })
    </script>
@endsection