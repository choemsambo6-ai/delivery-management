@extends('core::layouts.master')
@section('title')
    {{ trans_choice('user::general.user',2) }}
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>គ្រប់គ្រង់សមាជិត</h5>
                </div> -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតព័ត៏មានសមាជិត</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <form method="post" action="{{ url('user/assignbranchStore') }}">
                {{csrf_field()}}
                <div class="row p-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label"
                                for="branch_id">ឈ្មោះអ្នកកាន់</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"
                                        v-model="menager_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('menager_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!menager_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="menager_id"
                                    v-model="menager_id">
                                @error('menager_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            
                        
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label"
                                for="branch_id">សាខា</label>
                                <v-select label="name" :options="branche"
                                    :reduce="branch => branch.id"                                       
                                    v-model="loan_officer_id" multiple
                                >
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('loan_officer_id') is-invalid @enderror"
                                            v-bind="attributes"   
                                            ref="loan_officer_id"                                             
                                            v-on="events"
                                    />
                                </template>
                            </v-select>
                            
                            <input type="hidden" name="loan_officer_id"
                                v-model="loan_officer_id">
                                @error('Loan_officer_new')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i class="fa fa-exchange" aria-hidden="true"></i> រក្សាទុក</button>
                        </div>
                    </div>                
                </div>
            </form>
        </div>
        <div class="card">
            <div class="card-header">
                
            </div>
            <div class="card-body p-0">
                <table id="data-table" class="table table-striped table-condensed table-hover">
                    <thead>
                    <tr>
                        <th>
                            <a href="{{table_order_link('id')}}">
                                <span>{{ trans_choice('core::general.id',1) }}</span>
                            </a>
                        </th>
                        <th><span>រូបថត</span></th>
                        <th style="text-align:left"><span>ប្រធានផ្ទាល់</span></th>
                        <th style="text-align:center"><span>លេខកូដ</span></th>
                        <th>
                            <a href="{{table_order_link('first_name')}}">
                                <span>ឈ្មោះសមាជិត</span>
                            </a>
                        </th>                      
                        <th>{{ trans_choice('core::general.action',1) }}</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                         $i=1;?>
                    @foreach($data as $key)
                        <tr>                            
                            <td class="nk-tb-col  tb-col-mb">
                                <a href="{{url('user/'.$key->id.'/show')}}">
                                    <span>{{$i++}}</span>
                                </a>
                            </td>
                            <td>
                                <a href="{{url('user/'.$key->id.'/show')}}">
                                    @if(!empty(Auth::user()->photo))
                                        <img
                                                class="img-circle img-size-32 mr-2"
                                                src="{{asset('themes/adminlte/img/user.png')}}"
                                                alt="User Image" stuyle>
                                    @else
                                        <img
                                                class="img-circle img-size-32 mr-2"
                                                src="{{asset('themes/adminlte/img/user.png')}}"
                                                alt="User Image">
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a href="{{url('user/'.$key->id.'/show')}}">
                                    <span class="tb-lead">{{ $key->name }}</span>
                                </a>
                            </td>
                            <td style="text-align:center"> <span>{{ $key->staff_code }}</span></td>
                            <td>
                                @foreach(get_BranchBelowStaffs($key->user_id) as $row)
                                    <a href="{{url('branch/'.$row->branch_id.'/show')}}">
                                            <span class="tb-lead">
                                            
                                                    <button type="button" class="btn btn-primary btn-xs">{{ $row->name_kh }} </button>
                                            
                                            </span>
                                    </a>
                                  @endforeach
                            </td>
                            
                            <td>
                                <div class="btn-group">
                                    <button href="#" class="btn btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">                                       
                                        @can('user.users.edit')
                                            <a href="{{url('user/' . $key->user_id . '/assignbranchedit')}}"
                                               class="dropdown-item">
                                                <i class="far fa-edit"></i>
                                                <span>{{trans_choice('core::general.edit',1)}}</span>
                                            </a>
                                        @endcan
                                        <div class="dropdown-divider"></div>
                                        @if(Auth::user()->is_allow_full==1)
                                            @can('user.users.destroy')
                                                <a href="{{url('user/' . $key->user_id . '/assignbranchdestroy')}}"
                                                class="dropdown-item confirm">
                                                    <i class="fas fa-trash"></i>
                                                    <span>{{trans_choice('core::general.delete',1)}}</span>
                                                </a>
                                            @endcan
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>

    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records:{!!json_encode($data)!!},
                selectAll: false,
                users: users,
                branche:branche,
                menager_id:parseInt("{{old('loan_officer_id'"), 
                loan_officer_id:[], 
                selectedRecords: []
            },
            methods: {
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
            },
        })
    </script>
@endsection
