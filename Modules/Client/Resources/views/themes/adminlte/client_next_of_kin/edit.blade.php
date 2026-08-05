@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('client::general.next_of_kin',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                        {{ trans_choice('core::general.edit',1) }} {{ trans_choice('client::general.next_of_kin',1) }}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('client')}}">{{ trans_choice('client::general.client',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }} {{ trans_choice('client::general.next_of_kin',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('client/client_next_of_kin/'.$client_next_of_kin->id.'/update') }}"
              enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
            <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="client_relationship_id"
                                       class="control-label">ប្រភេទទំនាក់ទំនង</label>
                                <v-select label="name" :options="relationships"
                                          :reduce="client_relationship => client_relationship.id"
                                          v-model="client_relationship_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                class="vs__search @error('client_relationship_id') is-invalid @enderror"
                                                :required="!client_relationship_id"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_relationship_id" v-model="client_relationship_id">
                                @error('client_relationship_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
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
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="first_name"
                                       class="control-label">ឈ្មោះអ្នករួមខ្ចី</label>
                                <input type="text" name="first_name" id="first_name" v-model="first_name"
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
                                <label for="gender"
                                       class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                        id="gender" v-model="gender">
                                    <option value="male">{{trans_choice("core::general.male",1)}}</option>
                                    <option value="female">{{trans_choice("core::general.female",1)}}</option>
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
                                <label for="external_id"
                                       class="control-label">{{trans_choice('core::general.external_id',1)}}</label>
                                <input type="text" name="external_id" v-model="external_id"
                                       id="external_id"
                                       class="form-control @error('external_id') is-invalid @enderror">
                                @error('external_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="client_identification_type_id"
                                       class="control-label">ប្រភេទប័ណ្ណសម្គាល់</label>
                                <select class="form-control @error('client_identification_type_id') is-invalid @enderror" name="client_identification_type_id"
                                        id="client_identification_type_id" v-model="client_identification_type_id" >
                                    <!-- <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option> -->
                                    @foreach($client_identification_types as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('client_identification_type_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="marital_status"
                                        class="control-label">{{trans_choice('client::general.marital_status',1)}}</label>
                                <select class="form-control @error('marital_status') is-invalid @enderror"
                                        name="marital_status"
                                        id="marital_status" v-model="marital_status">
                                    <option value=""></option>
                                    <option value="single">{{trans_choice("client::general.single",1)}}</option>
                                    <option value="married">{{trans_choice("client::general.married",1)}}</option>
                                    <option value="divorced">{{trans_choice("client::general.divorced",1)}}</option>
                                    <option value="widowed">{{trans_choice("client::general.widowed",1)}}</option>
                                </select>
                                @error('marital_status')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="mobile"
                                       class="control-label">លេខទូរស័ព្ទ</label>
                                <input type="text" name="mobile" id="mobile" v-model="mobile"
                                       class="form-control @error('mobile') is-invalid @enderror">
                                @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                       
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="title_id"
                                       class="control-label">{{trans_choice('client::general.title',1)}}</label>
                                <select class="form-control @error('title_id') is-invalid @enderror" name="title_id"
                                        id="title_id" v-model="title_id">
                                    <option value="" disabled
                                            selected>{{trans_choice('core::general.select',1)}}</option>
                                    @foreach($titles as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                                @error('title_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email"
                                       class="control-label">{{trans_choice('core::general.facebook',1)}}</label>
                                <input type="text" name="facebook" id="facebook" v-model="facebook"
                                       class="form-control @error('facebook') is-invalid @enderror">
                                @error('facebook')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email"
                                       class="control-label">{{trans_choice('core::general.gis_code',1)}}</label>
                                <input type="text" name="gis_code" id="gis_code" v-model="gis_code"
                                       class="form-control @error('gis_code') is-invalid @enderror">
                                @error('gis_code')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="email"
                                       class="control-label">{{trans_choice('core::general.email',1)}}</label>
                                <input type="email" name="email" id="email" v-model="email"
                                       class="form-control @error('email') is-invalid @enderror" readonly>
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> -->

                      

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="province_id"
                                       class="control-label">{{trans_choice('core::general.Province / Town / City',1)}}</label>
                                        <v-select label="name_kh" :options="province"
                                                :reduce="provinces => provinces.province_id"
                                                v-on:input="change_province"
                                                v-model="province_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('province_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!province_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="province_id"
                                           v-model="province_id">
                                    @error('province_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror                                    
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="district_id"
                                       class="control-label">{{trans_choice('core::general.District',1)}}</label>
                                       <v-select label="name_kh" :options="district"
                                            :reduce="districts => districts.district_id"
                                            v-on:input="change_district"
                                            v-model="district_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('district_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-bind:required="!district_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                    <input type="hidden" name="district_id"
                                           v-model="district_id">
                                    @error('district_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                               
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="commune_id"
                                class="control-label">{{trans_choice('core::general.Commune',1)}}</label>
                                <v-select label="name_kh" :options="commune"
                                    :reduce="communes => communes.commune_id"
                                    v-on:input="change_commune"
                                    v-model="commune_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('commune_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!commune_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="commune_id"
                                           v-model="commune_id">
                                    @error('commune_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                               
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="village_id"
                                       class="control-label">{{trans_choice('core::general.Village',1)}}</label>
                                <v-select label="name_kh" :options="village"
                                    :reduce="villages => villages.village_id"
                                    v-model="village_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('village_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!village_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                    <input type="hidden" name="village_id"
                                           v-model="village_id">
                                    @error('village_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                               
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="photo"
                                       class="control-label">{{trans_choice('core::general.photo',1)}}</label>
                                <input type="file" name="photo" id="photo"
                                       class="form-control @error('photo') is-invalid @enderror">
                                @error('photo')
                                <span c៊lass="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="address"
                                       class="control-label">{{trans('user::general.address')}}</label>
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
                client_relationship_id: parseInt("{{old('client_relationship_id',$client_next_of_kin->client_relationship_id)}}"),
                marital_status: "{{old('marital_status',$client_next_of_kin->marital_status)}}",
                country_id: parseInt("{{old('country_id',$client_next_of_kin->country_id)}}"),
                branch_id: parseInt("{{old('branch_id',$client_next_of_kin->branch_id)}}"),
                external_id:"{{old('external_id',$client_next_of_kin->external_id)}}",
                title_id: parseInt("{{old('title_id',$client_next_of_kin->title_id)}}"),
                profession_id: parseInt("{{old('profession_id',$client_next_of_kin->profession_id)}}"),
                first_name: "{{old('first_name',$client_next_of_kin->first_name)}}",
                last_name: "{{old('last_name',$client_next_of_kin->last_name)}}",
                mobile: "{{old('mobile',$client_next_of_kin->mobile)}}",
                dob: "{{old('dob',$client_next_of_kin->dob)}}",
                email: "{{old('email',$client_next_of_kin->email)}}",
                gender: "{{old('gender',$client_next_of_kin->gender)}}",
                notes: `{{old('notes',$client_next_of_kin->notes)}}`,
                address: `{{old('address'),$client_next_of_kin->address}}`,
                duration: "{{old('duration',$client_next_of_kin->duration)}}",
                name_eng: "{{old('name_eng',$client_next_of_kin->name_eng)}}",
                middle_name: "{{old('middle_name',$client_next_of_kin->middle_name)}}",
                member: "{{old('member',$client_next_of_kin->member)}}",
                monthly_income: "{{old('monthly_income',$client_next_of_kin->monthly_income)}}",
                client_identification_type_id: parseInt("{{old('client_identification_type_id',$client_next_of_kin->client_identification_type_id)}}"),
                countries: {!! json_encode($countries) !!},
                professions: {!! json_encode($professions) !!},
                relationships: {!! json_encode($client_relationships) !!},
                titles: {!! json_encode($titles) !!},
                province_id: "{{old('province_id',$client_next_of_kin->province_id)}}",
                district_id: "{{old('district_id',$client_next_of_kin->district_id)}}",
                commune_id: "{{old('commune_id',$client_next_of_kin->commune_id)}}",
                village_id: "{{old('village_id',$client_next_of_kin->village_id)}}",
                province: province,
                district: district,
                commune: commune,
                village: village,
            },
            created(){
                change_district();
            },      
            methods: {                
                change_province() {
                    if (this.province_id != "") {
                        axios.get('{{ url('client/get_district')}}/'+this.province_id)
                        .then((response)=>{
                        this.district_id = '';
                        this.commune_id = '';
                        this.village_id = '';
                        this.is_disabled = false;
                        this.district = response.data;
                        })
                    }
                },
                change_district() {
                    if (this.district_id != "") {                                          
                        axios.get('{{ url('client/get_commune')}}/'+this.district_id)
                        .then((response)=>{
                            this.commune_id = '';
                            this.village_id = '';
                            this.disabled_c = false;
                            this.commune = response.data;
                        })
                    }
                },
                change_commune() {
                    if (this.commune_id != "") {                         
                        axios.get('{{ url('client/get_village')}}/'+this.commune_id)
                        .then((response)=>{
                            this.village_id = '';
                            this.disabled_v = false;
                            this.village = response.data;
                        })
                    }
                },
                           
            }
        })
    </script>
@endsection