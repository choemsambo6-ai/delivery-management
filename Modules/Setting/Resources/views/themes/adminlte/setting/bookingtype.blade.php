@extends('core::layouts.master')
@section('title')
   Booking  Type
@endsection

@section('content')
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                   <form action="{{ url('setting/booking/store_booking_type') }}"  method="POST" enctype="multipart/form-data" class="form-horizontal">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group">
                                        <label for="date"
                                            class="control-label">{{ trans_choice('delivery::general.date', 1) }} <span class="text-danger">*</span> </label>
                                        <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror"
                                            name="date" id="date" required>
                                        </flat-pickr>
                                        @error('date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <label for="name">ឈ្មោះ<span class="text-danger">*</span></label>
                                            <input type="name" name="name" class="form-control"  required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                          <label for="branch_id"
                                                    class="control-label">{{trans_choice('branch::general.branch',1)}}
                                                </label>
                                                <v-select label="name" :options="branches"
                                                        :reduce="branch => branch.id"
                                                        v-model="branch_id"
                                                        >
                                                    <template #search="{attributes, events}">
                                                        <input
                                                                autocomplete="off"
                                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                                                :required="!branch_id"
                                                                v-bind="attributes"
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
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn" style="background-color: blue; color:white;">
                                {{ trans_choice('core::general.save', 1) }}
                            </button>
                        </div>
                    </form>
                    <hr>
                    <div class="row">
                        <div class="col-sm-12">
                           <div class="table-responsive">
                                <table class="table table-hover table-striped border">
                                    <thead class="">
                                        <tr>
                                            <th scope="col" style="width: 80px;">ល.រ</th>
                                            <th scope="col">កាលបរិច្ឆេទ</th>
                                            <th scope="col">ឈ្មោះ</th>
                                            <th scope="col" class="text-center">សកម្មភាព</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bookingtype as $key)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ \Carbon\Carbon::parse($key->date)->format('d-M-Y') }}</td>
                                                <td><span class="fw-bold">{{ $key->name }}</span></td>
                                                <td class="text-center">
                                                    
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div id="DeleteModal" class="modal fade text-danger" role="dialog">
                                <div class="modal-dialog">
                                    <form action="" id="deleteForm" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">{{trans_choice('setting::general.delete_information', 1)}}</h4>
                                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-center">{{trans_choice('setting::general.are_you_sure_do_you_want_to_delete',1 )}}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success btn-square" data-dismiss="modal">
                                                    {{trans_choice('setting::general.cancel', 1)}}
                                                </button>
                                                <button type="submit" class="btn btn-danger btn-square">
                                                    {{trans_choice('setting::general.yes_delete',1)}}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .group-staff-profile {
            border: 1px solid;
            overflow: hidden;
            width: 325px;
            height: 140px;
            position: relative;
        }
        input#gallery {
            display: none;
            position: absolute;
            top: 75px;
            width: 100px;
            padding: 45px 0 0 0;
            height: 28px;
            overflow: hidden;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            background: url('/images/icon_upload.png') center center no-repeat #e4e4e4;
            background-size: 30px 30px;
        }
        .group-staff-profile:hover input#gallery {
            display: inline-block;
            cursor: pointer;
        }
        .img-responsive {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
@endsection

@section('scripts')
   <script>
        var app = new Vue({
            el: '#app',
            data: {
                branches: {!! json_encode($branches) !!},
                branch_id:'',
            },
            methods: {
                
            }
        })
    </script>
@endsection