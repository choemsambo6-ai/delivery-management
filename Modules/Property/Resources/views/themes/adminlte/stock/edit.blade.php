@extends('core::layouts.master')
@section('title')
កែប្រែព័ត៌មានដីឡូ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        កែប្រែព័ត៌មានដីឡូ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">កែប្រែព័ត៌មានដីឡូ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ route('property.update',$property_list->id) }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">       
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2 @error('branch_id') is-invalid @enderror" name="branch_id" required>
                                    <option value="" disabled  selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option @if($property_list->branch_id == $key->id) selected @endif value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>              
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">ចំណងជើងអចលនទ្រព្យ (Property Title) *</label>
                                <input value="{{ $property_list->property_title }}" type="text" name="property_title" v-model="property_title"
                                       id="name"
                                       class="form-control @error('property_title') is-invalid @enderror" required>
                                @error('property_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">កូដសម្គាល់ដីឡូ (Property Code) *</label>
                                <input value="{{ $property_list->property_code }}" type="text" name="property_code" v-model="property_code"
                                       id="name"
                                       class="form-control @error('property_code') is-invalid @enderror" required>
                                @error('property_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name_khr"
                                       class="control-label">ទំហំដី (Land Size)*</label>
                                <input value="{{ $property_list->land_size }}" type="text" name="land_size" v-model="land_size"
                                       id="land_size"
                                       class="form-control @error('land_size') is-invalid @enderror" required >
                                @error('land_size')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gl_code"
                                       class="control-label">ចំនូនដីឡូ (Land Qty)*</label>
                                <input  value="{{ $property_list->land_qty }}"  type="number" name="land_qty" v-model="land_qty"
                                       id="land_qty"
                                       class="form-control @error('land_qty') is-invalid @enderror" required>
                                @error('land_qty')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gl_code"
                                       class="control-label">តម្លៃក្នុងមួយឡូ (Price per Unit)*</label>
                                <input value="{{ $property_list->price_per_unit }}" type="number" name="price_per_unit" v-model="price_per_unit"
                                       id="price_per_unit"
                                       class="form-control @error('price_per_unit') is-invalid @enderror" required>
                                @error('gl_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gl_code"
                                       class="control-label">តម្លៃសរុប (Total Price)*</label>
                                <input value="{{ $property_list->total_price }}" type="number" name="total_price" v-model="total_price"
                                       id="gl_code"
                                       class="form-control @error('total_price') is-invalid @enderror" required>
                                @error('total_price')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="active"
                                       class="control-label">{{trans_choice('core::general.active',1)}}</label>
                                <select class="form-control select2 @error('active') is-invalid @enderror" name="active" >
                                    <option @if($property_list->active == 0) selected @endif value="0">{{trans_choice('core::general.no',1)}}</option>
                                    <option @if($property_list->active == 1) selected @endif value="1">{{trans_choice('core::general.yes',1)}}</option>
                                </select>
                                @error('active')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                <textarea type="text" name="notes" class="form-control @error('notes') is-invalid @enderror"> {{ $property_list->notes }}</textarea>
                                @error('notes')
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
    <style>
        .select2-container--default .select2-selection--single .select2-selection__arrow,
        .select2-container .select2-selection--single{
            height: 38px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 27px !important;
        }
    </style>
@endsection
@section('scripts')
    <script>
         $('.select2').select2({width: "100%"});
       //  $('#branch_id').select2();
        // var app = new Vue({
        //     el: "#app",
        //     data: {
        //         name: "{{old('name')}}",
        //         account_type: "{{old('account_type')}}",
        //         parent_id: "{{old('parent_id')}}",
        //         gl_code: "{{old('gl_code')}}",
        //         allow_manual: "{{old('active',1)}}",
        //         active: "{{old('active',1)}}",
        //         notes: "{{old('notes')}}",
        //         name_khr: "{{old('name_khr')}}",
        //     }
        // });
       
    </script>
@endsection
