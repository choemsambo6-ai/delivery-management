@extends('core::layouts.master')
@section('title')
    {{ trans_choice('payroll::general.employee',2) }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <a href="#" onclick="window.history.back()"
                        class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                        <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                    </a>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">ព័ត៌មានបុគ្គលិកលំអិត</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                   
                                        <div class="card card-primary card-outline">
                                            <div class="card-body box-profile">
                                                <div class="text-center">
                                                    @if(empty(@$employee->em_profile))
                                                    <img class="profile-user-img img-fluid img-circle"
                                                    src="{{ asset('uploads/users/user.png')}}"
                                                        alt="User profile picture">
                                                    @else
                                                    <img class="profile-user-img img-fluid img-circle"
                                                    src="{{ asset('upload/'.@$employee->em_profile)}}"
                                                        alt="User profile picture">
                                                    @endif
                                                </div>
                                                <hr>
                                                <h3 class="profile-username text-center">{{@$employee-> first_name_kh ." ".@$employee-> last_name_kh  }}</h3>
                                                <p class="text-muted text-center">@if(!empty($employee->position_name)) {{ $employee->position_name }} @else N/A @endif</p>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">@lang('message.about_me')</h3>
                                            </div>
                                            <div class="card-body">
                                                <strong><i class="fas fa-book mr-1"></i>@lang('message.education')</strong>
                                                <p class="text-muted">@if(!empty($employee->education)) {{ $employee->education }} @else N/A @endif</p>
                                                <hr>

                                                <strong><i class="fas fa-pencil-alt mr-1"></i>@lang('message.skills')</strong>

                                                <p class="text-muted">
                                                    <span class="tag tag-danger">
                                                    @if(!empty($employee->skills)) {{ $employee->skills }} @else N/A @endif
                                                    </span>
                                                </p>

                                                <hr>

                                                <strong><i class="fas fa-book mr-1"></i>@lang('message.experience') </strong>

                                                <p class="text-muted">
                                                <span class="tag tag-danger">
                                                {{@$employee->experience}}
                                                    
                                                </span>
                                                </p>
                                                <hr>
                                                <strong><i class="fas fa-map-marker-alt mr-1"></i>@lang('message.location') </strong>
                                                <p class="text-muted">{{@$employee->pob}}</p>
                                                <hr>
                                                <strong><i class="far fa-file-alt mr-1"></i>@lang('message.note') </strong>
                                                <p class="text-muted">{{@$employee->noted}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- col-md-9 -->
                                    <div class="col-md-9">
                                        <div class="card">
                                            <div class="card-header p-2">
                                                <ul class="nav nav-pills">
                                                <li class="nav-item"><a class="nav-link active" data-toggle="tab">@lang('message.view_profile')</a></li>
                                                <li>
                                                    <div class="dropdown">
                                                        <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            កិច្ចសន្យាបោះពុម្ព 
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print')}}">01-ព្រីនកិច្ចសន្យា</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_last_day')}}">02-លិខិតលាឈប់ពីការងារ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_provision')}}">03-កិច្ចសន្យាសាកល្បងការងារ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_leave')}}">04-លិខិតសុំអនុញ្ញាតច្បាប់</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_resignation')}}">05-សំណើអនុញ្ញាតលាឈប់ពីការងារ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_motorcycle')}}">06-កិច្ចសន្យាជួលម៉ូតូ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_employee')}}">07-ពាក្យសុំបម្រើការងារ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_credit_officer')}}">08-ទម្រង់ផ្ទេរមន្រ្តីឥណទាន</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_servejob')}}">09-ពាក្យសុំបម្រើការងារ</a>
                                                            <a class="dropdown-item" target="_blank" href="{{url('user/print_warranty_letter')}}">10-លិខិតធានា</a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="card-body">
                                            <div class="tab-content">
                                                <!-- /.tab-pane -->
                                                <div class=" active tab-pane" id="activity">
                                                    <!-- The timeline -->
                                                    <div class="timeline timeline-inverse">
                                                        <div>
                                                            <div class="icon_1">
                                                                 <i class="fas fa-user"></i>
                                                            </div>
                                                            <!-- <i class="far fa-user mr-1 text-white"></i> -->
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header" style="font-weight:bold">@lang('message.personal_data') </h3>
                                                                
                                                                <div class="timeline-body">
                                                                    <ul class="col-md-5">
                                                                        <li>
                                                                            @lang('message.full_name_kh'): <a class="italic">{{@$employee->first_name_kh ." ".@$employee-> last_name_kh  }}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.full_name_en'): <a class="italic">{{@$employee->first_name_en ." ".@$employee-> last_name_en  }}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.date_of_birth'): <a class="italic">{{@$employee->dob}}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.gender'): <a class="italic">@if(!empty(@$employee->gender)) {{ @$employee->gender }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.marital_status'): <a class="italic">@if(!empty(@$employee->married)) {{ @$employee->married }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.national_id_card'): <a class="italic">@if(!empty(@$employee->id_card)) {{ @$employee->id_card }} @else N/A @endif</a>
                                                                        </li>
                                                                    </ul>
                                                                    <ul class="col-md-12">
                                                                    <li>
                                                                        @lang('message.place_Of_birth'): <a class="italic">@if(!empty(@$employee->pob)) {{ @$employee->pob }} @else N/A @endif</a>
                                                                    </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="icon_1">
                                                                 <i class="fas fa-user"></i>
                                                            </div>
                                                    
                                                            <!-- <i class="far fa-user mr-1 text-white"></i> -->
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header" style="font-weight:bold">ព័ត៌មានអ្នកធានា</h3>
                                                                <a href="{{url('payroll/'.$employee->id.'/guarantor/create')}}"
                                                                class="btn btn-info float-right m-2 @if(Auth()->user()->eod_enable==1) isDisabled @endif">បន្ថែមអ្នកធានា</a>
                                                                <div class="timeline-body">
                                                                    <table class="table table-striped table-bordered table-hover">
                                                                        <thead>
                                                                          
                                                                        <tr>
                                                                            <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.name',1) }}</th>
                                                                            <th style="text-align:center;white-space: nowrap;">{{ trans('core::general.gender') }}</th>
                                                                            <th style="text-align:center;white-space: nowrap;">{{ trans('core::general.mobile') }}</th>
                                                                            <th style="text-align:center;white-space: nowrap;">ប្រភេទទំនាក់ទំនង</th>
                                                                            <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.address',1) }}</th>
                                                                            <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.action',1) }}</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                           
                                                                        @foreach($employee_gurantor as $k => $key)
                                                                            <tr>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$key->first_name}} {{$key->last_name}} </span>
                                                                                </td>
                                                                                
                                                                                <td  style="text-align:center;">
                                                                                    @if($key->gender_id=='female') ស្រី @else ប្រុស @endif
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>   {{ $key->phone_number }}</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$key->Relationship}}</span>
                                                                                </td>
                                                                              
                                                                                <td  style="text-align:left;">
                                                                                 {{ $key->address}}
                                                                                </td>
                                                                                
                                                                                
                                                                                <td  style="text-align:center;">
                                                                             
                                                                                        <a href="{{url('payroll/'.$key->id.'/guarantor/edit')}}" class="@if(Auth()->user()->eod_enable==1) isDisabled @endif"><i
                                                                                                    class="fas fa-edit "></i> </a>
                                                                                   
                                                                                        <a href="#"
                                                                                        class="confirm @if(Auth()->user()->eod_enable==1) isDisabled @endif"><i class="fas fa-trash"></i> </a>
                                                                                   
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <div class="icon">
                                                                 <i class="fas fa-home"></i>
                                                            </div>
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header" style="font-weight:bold">@lang('message.history_company')</h3>
                                                                <div class="timeline-body">
                                                                <ul class="col-md-5 ml-3">
                                                                    <li>
                                                                        @lang('message.contract_type'): <a class="italic">@if(!empty(@$employee->contract_type)) {{ @$employee->contract_type }} @else N/A @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.name_company'): <a class="italic">@if(!empty(@$employee->branches_name)) {{ @$employee->branches_name }} @else N/A @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.department_brand'): <a class="italic">@if(!empty(@$employee->department_name)) {{ @$employee->department_name }} @else N/A @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.salary'): <a class="italic text-danger">@if($employee->currency_id==25) $ @endif @if(!empty(@$employee->salary)) {{ number_format(@$employee->salary,0) }} @else N/A @endif @if($employee->currency_id==2) រៀល @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.gasoline'): <a class="italic text-danger">@if($employee->currency_id==25) $ @endif @if(!empty(@$employee->gasoline)) {{ number_format(@$employee->gasoline,0) }} @else N/A @endif @if($employee->currency_id==2) រៀល @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.card'): <a class="italic text-danger">@if($employee->currency_id==25) $ @endif @if(!empty(@$employee->card)) {{ number_format(@$employee->card,0) }} @else N/A @endif @if($employee->currency_id==2) រៀល @endif</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.contract_start_date'): <a class="italic">{{@$employee->contract_start_date}}</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.contract_end_date'): <a class="italic">{{@$employee->contract_end_date}}</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.probation_end_date'): <a class="italic">{{@$employee->probation_end_date}}</a>
                                                                    </li>
                                                                    <li>
                                                                        @lang('message.pay_tax_by_company'): <a class="italic text-danger">@if(@$employee->tax==1) បង់ដោយក្រុមហ៊ុន @else បង់ដោយបុគ្គលិក @endif</a>
                                                                    </li>
                                                                </ul>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- END timeline item -->
                                                        <!-- timeline item -->
                                                        <div>
                                                            <div class="icon">
                                                                 <i class="fas fa-home"></i>
                                                            </div>
                                                            <div class="timeline-item">
                                                            <h3 class="timeline-header" style="font-weight:bold">@lang('message.bank_information')</h3>
                                                                <div class="timeline-body">
                                                                    <ul class="col-md-5">
                                                                        <li>
                                                                            @lang('message.bankname'): <a class="italic">@if(!empty($employee->bank_name)) {{ $employee->bank_name }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.bank_account_number'): <a class="italic">@if(!empty($employee->account_number)) {{ $employee->account_number }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.bank_account_name'): <a class="italic">@if(!empty($employee->account_name)) {{ $employee->account_name }} @else N/A @endif</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <!-- END timeline item -->
                                                        <!-- timeline item -->
                                                        <div>
                                                            <div class="icon_2">
                                                                 <i class="fas fa-map-marker-alt mr-1"></i>
                                                            </div>
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header" style="font-weight:bold">@lang('message.current_address')</h3>
                                                                <div class="timeline-body">
                                                                    <ul class="col-md-12">
                                                                        <li>
                                                                            @lang('message.location'):
                                                                                <a class="italic">
                                                                                    <li style="margin-left:10px;list-style:none">@lang('message.Province_town_city') : @if(!empty($employee->provinces_name)) {{ $employee->provinces_name }}  @else N/A @endif</li>
                                                                                    <li style="margin-left:10px;list-style:none"> @lang('message.district') : @if(!empty($employee->districts_name)) {{ $employee->districts_name }} @else N/A @endif </li>
                                                                                    <li style="margin-left:10px;list-style:none"> @lang('message.commune') : @if(!empty($employee->communes_name)) {{ $employee->communes_name }}  @else N/A @endif</li>
                                                                                    <li style="margin-left:10px;list-style:none">@lang('message.village') : @if(!empty($employee->villages_name)) {{ $employee->villages_name }}  @else N/A @endif</li>
                                                                                </a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.address_detail'): <a class="italic">@if(!empty($employee->pob)) {{ $employee->pob }} @else N/A @endif</a>
                                                                        </li>
                                                                       
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- END timeline item -->
                                                        <!-- timeline time label -->
                                                        <div class="time-label">
                                                            <span class="bg-success">
                                                                @lang('message.attachment_file')
                                                            </span>
                                                        </div>
                                                        <!-- /.timeline-label -->
                                                        <!-- timeline item -->
                                                        <div>
                                                            <div class="icon_1">
                                                                 <i class="fas fa-camera bg-purple"></i>
                                                            </div>
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header">@lang('message.attachment_file')</h3>
                                                                @if(!empty(@$employee->file))
                                                                <a href="{{ route('download',@$employee->file) }}" style="color:blue" class="btn btn-large pull-right">   
                                                                    {{$employee->file}}       
                                                                </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!-- END timeline item -->
                                                        <div>
                                                            <div class="icon_1">
                                                                 <i class="far fa-clock bg-gray"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.tab-pane -->
                                            </div>
                                        </div><!-- /.card-body -->
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .select2-container .select2-selection--single{
            height: 34px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 34px !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field{
            border: 1px solid #dadada !important;
            outline: blanchedalmond;
        }
        .timeline>div>.timeline-item>.timeline-body{
            padding-left:20px;
        }
        .icon{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:7px;
            padding-top:5px;
            width:35px;
            height:35px;
        }
        .icon_1{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:9px;
            padding-top:6px;
            width:35px;
            height:35px;
        }
        .icon_2{
            border-radius: 50px;
            background-color: #adb5bd;
            color:white;
            border: 2px solid ;
            margin-left:17px;
            padding-left:10px;
            padding-top:6px;
            width:35px;
            height:35px;
        }
    </style>
 
@endsection

