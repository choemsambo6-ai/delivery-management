@extends('core::layouts.master')
@section('title')
    {{ trans_choice('setting::general.banner', 1) }} - @lang('message.modify')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    {!! Form::model($banner_edit, ['route' => ['banner.update', $banner_edit->id], 'method' => 'POST', 'class' => 'form-horizontal', 'enctype' => 'multipart/form-data']) !!}
                    <div class="card-header">@lang('message.modify')</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12 col-lg-4">
                                <div class="form-group row">
                                    <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.date')</label> <span class="text-danger">*</span></div>
                                    <div class="col-sm-12 @if($errors->has('date')) has-error @endif">
                                        {!! Form::date('date', null, ['placeholder' => '', 'class' => 'form-control date']) !!}
                                        @if($errors->has('date'))
                                            <span class="text-danger">{{ $errors->first('date') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-4">
                                <div class="form-group row">
                                    <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.title')</label> <span class="text-danger">*</span></div>
                                    <div class="col-sm-12 @if($errors->has('title')) has-error @endif">
                                        {!! Form::text('title', null, ['placeholder' => '', 'class' => 'form-control title']) !!}
                                        @if($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-4">
                                <div class="form-group row">
                                    <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.description')</label> <span class="text-danger">*</span></div>
                                    <div class="col-sm-12 @if($errors->has('description')) has-error @endif">
                                        {!! Form::text('description', null, ['placeholder' => '', 'class' => 'form-control description']) !!}
                                        @if($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-12">
                                <div class="form-group row">
                                    <div class="col-sm-12 control-label @if($errors->has('gallery')) has-error @endif"><label for="nf-email">@lang('message.banner')</label> <span class="text-danger">*</span></div>
                                    <div class="group-staff-profile" style="margin-left:15px;">
                                        <img class="img-responsive" id="img-profile" src="{{ $banner_edit->gallery ? asset('images/banner/' . $banner_edit->gallery) : asset('images/100x120.png') }}" alt="Banner image">
                                        <input type="file" id="gallery" name="gallery">
                                        <button type="button" class="btn btn-danger" id="img-delete" style="display:{{ $banner_edit->gallery ? 'inline' : 'none' }}"><i class="fas fa-trash-alt"></i></button>
                                    </div>
                                    @if($errors->has('gallery'))
                                        <span class="text-danger">{{ $errors->first('gallery') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button class="btn btn-md btn-primary btn-square" type="submit">@lang('message.save')</button>
                    </div>
                    {!! Form::close() !!}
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
    </style>
@endsection

@section('scripts')
    <script type="text/javascript">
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

        $('#img-delete').click(function() {
            $('#img-profile').attr('src', '{{ asset('images/100x120.png') }}');
            $('#img-delete').css({"display": "none"});
        });

        $('#data_3 .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm-dd",
            showButtonPanel: true,
            gotoCurrent: true,
            startDate: '-0d',
        });
    </script>
@endsection