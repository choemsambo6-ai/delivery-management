@extends('core::layouts.master')
@section('title')
    {{trans_choice('loan::general.collection_sheet',1)}}
@endsection
<style>
    .border{
        border-right:1px solid;border-left:1px solid;padding:5px;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>{{trans_choice('loan::general.collection_sheet',1)}}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}"><i class="fas fa-list"></i> ការទូទាត់ប្រាក់ជាមួយអ្នកដឹក</a>
                        </li>
                        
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
            <div class="card-body">
            <div class="col-md-2">
                <span class="input-group-btn" style="margin-left:-20px;">
                    <div class="card-tools hidden-print">
                        <div class="dropdown">
                            <a href="#" class="btn btn-sm btn-info btn-trigger btn-icon dropdown-toggle btn-sm"
                            data-toggle="dropdown">
                                <i class="fa fa-download"></i> Download
                            </a>
                            <div class="dropdown-menu dropdown-menu-xs dropdown-menu-right">
                                <a href="" class="dropdown-item"> <i class="fa fa-file-excel"></i> {{trans_choice('core::general.excel_format',1)}}</a>
                                
                                <a href="" class="dropdown-item" ><i class="fa fa-file-pdf"></i> {{trans_choice('core::general.pdf_format',1)}}</a>
                            </div>
                        </div>
                    </div>
                </span>
        </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
            <div class="card-body">
                <table style="width:100%">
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
                                វិក្កយបត្រ (សំរាប់អ្នកដឹក)                 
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
                              
                                
                                <p style="margin-top:-30px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                    សាខា៖  <span style="font-style: italic;"></span>                
                                </p>
                                <p style="margin-top:-20px;text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី   ដល់ </p>                                                    
                                
                                <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                            </td>
                        </tr>          
                                    
                        <tr>
                        <td>  

                     


                                <span style="text-align:left;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ឈ្មោះអ្នកដឹក៖</span> </span>                                     
                                <table style="width:100%">
                                    <tr style="background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ល.រ</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">កូដ</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">{{trans_choice('client::general.client',1)}}</th>                            
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ទីតាំង</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ទូរស័ព្ទអ្នកទទួល</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">កាលបរិច្ឆេទ</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">កាលបរិច្ឆេទបញ្ចប់</th>
                                        <th  colspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">សាច់ប្រាក់</th>
                                        <th  colspan="3"  style="text-align:center;white-space: nowrap;border:1px solid;">QR Bank</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">ស្ថានភាព</th>
                                        <th  rowspan="2"  style="text-align:center;white-space: nowrap;border:1px solid;">Reverse</th>
                                    </tr>
                                    <tr style="background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;">សាច់ប្រាក់ KHR</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;">សាច់ប្រាក់ USD</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;">QR Bank KHR</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;">QR Bank USD</th>
                                        <th style="text-align:center;white-space: nowrap;border:1px solid;">ប្រភេទ</th>
                                    </tr>
                                    <tbody> 
                                        <?php $i = 1; ?>
                                        <tr v-for="(dataitem, index) in selected_data" style="white-space: nowrap;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;"></td> 
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.delivery_number }}</td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.client }}</td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.zone_name }}</td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.destination_phone }}</td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.date}}</td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">@{{ dataitem.date}}</td>
                                            
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                                 ៛ @{{dataitem.amount_khr}}
                                                </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                                 $ @{{dataitem.amount_usd}}
                                            </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                               ៛ @{{ataitem.qrbank_khr}}
                                               
                                            </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                                $ @{{dataitem.qrbank_usd}}
                                            </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                               
                                            </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">
                                         
                                            </td>
                                            <td style="text-align:center;white-space: nowrap;border:1px solid;">

                                                <button class="btn btn-danger" type="button"  style=" padding: 0px 10px;" >Revere</button>
                                            </td>
                                        </tr>
                                    </tbody>                                      
                                </table>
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
                selected_data:data,
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),
            },           
            methods: {   
                getLoanofficer() {
                    axios.get('get_loanofficer/'+this.branch_id)
                    .then((response)=>{
                        this.loan_officer_id = '';
                        this.users = response.data;
                    }); 
                }, 
                deleteRow(indext) {
                    alert(indext);
                    var idx = this.tableRows.indexOf(invoice_product);
                    console.log(idx, index);
                    if (idx > -1) {
                        this.tableRows.splice(idx, 1);
                    }
                },
            },
        });
        window.addEventListener( "pageshow", function ( event ) {
            var historyTraversal = event.persisted || 
                    ( typeof window.performance != "undefined" && 
                        window.performance.navigation.type === 2 );
            if ( historyTraversal ) {
                // Handle page restore.
                window.location.reload();
            }
        });
    </script>
@endsection
