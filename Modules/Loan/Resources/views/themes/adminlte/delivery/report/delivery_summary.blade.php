@extends('core::layouts.master')
@section('title')
     របាយការណ៍ទូទាត់ប្រាក់តាមអ្នកដឹកតាមថ្ងៃ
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
                        <li class="breadcrumb-item active"> <i class="fas fa-eye"></i> របាយការណ៍ទូទាត់ប្រាក់តាមអ្នកដឹកតាមថ្ងៃ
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
            use function Livewire\of;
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
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{trans_choice('core::general.start_date',1)}}</label>
                                <flat-pickr value="{{$end_date}}"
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
                                            <a href="{{url('report/delivery_summary?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.excel_format',1)}}</a>
                                            <a href="{{url('report/delivery_summary?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'&branch_id='.$branch_id)}}" class="dropdown-item">{{trans_choice('core::general.download',1)}} {{trans_choice('core::general.pdf_format',1)}}</a>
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
                                        របាយការណ៍​ ទូទាត់ប្រាក់ជាមួយអ្នកដឹកប្រចាំថ្ងៃ         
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
                                     @if(!empty($start_date) && !empty($end_date)) 
                                     <?php 
                                    $exchangeRate=0;
                                    if(!empty($driverClearPayment)){
                                        $exchangeRate=$driverClearPayment->exchange_rate;
                                    }
                                    
                                    ?>                 
                                    <p style="text-align:left;font-size:14px;margin-top:-12px;">ឈ្មោះអ្នកដឹក ៖ @if(count($driverarray ) ==1) @php $driver = DB::table('users')->whereIn('id', $driverarray)->first();  @endphp    {{ $driver->first_name }} {{ $driver->last_name }} @else All @endif</p>                   
                                    <p style="text-align:left;font-size:14px;margin-top:-12px;">អត្រាប្តូប្រាក់ ៖ {{@$exchangeRate}}</p>                   
                                    <table style="width:100%" style="margin-top:-10px;">
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">កាលបរិច្ឆេទបញ្ចូលបុង</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">កាលបរិច្ឆេទបញ្ចប់</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">តំបន់</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខអ្នកទទួល</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ទទួលបាន USD</td>  
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ទទួលបាន KHR</td>  
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="10">ឥវ៉ាន់ដឹកបានជោគជ័យ</td>
                                        </tr>
                                        <tbody>
                                            <?php 
                                                $i=1;
                                                $SuccessAmountUsd=0;
                                                $SuccessAmountKhr=0;
                                                $SuccessAmountfee=0;
                                            
                                            ?>
                                            @foreach($driverSuccess as $data)
                                            <?php
                                                $SuccessAmountUsd +=$data->Amount_usd;
                                                $SuccessAmountKhr +=$data->Amount_khr;
                                                $SuccessAmountfee +=$data->service_fee;
                                            ?>
                                            <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                                <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->qrcode_number}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->submitted_on_date}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->update_status_date}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->zone_name}}</td>
                                                <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->destination_phone}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>
                                               
                                            </tr>
                                            @endforeach
                                        
                                        </tbody>
                                        <tfooter>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="7">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,2)}}</span></td>

                                        </tr>
       
                                        </tfooter> 
                                        <?php 
                                            $i=1;
                                            $DeliveryAmountUsd=0;
                                            $DeliveryAmountKhr=0;
                                            $DeliveryAmountfee=0;
                                        ?> 
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់កំពុងដឹក</td>
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;display:none;">
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ល.រ</td>
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ឈ្មោះហាង</td>
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">លេខកូដ</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;">តំបន់</td> 
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;">ទឹកប្រាក់ត្រូវប្រមូល USD</td>  
                                            <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" >ទឹកប្រាក់ត្រូវប្រមូល KHR</td>                                        
                                        </tr>
                                         @foreach($driverDelivery as $data)
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px; display:none;">
                                           
                                            <?php
                                                if($data->currency_id==1){
                                                    $data->Amount_usd=$data->cod_orig;
                                                    $data->Amount_khr=0;
                                                }else{
                                                    $data->Amount_khr=$data->cod_orig;
                                                    $data->Amount_usd=0;
                                                }
                                                $DeliveryAmountUsd +=$data->Amount_usd;
                                                $DeliveryAmountKhr +=$data->Amount_khr;  
                                                $DeliveryAmountfee +=$data->service_fee;
                                            ?>
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}dddd</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:    5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                        </tr>
                                        @endforeach
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountUsd ,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($DeliveryAmountKhr,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($DeliveryAmountfee,2)}}</span></td>

                                        </tr>

                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់បោះបង់</td>
                                        </tr>
                                        <?php 
                                            $CancelAmountUsd=0;
                                            $CancelAmountKhr=0;
                                            $CancelAmountfee=0;?>
                                        @foreach($driverCancel as $data)
                                        <?php 
                                            if($data->currency_id==1){
                                                $data->Amount_usd=$data->cod_orig;
                                                $data->Amount_khr=0;
                                            }else{
                                                $data->Amount_khr=$data->cod_orig;
                                                $data->Amount_usd=0;
                                            }
                                            $CancelAmountUsd +=$data->Amount_usd;
                                            $CancelAmountKhr +=$data->Amount_khr;  
                                            $CancelAmountfee +=$data->service_fee;  
                                        ?>
                                           
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                                    <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>   

                                        </tr>
                                        @endforeach
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountUsd ,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($CancelAmountKhr,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($CancelAmountfee,2)}}</span></td>

                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ត្រឡប់</td>
                                        </tr>
                                        <?php 
                                            $ReturnAmountUsd =0;
                                            $ReturnAmountKhr =0;  
                                            $ReturnAmountfee =0;
                                        
                                        ?>
                                        @foreach($driverReturn as $data)
                                        <?php 
                                            if($data->currency_id==1){
                                                $data->Amount_usd=$data->cod_orig;
                                                $data->Amount_khr=0;
                                            }else{
                                                $data->Amount_khr=$data->cod_orig;
                                                $data->Amount_usd=0;
                                            }
                                            $ReturnAmountUsd +=$data->Amount_usd;
                                            $ReturnAmountKhr +=$data->Amount_khr;  
                                            $ReturnAmountfee +=$data->service_fee;
                                        ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                                    <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                                    <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                                    <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>

                                        </tr>
                                        @endforeach
                                          <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountUsd ,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($ReturnAmountKhr,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($ReturnAmountfee,2)}}</span></td>
                                        </tr>
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(219, 216, 215);display:none;">
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="7">ឥវ៉ាន់ក្នុងស្តុក</td>
                                        </tr>
                                        <?php 
                                        $StockAmountUsd=0;
                                        $StockAmountKhr=0;
                                        $StockAmountfee=0;
                                        
                                        ?>
                                        @foreach($driverInstock as $data)
                                        <?php
                                            if($data->currency_id==1){
                                                $data->Amount_usd=$data->cod_orig;
                                                $data->Amount_khr=0;
                                            }else{
                                                $data->Amount_khr=$data->cod_orig;
                                                $data->Amount_usd=0;
                                            }   
                                            $StockAmountUsd +=$data->Amount_usd;
                                            $StockAmountKhr +=$data->Amount_khr;    
                                            $StockAmountfee +=$data->service_fee;
                                        ?>
                                        <tr style="border:1px solid;border-top:1px solid;font-size:14px;display:none;">
                                            <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;">{{$i++}}</td>
                                            <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{$data->client_name}}</td>     
                                            <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;">{{$data->delivery_number}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->Amount_usd,2)}}</td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">៛ {{number_format($data->Amount_khr)}}</td>  
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;">$ {{number_format($data->service_fee,2)}}</td>
                                        </tr>
                                        @endforeach
                                        <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;display:none;">
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">សរុប</td>                            
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountUsd ,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($StockAmountKhr,2)}}</span></td>
                                            <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($StockAmountfee,2)}}</span></td>
                                        </tr>
                                    </table>

                                    <table style="width:50%;margin-top: 20px;float:right;">
                                        <tbody>
                                            <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;" colspan="3">តារាងទូទាត់ប្រាកជាមួយអ្នកដឹក</td>                            
                                               
                                            </tr>
                                            <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">បរិយាយ</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ប្រាក់ដុល្លារ</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ប្រាក់រៀល</td>                            
                                               
                                            </tr>
                                            <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់ទទួលបាន</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">{{number_format($SuccessAmountUsd ,2)}}</span></td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;"> {{number_format($SuccessAmountKhr,0)}}</span></td>
                                            </tr>
                                            <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់ ABA</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->qrbank_usd ,2)}}</span> @endif</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->qrbank_khr ,0)}}</span>@endif</td>
                                            </tr>
                                            <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">ទឹកប្រាក់បានទូទាត់</td>                            
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> @if(!empty($driverClearPayment)) <span style="float:right;">{{number_format($driverClearPayment->amount_usd ,2)}}</span> @endif</td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> @if(!empty($driverClearPayment)) <span style="float:right;"> {{number_format($driverClearPayment->amount_khr ,0)}}</span>@endif</td>
                                            </tr>
                                            <!-- Condition -->
                                             <?php 
                                             $total_usdAll= 0;
                                             $total_khrAll= 0;
                                             $final_usd = 0;
                                             $final_khr = 0;
                                             $sumInKHR = 0;
                                             $sumInUSD = 0;
                                             
                                             if(!empty($driverClearPayment)){
                                                if(!empty($driverClearPayment)){
                                                    $total_usdAll=$SuccessAmountUsd - ($driverClearPayment->amount_usd  + $driverClearPayment->qrbank_usd);
                                                    $total_khrAll=$SuccessAmountKhr - ($driverClearPayment->amount_khr + $driverClearPayment->qrbank_khr);
                                                };
                                                if($total_usdAll >= ($total_khrAll / $exchangeRate)){
                                                    if($total_khrAll > 0 ){
                                                        $final_usd = $total_usdAll - ($total_khrAll / $exchangeRate);
                                                        $final_khr = 0;
                                                    }else{
                                                        $final_usd = $total_usdAll - ((($driverClearPayment->amount_khr + $driverClearPayment->qrbank_khr) - $SuccessAmountKhr) / $exchangeRate);
                                                        $final_khr = 0;
                                                      

                                                    }
                                                }else{
                                                     if($total_usdAll > 0 ){
                                                        $final_khr = $total_khrAll - ($total_usdAll * $exchangeRate);
                                                        $final_usd = 0;
                                                    }else{
                                                        $final_khr = $total_khrAll - ((($driverClearPayment->amount_usd + $driverClearPayment->qrbank_usd ) - $SuccessAmountUsd) * $exchangeRate);
                                                        $final_usd = 0;
                                                    }
                                                }

                                               $sumInKHR = $final_khr + ($final_usd * $exchangeRate);  
                                               $sumInUSD = $final_usd + ($final_khr / $exchangeRate);
                                            }
                                             ?>
                                            {{-- <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">
                                                    @if($final_usd == 0 && $final_khr == 0 )<span style="color:red"> គ្រប់ចំនួន </span> @elseif($final_usd  < 0 || $final_khr < 0 )<span>លើសចំនួន</span> @else <span>មិនទាន់គ្រប់ចំនួន</span> @endif
                                                    </td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">@if($final_usd > 0 || $final_khr > 0) {{number_format($sumInUSD ,2)}} @elseif($final_usd == 0 || $final_khr == 0) {{number_format(abs($sumInUSD) ,2)}} @else 0 @endif</span> </td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">@if($final_usd > 0 || $final_khr > 0){{number_format($sumInKHR ,0)}} @elseif($final_usd == 0 || $final_khr == 0) {{number_format(abs($sumInKHR) ,0)}} @else 0 @endif</span></td>
                                            </tr> --}}

                                             <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;marin-top:10px">
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;">
                                                    @if(@$driverClearPayment->compaire == 1 )<span style="color:red"> គ្រប់ចំនួន </span> @elseif(@$driverClearPayment->compaire == 3)<span>លើសចំនួន</span> @else <span>មិនទាន់គ្រប់ចំនួន</span> @endif
                                                    </td>  
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;font-weight: bold;"><span style="text-align:left;">$</span> <span style="float:right;">@if(@$driverClearPayment->compaire == 1 ) {{number_format(@$driverClearPayment->balance_amount_usd ,2)}} @elseif(@$driverClearPayment->compaire == 3) {{number_format(@$driverClearPayment->balance_amount_usd,2)}} @else {{number_format(@$driverClearPayment->balance_amount_usd,2)}} @endif</span> </td>
                                                <td style="border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;text-align:right;font-weight: bold;"><span style="text-align:left;">៛</span> <span style="float:right;">@if(@$driverClearPayment->compaire == 1 ){{number_format(@$driverClearPayment->balance_amount_khr ,0)}} @elseif(@$driverClearPayment->compaire == 3 ) {{number_format(@$driverClearPayment->balance_amount_khr ,0)}} @else {{number_format(@$driverClearPayment->balance_amount_khr ,0)}} @endif</span></td>
                                            </tr>
                                        </tbody>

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
