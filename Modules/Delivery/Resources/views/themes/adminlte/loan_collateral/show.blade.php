@extends('core::layouts.master')
@section('title')
    {{ $loan_collateral->name }}
@endsection
@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <h6 class="box-title">{{ $loan_collateral->name }}
                <a href="#" onclick="window.history.back()"
                    class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                    <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                </a>
            </h6>

            <div class="heading-elements">

            </div>
        </div>

        <div class="box-body">


        </div>

    </div>
@endsection
@section('scripts')

@endsection