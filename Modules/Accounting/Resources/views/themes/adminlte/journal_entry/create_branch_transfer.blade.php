@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        បង្កើតប្រតិបត្ដិការផ្ទេរប្រាក់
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
                                    href="{{url('accounting/journal_entry')}}">ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active">បន្ថែមប្រតិបត្ដិការ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/branch_transfer/configtranferstore')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">ឈ្មោះ</label>
                                <input type="text" name="name" v-model="name"
                                       readonly id="name" 
                                       class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <v-select label="name" :options="currencies"
                                        :reduce="currency => currency.id"
                                        v-on:input="change_currency"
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
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="bank_asset_chart_of_account_id"
                                       class="control-label">ទឹកប្រាក់ក្នុងធនាគារ</label>
                                        <v-select label="gl_code" :options="chart_of_accounts"
                                            :reduce="chart_of_account => chart_of_account.id"                                           
                                            v-model="bank_asset_chart_of_account_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('bank_asset_chart_of_account_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!bank_asset_chart_of_account_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="bank_asset_chart_of_account_id"
                                        v-model="bank_asset_chart_of_account_id">
                                    @error('bank_asset_chart_of_account_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror       
                                   
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="asset_chart_of_account_id"
                                       class="control-label">ទឹកប្រាក់ក្នុងដៃ</label>
                                        <v-select label="gl_code" :options="chart_of_accounts"
                                            :reduce="chart_of_account => chart_of_account.id"                                           
                                            v-model="asset_chart_of_account_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('asset_chart_of_account_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!asset_chart_of_account_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="asset_chart_of_account_id"
                                        v-model="asset_chart_of_account_id">
                                    @error('asset_chart_of_account_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror       
                                   
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exspance_chart_of_account_id"
                                       class="control-label">ចំណាយសេវា</label>
                                        <v-select label="gl_code" :options="exspances"
                                            :reduce="exspance => exspance.id"                                           
                                            v-model="exspance_chart_of_account_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('exspance_chart_of_account_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!exspance_chart_of_account_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="exspance_chart_of_account_id"
                                        v-model="exspance_chart_of_account_id">
                                    @error('exspance_chart_of_account_id')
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
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id: 2,
               
                bank_asset_chart_of_account_id: parseInt("{{old('bank_asset_chart_of_account_id')}}"),
                exspance_chart_of_account_id: parseInt("{{old('exspance_chart_of_account_id')}}"),
                asset_chart_of_account_id: parseInt("{{old('asset_chart_of_account_id')}}"),
                
                name: "គណនីអន្តរសាខា សម្រាប់ប្រតិបត្តិការឆ្លងសាខា សំរាប់ការផ្ញើសាច់ប្រាក់",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                exspances: exspances,
                chart_of_accounts: chart_of_accounts,
            },
            methods: {
               
            }
        })
    </script>
@endsection
