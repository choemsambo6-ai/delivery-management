@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('user::general.user',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        {{ trans_choice('core::general.edit',1) }} {{ trans_choice('user::general.user',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('setting/user')}}">{{ trans_choice('user::general.user',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} {{ trans_choice('user::general.user',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('setting/user/'.$user->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                    <div class="col-md-3">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}} <span class="text-danger">*</span></label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                        id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($branches as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="staff_code"
                                       class="control-label">{{trans_choice('user::general.employee_code', 1)}} <span class="text-danger">*</span></label>
                                <input type="text" name="staff_code" v-model="staff_code"
                                       id="staff_code"
                                       class="form-control @error('staff_code') is-invalid @enderror" readonly>
                                @error('staff_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="first_name"
                                       class="control-label">{{trans_choice('user::general.last_names', 1)}} <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" v-model="first_name"
                                       id="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror" required>
                                @error('first_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="last_name"
                                       class="control-label">{{trans_choice('user::general.first_names', 1)}} <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" v-model="last_name"
                                       id="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror" required>
                                @error('last_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gender" class="control-label">{{trans_choice('user::general.genders', 1)}} <span class="text-danger">*</span></label>
                                <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                        id="gender" v-model="gender">
                                    <option value="male">{{trans_choice("user::general.male",1)}}</option>
                                    <option value="female">{{trans_choice("user::general.female",1)}}</option>
                                </select>
                                @error('gender')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone" class="control-label">{{trans_choice('user::general.phones', 1)}} <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" v-model="phone"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role"
                                       class="control-label">{{trans_choice('user::general.roles', 1)}} <span class="text-danger">*</span></label>
                                <v-select label="name" :options="roles" :reduce="role => role.id"
                                          v-model="selected_roles">
                                    <template #search="{attributes, events}">
                                        <input
                                                class="vs__search @error('roles') is-invalid @enderror"
                                                :required="!selected_roles"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="roles[]" v-model="selected_roles">
                                @error('roles')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                   
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email"
                                       class="control-label">{{trans_choice('user::general.emails', 1)}} <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" v-model="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       >
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="percentage"
                                       class="control-label">ភាគរយ​ commision <span class="text-danger">*</span></label>
                                <input type="number" name="percentage" id="percentage" v-model="percentage"
                                       class="form-control @error('percentage') is-invalid @enderror"
                                       required>
                                @error('percentage')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="password"
                                       class="control-label">{{trans_choice('user::general.passwords', 1)}} <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" v-model="password"
                                       class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="password_confirmation"
                                       class="control-label">{{trans_choice('user::general.password_confirmations', 1)}} <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation"
                                       v-model="password_confirmation" id="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror">
                                @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4 d-none">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="address" class="control-label">{{trans_choice('user::general.addresss', 1)}} <span class="text-danger">*</span></label>
                                <textarea type="text" name="address" id="address" v-model="address"
                                          class="form-control @error('address') is-invalid @enderror"
                                          rows="3"></textarea>
                                @error('address')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}} <span class="text-danger">*</span></label>
                                <textarea type="text" name="notes" id="notes" v-model="notes"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          rows="3"></textarea>
                                @error('notes')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="is_allow_full" v-model="is_allow_full" :disabled="is_allow_checked"> IS Allow Full
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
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
                country_id: "{{old('country_id',$user->country_id)}}",
                first_name: "{{old('first_name',$user->first_name)}}",
                staff_code: "{{old('staff_code',$user->staff_code)}}",
                
                last_name: "{{old('last_name',$user->last_name)}}",
                phone: "{{old('phone',$user->phone)}}",
                // email: "{{old('email',$user->first_name.$user->last_name.'@gmail.com')}}",
                email: "{{old('email',$user->email)}}",
                gender: "{{old('gender',$user->gender)}}",
                percentage: "{{old('percentage',$user->percentage)}}",
                notes: `{{old('notes',$user->notes)}}`,
                address: `{{old('address',$user->address)}}`,
                photo: "{{old('photo',$user->photo)}}",
                branch_id: "{{old('branch_id',$user->branch_id) }}",
                selected_roles: {!! json_encode($selected_roles) !!},
                is_allow_full: "{{old('is_allow_full',$user->is_allow_full)}}",
                password: "",
                password_confirmation: "",
                is_allow_checked: true,
                roles: {!! json_encode($roles) !!},
            },
            created: function () {
                @if(Auth::user()->is_allow_full==1)
                    this.is_allow_checked = false;
                @endif
            },
            methods: {
                is_allow_checked(){
                    if(this.is_allow_full==true){ 
                       this.is_allow_full = 1;
                    }else{
                        this.is_allow_full = 0;                       
                    }
                }
            }
        })
    </script>
@endsection