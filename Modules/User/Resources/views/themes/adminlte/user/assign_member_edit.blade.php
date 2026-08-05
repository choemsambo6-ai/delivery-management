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
                <div class="col-sm-6">
                    <h5>គ្រប់គ្រង់សមាជិត</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active">កែប្រែព័ត៏មានអ្នកប្រើប្រាស់</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <form method="post" action="{{ url('setting/assignmemberEditStore') }}">
                {{csrf_field()}}
                <div class="row p-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label"
                                for="branch_id">ប្រធានផ្ទាល់</label>
                                <v-select label="name" :options="users_list"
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
                                <input type="hidden" name="manager_id" v-model="manager_id">
                        
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label"
                                for="branch_id">សមាជិត</label>
                                <v-select label="name" :options="users_list"
                                    :reduce="user => user.id"                                       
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
                            <button type="submit" class="btn bg-olive btn-sm btn-flat" style="margin-top:30px;"><i class="fa fa-exchange" aria-hidden="true"></i> កែប្រែ</button>
                        </div>
                    </div>                
                </div>
            </form>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
               
                selectAll: false,
                users_list: users_list,
                menager_id:parseInt("{{old('loan_officer_id',$id)}}"), 
                loan_officer_id: {!!json_encode($users)!!}, 
                manager_id:parseInt("{{old('loan_officer_id',$id)}}"),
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
