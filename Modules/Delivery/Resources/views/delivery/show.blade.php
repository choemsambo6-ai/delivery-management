@extends('core::layouts.master')
@section('title')
    Delivery Detail
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('payroll')}}"><i class="fas fa-home"></i> បញ្ជីរគ្រប់គ្រងដឹកជញ្ជូន</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> ព័ត៌មានលំអិតដឹកជញ្ជូន</li>

                            <a href="#" onclick="window.history.back()"
                                    class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                    <span><i class="fas fa-arrow-left"></i> 
                                    {{ trans_choice('core::general.back',1) }}
                                </span>
                            </a>

                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card with-border" style="padding:10px;">
                        <h3 class="card-title"><i class="fas fa-list"></i> ប្រតិបត្តិការ លំអិត</h3>
                    </div>

                    <div class="card-body">
                        <div style="width: 100%;">
                            <table style="width: 55%;float: left;">
                                <tr>
                                    <td style="padding: 15px 0px;">កាលបរិច្ឆេទបញ្ចូលបុង</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">កាលបរិច្ឆេទចុងក្រោយ</td>
                                    
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">លេខqr</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">អតិថិជន</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">តំបន់</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">លេខអ្នកទទួល</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">តម្លៃ COD</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">សេវាដឹក</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">សេវាខេត្ត</td>
                                </tr>
                            </table>
                            <table style="width: 45%;">
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->submitted_on_date}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->update_status_date}}</td>
                                    
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->qrcode_number}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->client}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->zone_name}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: {{$data->destination_phone}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: <span>{{$data->cod_usd}} $</span> | <span>{{$data->cod_khr}} ៛</span></td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: <span>{{$data->service_fee}} $</span> | <span>{{$data->service_feekhr}} ៛</span></td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0px;">: <span>{{$data->service_feecar}} $</span> | <span>{{$data->service_feecar_khr}} ៛</span></td>
                                </tr>
                            </table>

                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card" style="padding:10px;">
                        <h6 class="card-title"><i class="fas fa-list"></i>តាមដានអីវ៉ាន់លេខដឹកជញ្ជូន : {{$data->delivery_number}}</h6>

                        <div class="card-tools">
                           
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>កាលបរិច្ចេទ</th>
                                    <th>ស្ថានភាព</th>
                                    <th>បុគ្គលិកដឹក</th>
                                    <th>សកម្មភាព</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tracking as $key)
                                <tr>
                                    <td>{{$key->created_at}}</td>
                                    <td>
                                        @if($key->delivery_transaction_type_id ==2)
                                        <span><i class="fas fa-box-open" aria-hidden="true" ></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==1)
                                        <span><i class="fas fa-boxes" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                       
                                        @elseif($key->delivery_transaction_type_id ==3)
                                        <span><i class="fa fa-cart-plus" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==4)
                                         <span><i class="fa fa-taxi" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==5)
                                        <span><i class="fa fa-user" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==6)
                                        <span><i class="fa fa-ban" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==7)
                                        <span></span><i class="fa fa-undo" aria-hidden="true"></i></span style="padding-left: 10px"><span>{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==8)
                                        <span><i class="fa fa-archive" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==9)
                                        <span>{{$key->transactions_name}}</span>
                                         @elseif($key->delivery_transaction_type_id ==10)
                                        <span>{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==11)
                                        <span>{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==12)
                                        <span>{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==13)
                                        <span>{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==14)
                                        <span>{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==15)
                                        <span><i class="fa fa-money" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
                                        @elseif($key->delivery_transaction_type_id ==16)
                                        <span>{{$key->transactions_name}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $key->delivery_by ?? 'N/A' }}
                                    </td>
                                    <td>
                                         <a href="{{url('delivery/tracking_delivery?delivery_number=' .$key->delivery_number.'') }}"
                                                       class="btn btn-info btn-sm">
                                                        <i class="fas fa-angle-double-right"></i>
                                                    </a>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

@endsection