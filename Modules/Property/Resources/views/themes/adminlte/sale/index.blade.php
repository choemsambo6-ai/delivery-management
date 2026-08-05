@extends('core::layouts.master')
@section('title') បញ្ជីរគ្រប់គ្រង់ការលក់
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>បញ្ជីរគ្រប់គ្រង់ការលក់</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">បញ្ជីរគ្រប់គ្រង់ការលក់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
            
                <a href="{{ route('sale.create') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-plus"></i> បន្ថែមថ្មី
                </a>
             
            </div>
            <div class="card-body p-2">
                <table id="data-table" class="table table-striped table-condensed table-hover">
                    <thead>
                    <tr>
                        <th>ល.រ</th>
                        <th>វិក្កយបត្</th>
                        <th>សាខា </th>
                        <th>Biller </th>
                        <th>អតិថិជន </th>
                        <th>ស្ថានភាពលក់</th>
                        <th>ស្ថានភាពបង់ប្រាក់</th>
                        <th>សរុបទឹកប្រាក់</th>
                        <th>ទឹកប្រាក់បានបង់</th>
                        <th>នៅជំពាក់</th>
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
  function formatCurrency(total) {
            var neg = false;
            if(total < 0) {
                neg = true;
                total = Math.abs(total);
            }
            return (neg ? "-$" : '$') + parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
        }
    var url = "{{route('sale.getPropertySaleList')}}";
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
                        return aa.invoice;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.get_branch.branch;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.get_biller.first_name+' '+aa.get_biller.last_name;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.get_customer.first_name+' '+aa.get_customer.last_name;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.get_sale_status.name_en;
                    },
                },
                {
                    "render": function (data, type, aa){
                        return aa.get_payment_status.name_en;
                    },
                },
                
                {
                    "render": function (data, type, aa){
                        return '<span class="text-danger">'+formatCurrency(aa.grand_total)+'</span>';
                    },
                },
                {
                    "render": function (data, type, aa){
                        return '<span class="text-danger">'+formatCurrency(aa.grand_total)+'</span>';
                    },
                },
                {
                    "render": function (data, type, aa){
                        return '<span class="text-danger">'+formatCurrency(aa.grand_total)+'</span>';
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
        var url = '{{ route("sale.destroy", ":id") }}';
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
