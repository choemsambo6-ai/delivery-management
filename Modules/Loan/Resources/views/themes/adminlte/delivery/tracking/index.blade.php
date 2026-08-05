@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.manage_delivery', 2) }}
@endsection
@section('styles')
    <style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
    </style>
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីគ្រប់គ្រង់ការដឹកជញ្ជូន</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
         <div class="card">
            <div class="card-body">
                <h5>តាមដានព័ត៌មាន ដឹកជញ្ជូនលំអិត</h5>
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row d-none">
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label for="delivery_number" class="control-label">
                                    សម្គាល់អំពីការដឹកជញ្ជូន​
                                </label>
                                <input type="text" name="delivery_number" id="delivery_number" placeholder="បញ្ចូលលេខកូដ" class="form-control input-sm @error('delivery_number') is-invalid @enderror" value="{{ old('delivery_number', $delivery_number ?? '') }}" min="0" step="1" required/>
                                @error('delivery_number')
                                    <span class="invalid-feedback d-block">
                                    <strong>{{ $errors->first('delivery_number') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-1" style="margin-top: 35px">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0 table-responsive">
                <table id="data-table" class="table table-striped table-condensed table-hover">
                    <thead>
                        <tr>
                            <th style="white-space: nowrap;">
                                <span>Code</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>Tracking ID</span>
                            </th>
                             <th style="white-space: nowrap;">
                                <span>Total Amount($)</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>Total Amount (៛)</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>Service fee ($)</span>
                            </th>
                             <th style="white-space: nowrap;">
                                <span>Service fee (៛)</span>
                            </th>
                             <th style="white-space: nowrap;">
                                <span>Service Car ($)</span>
                            </th>
                             <th style="white-space: nowrap;">
                                <span>Service Car (៛)</span>
                            </th>
                            <th style="white-space: nowrap;">
                                <span>Transaction</span>
                            </th>
                            <th style="white-space: nowrap;width:100px">
                                <span>Delivery by</span>
                            </th>
                            
                        </tr>
                    </thead>
                    <tbody>
                       @if($delivery_number)
                            @foreach($data as $key)
                                <tr>
                                    <td style="white-space: nowrap;">
                                        <span>{{$key->client}}</span><br>
                                        <span>{{$key->delivery_number}}</span><br>
                                        <span style="font-weight: bold;font-style: italic;font-size:12px">Create by: {{ $key->create_name ?? 'N/A' }}</span>
                                      
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <span>{{ 'T' . str_pad($key->transaction_id, 6, '0', STR_PAD_LEFT) }}</span><br>
                                         <span>{{$key->created_on}}</span>
                                    </td>
                                    
                                    <td style="white-space: nowrap;font-weight: bold;width:20px">
                                         <span>{{number_format($key->amount_usd,2)}}</span> </td>
                                    <td style="white-space: nowrap;font-weight: bold;width:20px">
                                         <span>{{number_format($key->amount_khr,0)}}</span></td>
                                    <td style="white-space: nowrap;font-weight: bold;width:20px">
                                        <span>$ {{number_format($key->service_fee,2)}}</span>
                                    </td>
                                     <td style="white-space: nowrap;font-weight: bold;width:20px">
                                        <span>៛ {{number_format($key->service_feekhr,0)}}</span>
                                    </td>
                                     <td style="white-space: nowrap;font-weight: bold;width:20px">
                                        <span>$ {{number_format($key->service_feecar,2)}}</span>
                                    </td>
                                     <td style="white-space: nowrap;font-weight: bold;width:20px">
                                        <span>៛ {{number_format($key->service_feecar_khr,0)}}</span>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if($key->delivery_transaction_type_id ==3)
                                        <span><i class="fa fa-arrows-h" aria-hidden="true"></i></span><span style="padding-left: 10px">{{$key->transactions_name}}</span>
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
                                        <br>
                                        <span style="padding-left: 20px">{{$key->created_at}}</span>
                                    </td>
                                    <td style="white-space: nowrap;font-style: italic;"><span>{{ $key->delivery_by ?? 'N/A' }}</span></td>
                                    
                                </tr>
                            @endforeach
                        @endif

                    </tbody>   
                </table>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        
    </script>

@endsection
