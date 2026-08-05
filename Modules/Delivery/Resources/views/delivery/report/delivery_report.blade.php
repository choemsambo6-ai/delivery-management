@extends('core::layouts.master')
@section('title')
     របាយការណ៍ដឹកជញ្ជូន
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
                                    href="{{url('report')}}"><i class="fas fa-list"></i>{{trans_choice('report::general.report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> របាយការណ៍ដឹកជញ្ជូន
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
            <div class="card-header with-border">
                <h3 class="card-title">
                   របាយការណ៍ដឹកជញ្ជូន
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3>
            </div>
            <?php 
            use KhmerDateTime\KhmerDateTime;
                $dateTime = KhmerDateTime::parse(NOW());

                if(!empty($start_date)){
                    $start_date = date("d-m-Y",strtotime($start_date));
                    $end_date = date("d-m-Y",strtotime($end_date));
                }else{
                    $start_date = date("d-m-Y",strtotime(now()));  
                    $end_date = date("d-m-Y",strtotime(now()));
                       
                }
                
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
                                          v-on:input="getLoanofficer"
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{trans_choice('core::general.end_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="driver_id">អ្នកដឹក</label>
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
                        <div class="col-md-3">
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
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="status">{{ trans_choice('loan::general.status', 1) }}</label>
                                 <v-select 
                                    label="names" 
                                    :options="statuses" 
                                    :reduce="status => status.id"
                                    v-model="status"
                                    :clearable="true"      
                                    @input="submitForm">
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
                        <div class="col-md-1" style="margin-top: 30px;margin-left:30px">
                            <span class="input-group-btn">
                                <button type="submit" class="btn bg-olive btn-flat">{{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                            <div class="col-md-1" style="margin-top: 30px;margin-right:30px">
                                <span class="input-group-btn">
                                    <div class="card-tools hidden-print">
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-info btn-trigger btn-icon dropdown-toggle"
                                            data-toggle="dropdown">
                                                Download
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                                <a href="{{url('report/delivery_report?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                                <a href="{{url('report/delivery_report?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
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
                                   របាយការណ៍​ ដឹកជញ្ជូន                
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
                                    <p style="text-align:left;font-size:16px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-16px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃ {{ $dateTime->fullDay() }} ទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>   
                                    <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                        <span style="font-style: italic;"></span>                
                                    </p>                                                        
                                    <hr style="border: 1px solid #19191b;margin-top:30px;"/>                     
                                </td>
                            </tr>          
                                    {{-- @if(!empty($start_date)) --}}
                                        <table style="width:100%">
                                            <thead>
                                                <tr style="background-color:;font-size:16px;font-family: 'Khmer OS', 'Roboto', sans-serif !important;">
                                                    <th class="border" style="text-align:center">ល.រ</th>
                                                    <th class="border">លេខកូដ</th>  
                                                    <th class="border" style="text-align:center;white-space: nowrap">កាលបរិច្ឆេទ</th>
                                                    <th class="border">អ្នកដឹក</th> 
                                                    <th class="border">{{trans_choice('client::general.client',1)}}</th>                            
                                                    <th class="border">លេខអ្នកទទួល</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">តំបន់</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">ទឹកប្រាក់ត្រូវប្រមូល</th>
                                                    <th class="border" style="text-align:center">ទឹកប្រាក់បានប្រមូល</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">សេវាដឹក</th>
                                                    <th class="border" style="text-align:center;white-space: nowrap">សេវាផ្សេងៗ</th>
                                                    <th class="border" style="white-space: nowrap">ចំណាំ</th>
                                                    
                                                    
                                                </tr>
                                            </thead> 
                                            <tr>
                                                <td class="border" style="text-align:center"></td>   
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                <td class="border" style="white-space: nowrap"></td>
                                                
                                            </tr>
                                           
                                            <tr>
                                                <td class="border" colspan="7" style="text-align:right">សរុប​</td>
                                                <td class="border" style="text-align:right">
                                                <td class="border" style="text-align:center"><span></td>
                                                <td class="border" style="text-align:center"></td>
                                                <td class="border" style="text-align:center"></td>
                                                
                                            </tr>
                                                                            
                                        </table>
                                    {{-- @endif --}}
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
                users: users,
                clients: clients,
                client_type: "{{old('client_type','client')}}",
                driver_id: Number("{{ old('driver_id', @$driver_id) }}") || null, 
                client_id: Number("{{ old('client_id', @$client_id) }}") || null,             
                statuses: statuses,  
                status: status || '',    
            },           
            methods: {    
            },
        })
    </script>
@endsection
