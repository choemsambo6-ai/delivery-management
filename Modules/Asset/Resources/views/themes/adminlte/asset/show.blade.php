@extends('core::layouts.master')
@section('title')
    {{ $asset->name }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>
                        {{ trans_choice('core::general.add',1) }} {{ trans_choice('asset::general.asset',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('asset')}}">បញ្ជីរទ្រព្យ</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $asset->name }}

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
        <div class="row">
            <div class="col-md-4">
                <div class="card" style="padding:10px;">
                    <div class="row">
                        <h3 class="card-title" style="margin-top:10px;padding-left:10px;"><i class="fas fa-list"></i> {{ $asset->name }}</h3>
                        <!-- <a href="{{url('asset/' . $asset->id . '/show_JournalEntry')}}"
                           class="btn btn-outline-light bg-primary d-none d-sm-inline-flex" style="float:right">
                           <i class="fas fa-eye"></i> View
                        </a> -->
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <table class="table table-responsive table-hover" style="width:100%">
                            <tr>
                                <td>{{ trans_choice('core::general.branch',1) }}</td>
                                <td>
                                    @if(!empty($asset->branch))
                                        {{$asset->branch->name}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ trans_choice('core::general.type',1) }}</td>
                                <td>
                                    @if(!empty($asset->type))
                                        {{$asset->type->name}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>កាលបរិច្ឆេទបញ្ជាទិញ</td>
                                <td>{{ $asset->purchase_date }}</td>
                            </tr>
                            <tr>
                                <td>តម្លៃ</td>
                                <td>{{ number_format($asset->purchase_price,2) }}</td>
                            </tr>

                            <tr>
                                <td>រយៈពេលរំលស់ (គិតជាខែ)</td>
                                <td>{{ $asset->life_span }}</td>
                            </tr>
                            <tr>
                                <td>{{ trans('core::general.updated_at') }}</td>
                                <td>{{ $asset->updated_at }}</td>
                            </tr>
                            @foreach($custom_fields as $custom_field)
                                <?php
                                $field = custom_field_build_form_field($custom_field, $asset->id);
                                ?>
                                <tr>
                                    <td>{{$field['label']}}</td>
                                    <td>
                                        @if($custom_field->type=='checkbox')
                                            @foreach(explode(',',$field['current'] ) as $key)
                                                {{$key}}<br>
                                            @endforeach
                                        @else
                                            {{$field['current'] }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>{{ trans_choice('general.note',2) }}</td>
                                <td>{!!   $asset->notes !!}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card" style="padding:10px;">
                    <div class="row">
                        <h3 class="card-title" style="margin-top:10px;padding-left:10px;"><i class="fas fa-list"></i> {{ trans_choice('asset::general.depreciation',2) }}</h3>
                        <div class="box-tools pull-right">
                            <!-- <a href="#"
                            class="btn btn-outline-light bg-primary d-none d-sm-inline-flex" style="float:right">
                                <em class="icon ni ni-arrow-left"></em><span>Print Schedule</span>
                            </a> -->
                        </div>
                    </div>
                </div>
                <div class="card" >
                    <div class="card-body" >
                        <table class="table  table-bordered table-hover table-striped" id="">
                            <thead>
                            <tr>
                                <th style="text-align:center">កាលបរិច្ឆេទរំលស់</th>
                                <th style="text-align:center">ឆ្នាំ</th>
                                <th style="text-align:center">ប្រាក់ដើមគ្រា</th>
                                <th style="text-align:center">ប្រាក់រំលស់ប្រចាំខែ</th>
                                <th style="text-align:center">ប្រាក់ចុងគ្រា</th>
                                <th style="text-align:center">ស្ថានភាព</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($asset->depreciation as $key)
                                <tr style="text-align:center">
                                    <td>{{ $key->eom }}</td>
                                    <td>{{ $key->year }}</td>
                                    <td>{{ number_format($key->beginning_value,2) }}</td>
                                    <td>{{ number_format($key->depreciation_value,2) }}</td>
                                    <td>{{ number_format($key->ending_value,2) }}</td>
                                    <td>@if($key->depreciation_status!="") <span class="badge badge-success">បានចុះចំណាយរួច</span> @else <span class="badge badge-warning">មិនទាន់ចុះចំណាយ</span> @endif</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')

@endsection
