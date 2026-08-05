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
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ព័ត៌មានបុគ្គលិកលំអិត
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
                                                <p class="text-muted text-center">@if(!empty($employee_concat->position_name)) {{ $employee_concat->position_name }} @else N/A @endif</p>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">@lang('message.about_me')</h3>
                                            </div>
                                            <div class="card-body">
                                                <strong><i class="fas fa-book mr-1"></i>@lang('message.education')</strong>
                                                <p class="text-muted">@if(!empty($employee_concat->education)) {{ $employee_concat->education }} @else N/A @endif</p>
                                                <hr>

                                                <strong><i class="fas fa-pencil-alt mr-1"></i>@lang('message.skills')</strong>

                                                <p class="text-muted">
                                                    <span class="tag tag-danger">
                                                    @if(!empty($employee_concat->skills)) {{ $employee_concat->skills }} @else N/A @endif
                                                    </span>
                                                </p>

                                                <hr>

                                                <strong><i class="fas fa-book mr-1"></i>@lang('message.experience') </strong>

                                                <p class="text-muted">
                                                <span class="tag tag-danger">
                                                {{@$employee_concat->experience}}
                                                    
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
                                                                    @if(!empty($employee_concat))
                                                                    <ul class="col-md-5 ml-3">
                                                                        <li>
                                                                            @lang('message.contract_type'): <a class="italic">@if(!empty(@$employee_concat->contract_type)) {{ @$employee_concat->contract_type }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.name_company'): <a class="italic">@if(!empty(@$employee->branches_name)) {{ @$employee->branches_name }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.department_brand'): <a class="italic">@if(!empty(@$employee_concat->department_name)) {{ @$employee_concat->department_name }} @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.salary'): <a class="italic text-danger">@if(!empty(@$employee_concat->salary)) {{ number_format(@$employee_concat->salary,0) }} @if(@$employee_concat->currency_id==2) រៀល @else ដុល្លារ @endif @else N/A @endif </a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.gasoline'): <a class="italic text-danger"> @if(!empty(@$employee_concat->gasoline)) {{ number_format(@$employee_concat->gasoline,0) }} @if(@$employee_concat->currency_id==2) រៀល @else ដុល្លារ @endif @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.card'): <a class="italic text-danger"> @if(!empty(@$employee_concat->card)) {{ number_format(@$employee_concat->card,0) }} @if(@$employee_concat->currency_id==2) រៀល @else ដុល្លារ @endif @else N/A @endif</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.contract_start_date'): <a class="italic">{{@$employee_concat->contract_start_date}}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.contract_end_date'): <a class="italic">{{@$employee_concat->contract_end_date}}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.probation_end_date'): <a class="italic">{{@$employee_concat->probation_end_date}}</a>
                                                                        </li>
                                                                        <li>
                                                                            @lang('message.pay_tax_by_company'): <a class="italic text-danger">@if(@$employee_concat->tax==1) បង់ដោយក្រុមហ៊ុន @else បង់ដោយបុគ្គលិក @endif</a>
                                                                        </li>
                                                                    </ul>
                                                                    @endif
                                                                    
                                                                </div>
                                                                <h3 class="timeline-header" style="font-weight:bold;float:left">កុងត្រាលម្អិត</h3>
                                                              
                                                                <a href="{{ route('contract.create') }}" style="float:right;margin-top:10px;margin-right: 10px;" class=" btn btn-info badge float-end">
                                                                    <i class="fas fa-plus"></i> បង្កើតថ្មី
                                                                </a>

                                                                
                                                               
                                                                <div class="timeline-body">
                                                                    <table class="table table-striped table-bordered table-hover" style="font-size:9px">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center;white-space: nowrap;">លេខកុងត្រា</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ប្រភេទកុងត្រា</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ប្រាក់បៀវត្ស</th>
                                                                                <th style="text-align:center;white-space: nowrap;">តួនាទី</th>
                                                                                <th style="text-align:center;white-space: nowrap;">នាយកដ្ឋាន</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ថ្ងៃចុះកិច្ចសន្យា</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ថ្ងៃបញ្ចប់កិច្ចសន្យា</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ថ្ងៃបញ្ចប់ការសាកល្បង</th>
                                                                                <th style="text-align:center;white-space: nowrap;">{{trans_choice('core::general.status',1)}}</th>
                                                                                <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.action',1) }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if(!empty($contract))
                                                                            @foreach($contract as $row)
                                                                            <tr>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$row->contract_on}}</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$row->contract_type}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->salary}} @if($row->currency_id==2) KHR @else USD @endif</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->position_name}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->department_name}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->contract_start_date}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->contract_end_date}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    <span>{{$row->probation_end_date}}</span>
                                                                                </td><td  style="text-align:center;">
                                                                                    @if($row->contract_status=='active')
                                                                                    <span class="badge badge-success">Active</span>
                                                                                    @else
                                                                                    <span class="badge badge-danger">Inactive</span>

                                                                                    @endif
                                                                                    <span></span>
                                                                                </td><td  style="text-align:center;">
                                                                                    @if($row->contract_status=='active')
                                                                                    <a href="{{ route('contract.inactive',$row->id) }}"
                                                                                        class="confirm">
                                                                                        <i class="fas fa-undo"></i>
                                                                                        <span class="badge badge-danger">Inactive</span>
                                                                                    </a>
                                                                                    @else
                                                                                    <a href="{{ route('contract.active',$row->id) }}"
                                                                                        class="confirm">
                                                                                        <i class="fas fa-undo"></i>
                                                                                        <span class="badge badge-success">Active</span>
                                                                                    </a>
                                                                                    @endif

                                                                                </td>
                                                                            </tr>
                                                                            @endforeach
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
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
                                                        <div>
                                                            <div class="icon_1">
                                                                 <i class="fas fa-money"></i>
                                                            </div>
                                                            <!-- <i class="far fa-user mr-1 text-white"></i> -->
                                                            <div class="timeline-item">
                                                                <h3 class="timeline-header" style="font-weight:bold">ព័ត៌មានប្រាក់ខែ</h3>
                                                                <div class="timeline-body">
                                                                    <table class="table table-striped table-bordered table-hover">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.date',1) }} ធ្វើប្រាក់បៀវត្ស</th>
                                                                                <th style="text-align:center;white-space: nowrap;">ប្រាក់បៀវត្ស</th>
                                                                                <th style="text-align:center;white-space: nowrap;">{{trans_choice('core::general.currency',1)}}</th>
                                                                                <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.date',1) }} បង់ប្រាក់បៀវត្ស</th>

                                                                                <th style="text-align:center;white-space: nowrap;">{{trans_choice('core::general.status',1)}}</th>
                                                                                <th style="text-align:center;white-space: nowrap;">{{ trans_choice('core::general.action',1) }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if(!empty($payroll))
                                                                            @foreach($payroll as $row)
                                                                            <tr>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$row->date}}</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{number_format($row->gross_amount,2)}}</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>@if($row->currency_id==1) USD @else KHR @endif</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <span>{{$row->date_paid}}</span>
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    @if($row->status=='paid')
                                                                                        <span class="badge badge-success">{{trans_choice('payroll::general.paid', 1)}}</span>
                                                                                    @else
                                                                                        <span class="badge badge-danger">{{trans_choice('payroll::general.unpaid', 1)}}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td  style="text-align:center;">
                                                                                    <div class="btn-group">
                                                                                        <button href="#" class="btn btn-default dropdown-toggle"
                                                                                                data-toggle="dropdown">
                                                                                            <i class="fas fa-ellipsis-h"></i>
                                                                                        </button>
                                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                                            <a href="{{url('payroll/' . $row->id . '/show')}}" class="dropdown-item">
                                                                                                <i class="far fa-eye"></i>
                                                                                                <span>{{trans_choice('core::general.detail',2)}}</span>
                                                                                            </a>
                                                                                            <a href="{{ url('payroll/'.$row->id.'/print') }}" class="dropdown-item">
                                                                                                <i class="fas fa-print"></i>
                                                                                                <span>{{ trans_choice('core::general.print',1) }} Payslip</span>
                                                                                            </a>
                                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </td>

                                                                            </tr>
                                                                            @endforeach
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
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

