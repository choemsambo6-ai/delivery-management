@extends('core::layouts.master')
@section('title')
    {{ trans_choice('report::general.report',2) }}
@endsection
<style>
      .info-box-text{
        font-size: 15px;
        font-weight: 600;
        padding: 10px;
        margin-bottom: 8px;
    }
    .info-box-icon img{
        width: 42px;
        height: 42px;
        object-fit: contain;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('report::general.report',2) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div> -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> {{ trans_choice('report::general.report',2) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <?php
            $reportImages = [
                'ហិរញ្ញវត្ថុ' => asset('assets/img/diagram.png'),
                'ផ្នែកប្រតិបត្ដិការ' => asset('assets/img/system-update.png'),
            ];
        ?>
        <div class="row">
                    @foreach($data as $keys)
                            @foreach($keys as $key=>$value)
                              
                                @if(!empty($value))
                                    <div class="col-md-4">
                                        <a href="{{url($key)}}">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-yellow elevation-1">
                                                    @if(!empty($reportImages[$value]))
                                                        <img src="{{ $reportImages[$value] }}" alt="{{ $value }}">
                                                    @else
                                                        <svg class="svg-inline--fa fa-chart-bar fa-w-16 nav-icon" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chart-bar" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M332.8 320h38.4c6.4 0 12.8-6.4 12.8-12.8V172.8c0-6.4-6.4-12.8-12.8-12.8h-38.4c-6.4 0-12.8 6.4-12.8 12.8v134.4c0 6.4 6.4 12.8 12.8 12.8zm96 0h38.4c6.4 0 12.8-6.4 12.8-12.8V76.8c0-6.4-6.4-12.8-12.8-12.8h-38.4c-6.4 0-12.8 6.4-12.8 12.8v230.4c0 6.4 6.4 12.8 12.8 12.8zm-288 0h38.4c6.4 0 12.8-6.4 12.8-12.8v-70.4c0-6.4-6.4-12.8-12.8-12.8h-38.4c-6.4 0-12.8 6.4-12.8 12.8v70.4c0 6.4 6.4 12.8 12.8 12.8zm96 0h38.4c6.4 0 12.8-6.4 12.8-12.8V108.8c0-6.4-6.4-12.8-12.8-12.8h-38.4c-6.4 0-12.8 6.4-12.8 12.8v198.4c0 6.4 6.4 12.8 12.8 12.8zM496 384H64V80c0-8.84-7.16-16-16-16H16C7.16 64 0 71.16 0 80v336c0 17.67 14.33 32 32 32h464c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16z"></path></svg>
                                                    @endif
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text"><h6>{{$value}}</h6></span>
                                                    <span class="info-box-number"></span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                       
                    @endforeach
               
        </div>
    </section>
@endsection
@section('scripts')

@endsection