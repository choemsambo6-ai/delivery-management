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
                        <li class="breadcrumb-item active">{{ trans_choice('payroll::general.employee',2) }}</li>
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
                        <div class="card">
                            {!! Form::open(array('route' => 'gurantor.store','method'=>'POST','class'=>'form-horizontal','enctype'=>'multipart/form-data')) !!}
                            <div class="row gy-4 border-bottom">
                                <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                
                                                    <label for="co_client_relationship_id"
                                                        class="control-label">ប្រភេទទំនាក់ទំនង</label>
                                                    <v-select label="name" :options="relationships"
                                                            :reduce="co_client_relationship => co_client_relationship.id"
                                                            v-model="co_client_relationship_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    class="vs__search"
                                                                    
                                                                    v-bind="attributes"
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                    <input type="hidden" value="{{$staffId->id}}" name="staff_id"> 
                                                    <input type="hidden" name="co_client_relationship_id" v-model="co_client_relationship_id">
                                                    @error('co_client_relationship_id')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_first_name"
                                                        class="control-label">នាមត្រកូល</label>
                                                    <input type="text" name="co_first_name" id="co_first_name" v-model="co_first_name"
                                                        class="form-control" >
                                                    @error('co_first_name')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_last_name"
                                                        class="control-label">នាមខ្លូន</label>
                                                    <input type="text" name="co_last_name" id="co_last_name" v-model="co_last_name"
                                                        class="form-control" >
                                                    @error('co_last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_name_eng"
                                                        class="control-label">ឡាតាំង</label>
                                                    <input type="text" name="co_name_eng" id="co_name_eng" v-model="co_name_eng"
                                                        class="form-control ">
                                                    @error('co_name_eng')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_middle_name"
                                                        class="control-label">ឈ្មោះហៅក្រៅ</label>
                                                    <input type="text" name="co_middle_name" id="co_middle_name" v-model="co_middle_name"
                                                        class="form-control @error('co_middle_name') is-invalid @enderror">
                                                    @error('co_middle_name')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="co_gender"
                                                        class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                                    <select class="form-control @error('co_gender') is-invalid @enderror" name="co_gender"
                                                            id="co_gender" v-model="co_gender">
                                                        <option value="male">{{trans_choice("core::general.male",1)}}</option>
                                                        <option value="female">{{trans_choice("core::general.female",1)}}</option>
                                                    </select>
                                                    @error('co_gender')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_marital_status"
                                                            class="control-label">{{trans_choice('client::general.marital_status',1)}}</label>
                                                    <select class="form-control @error('co_marital_status') is-invalid @enderror"
                                                            name="co_marital_status"
                                                            id="co_marital_status" v-model="co_marital_status">
                                                        <option value=""></option>
                                                        <option value="single">{{trans_choice("client::general.single",1)}}</option>
                                                        <option value="married">{{trans_choice("client::general.married",1)}}</option>
                                                        <option value="divorced">{{trans_choice("client::general.divorced",1)}}</option>
                                                        <option value="widowed">{{trans_choice("client::general.widowed",1)}}</option>
                                                    </select>
                                                    @error('co_marital_status')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_mobile"
                                                        class="control-label">លេខទូរស័ព្ទ</label>
                                                    <input type="text" name="co_mobile" id="co_mobile" v-model="co_mobile"
                                                        class="form-control @error('co_mobile') is-invalid @enderror">
                                                    @error('co_mobile')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_province_id"
                                                        class="control-label">{{trans_choice('core::general.Province / Town / City',1)}}</label>
                                                            <v-select label="name_kh" :options="co_province"
                                                                    :reduce="co_provinces => co_provinces.province_id"
                                                                    v-on:input="co_change_province"
                                                                    v-model="co_province_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search"
                                                                            v-bind="attributes"
                                                                            
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="co_province_id"
                                                            v-model="co_province_id">
                                                        @error('co_province_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror                                    
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_district_id"
                                                        class="control-label">{{trans_choice('core::general.District',1)}}</label>
                                                        <v-select label="name_kh" :options="co_district"
                                                                :reduce="co_districts => co_districts.district_id"
                                                                v-on:input="co_change_district"
                                                                v-model="co_district_id">
                                                                <template #search="{attributes, events}">
                                                                    <input
                                                                            autocomplete="off"
                                                                            class="vs__search"
                                                                            v-bind="attributes"
                                                                    
                                                                            v-on="events"
                                                                    />
                                                                </template>
                                                            </v-select>
                                                        <input type="hidden" name="co_district_id"
                                                            v-model="co_district_id">
                                                        @error('co_district_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror

                                                
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_commune_id"
                                                    class="control-label">{{trans_choice('core::general.Commune',1)}}</label>
                                                    <v-select label="name_kh" :options="co_commune"
                                                        :reduce="co_communes => co_communes.commune_id"
                                                        v-on:input="co_change_commune"
                                                        v-model="co_commune_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search"
                                                                    v-bind="attributes"
                                                                
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="co_commune_id"
                                                            v-model="co_commune_id">
                                                        @error('co_commune_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="co_village_id"
                                                        class="control-label">{{trans_choice('core::general.Village',1)}}</label>
                                                    <v-select label="name_kh" :options="co_village"
                                                        :reduce="co_villages => co_villages.village_id"
                                                        v-model="co_village_id">
                                                        <template #search="{attributes, events}">
                                                            <input
                                                                    autocomplete="off"
                                                                    class="vs__search"
                                                                    v-bind="attributes"
                                                                
                                                                    v-on="events"
                                                            />
                                                        </template>
                                                    </v-select>
                                                        <input type="hidden" name="co_village_id"
                                                            v-model="co_village_id">
                                                        @error('village_id')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror                               
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_address"
                                                        class="control-label">{{trans('user::general.address')}}</label>
                                                    <textarea type="text" name="co_address" id="co_address" v-model="co_address"
                                                            class="form-control @error('co_address') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('co_address')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="co_notes"
                                                        class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                                    <textarea type="text" name="co_notes" id="co_notes" v-model="co_notes"
                                                            class="form-control @error('co_notes') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('co_notes')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>
                                        
                                        <div class="card-footer text-right">
                                            <button class="btn btn-md btn-primary btn-square" type="submit"> @lang('message.save')</button>
                                        </div>
                                    {!! Form::close() !!}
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
    </style>
@endsection
@section('scripts')
    <script>
             var app = new Vue({
                el: "#app",
                data: {
               
                    // coborrower info
                    co_client_relationship_id: "{{old('co_client_relationship_id')}}",

                    relationships: {!! json_encode($client_relationships) !!},
                    co_name_eng: "{{old('co_name_eng')}}",
                    co_middle_name: "{{old('co_middle_name')}}",
                    co_marital_status: "{{old('co_marital_status')}}",
                    
                    co_first_name: "{{old('co_first_name')}}",
                    co_last_name: "{{old('co_last_name')}}",
                    co_mobile: "{{old('co_mobile')}}",
                    // co_dob: "{{old('co_dob')}}",
                  
                    co_gender: "{{old('co_gender')}}",
                    co_notes: "{{old('co_notes')}}",
                    co_address: "{{old('co_address')}}",
                    co_photo: "{{old('co_photo')}}",
                    co_province_id: parseInt("{{old('co_province_id')}}"),
                    co_district_id: "{{old('co_district_id')}}",
                    co_commune_id: "{{old('co_commune_id')}}",
                    co_village_id: "{{old('co_village_id')}}",

                   
                    co_province_id: parseInt("{{old('co_province_id')}}"),
                    co_address: `{{old('co_address')}}`,
                    co_notes: `{{old('co_notes')}}`,

                    co_province: co_province,
                    co_district: [],
                    co_commune: [],
                    co_village: [],
                
                 },
                methods: {                
                    
                    co_change_province() {
                        
                        if (this.co_province_id != "") {
                        
                            axios.get('get_gu_district/'+this.co_province_id)
                        .then((response)=>{
                        this.co_district_id = '';
                        this.co_commune_id = '';
                        this.co_village_id = '';
                        this.co_district = response.data;
                        })
                        }
                    },
                    co_change_district() {
                    
                        if (this.co_district_id != "") {
                            axios.get('get_gu_commune/'+this.co_district_id)
                        .then((response)=>{
                        this.co_commune_id = '';
                        this.co_village_id = '';
                        this.co_commune = response.data;
                        })
                        }
                    },
                    co_change_commune() {
                        if (this.co_commune_id != "") {
                            axios.get('get_gu_village/'+this.co_commune_id)
                        .then((response)=>{
                        this.co_village_id = '';
                        this.co_village = response.data;
                        })
                        }
                    },
                    
                            
                }
            });
            $('.select2').select2();
          
       
            
    </script>
@endsection
