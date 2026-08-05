@extends('core::layouts.master')
@section('title')
   {{trans_choice('delivery::general.delivery_by_client_report', 1)}}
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
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{ trans_choice('delivery::general.driver_report',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-cogs"></i>  {{trans_choice('delivery::general.delivery_by_client_report', 1)}}
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <?php 
            use KhmerDateTime\KhmerDateTime;
                $dateTime = KhmerDateTime::parse(NOW());
            ?>
        <div class="card ">
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label class="control-label"
                                       for="branch_id">{{trans_choice('core::general.branch',1)}}</label>
                                       <v-select label="name" :options="branches"
                                          :reduce="brnach => brnach.id"
                                          v-on:input="getDelierycleint"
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
                                <label class="control-label" for="client_id">{{ trans_choice('delivery::general.shop_name', 1) }}</label>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">{{ trans_choice('core::general.start_date', 1) }}</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date" v-model="start_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">{{ trans_choice('core::general.end_date', 1) }}</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" v-model="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm" data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($start_date))
                        <div class="col-md-2">
                            <div class="card-tools hidden-print">
                                <div class="dropdown">
                                    <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle"
                                    data-toggle="dropdown">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                        <a href="{{url('report/collect_by_client?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&client_id='.$client_id)}}" class="dropdown-item"><i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                        <a href="{{url('report/collect_by_client?download=1&type=pdf&start_date='.$start_date.'&end_date='.$end_date.'&branch_id='.$branch_id.'&currency_id='.$currency_id.'&client_id='.$client_id)}}" class="dropdown-item"><i class="fa fa-file-pdf"></i>  {{trans_choice('core::general.pdf_format',1)}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>
            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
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
                                របាយការណ៍​ ដឹកជញ្ជូនតាមហាង       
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
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សាខា</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">អតិថិជន</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សរុបកញ្ចប់</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់កំពុងដំណើការ</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បញ្ហា</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់ជោគជ័យ</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">កញ្ចប់បានទូទាត់</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ទឹកប្រាក់ទទួលបាន</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">សេវាដឹក</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;padding:0px 10px">ប្រាក់ត្រូវបានទទួល</th>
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
                                    $total_fee = 0;
                                    $Package_all = 0;
                                    $Package_delivery = 0;
                                    $Package_complete = 0;
                                    $Package_cancel = 0;
                                    $Package_inactive = 0;
                                ?>
                                @foreach($driverlist as $key)
                                <tr>
                                    <?php 

                                        $Package_all = $Package_all + $key->package_all;
                                        $Package_delivery = $Package_delivery + $key->package_delivery;
                                        $Package_complete = $Package_complete + $key->package_Completed;
                                        $Package_cancel = $Package_cancel + $key->package_Cancel;
                                        $Package_inactive = $Package_inactive + $key->package_inactive;
                                        $total_fee = $total_fee + deliveryClientServiceFee($key->id,$start_date,$end_date);
                                        $amountUSD =  $amountUSD +  getPaymentCollectClient($key->id,$start_date,$end_date,'USD');
                                        $amountKHR = $amountKHR + getPaymentCollectClient($key->id,$start_date,$end_date,'KHR');
                                    ?>
                                    <td style="text-align:center;border:1px solid;">{{$i++}}</td>
                                    <td style="text-align:left;border:1px solid;white-space: nowrap;">{{$key->branch_name}}</td>
                                    <td style="text-align:left;border:1px solid;white-space: nowrap;">{{$key->names}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$key->package_all}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$key->package_delivery}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$key->package_Cancel}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$key->package_Completed}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$key->package_inactive}}</td>
                                    <td style="text-align:right;border:1px solid;">
                                        $ {{number_format(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),2)}} </br>
                                        ៛ {{number_format(getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),0)}}
                                    </td>
                                    <td style="text-align:right;border:1px solid;">$ {{number_format(deliveryClientServiceFee($key->id,$start_date,$end_date),2)}}</td>
                                    <td style="text-align:right;border:1px solid;">

                                      
                                            @if(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),4000)[0]<0)
                                            <span style="color:red">
                                                
                                           $ {{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),4000)[0],2) }} 
                                        </span> @else 
                                        
                                        ${{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),4000)[0],2) }} @endif </br>
                                        
                                        
                                        ៛ {{ number_format(TotalAmountReviceToCustomer(getPaymentCollectClient($key->id,$start_date,$end_date,'USD'),getPaymentCollectClient($key->id,$start_date,$end_date,'KHR'),deliveryClientServiceFee($key->id,$start_date,$end_date),4000)[1],0) }}</span>
                                    </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3"  style="text-align:right;border:1px solid;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                    <td style="text-align:center;border:1px solid;">{{$Package_all}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$Package_delivery}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$Package_cancel}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$Package_complete}}</td>
                                    <td style="text-align:center;border:1px solid;">{{$Package_inactive}}</td>
                                    <td style="text-align:right;border:1px solid;">
                                        $ {{number_format($amountUSD,2)}} </br>
                                        ៛ {{number_format($amountKHR,0)}}
                                    </td>
                                    <td style="text-align:right;border:1px solid;">{{number_format($total_fee,2)}}</td>
                                    <td style="text-align:right;border:1px solid;" >
                                        @if(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,4000)[0]<0)
                                        <span style="color:red">
                                       $ {{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,4000)[0],2) }}
                                    </span> @else
                                        ${{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,4000)[0],2) }} @endif </br>
                                        ៛ {{ number_format(TotalAmountReviceToCustomer($amountUSD,$amountKHR,$total_fee,4000)[1],0) }}
                                    </td>
                                </tr>                              
                            </table>
                                @else
                            <tr>
                                <td colspan="11" style="text-align:center;">No Data</td>    
                            </tr>
                            @endif
                    </td>
                </tr>     
            </table>   
        </div>
        <div class="modal fade" id="confrim_approve_loan_modal">            
            <div class="modal-dialog">
                <div>                   
                    <div  style="text-align:center">  
                        
                        <div class="preload">
                            <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branches: branches,
                clients: clients,
                currency_id:parseInt("{{old('currency_id',2)}}"),  
                start_date: "{{old('start_date','$start_date')}}",
                end_date: "{{old('end_date','$end_date')}}",
                branch_id: parseInt("{{old('branch_id',$branch_id)}}"), 
                client_id: Number("{{ old('client_id', @$client_id) }}") || null, 
                 
            },  
            methods: {
                getDelierycleint() {
                    axios.get('get_deliverycleint/'+this.branch_id)
                    .then((response)=>{
                        this.client_id = '';
                        this.clients = response.data;
                    }); 
                }
            },
        })
    </script>
@endsection
