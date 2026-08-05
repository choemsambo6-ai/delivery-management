@extends('core::layouts.master')
@section('title')
     របាយការណ៍ដឹកជញ្ជូនប្រចាំថ្ងៃ
@endsection
<style>
    .border{
        border-right:1px solid;border-left:1px solid;padding:5px;white-space: nowrap;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-10">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i>{{trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> របាយការណ៍ដឹកជញ្ជូនប្រចាំថ្ងៃ
                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content " id="app">
        <div class="card">
            <?php 
            use KhmerDateTime\KhmerDateTime;
                $dateTime = KhmerDateTime::parse(NOW());
            ?>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                       <v-select label="name" :options="branches"
                                          :reduce="brnach => brnach.id"
                                          name="branch_id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                ref="refbranch_id"
                                                v-on="events"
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label" for="client_id">{{ trans_choice('loan::general.client', 1) }}</label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                    v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('client_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="pickup_id">អ្នក​ pickup</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="pickup_id"
                                    >
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('pickup_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="pickup_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="pickup_id"
                                    v-model="pickup_id">
                                    @error('pickup_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label" for="status">{{ trans_choice('loan::general.status', 1) }}</label>
                                 <v-select 
                                    label="names" 
                                    :options="statuses" 
                                    :reduce="status => status.id"
                                    v-model="status"
                                    :clearable="true"      
                                    >
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" 
                                            class="vs__search @error('status') is-invalid @enderror"
                                            v-bind="attributes"  
                                            v-on="events" />
                                    </template>
                                    </v-select>
                                    <input type="hidden" name="status" v-model="status">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success">{{trans_choice('core::general.filter',1)}}
                            </button>
                            </span>
                        </div>
                        <div class="col-md-2">
                            <span class="input-group-btn">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                            Download
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <a href="{{url('report/daily_collection_sheet?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id.'&client_id='.$client_id.'&status='.$status.'&pickup_id='.$pickup_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/daily_collection_sheet?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id.'&client_id='.$client_id.'&status='.$status.'&pickup_id='.$pickup_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>
                </form>

            </div>
            <!-- /.box-body -->
        </div>
                <div class="card-body table-responsive p-0">
                    <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">      
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                   របាយការណ៍​ ដឹកជញ្ជូនប្រចាំថ្ងៃ                 
                                    </p>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr>                
                            <tr>
                                <td>   
                                    
                                    <p style="text-align:left;font-size:16px;margin-top:-16px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <span style="font-style: italic;"></span>                
                                    </p>                                                        
                                    <hr style="border: 1px solid #19191b;margin-top:30px;"/>                     
                                </td>
                            </tr>          
                                      
                            <tr>
                            <td> 
                               
                                    <br/>
                                    <p style="text-align:left;font-size:14px;margin-top:-12px;"><span style="font-weight:bold"></span> </p>                   
                                    <p style="text-align:left;font-size:14px;margin-top:-12px;"><span style="font-weight:bold;font-style: italic;">  </span></p>                   
                                    @if(!empty($start_date) && !empty($data))
                                    <table style="width:100%">
                                        <thead>
                                            <tr style="background-color: #D1F9FF;font-size:16px;">
                                                <th class="border" style="text-align:center">ល.រ</th>
                                                <th class="border">លេខកូដ</th>  
                                                <th class="border">អ្នកដឹក</th> 
                                                 <th class="border">អ្នក (pickup)</th> 
                                                <th class="border">{{trans_choice('client::general.client',1)}}</th>                            
                                                <th class="border">លេខអ្នកទទួល</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">តំបន់</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">Delivered Date</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">Close with staff date</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">Close with customer date</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">Return Date</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">កាលបរិច្ឆេទ</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">ស្ថានភាព </th>
                                                {{-- <th class="border" style="text-align:center;white-space: nowrap">រូបិយប័ណ្ណ </th> --}}
                                                <th class="border" style="text-align:center;white-space: nowrap">ទឹកប្រាក់(POD)$</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">ទឹកប្រាក់(POD)៛</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">សេវាដឹក</th>
                                                <th class="border" style="text-align:center">ប្រាក់ទទួលបាន</th>
                                                <th class="border" style="white-space: nowrap">ចំណាំ</th>
                                            </tr>
                                        </thead> 
                                        <?php
                                         $i=1;
                                         $totalusd = 0;
                                         $totalkhr = 0;
                                         $totalfee = 0;
                                        ?>
                                        @foreach($data as $key)
                                        <?php 
                                        $totalusd += $key->cod_usd;
                                        $totalkhr += $key->cod_khr;
                                        $totalfee +=getSevericeFee($key->id);
                                        ?>
                                        <tr>
                                            <td class="border" style="text-align:center">{{ $i++ }}</td>   
                                            <td class="border" style="white-space: nowrap"> {{$key->delivery_number}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->delivery_name ?? 'N/A'}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->pickup_by ?? 'N/A'}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->client_name}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->destination_phone}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->zone_name_kh}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->delivered_date ?? 'N/A'}}</td>
                                            <td class="border" style="white-space: nowrap"> {{$key->close_staff_date ?? 'N/A'}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->close_shop_date ?? 'N/A'}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->return_date ?? 'N/A'}} </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->update_status_date}} </td>
          
                                            <td class="border" style="white-space: nowrap"> 
                                                @if ($key->status == 'Dispatch')
                                                    <span
                                                        class="badge badge-secondary">{{ trans_choice('loan::general.dispatch', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Booking')
                                                    <span
                                                        class="badge badge-secondary">{{ trans_choice('loan::general.booking', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'PickUp')
                                                    <span class="badge badge-info">{{ trans_choice('loan::general.pickUp', 1) }}</span>
                                                @endif

                                                @if ($key->status == 'active')
                                                    <span class="badge badge-info">{{ trans_choice('loan::general.active', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Delivery')
                                                    <span
                                                        class="badge badge-info">{{ trans_choice('loan::general.delivery', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'inactive')
                                                    <span
                                                        class="badge badge-danger">បានទូទាត់រួចរាល់</span>
                                                @endif
                                                @if ($key->status == 'closed')
                                                    <span
                                                        class="badge badge-danger">{{ trans_choice('loan::general.closed', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'CloseReturn')
                                                    <span
                                                        class="badge badge-danger">ឥវ៉ានបានផ្ទេរទៅហាងរួច</span>
                                                @endif
                                                @if ($key->status == 'Completed')
                                                    <span
                                                        class="badge badge-success">{{ trans_choice('loan::general.completed', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'Cancel')
                                                    <span
                                                        class="badge badge-warning">{{ trans_choice('loan::general.cancel', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'ReturnToStock')
                                                    <span
                                                        class="badge badge-warning">{{ trans_choice('loan::general.return', 1) }}</span>
                                                @endif
                                                @if ($key->status == 'ReturnToShop')
                                                    <span
                                                        class="badge badge-danger">ឥវ៉ាន់បានត្រឡប់ទៅហាង</span>
                                                @endif


                                            </td>
                                             {{-- <td class="border" style="white-space: nowrap">  @if($key->currency_id ==1) USD @else KHR @endif </td> --}}

                                            <td class="border" style="white-space: nowrap">{{number_format($key->cod_usd,2)}}</td>
                                            <td class="border" style="white-space: nowrap">{{number_format($key->cod_khr,0)}} </td>
                                            <td class="border" style="white-space: nowrap"> ${{ number_format(getSevericeFee($key->id),2) }} </td>
                                            <td class="border" style="white-space: nowrap">
                                                <span>$ {{ number_format(DriverCollectAmount($key->id, "USD"), 2) }}</span>
                                                <br/>
                                                <span>៛ {{ number_format(DriverCollectAmount($key->id, "KHR")) }}</span>
                                            </td>
                                            <td class="border" style="white-space: nowrap"> {{$key->notes}} </td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td class="border" colspan="13" style="text-align:right">សរុប​</td>
                                            <td class="border" style="text-align:left"><span style="font-weight: bolder">$ {{number_format($totalusd,2)}}</span></td>
                                            <td class="border" style="text-align:left"><span style="font-weight: bolder">{{number_format($totalkhr,0)}} ៛</span></td>
                                            <td class="border" style="text-align:center"><span>${{number_format($totalfee,2)}}</span></td>
                                            <td class="border" style="text-align:center"></td>
                                            
                                        </tr>
                                                                          
                                    </table>
                                     @else
                                    <tr>
                                        <td colspan="10" style="text-align:center;">No Data</td>    
                                    </tr>
                                    @endif
                        
                            </td>
                        </tr>               
                   
                    </table>   
                </div>
            </div>
            <br/>
       
    </section>
@endsection
@section('scripts')
    <script>
        var statuses = @json($statuses);
        var status = @json(request('status') ?? '');
    </script>
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                clients: clients,
                users: users,
                start_date: "{{old('start_date',@$_GET['start_date'])}}",
                end_date: "{{old('end_date',@$_GET['end_date'])}}",
                client_type: "{{old('client_type','client')}}",
                driver_id: Number("{{ old('driver_id', @$driver_id) }}") || null,
                pickup_id: Number("{{ old('pickup_id', @$pickup_id) }}") || null,
                client_id: Number("{{ old('client_id', @$client_id) }}") || null,            
                selected_loanofficer:[],
                statuses: statuses, 
                status: status || '' , 
                branch_id:'',
                branches:branches,    
            },           
            methods: {    
            },
        })
    </script>
@endsection
