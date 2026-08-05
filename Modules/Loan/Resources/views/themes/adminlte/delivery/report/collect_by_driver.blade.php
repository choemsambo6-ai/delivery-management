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
                        <div class="col-md-">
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
                                            <a href="{{url('report/collect_by_driver?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/collect_by_driver?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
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
                                        របាយការណ៍​ ប្រមូលតាមអ្នកដឹកជញ្ជូន            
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
                                    @if(!empty($start_date) && !empty($end_date))
                                    <table style="width:100%">
                                        <thead>
                                             <tr style="background-color: #D1F9FF">
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">{{trans_choice('core::general.id',1)}}</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">លេខកូដ {{trans_choice('loan::general.driver',1)}}</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">{{trans_choice('loan::general.driver',1)}}</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កាលបរិច្ឆេទ</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សរុបកញ្ចប់</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់កំពុងដំណើការ</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បញ្ហា</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់ជោគជ័យ</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បានទូទាត់</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កម្រៃជើងសារ</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់បានប្រមូល</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់បានទូទាត់</th>
                                                <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់មិនទាន់បានទូទាត់</th>
                                            </tr>
                                        </thead> 
                                        <?php 
                                            $i=1;
                                            $amountUSD = 0;
                                            $amountKHR = 0;
                                            $amount_CompleteUSD = 0;
                                            $amount_CompleteKHR = 0;
                                            $amount_CloseUSD = 0;
                                            $amount_CloseKHR = 0;
                                            $totalAll = 0;
                                            $commission = 0;
                                            $Package_all = 0;
                                            $Package_delivery = 0;
                                            $Package_complete = 0;
                                            $Package_cancel = 0;
                                            $Package_inactive = 0;
                                        ?>
                                        @foreach($driverlist as $key)
                                        <tr>
                                            <?php 
                                                $amountUSD = $amountUSD + $key->Amount_usd;
                                                $amountKHR = $amountKHR + $key->Amount_khr;
                                                $amount_CompleteUSD = $amount_CompleteUSD + $key->Amount_Completeusd;
                                                $amount_CompleteKHR = $amount_CompleteKHR + $key->Amount_Completekhr;
                                                $amount_CloseUSD = $amount_CloseUSD + $key->Amount_Clear_usd;
                                                $amount_CloseKHR = $amount_CloseKHR + $key->Amount_Clear_khr;

                                                $Package_all = $Package_all + $key->package_all;
                                                $Package_delivery = $Package_delivery + $key->package_delivery;
                                                $Package_complete = $Package_complete + $key->package_Completed;
                                                $Package_cancel = $Package_cancel + $key->package_Cancel;
                                                $Package_inactive = $Package_inactive + $key->package_inactive;
                                            ?>
                                            <td style="text-align:center;border:1px solid;">{{$i++}}</td>
                                            <td style="text-align:left;border:1px solid;">{{$key->staff_code}}</td>
                                            <td style="text-align:left;border:1px solid;">{{$key->names}}</td>
                                            <td style="text-align:center;border:1px solid;">{{ Date("d/m/Y")}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$key->package_all}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$key->package_delivery}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$key->package_Cancel}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$key->package_Completed}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$key->package_inactive}}</td>
                                            <td style="text-align:right;border:1px solid;">0</td>
                                            <td style="text-align:right;border:1px solid;">
                                                <span>$ {{ number_format($key->Amount_usd, 2) }}</span>
                                                <br/>
                                                    <span>៛​ {{ number_format($key->Amount_khr) }}</span>
                                            </td>
                                            <td style="text-align:right;border:1px solid;">
                                                <span>$ {{ number_format($key->Amount_Clear_usd, 2) }}</span>
                                                <br/>
                                                    <span>៛​ {{ number_format($key->Amount_Clear_khr) }}</span>
                                            </td>
                                            <td style="text-align:right;border:1px solid;">
                                                <span>$ {{ number_format($key->Amount_Completeusd, 2) }}</span>
                                                <br/>
                                                    <span>៛​ {{ number_format($key->Amount_Completekhr) }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="4"  style="text-align:right;border:1px solid;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                            <td style="text-align:center;border:1px solid;">{{$Package_all}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$Package_delivery}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$Package_cancel}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$Package_complete}}</td>
                                            <td style="text-align:center;border:1px solid;">{{$Package_inactive}}</td>
                                            <td style="text-align:right;border:1px solid;">0</td>
                                            <td style="text-align:right;border:1px solid;">
                                                $ {{ number_format($amountUSD, 2) }}</br>
                                                ៛ {{ number_format($amountKHR, 2) }}</br>
                                            </td>
                                            <td style="text-align:right;border:1px solid;">
                                                $ {{ number_format($amount_CloseUSD, 2) }}</br>
                                                ៛ {{ number_format($amount_CloseKHR, 2) }}</br>
                                            </td>
                                            <td style="text-align:right;border:1px solid;">
                                                $ {{ number_format($amount_CompleteUSD, 2) }}</br>
                                                ៛ {{ number_format($amount_CompleteKHR, 2) }}</br>
                                            </td>
                                           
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
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                client_type: "{{old('client_type','client')}}",
                driver_id: Number("{{ old('driver_id', @$driver_id) }}") || null,             
                selected_loanofficer:[],       
            },           
            methods: {    
            },
        })
    </script>
@endsection
