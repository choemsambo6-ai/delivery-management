@extends('core::layouts.master')
@section('title')
    {{ trans_choice('setting::general.general',1) }} {{ trans_choice('setting::general.setting',2) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Exchange Rate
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
                        <li class="breadcrumb-item active">Exchange Rate</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('setting/exchangerate_store')}}" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="rate_bid"
                                            class="control-label">ទិញ (Bid)<span style="font-size:8px"> Price at which the buyer is willing to pay</span></label>
                                        <input type="number" name="rate_bid" v-model="rate_bid"
                                            id="rate_bid"
                                            class="form-control numeric @error('rate_bid') is-invalid @enderror" step='any' required>
                                        @error('rate_bid')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="rate_Ask"
                                            class="control-label">លក់ (Ask)<span style="font-size:8px"> Price at which the seller is willing to sell</span></label>
                                        <input type="number" name="rate_Ask" v-model="rate_Ask"
                                            id="rate_Ask"
                                            class="form-control numeric @error('rate_Ask') is-invalid @enderror" step='any' required>
                                        @error('rate_Ask')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="rate_nbc"
                                            class="control-label">អត្រាប្ដូរប្រាក់ធានាគារជាតិ (NBC)</label>
                                        <input type="number" name="rate_nbc" v-model="rate_nbc"
                                            id="rate_nbc"
                                            class="form-control numeric @error('rate_nbc') is-invalid @enderror" step='any' required>
                                        @error('rate_nbc')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="rate_date"
                                            class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                        <flat-pickr
                                                v-model="rate_date"
                                                class="form-control  @error('rate_date') is-invalid @enderror"
                                                name="rate_date" required>
                                        </flat-pickr>
                                        @error('rate_date')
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
        <div class="card card-bordered card-preview">
            <div class="card-body">
                <table id="data-table" class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                ល.រ
                            </a>
                        </th>
                        <th>
                            បញ្ចូលដោយ
                        </th>                       
                        <th>
                            ទិញចូល (Bid)
                        </th>
                        <th>
                            លក់ចេញ (Ask)
                        </th>
                        <th>
                            អត្រាប្ដូរប្រាក់ធានាគារជាតិ (NBC Rate)
                        </th>
                        <th>
                            កាលបរិច្ឆេទ
                        </th>                                                        
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php $i=1;?>
                        @foreach($data as $key)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $key->first_name }} {{ $key->last_name }}</td>                            
                            <td>{{ number_format($key->rate_buy,2) }}</td>
                            <td>{{ number_format($key->rate_sale,2) }}</td>
                            <td>{{ number_format($key->nbc_rate,2) }}</td>
                            <td>{{ $key->rate_date }}</td>
                            <td></td>
                        </tr>
                        @endforeach
                    
                    </tbody>
                    
                </table>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                rate_bid: "{{old('amount_usd')}}",
                rate_Ask: "{{old('amount_kh')}}",
                rate_nbc: "{{old('rate_nbc')}}",
                rate_date: "{{old('date',date('Y-m-d'))}}",              
            },
        })
    </script>
     <script>
        $(document).ready(function () {

            $('#data-table').DataTable();
        })
    </script>
@endsection