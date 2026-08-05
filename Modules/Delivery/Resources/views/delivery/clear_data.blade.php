@extends('core::layouts.master')
@section('title') clear data 
@endsection
@section('content')
<?php use Illuminate\Support\Facades\Auth; ?>

    <section class="content">
        {{-- @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>ជោគជ័យ!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>កំហុស!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif --}}
            
        <div class="container">
            <div class="modal fade" id="myModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">
                                <i class="fa fa-folder-open" aria-hidden="true"></i> Clear Data
                            </h4>
                            <button type="button" class="close text-danger" data-dismiss="modal">&times;</button>
                        </div>
                        
                        <div class="modal-body">
                            <form method="post" action="{{url('delivery/confirm_clear_data')}}" enctype="multipart/form-data">
                                @csrf <div class="row gy-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <p> Do you went to clear data</p>
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-right">
                                        <hr>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            {{trans_choice('core::general.cancel',1)}}
                                        </button>
                                        
                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure? This will delete ALL data permanently.')">
                                            <i class="fa fa-save" aria-hidden="true"></i> {{trans_choice('core::general.save',1)}}
                                        </button>
                                    </div>
                                </div>
                            </form>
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
                confirm_balance() {
                    alert("test");
                },
            },
        })
        $('#myModal').modal('show'); 
    </script>
@endsection
