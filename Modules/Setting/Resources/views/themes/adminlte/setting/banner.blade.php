@extends('core::layouts.master')
@section('title')
    {{ trans_choice('setting::general.banner', 1) }}
@endsection

@section('content')
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form action="{{ isset($banner) ? url('setting/banner/' . $banner->id) : url('setting/banner') }}"
                          method="POST" enctype="multipart/form-data" class="form-horizontal">
                        @csrf
                        <div class="card-header">
                            {{ isset($banner) ? trans_choice('setting::general.edit', 1) : trans_choice('setting::general.add_new', 1) }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <label for="date">{{ trans_choice('setting::general.date', 1) }} <span class="text-danger">*</span></label>
                                            <input type="date" name="date" class="form-control" value="{{ old('date', isset($banner) ? $banner->date : '') }}" required>
                                            @error('date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <label for="title">{{ trans_choice('setting::general.title', 1) }} <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control" value="{{ old('title', isset($banner) ? $banner->title : '') }}" required>
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-4">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <label for="description">{{ trans_choice('setting::general.description', 1) }} <span class="text-danger">*</span></label>
                                            <input type="text" name="description" class="form-control" value="{{ old('description', isset($banner) ? $banner->description : '') }}" required>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-12">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <label for="gallery">{{ trans_choice('setting::general.banner', 1) }} <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="group-staff-profile" style="margin-left:15px;">
                                            <img class="img-responsive" id="img-profile"
                                                 src="{{ isset($banner) && $banner->gallery ? asset('Uploads/' . $banner->gallery) : asset('images/100x120.png') }}"
                                                 alt="Banner image">
                                            <input type="file" id="gallery" name="gallery" {{ isset($banner) ? '' : 'required' }}>
                                            <button type="button" class="btn btn-danger" id="img-delete" style="display:{{ isset($banner) && $banner->gallery ? 'inline' : 'none' }}"><i class="fas fa-trash-alt"></i></button>
                                            @error('gallery')
                                                <span class="text-danger">{{ $message }}</span>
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
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>{{ trans_choice('setting::general.no', 1) }}</th>
                                        <th>{{ trans_choice('setting::general.image', 1) }}</th>
                                        <th>{{ trans_choice('setting::general.title', 1) }}</th>
                                        <th>{{ trans_choice('setting::general.description', 1) }}</th>
                                        <th>{{ trans_choice('setting::general.date', 1) }}</th>
                                        <th>{{ trans_choice('setting::general.activity', 1) }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($banners) && $banners->isNotEmpty())
                                        @foreach($banners as $key)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <img style="width:150px;height:120px" src="{{ asset('Uploads/' . $key->gallery) }}"
                                                         alt="Banner image">
                                                </td>
                                                <td>{{ $key->title }}</td>
                                                <td>{{ $key->description }}</td>
                                                <td>{{ $key->date }}</td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a href="{{ url('setting/banner/' . $key->id . '/edit') }}" class="dropdown-item">
                                                                <i class="fa fa-edit"></i> <span>@lang('message.modify')</span>
                                                            </a>
                                                            <a href="javascript:void(0)" data-toggle="modal" data-target="#DeleteModal"
                                                               class="dropdown-item" onclick="deleteData({{ $key->id }})">
                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                                <span>@lang('message.delete')</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center">{{ trans_choice('setting::general.not_found',1) }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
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
    <script type="text/javascript">
        // Image preview for file input
        $("#gallery").change(function() {
            readURL(this);
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img-profile').attr('src', e.target.result);
                    $('#img-profile').css({"width": "100%"});
                    $('#img-delete').css({"display": "inline"});
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Reset image to default
        $('#img-delete').click(function() {
            $('#img-profile').attr('src', '{{ asset('images/100x120.png') }}');
            $('#gallery').val('');
            $('#img-delete').css({"display": "none"});
        });

        // Set up delete form action
        function deleteData(id) {
            var url = '{{ url("setting/banner/") }}/' + id;
            $("#deleteForm").attr('action', url);
        }
    </script>
@endsection