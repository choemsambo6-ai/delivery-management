@extends('core::layouts.master')
@section('title')
   បញ្ជីទូទាត់ប្រាក់អ្នកដឹក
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បញ្ជីទូទាត់ប្រាក់អ្នកដឹក</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
         <div class="card">
            <div class="card-body">
                
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                         <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="driver_id">{{trans_choice('loan::general.officer',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="driver_id"
                                    >
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('driver_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="driver_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="driver_id"
                                    v-model="driver_id">
                                    @error('driver_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-top: 35px">
                            <span class="input-group-btn" >
                                <button type="submit" class="btn btn-success btn-sm"
                                data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.box-body -->
        </div>
        <div class="card">
            <div class="card" style="padding:10px;">
                <div class="row gy-4">
                    <div class="col-md-9 col-sm-9">
                        <div class="btn-group">
                            <div class="dropdown">
                                <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-eye"></i> <span
                                        style="font-style: italic;font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-xs">
                                    <a class="dropdown-item"><span
                                            style="font-size:12px;font-style: italic;">បង្ហាញ</span></a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}"
                                        class="dropdown-item {{ request('per_page') == 10 ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន​១០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}"
                                        class="dropdown-item {{ request('per_page') == 20 || !request('per_page') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ចំនួន ២០
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}"
                                        class="dropdown-item {{ request('per_page') == 50 ? 'active' : '' }}"
                                        style="font-size:12px;">ចំនួន ៥០</a>

                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'asc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'asc' || !request('order_by_dir') ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីតូចទៅធំ
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['order_by_dir' => 'desc']) }}"
                                        class="dropdown-item {{ request('order_by_dir') == 'desc' ? 'active' : '' }}"
                                        style="font-size:12px;">
                                        ពីធំទៅតូច
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
             <div class="card-body p-0 table-responsive"  style=" white-space:nowrap;">
                    <table id="data-table" class="table table-striped table-condensed table-hover">
                        <thead>
                            <tr>
                                <th>
                                    <span>{{ trans_choice('core::general.id', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.date', 1) }}</span>
                                </th>
                                <th style="white-space: nowrap;width:100px">
                                    <span>អ្នកដឹក</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>ប្រាក់បានទូទាត់សាច់ប្រាក់</span>
                                </th>
                                 <th style="white-space: nowrap;">
                                    <span>ប្រាក់បានទូទាត់​ធនាគារ</span>
                                </th>
                                <th style="white-space: nowrap;">
                                    <span>{{ trans_choice('loan::general.action', 1) }}</span>
                                </th>
                              
                            </tr>
                        </thead>
                        <?php 
                            $i = 1;
                            $total_amount_khr=0;
                            $total_amount_usd=0;
                            $total_bank_khr=0;
                            $total_bank_usd=0;
                        ?>
                        <tbody style="height:200px">
                           @foreach ($data as $key)
                                <?php 
                                $total_amount_khr +=$key->amount_khr;
                                $total_amount_usd +=$key->amount_usd;
                                $total_bank_khr +=$key->qrbank_khr;
                                $total_bank_usd +=$key->qrbank_usd;
                                ?>
                               <tr>
                                    <td><span style="white-space: nowrap;">{{$i++}}</span></td>
                                    <td><span style="white-space: nowrap;">{{$key->created_date}}</span></td>
                                    <td><span style="white-space: nowrap;">{{$key->deliveryname}}</span></td>
                                    <td>
                                        <span style="white-space: nowrap;">៛ {{number_format($key->amount_khr,0)}}</span><br>
                                        <span style="white-space: nowrap;">{{number_format($key->amount_usd,2)}} $</span>
                                    </td>
                                    <td>
                                        <span style="white-space: nowrap;">៛ {{number_format($key->qrbank_khr,0)}}</span><br>
                                        <span style="white-space: nowrap;">{{number_format($key->qrbank_usd,2)}} $</span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button href="#" class="btn btn-default dropdown-toggle"
                                                data-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{ url("report/accounting/payment_driver_detail/$key->id/$key->reference/$key->driver_id") }}" class="dropdown-item">
                                                    <i class="far fa-eye"></i>
                                                    <span>{{ trans_choice('core::general.detail',2) }}</span>
                                                </a>
                                        </div>
                                    </td>
                                </tr>
                           @endforeach
                           <tr>
                                <td colspan="3" style="white-space: nowrap;text-align:right">សរុប</td>
                                <td colspan="" style="white-space: nowrap;text-align:">
                                    <span>៛ {{number_format($total_amount_khr,0)}}</span><br>
                                    <span>{{number_format($total_amount_usd,2)}} $</span>
                                </td>
                                 <td colspan="" style="white-space: nowrap;text-align:">
                                    <span>៛ {{number_format($total_bank_khr,0)}}</span><br>
                                    <span>{{number_format($total_bank_usd,2)}} $</span>
                                </td>
                                <td colspan="" style="white-space: nowrap;text-align:"></td>
                           </tr>
                        </tbody>
                    </table>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="d-flex justify-content-center">
                                   {{ $data->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
        </div>
        
    </section>
@endsection
@section('scripts')

</script>

    <script>
        var app = new Vue({
            el: "#app",
            data: {
                selectAll: false,
                selectedRecords: [],
                users: users,
                start_date:"{{ old('start_date', @$start_date) }}",
                end_date:"{{ old('end_date', @$end_date) }}",
                driver_id: parseInt("{{old('driver_id',@$driver_id)}}"),
                branch_id: {{ old('branch_id') ? (int) old('branch_id') : 'null' }}
                  
            },

            mounted() {
                   
                },
            methods: {

            },
        })
    </script>

@endsection
