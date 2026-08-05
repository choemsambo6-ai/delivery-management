@extends('core::layouts.master')

@section('title')
    {{ trans_choice('setting::general.organisation', 1) }} {{ trans_choice('setting::general.setting', 2) }}
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                {{-- <div class="col-sm-6">
                    <h1 class="d-flex align-items-center flex-wrap">
                        {{ trans_choice('setting::general.organisation', 1) }} {{ trans_choice('setting::general.setting', 2) }}
                        <a href="#" onclick="window.history.back()" class="btn btn-outline-light bg-white d-none d-sm-inline-flex ms-3">
                            <em class="icon ni ni-arrow-left"></em>
                            <span>{{ trans_choice('core::general.back', 1) }}</span>
                        </a>
                    </h1>
                </div> --}}
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-cogs"></i> ការកំណត់ព័ត៌មានស្ថាប័ន
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content" style="overflow-y: auto;" id="app">
        <div class="container-fluid">
            <div class="row rounded-0">
                <div class="col-md-8 col-lg-6 ">
                    <div class="card shadow-sm">
                        <div class="card-header text-dark" style="position:sticky; top:0; z-index:10;">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-cog"></i> {{ trans_choice('setting::general.setting', 2) }}</h5>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($data as $keys)
                                @foreach($keys as $key => $value)
                                    <a href="{{ url($key) }}" class="list-group-item list-group-item-action">
                                        <li>{{ $value }}</li>
                                    </a>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
@endsection
