
@extends('core::layouts.master')
@section('title')
   {{ trans_choice('core::general.requestleave',2) }}
@endsection
@section('content' )
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('payroll/leaverequest')}}">បញ្ជីរឈ្មោះអ្នកសុំច្បាប់</a>
                        </li>
                        <li class="breadcrumb-item active">​បង្កើតការស្នើរសុំច្បាប់</li>
                    </ol>
                </div>
                
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app" style="overflow: auto; scrollbar-width: none; -ms-overflow-style: none;" >
        <form method="post" action="{{ url('payroll/leaverequest/store') }}" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card-header">ការស្នើរសុំច្បាប់</div>
            <div class="card card-bordered card-preview">
                <div class="card-body" >
                  
                    <div class="row">
                       
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="staff_id"
                                        class="control-label">{{ trans_choice('core::general.employee',2) }} <span style="color:red">*</span></label>
                                <v-select label="name" :options="users"
                                            :reduce="user => user.id"
                                            v-model="staff_id" required>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('staff_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!staff_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="staff_id"
                                        v-model="staff_id">
                                @error('staff_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                          <div class="form-group">
                                
                                
                               <label class="control-label" for="leavetype_id">{{ trans_choice('core::general.leavetype',2) }} <span style="color:red">*</span></label>
                               <select class="form-control" name="leavetype_id" id="leavetype_id" required>
                                    @foreach ($leaveTypes as $lt)
                                        <option value="{{$lt->id}}">{{$lt->name_kh}}</option>
                                    @endforeach
                                </select>
                                    @error('name_en')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                    
                       
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payroll_template_id"
                                       class="control-label">ចំនួនថ្ងៃសម្រាក  <span style="color:red">*</span></label>
                                <input type="text" name="duration" id="duration"
                                       class="form-control" required>
                              
                                
                            </div>
                        </div>
                       <div class="col-md-6">
                            <div class="form-group p-2">
                                <label class="control-label" for="option">ប្រភេទ</label>
                                
                                <div class="d-flex gap-3 mt-2">
                                   <div class="form-check" style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <input  
                                            style="width: 1.5rem; height: 1.5rem; margin-left: 0.2rem;margin-bottom: 0.5rem;"
                                            class="form-check-input"
                                            type="radio"
                                            name="option"
                                            id="fullday"
                                            value="fullday"
                                            v-model="fullday"
                                        >
                                        <label
                                            style="margin-left: 2rem; font-size: 1rem;"
                                            class="form-check-label"
                                            for="morning"
                                        >
                                            Full Day
                                        </label>
                                    </div>


                                    <div class="form-check" style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <input  
                                            style="width: 1.5rem; height: 1.5rem; margin-left: 0.2rem;margin-bottom: 0.5rem;"
                                            class="form-check-input"
                                            type="radio"
                                            name="option"
                                            id="morning"
                                            value="morning"
                                            v-model="morning"
                                        >
                                        <label
                                            style="margin-left: 2rem; font-size: 1rem;"
                                            class="form-check-label"
                                            for="morning"
                                        >
                                            Morning
                                        </label>
                                    </div>


                                    <div class="form-check" style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <input  
                                            style="width: 1.5rem; height: 1.5rem; margin-left: 0.2rem;margin-bottom: 0.5rem;"
                                            class="form-check-input"
                                            type="radio"
                                            name="option"
                                            id="afternoon"
                                            value="afternoon"
                                            v-model="afternoon"
                                        >
                                        <label
                                            style="margin-left: 2rem; font-size: 1rem;"
                                            class="form-check-label"
                                            for="afternoon"
                                        >
                                            Afternon
                                        </label>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date"
                                        class="control-label">ថ្ងៃចាប់ផ្តើម  <span style="color:red">*</span></label>
                                    <flat-pickr
                                            v-model="start_date"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" required>
                                    </flat-pickr >
                                    @error('start_date')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date"
                                        class="control-label">ថ្ងៃបញ្ចប់  <span style="color:red">*</span></label>
                                    <flat-pickr
                                            v-model="end_date"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" required>
                                    </flat-pickr>
                                    @error('end_date')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>
                            </div>
                        </div>
                    </div>
                   <div class="col-md-12">
                        <div class="form-group">
                        <label for="file" class="control-label">@lang('loan_charge.file')</label>
                            <input type="file" name="file"
                                id="file"
                                class="form-control @error('file') is-invalid @enderror">
                            @error('file')
                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="payroll_template_id" class="control-label">មូលហេតុ  <span style="color:red">*</span></label>

                            <textarea
                                name="reason"
                                id="reason"
                                class="form-control"
                                rows="4" required
                            ></textarea>

                           
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="assign_to_id" class="control-label">ស្នើរសុំទៅកាន់  <span style="color:red">*</span></label>

                            <select class="form-control" name="assign_to_id" id="assign_to_id" required>
                                    @foreach ($leaveassignmember as $lt)
                                        <option value="{{$lt->id}}">{{$lt->full_name}}</option>
                                    @endforeach
                            </select>
                                    @error('name_en')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                        </div>
                    </div>
                   
                   
                </div>
                
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.request',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                users: users,
                leaveassignmember:leaveassignmember,         
                leaveTypes:leaveTypes,
                selected_branch_id:0, 
                branches:branches, 
                branch_id:parseInt("{{old('branch_id',@$branch_id)}}"),
                staff_id:parseInt("{{old('staff_id')}}"),
            },           
            methods: {   
              
            },
        });
        
        window.addEventListener( "pageshow", function ( event ) {
            var historyTraversal = event.persisted || 
                    ( typeof window.performance != "undefined" && 
                        window.performance.navigation.type === 2 );
            if ( historyTraversal ) {
                // Handle page restore.
                window.location.reload();
            }
        });
        document.getElementById('duration').addEventListener('input', function () {
            const value = this.value.trim();
            const fullDayRadio = document.getElementById('fullday');
            const MorningRadio = document.getElementById('morning');
            const AfternoonRadio = document.getElementById('afternoon');
            
            if (value.includes('.') || parseFloat(value) % 1 !== 0) {
                fullDayRadio.disabled = true;
                  MorningRadio.disabled = false;
                  MorningRadio.checked = true;
                AfternoonRadio.disabled = false;
                if (fullDayRadio.checked) {
                    fullDayRadio.checked = false;
                    MorningRadio.disabled = true;
                    AfternoonRadio.disabled = true;
                }
            } else {
                fullDayRadio.disabled = false;
                fullDayRadio.checked = true;
                MorningRadio.disabled = true;
                AfternoonRadio.disabled = true;
            }
        });
    </script>
    
@endsection
