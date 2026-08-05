@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('user::general.user',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h5>
                        ​បង្កើតឈ្មោះអ្នកប្រើប្រាស់ថ្មី
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('user')}}"><i class="fas fa-cogs"></i> {{ trans_choice('user::general.user_list',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('user::general.create_a_new_username',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('setting/user/store') }}"  enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <!-- <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label for="franchises_id"
                                       class="control-label">{{trans_choice('core::general.franchises',1)}}</label>
                                <select class="form-control @error('franchises_id') is-invalid @enderror" name="branch_id"
                                        id="franchises_id" @change="change_franchises" v-model="franchises_id" required>
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($franchises as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('franchises_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="role"
                                       class="control-label">{{trans_choice('core::general.branch',1)}} <span class="text-danger">*</span></label>
                                <v-select label="name" :options="branches" :reduce="branche => branche.id"
                                          v-model="branch_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                class="vs__search @error('branch_id') is-invalid @enderror"
                                               
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="branch_id" v-model="branch_id">
                                @error('branch_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}}</label>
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
                            </div> -->
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="staff_code"
                                       class="control-label">{{ trans_choice('user::general.employee_code',1) }} <span class="text-danger">*</span></label>
                                <input type="text" name="staff_code" v-model="staff_code"
                                       id="staff_code"
                                       class="form-control @error('staff_code') is-invalid @enderror" 
                                       readonly
                                       >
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
                                       class="control-label">{{ trans_choice('user::general.first_name',1) }} <span class="text-danger">*</span></label>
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
                                       class="control-label">{{ trans_choice('user::general.last_name',1) }} <span class="text-danger">*</span></label>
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
                                <label for="gender" class="control-label">{{ trans_choice('user::general.gender',1) }} <span class="text-danger">*</span></label>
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
                                <label for="phone" class="control-label">{{ trans_choice('user::general.phone',1) }} <span class="text-danger">*</span></label>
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
                                       class="control-label">{{ trans_choice('user::general.role',1) }} <span class="text-danger">*</span></label>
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
                        <div class="col-md-3" style="display: none">
                            <div class="form-group">
                                <label for="role"
                                       class="control-label">លេខសម្គាល់អត្តសញ្ញាណប័ណ្ណជាតិ<span class="text-danger">*</span></label>
                                        <input type="id_code" name="id_code" id="id_code" v-model="id_code"
                                            class="form-control @error('id_code') is-invalid @enderror"
                                            >
                                        @error('id_code')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                            </div>
                        </div> 
                        
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">ថ្ងៃខែឆ្នាំកំណើត <span class="text-danger">*</span></label>
                                       <flat-pickr
                                        v-model="date"
                                        class="form-control  @error('date') is-invalid @enderror"
                                        name="date" id="date" >
                                </flat-pickr>
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        {{-- <div class="col-md-3" style="display: none">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">ថ្ងៃខែឆ្នាំកំណើត <span class="text-danger">*</span></label>
                                       <flat-pickr
                                        v-model="date"
                                        class="form-control  @error('date') is-invalid @enderror"
                                        name="date" id="date" >
                                </flat-pickr>
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="col-md-3"  style="display: none">
                            <div class="form-group">
                                <label for="password"
                                       class="control-label">ឈ្មោះធនាគារ</label>
                                       <select class="form-control @error('bank_name') is-invalid @enderror" name="bank_name"
                                    id="bank_name" v-model="bank_name">
                                    <option value="aba">ABA Bank</option>
                                    <option value="acleda">ACLEDA Bank</option>
                                </select>
                                @error('gender')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3" style="display: none">
                            <div class="form-group">
                                <label for="bank_acc_number"
                                       class="control-label">លេខគណនី</label>
                                <input type="bank_acc_number" name="bank_acc_number"
                                       v-model="bank_acc_number" id="bank_acc_number"
                                       class="form-control @error('bank_acc_number') is-invalid @enderror"
                                       >
                                @error('bank_acc_number')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3" style="display: none">
                            <div class="form-group">
                                <label for="bank_acc_name"
                                       class="control-label">ឈ្មោះគណនីធនាគារ</label>
                                <input type="bank_acc_name" name="bank_acc_name"
                                       v-model="bank_acc_name" id="bank_acc_name"
                                       class="form-control @error('bank_acc_name') is-invalid @enderror"
                                       >
                                @error('bank_acc_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-md-1 d-none">
                            <div class="form-group ">
                                <label for="email"
                                       class="control-label">អ៊ីមែល <span class="text-danger">*</span></label>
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
                                <label for="photo"
                                    class="control-label">{{trans_choice('core::general.photo',1)}}</label>
                                <input type="file" name="photo" id="photo"
                                    class="form-control @error('photo') is-invalid @enderror">
                                @error('photo')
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
                                       class="control-label"> {{trans_choice('user::general.password',1)}} <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" v-model="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required>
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
                                       class="control-label">{{trans_choice('user::general.password_confirmation',1)}} <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation"
                                       v-model="password_confirmation" id="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       required>
                                @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <p class="d-none"><span style="font-size:15px;font-weight:bold;">អាសយដ្ឋានបច្ចុប្បន្ន</span></p>
                    <hr>
                    <div class="row gy-4 d-none">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="province_id"
                                    class="control-label">{{trans_choice('core::general.Province / Town / City',1)}} <span class="text-danger">*</span></label>
                                <v-select label="name_kh" :options="province"
                                    :reduce="provinces => provinces.province_id" v-on:input="change_province"
                                    v-model="province_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('province_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="province_id" v-model="province_id">
                                @error('province_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3 ">
                            <div class="form-group">
                                <label for="district_id"
                                    class="control-label">{{trans_choice('core::general.District',1)}} <span class="text-danger">*</span></label>
                                <v-select label="name_kh" :options="district"
                                    :reduce="districts => districts.district_id" v-on:input="change_district"
                                    v-model="district_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('district_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="district_id" v-model="district_id">
                                @error('district_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3 ">
                            <div class="form-group">
                                <label for="commune_id"
                                    class="control-label">{{trans_choice('core::general.Commune',1)}} <span class="text-danger">*</span></label>
                                <v-select label="name_kh" :options="commune" :reduce="communes => communes.commune_id"
                                    v-on:input="change_commune" v-model="commune_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('commune_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="commune_id" v-model="commune_id">
                                @error('commune_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3 ">
                            <div class="form-group">
                                <label for="village_id"
                                    class="control-label">{{trans_choice('core::general.Village',1)}} <span class="text-danger">*</span></label>
                                <v-select label="name_kh" :options="village" :reduce="villages => villages.village_id"
                                    v-model="village_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('village_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="village_id" v-model="village_id">
                                @error('village_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @foreach($custom_fields as $custom_field)
                        <?php
                        $field = custom_field_build_form_field($custom_field);
                        ?>
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    @if($custom_field->type=='radio')
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @else
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="row gy-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}}</label>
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
                        <!-- <div class="col-md-2">
                            <div class="checkbox">
                                <label>
                                <input type="checkbox" name="is_allow_full" v-model="is_allow_full" :disabled="is_allow_checked"> IS Allow Full
                                </label>
                            </div>
                        </div> -->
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
              
                province_id: parseInt("{{old('province_id')}}"),
                district_id: "{{old('district_id')}}",
                commune_id: "{{old('commune_id')}}",
                village_id: "{{old('village_id')}}",
                country_id: "{{old('country_id')}}",
                franchises_id: "{{old('franchises_id')}}",
                first_name: "{{old('first_name')}}",
                branch_id: parseInt("{{old('branch_id',Auth::user()->branch_id) }}"),
                last_name: "{{old('last_name')}}",
                staff_code:"{{ old('staff_code',getAutoStaffCode())}}",
                id_code:"{{old('id_code')}}",
                bank_name:"{{old('bank_name')}}",
                bank_acc_number:"{{old('bank_acc_number')}}",
                bank_acc_name:"{{old('bank_acc_name')}}",
                phone: "{{old('phone')}}",
                email: "{{old('email')}}",
                percentage: "{{old('percentage')}}",
                emailAutoFilled: true,
                gender: "{{old('gender')}}",
                notes: "{{old('notes')}}",
                address: "{{old('address')}}",
                photo: "{{old('photo')}}",
                date: "{{old('date',date('Y-m-d'))}}",
                selected_roles: [],
                province: province,
                district: [],
                commune: [],
                village: [],
                password: "",
                branches:branches,
                password_confirmation: "",
                is_allow_full: 0,
                roles: {!! json_encode($roles) !!},
                is_allow_checked: true,
            },
            created: function () {
                @if(Auth::user()->is_allow_full==1)
                    this.is_allow_checked = false;
                @else
                    this.branch_id = {!! Auth::user()->branch_id !!};
                @endif
                
            },
           
            methods: {   
                change_franchises() {
                    if(this.franchises_id!=""){
                        axios.get('get_branchs/'+this.franchises_id)
                        .then((response)=>{
                            this.branch_id = "";
                            this.branches = response.data;                                
                        });
                    }
                }, 
                change_province() {
                        if (this.province_id != "") {
                            axios.get('get_district/' + this.province_id)
                                .then((response) => {
                                    this.district_id = '';
                                    this.commune_id = '';
                                    this.village_id = '';
                                    this.district = response.data;
                                })
                        }
                    },
                    change_district() {
                        if (this.district_id != "") {
                            axios.get('get_commune/' + this.district_id)
                                .then((response) => {
                                    this.commune_id = '';
                                    this.village_id = '';
                                    this.commune = response.data;
                                })
                        }
                    },
                    change_commune() {
                        if (this.commune_id != "") {
                            axios.get('get_village/' + this.commune_id)
                                .then((response) => {
                                    this.village_id = '';
                                    this.village = response.data;
                                })
                        }
                    },
                    co_change_province() {
                        if (this.co_province_id != "") {
                            axios.get('get_co_district/' + this.co_province_id)
                                .then((response) => {
                                    this.co_district_id = '';
                                    this.co_commune_id = '';
                                    this.co_village_id = '';
                                    this.co_district = response.data;
                                })
                        }
                    },
                    co_change_district() {
                        if (this.co_district_id != "") {
                            axios.get('get_co_commune/' + this.co_district_id)
                                .then((response) => {
                                    this.co_commune_id = '';
                                    this.co_village_id = '';
                                    this.co_commune = response.data;
                                })
                        }
                    },
                    co_change_commune() {
                        if (this.co_commune_id != "") {
                            axios.get('get_co_village/' + this.co_commune_id)
                                .then((response) => {
                                    this.co_village_id = '';
                                    this.co_village = response.data;
                                })
                        }
                    },
            },
             watch: {
                    phone(newPhone) {
                        if (this.emailAutoFilled && newPhone) {
                            this.email = `${newPhone}@gmail.com`;
                        }
                    },
                    email(newEmail) {
                        // Once user edits email manually → stop auto-fill
                        const expected = this.phone ? `${this.phone}@gmail.com` : null;
                        if (newEmail !== expected) {
                            this.emailAutoFilled = false;
                        }
                    }
                }
                 

        })
    </script>
@endsection