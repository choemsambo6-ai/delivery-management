@extends('core::layouts.master')
@section('title') បញ្ជីរគ្រប់គ្រង់ដឹឡូ
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>បញ្ជីរគ្រប់គ្រង់ដឹឡូ</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">បញ្ជីរគ្រប់គ្រង់ដឹឡូ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                @can('accounting.chart_of_accounts.create')
                    <a href="{{ url('property/create') }}"
                       class="btn btn-info btn-sm">
                       <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                @endcan
                <?php /*
                <div class="btn-group">
                    <div class="dropdown">
                        <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                           data-toggle="dropdown">
                            <i class="fas fa-wrench"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-xs">
                            <a class="dropdown-item"><span>Show</span></a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>10])}}"
                               class="dropdown-item {{request('per_page')==10?'active':''}}">
                                10
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>20])}}"
                               class="dropdown-item {{(request('per_page')==20||!request('per_page'))?'active':''}}">
                                20
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['per_page'=>50])}}"
                               class="dropdown-item {{request('per_page')==50?'active':''}}">50</a>
                            <a class="dropdown-item">Order</a>
                            <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'asc'])}}"
                               class="dropdown-item {{(request('order_by_dir')=='asc'||!request('order_by_dir'))?'active':''}}">
                                ASC
                            </a>
                            <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'desc'])}}"
                               class="dropdown-item {{request('order_by_dir')=='desc'?'active':''}}">
                                DESC
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-tools">
                    <form class="form-inline ml-0 ml-md-3" action="{{url('accounting/chart_of_account')}}">
                        <div class="input-group input-group-sm">
                            <input type="text" name="s"  class="form-control" value="{{request('s')}}" placeholder="Search">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div> */ ?>
            </div>
            <div class="card-body p-2">
                <table id="data-table" class="table table-striped table-condensed table-hover">
                    <thead>
                    <tr>
                        <th>
                            
                                ល.រ
                            
                        </th>
                        <th>
                            
                                ចំណងជើងអចលនទ្រព្យ (Property Title)
                           
                        </th>
                        <th>
                           
                                កូដសម្គាល់ដីឡូ (Property Code)
                            
                        </th>
                        <th>
                           
                                ទំហំដី (Land Size)
                           
                        </th>
                        <th>
                          
                                ចំនូនដីឡូ (Land Qty)
                           
                        </th>
                        <th>
                           
                            តម្លៃក្នុងមួយឡូ (Price per Unit)
                           
                        </th>
                        <th>
                          
                                តម្លៃសរុប (Total Price)
                            
                        </th>
                        <!-- <th>
                            <a href="{{table_order_link('allow_manual')}}">
                                {{ trans_choice('accounting::general.manual_entries_allowed',1) }}
                            </a>
                        </th> -->
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                      
                    </tbody>
                </table>

            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-4">
                      
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>

            </div>

        </div>

        <div id="DeleteModal" class="modal fade text-danger" role="dialog">
            <div class="modal-dialog">
                <form action="" id="deleteForm" method="post">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Delete Information</h4>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            </div>
                        <div class="modal-body">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <p class="text-center"> Are you sure do you want to delete?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-square" data-dismiss="modal"> Cancel</button>
                            <button type="submit"  class="btn btn-danger btn-square" data-dismiss="modal" onclick="formSubmit()">Okay</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    
    </section>
@endsection
@section('scripts')
<script type="text/javascript">

    var url = "{{route('property.getPropertyList')}}";
    $(document).ready(function() {
        var dataUser =$('#data-table').DataTable({
           
            "processing": true,
            "serverSide": true,
            // "retrieve": true,
            "bLengthMenu" : true, //thought this line could hide the LengthMenu
            "bInfo":true,
            //"length":10,
            "pageLength": 10,
            "autoWidth": false,
            "scrollX": true,
            "ajax": url,
            "columns": [
                {
                    "render": function (data, type, aa){
                        return aa.DT_RowIndex;
                    },
                },
              
                {
                    "render": function (data, type, aa){
                        return aa.property_title;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.property_code;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.land_size;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.land_qty;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.price_per_unit;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.total_price;
                    },
                },
                {data: 'action',name: 'action'},
            ],
            'columnDefs': [
                {targets: [0,3],"className": "text-center"},
              //   { targets: '_all', "className": "small " },
                { "orderable": true},
            ],
        });
    });


    function deleteData(id)
    {
        var id = id;
        var url = '{{ route("property.destroy", ":id") }}';
        url = url.replace(':id', id);
        $("#deleteForm").attr('action', url);
    }

    function formSubmit()
    {
        $("#deleteForm").submit();
    }

        var app = new Vue({
            el: "#app",
            data: {
                records:"",
                selectAll: false,
                selectedRecords: []
            },
            methods: {
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
            },
        })
    </script>
@endsection
