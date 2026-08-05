@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('core::general.account',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.add',1) }} {{ trans_choice('core::general.account',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('accounting/chart_of_account')}}">{{ trans_choice('accounting::general.chart_of_account',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.add',1) }} {{ trans_choice('core::general.account',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/chart_of_account/store')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="account_type"
                                       class="control-label">{{trans_choice('core::general.account',1)}} {{trans_choice('core::general.type',1)}}</label>
                                <select class="form-control @error('account_type') is-invalid @enderror"
                                        name="account_type"
                                        id="account_type" v-model="account_type">
                                    <option value="asset">{{trans_choice('accounting::general.asset',1)}}</option>
                                    <option value="expense">{{trans_choice('accounting::general.expense',1)}}</option>
                                    <option value="income">{{trans_choice('accounting::general.income',1)}}</option>
                                    <option value="equity">{{trans_choice('accounting::general.equity',1)}}</option>
                                    <option value="liability">{{trans_choice('accounting::general.liability',1)}}</option>
                                    
                                </select>
                                @error('account_type')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="parent_id"
                                       class="control-label">{{trans_choice('core::general.parent',1)}}</label>
                                <select class="form-control @error('parent_id') is-invalid @enderror" name="parent_id"
                                        id="parent_id" v-model="parent_id">
                                    <option value=""></option>
                                    @foreach($chart_of_accounts as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group col-sm-4">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">{{trans_choice('core::general.account_name',1)}}</label>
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name_khr"
                                       class="control-label">{{trans_choice('core::general.account_namekhr',1)}}</label>
                                <input type="text" name="name_khr" v-model="name_khr"
                                       id="name_khr"
                                       class="form-control @error('name_khr') is-invalid @enderror" required>
                                @error('name_khr')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gl_code"
                                       class="control-label">{{trans_choice('accounting::general.gl_code',1)}}</label>
                                <input type="text" name="gl_code" v-model="gl_code"
                                       id="gl_code"
                                       class="form-control @error('gl_code') is-invalid @enderror" required>
                                @error('gl_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="allow_manual"
                                       class="control-label">{{trans_choice('accounting::general.manual_entries_allowed',1)}}</label>
                                <select class="form-control @error('allow_manual') is-invalid @enderror"
                                        name="allow_manual"
                                        id="allow_manual" v-model="allow_manual">
                                    <option value="0">{{trans_choice('core::general.no',1)}}</option>
                                    <option value="1">{{trans_choice('core::general.yes',1)}}</option>
                                </select>
                                @error('allow_manual')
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
                                <select class="form-control @error('active') is-invalid @enderror" name="active"
                                        id="active" v-model="active">
                                    <option value="0">{{trans_choice('core::general.no',1)}}</option>
                                    <option value="1">{{trans_choice('core::general.yes',1)}}</option>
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
                                <textarea type="text" name="notes" v-model="notes"
                                          id="notes"
                                          class="form-control @error('notes') is-invalid @enderror">
                                </textarea>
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
            el: "#app",
            data: {
                name: "{{old('name')}}",
                currency_id: "{{old('currency_id')}}",
                account_type: "{{old('account_type')}}",
                parent_id: "{{old('parent_id')}}",
                gl_code: "{{old('gl_code')}}",
                allow_manual: "{{old('active',1)}}",
                active: "{{old('active',1)}}",
                notes: "{{old('notes')}}",
                name_khr: "{{old('name_khr')}}",
                currencies: {!! json_encode($currencies) !!},
            }
        })
    </script>
@endsection
