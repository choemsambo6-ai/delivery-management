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
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> {{trans_choice('delivery::general.report',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-cogs"></i> {{ trans_choice('delivery::general.daily_report',1) }}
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
    <section class="content " id="app">
        <div class="card">
            <div class="card-header with-border">
                <h3 class="card-title">
                {{ trans_choice('delivery::general.daily_report',1) }}
                    @if(!empty(@$start_date))
                        for period: <b> {{@$end_date}}</b>
                    @endif
                </h3>
            </div>
            <?php 
            use KhmerDateTime\KhmerDateTime;
                @$dateTime = KhmerDateTime::parse(NOW());
            ?>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label"
                                    for="end_date">{{trans_choice('delivery::general.date',1)}}</label>
                                <flat-pickr value="{{@$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success"> <i class="fas fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                            </button>
                            </span>
                            <span class="input-group-btn">
                                <a class="btn btn-info" href="{{url('payment/end_of_days?download=1&type=pdf&end_date='.@$end_date.'&branch_id='.@$branch_id)}}" class="dropdown-item"> <i class="fas fa-print"></i> {{trans_choice('core::general.print',1)}}</a>
                            </span>
                        </div>
                    
                    </div>
                </form>
            </div>
            <!-- /.box-body -->
        </div>
        <div class="card p-2">
            <table style="width:100%;">
                    <tr style="margin-top:-10px;">
                        <td style="text-align:center;">      
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;">
                                {{@$company_name}}
                            </span>
                        </td>                               
                    </tr>
                    <tr>              
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:16px !important;margin-top:-15px;">
                                {{@$company_name_eng}}
                            </span>
                            <p style="margin-top:5px;text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                របាយការណ៍​ សង្ខេបប្រតិបត្តិការប្រចាំថ្ងៃ          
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
                            <p style="text-align:left;font-size:16px;margin-top:-16px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃ {{ @$dateTime->fullDay() }} ទី {{ @$dateTime->day() }} ខែ {{ @$dateTime->fullMonth() }} ឆ្នាំ {{ @$dateTime->year() }}</p>   
                            <p style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                <span style="font-style: italic;"></span>                
                            </p>                                                        
                            <hr style="border: 1px solid #19191b;margin-top:30px;"/>                     
                        </td>
                    </tr>     
                    <tr>
                        <td> 
                            <br/>
                            @if(!empty(@$end_date))              
                            <table style="width:100%" style="margin-top:-10px;">
                                <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                    <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបដឹកជញ្ជូនប្រចាំថ្ងៃ</td>
                                </tr>
                                <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">ចំនួនកញ្ចប់</td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">កញ្ចប់ក្នុងស្តុក</td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;" rowspan="2">កញ្ចប់កំពុងដំណើការ</td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" rowspan="2">កញ្ចប់បញ្ហា	</td>  
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;" rowspan="2">កញ្ចប់ជោគជ័យ</td> 
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" rowspan="2">សរុបទឹកប្រាក់សេវា</td>  
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">សរុបទឹកប្រាក់ត្រូវប្រមូល</td>                                            
                                </tr>
                                <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">រៀល</td>
                                    <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;">ដុល្លារ</td>                                      
                                </tr>
                                
                                <tbody>
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{@$summaryDelivery->package_all}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{@$summaryDelivery->package_instock}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{@$summaryDelivery->package_delivery}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{@$summaryDelivery->package_Cancel}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{@$summaryDelivery->package_Completed}}</td>
                                        <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">
                                            {{number_format(@$summaryDelivery->ServiceFee,2)}} $
                                        </td>
                                        <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"> {{number_format(@$summaryDelivery->Amount_Completekhr)}} ៛  </td>
                                        <td style="text-align:left;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;"> {{number_format(@$summaryDelivery->Amount_Completeusd,2)}} $ </td>
                                    </tr> 

                                    <!-- Clear Payment Pickup With shop -->
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបប្រតិបត្តិការបាញ់លុយចេញប្រចាំថ្ងៃ</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="4">ចំនួនហាង</td>   
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="4">ទឹកប្រាក់បានបាញ់ទៅហាង</td>                                                                               
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">                                    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">រៀល</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ដុល្លារ</td>                                                                                    
                                    </tr>
                                    
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="4">{{@$summaryPickup->Client_all}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;" colspan="2">{{number_format(@$summaryPickup->Amount_Payment_KHR)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;" colspan="2">{{number_format(@$summaryPickup->Amount_Payment_USD,2)}} $</td>
                                    </tr>
                                    <!-- Clear Payment with Staff -->
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបប្រតិបត្តិការអ្នកដឹកប្រចាំថ្ងៃ</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="2">ចំនួនអ្នកដឹក</td>   
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="2">ចំនួនទឹកប្រាក់ Commission រៀល</td>                                  
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់ប្រមូលបាន</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់បានទូទាត់ជាមួយអ្នកដឹក</td>                                          
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">                                    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                    </tr>
                                    @php
                                        $allCollectionUSD = $summaryStaff->Amount_usd ?? 0;
                                        $allCollectionKHR = $summaryStaff->Amount_khr ?? 0;
                                        $commission = $summaryStaff->Amount_Commission ?? 0;
                                        $resStaff = TotalAmountReviceDriver($allCollectionUSD, $allCollectionKHR, $commission, 4000);
                                        $remainingStaffUSD = $resStaff[0];
                                        $remainingStaffKHR = $resStaff[1];
                    
                                        
                                    @endphp
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="2">{{@$summaryStaff->driver_all}}</td>
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="2">{{number_format(@$summaryStaff->Amount_Commission,0)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryStaff->Amount_khr)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryStaff->Amount_usd,2)}} $</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$remainingStaffKHR)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$remainingStaffUSD,2)}} $</td>
                                    </tr>
                                    <!-- Clear Payment with Shop -->
                                    <tr style="border:1px solid;font-size:14px;border-buttom:1px solid;background-color: rgb(222, 226, 230);">
                                        <td style="border:1px solid;border-top:1px solid;text-align:left;border-right:1px solid;padding:5px;font-weight:bold;font-style: italic;" colspan="8">សង្ខេបប្រតិបត្តិការហាងប្រចាំថ្ងៃ</td>
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2" colspan="3">ចំនួនហាង</td>                                    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;text-align:center;vertical-align: middle;" rowspan="2">សេវាសរុប</td>                                    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់កញ្ចប់</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;" colspan="2">ទឹកប្រាក់បានទូទាត់</td>                                          
                                    </tr>
                                    <tr style="border:1px solid;font-size:14px;border-bottom:1px solid;background-color:rgb(222, 226, 230);">                                    
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">រៀល</td>                                          
                                        <td style="padding:5px;border:1px solid;white-space: nowrap;font-weight:bold;font-size:14px;vertical-align: middle;text-align:center;">ដុល្លារ</td>                                          
                                    </tr>
                                    <tr style="border:1px solid;border-top:1px solid;font-size:14px;">
                                        <td style="text-align:center;border-left:1px solid;border-right:1px solid;padding:5px;margin:0;padding:5px;border-right:1px solid;border-bottom:1px solid;" colspan="3">{{@$summaryShop->Client_all}}</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryShop->ServiceFee,2)}} $</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryShop->Amount_khr)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryShop->Amount_usd,2)}} $</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryShop->Amount_clearKHR)}} ៛</td>
                                        <td style="text-align:center;border:1px solid;border-top:1px solid;width:90px;white-space:nowrap;border-right:1px solid;padding:5px;">{{number_format(@$summaryShop->Amount_clearUSD,2)}} $</td>
                                    </tr>
                                        <!-- Clear Payment with Shop -->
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
            @if( !empty(@$end_date)) 
            <table style="width:100%" style="margin-top:-10px;">
                <tbody>
                    <tr>
                        <td>
                            <form method="get" action="{{ url('end_of_days/store_eod') }}" >
                                <div class="row">
                                    <div class="col-md-12 text-right"></br></br>
                                            <flat-pickr value="{{@$end_date}}"
                                                        class="form-control  @error('end_date') is-invalid @enderror d-none"
                                                        name="end_date" id="end_date" required>
                                            </flat-pickr>
                                        <button type="submit"
                                        class="btn btn-primary  float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">Comfirm EOD</button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            @endif
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {     
            },           
            methods: {    
            },
        })
    </script>
@endsection
