@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('asset::general.asset',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        {{ trans_choice('core::general.add',1) }} {{ trans_choice('asset::general.asset',1) }}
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
                                    href="{{url('asset')}}">{{ trans_choice('asset::general.asset',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.add',1) }} {{ trans_choice('asset::general.asset',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('asset/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}
                                </label>
                                <v-select label="name" :options="branches"
                                          :reduce="branch => branch.id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-on="events"
                                                id="branch_id"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id"
                                       v-model="branch_id">
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="asset_type_id"
                                       class="control-label">{{trans_choice('core::general.type',1)}}

                                </label>
                                <v-select label="name" :options="asset_types"
                                          :reduce="asset_type => asset_type.id"
                                          v-model="asset_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('asset_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-on="events"
                                                id="asset_type_id"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="asset_type_id"
                                       v-model="asset_type_id">
                                @error('asset_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name" class="control-label">ឈ្មោះទ្រព្យ</label>
                                <input type="text" name="name" v-model="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="purchase_date"
                                       class="control-label">{{trans_choice('core::general.date',1)}}ទិញ</label>
                                     <flat-pickr v-model="purchase_date" name="purchase_date" id="purchase_date"
                                                    
                                                    class="form-control  @error('purchase_date') is-invalid @enderror"
                                                    required></flat-pickr>

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-sm-3">
                            <label for="currency_id"
                                class="control-label">{{trans_choice('core::general.currency',1)}}
                            </label>
                            <v-select label="name" :options="currencies"
                                    :reduce="currency => currency.id"                                   
                                    v-model="currency_id">
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('currency_id') is-invalid @enderror"
                                            :required="!currency_id"                                           
                                            v-bind="attributes"
                                            v-on="events"                                           
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="currency_id"
                                v-model="currency_id">
                            @error('currency_id')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="purchase_price"
                                       class="control-label">តម្លៃ</label>
                                <input type="number" name="purchase_price"
                                       class="form-control  @error('purchase_price') is-invalid @enderror"
                                       value="{{old('purchase_price')}}" v-model="purchase_price" step='any' required
                                       id="purchase_price">
                                @error('purchase_price')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="life_span"
                                       class="control-label">រយៈពេលរំលស់ (គិតជាខែ)</label>
                                <input type="number" name="life_span"
                                       class="form-control @error('life_span') is-invalid @enderror"
                                       value="{{old('life_span')}}" v-model="life_span" required
                                       id="life_span">
                                @error('life_span')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="purchase_date"
                                       class="control-label">កាលបរិច្ឆេទរំលស់</label>
                                   <flat-pickr v-model="monthly_date" name="monthly_date" id="monthly_date"
                                                    
                                                    class="form-control  @error('monthly_date') is-invalid @enderror"
                                                    required></flat-pickr>

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="life_span"
                                       class="control-label">លេខយោង</label>
                                <input type="text" name="receipt"
                                       class="form-control @error('receipt') is-invalid @enderror"
                                       value="{{old('receipt')}}" v-model="receipt" required
                                       id="receipt">
                                @error('receipt')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4" style="display:none">
                            <div class="form-group">
                                <label for="salvage_value"
                                       class="control-label">{{trans_choice('asset::general.salvage_value',1)}}</label>
                                <input type="number" name="salvage_value"
                                       class="form-control @error('salvage_value') is-invalid @enderror"
                                       value="{{old('salvage_value')}}" v-model="salvage_value" required
                                       id="salvage_value">
                                @error('salvage_value')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        @foreach($custom_fields as $custom_field)
                            <?php
                            $field = custom_field_build_form_field($custom_field);
                            ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    @if($custom_field->type=='radio')
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @else
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <div class="col-md-9">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                <textarea name="notes" class="form-control  @error('notes') is-invalid @enderror"
                                          placeholder="" v-model="notes"
                                          id="notes" rows="3">{{old('notes')}}</textarea>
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
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                name: "{{old('name')}}",
                asset_type_id: parseInt("{{old('asset_type_id')}}"),
                branch_id: parseInt("{{old('branch_id',auth::user()->branch_id)}}"),
                currency_id: parseInt("{{ old('currency_id',is_home_currency()->id)}}"),
                purchase_date: "{{old('purchase_date')}}",
                purchase_price: "{{old('purchase_price')}}",
                replacement_value: "{{old('replacement_value')}}",
                value: "{{old('value')}}",
                life_span: "{{old('life_span')}}",
                salvage_value: "{{old('salvage_value',0)}}",
                serial_number: "{{old('serial_number')}}",
                bought_from: "{{old('bought_from')}}",
                purchase_year: "{{old('purchase_year')}}",
                receipt: "{{old('receipt')}}",
                status: "{{old('status')}}",
                active: "{{old('active')}}",
                notes: `{{old('notes')}}`,
                branches: {!! json_encode($branches) !!},
                asset_types: {!! json_encode($asset_types) !!},
                currencies:{!! json_encode($currencies) !!},
            }
        })
    </script>
@endsection