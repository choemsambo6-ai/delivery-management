@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.cancel_collect_sheet',1)}}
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
                
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{trans_choice('delivery::general.return_collect_sheet',1)}}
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
    <section class="content" id="app">
        <div class="card">
            <div class="card-header with-border">
                <h3 class="card-title">
                   {{trans_choice('delivery::general.return_collect_sheet',1)}}
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3>
               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                         {{-- <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @if(Auth::user()->is_allow_full==1)
                                    <option value="All">All</option>
                                    @endif
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}"
                                                @if($branch_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>  --}}
                         {{-- <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_id"
                                       class="control-label">{{trans_choice('core::general.currency',1)}}</label>
                                <select class="form-control @error('currency_id') is-invalid @enderror"
                                        name="currency_id"
                                        id="currency_id" required>
                                    <option value="All"
                                            selected>All</option>
                                    <!-- @foreach($currencies as $key)
                                        <option value="{{$key->id}}" @if($currency_id==$key->id) selected @endif>{{$key->name}}</option>
                                    @endforeach -->
                                </select>
                                @error('currency_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="driver_id">{{trans_choice('delivery::general.driver_name',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="driver_id">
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
                                    v-model="selected_loanofficer">
                                    @error('driver_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                       for="client_id">{{trans_choice('delivery::general.shop_name',1)}}</label>
                                <v-select label="names" :options="clients"
                                        :reduce="client => client.id"                                       
                                        v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('client_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="client_id"                                             
                                                v-on="events"
                                        />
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
                                       for="loan_officer_id">{{trans_choice('core::general.status',1)}}</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"                                       
                                        v-model="selected_loanofficer"
                                    multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                                v-bind="attributes"   
                                                ref="refloan_officer_id"                                             
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_officer_id"
                                    v-model="selected_loanofficer">
                                    @error('loan_officer_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                            <button type="submit" class="btn bg-olive btn-flat"><i class="fas fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                            </button>
                            </span>
                        </div>
                        <div class="col-md-2">
                            <span class="input-group-btn">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                        data-toggle="dropdown">
                                              <i class="fa fa-download"></i> {{trans_choice('core::general.download',1)}}
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                            <a href="{{url('report/return_collect_sheet?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date)}}" class="dropdown-item"> <i class="fa fa-file-excel"></i> {{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/return_collect_sheet?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date)}}" class="dropdown-item"><i class="fas fa-file-pdf"></i> {{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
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
       
                <div class="card table-responsive p-2">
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
                                   {{trans_choice('loan::general.return_collect_sheet',1)}}              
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
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-56px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី </p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                                    </p>                                                        
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                            <tr>
                            <td>  
                                    <br/>
                                    <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះភ្នាក់ងារដឹក៖</span> </p>                   
                                    <p style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold;font-style: italic;">  </span></p>                   
                                    <table style="width:100%">
                                        <thead>
                                            <tr style="background-color: #D1F9FF;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                <th class="border" style="text-align:center">ល.រ</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">លេខកូដ</th>   
                                                <th class="border" style="text-align:center;white-space: nowrap">ភ្នាក់ងារ</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">{{trans_choice('client::general.client',1)}}</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">លេខអ្នកទទួល</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">កាលបរិច្ឆេទ</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">តំបន់</th>
                                                <th class="border" style="text-align:center;white-space: nowrap">សេវាដឹក</th>
                                                <th class="border" style="white-space: nowrap">ហេតុផល</th>
                                            </tr>
                                            <?php  $i =1;?>
                                            @foreach($data as $key)
                                                <tr style="background-color:;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$i++}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->delivery_number}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->delivery_name}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->client_name}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->destination_phone}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->update_status_date}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->zone_name_kh}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap">{{$key->service_fee}}</td>
                                                    <td class="border" style="text-align:center;white-space: nowrap"></td>
                                                </tr>
                                            @endforeach
                                        </thead>   
                                    </table>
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
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                clients: clients,
                client_type: "{{old('client_type','client')}}",
                client_id: Number("{{ old('client_id', @$client_id) }}") || null,
                driver_id: Number("{{ old('driver_id', @$driver_id) }}") || null,              
                selected_loanofficer:[],     
            },           
            methods: {    
            },
        })
    </script>
@endsection
