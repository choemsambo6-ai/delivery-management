@extends('core::layouts.master')
@section('title')
    {{ $user->first_name }} {{ $user->last_name }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('user')}}">{{ trans_choice('user::general.user',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $user->first_name }} {{ $user->last_name }}</li>
                         <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body p-0">
                        <table class="table table-responsive table-hover">
                            <tr>
                                <td>{{ trans('general.gender') }}</td>
                                <td>
                                    @if($user->gender=='male')
                                        {{ trans('core::general.male') }}
                                    @endif
                                    @if($user->gender=='female')
                                        {{ trans('core::general.female') }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ trans_choice('general.email',1) }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <td>{{ trans('general.phone') }}</td>
                                <td>{{ $user->phone }}</td>
                            </tr>
                            <tr>
                                <td>{{ trans('general.address') }}</td>
                                <td>{!!   $user->address !!}</td>
                            </tr>
                            <tr>
                                <td>{{ trans('general.created_at') }}</td>
                                <td>{{ $user->created_at }}</td>
                            </tr>
                            <tr>
                                <td>{{ trans('general.updated_at') }}</td>
                                <td>{{ $user->updated_at }}</td>
                            </tr>
                            
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header with-border">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                កិច្ចសន្យាបោះពុម្ព 
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print/'.$user->id)}}">01-ព្រីនកិច្ចសន្យា</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_last_day/'.$user->id)}}">02-លិខិតលាឈប់ពីការងារ</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_provision/'.$user->id)}}">03-កិច្ចសន្យាសាកល្បងការងារ</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_leave/'.$user->id)}}">04-លិខិតសុំអនុញ្ញាតច្បាប់</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_resignation/'.$user->id)}}">05-សំណើអនុញ្ញាតលាឈប់ពីការងារ</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_motorcycle/'.$user->id)}}">06-កិច្ចសន្យាជួលម៉ូតូ</a>
                                <a class="dropdown-item d-none" target="_blank" href="{{url('setting/user/print_employee/'.$user->id)}}">07-ពាក្យសុំបម្រើការងារ</a>
                                <a class="dropdown-item d-none" target="_blank" href="{{url('setting/user/print_credit_officer/'.$user->id)}}">08-ទម្រង់ផ្ទេរមន្រ្តីឥណទាន</a>
                                <a class="dropdown-item" target="_blank" href="{{url('setting/user/print_servejob/'.$user->id)}}">07-ពាក្យសុំបម្រើការងារ</a>
                                <a class="dropdown-item d-none" target="_blank" href="{{url('setting/user/print_warranty_letter/'.$user->id)}}">08-លិខិតធានា</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {!!   $user->notes !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        $('.data-table').DataTable({
            "language": {
                "lengthMenu": "{{ trans('general.lengthMenu') }}",
                "zeroRecords": "{{ trans('general.zeroRecords') }}",
                "info": "{{ trans('general.info') }}",
                "infoEmpty": "{{ trans('general.infoEmpty') }}",
                "search": "{{ trans('general.search') }}",
                "infoFiltered": "{{ trans('general.infoFiltered') }}",
                "paginate": {
                    "first": "{{ trans('general.first') }}",
                    "last": "{{ trans('general.last') }}",
                    "next": "{{ trans('general.next') }}",
                    "previous": "{{ trans('general.previous') }}"
                },
                "columnDefs": [
                    {"orderable": false, "targets": 0}
                ]
            },
            responsive: true,
        });
    </script>
@endsection
