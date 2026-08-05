@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.co_guarantor',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.co_guarantor',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('client/'.$clients->id.'/show')}}">{{ trans_choice('loan::general.loan',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.guarantor',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('client/guarantor/'.$clients->id.'/store_sub') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_client"
                                    class="control-label">{{trans_choice('loan::general.is_client',1)}}</label>
                                <select class="form-control" name="is_client" id="is_client" v-model="is_client" required>
                                    <option value="1" selected>{{trans_choice('core::general.yes',1)}}</option>
                                    <option value="0">{{trans_choice('core::general.no',1)}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div v-if="is_client=='1'">
                                <div class="form-group">
                                    <label for="client_id"
                                        class="control-label">{{trans_choice('client::general.client',1)}}</label>
                                    <v-select label="names" :options="clients1"
                                            :reduce="client => client.id"
                                            v-model="client_id">
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('client_id') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    :required="!client_id"
                                                    v-on="events"
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="client_id"
                                        v-model="client_id">
                                    @error('client_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" name="gurantors_type" value="cogurantors"> 
                        </div>
                    
                        <div v-if="is_client=='0'">
                            <div class="row gy-4">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="client_relationship_id"
                                            class="control-label">ប្រភេទទំនាក់ទំនង</label>
                                        <v-select label="name" :options="client_relationships"
                                                :reduce="client_relationship => client_relationship.id"
                                                v-model="client_relationship_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('client_relationship_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        :required="!client_relationship_id"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="client_relationship_id"
                                            v-model="client_relationship_id">
                                        @error('client_relationship_id')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="first_name"
                                            class="control-label">{{trans_choice('core::general.first_name',1)}}</label>
                                        <input type="text" name="first_name" id="first_name" v-model="first_name"
                                            class="form-control @error('first_name') is-invalid @enderror" required>
                                        @error('first_name')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="last_name"
                                            class="control-label">{{trans_choice('core::general.last_name',1)}}</label>
                                        <input type="text" name="last_name" id="last_name" v-model="last_name"
                                            class="form-control @error('last_name') is-invalid @enderror" required>
                                        @error('last_name')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name_eng"
                                            class="control-label">ឡាតាំង</label>
                                        <input type="text" name="name_eng" id="name_eng" v-model="name_eng"
                                            class="form-control @error('name_eng') is-invalid @enderror" required>
                                        @error('name_eng')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="middle_name"
                                            class="control-label">ឈ្មោះហៅក្រៅ</label>
                                        <input type="text" name="middle_name" id="middle_name" v-model="middle_name"
                                            class="form-control @error('middle_name') is-invalid @enderror" required>
                                        @error('middle_name')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="gender"
                                            class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                        <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                                id="gender" v-model="gender" required>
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="country_id"
                                            class="control-label">សញ្ជាតិ</label>
                                        <select class="form-control @error('country_id') is-invalid @enderror" name="country_id"
                                                id="country_id" v-model="country_id">
                                            <!-- <option value=""></option> -->
                                            @foreach($countries as $key)
                                                <option value="{{$key->id}}">{{$key->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="dob"
                                            class="control-label">{{trans_choice('core::general.dob',1)}}</label>
                                        <flat-pickr
                                                v-model="dob"
                                                class="form-control  @error('dob') is-invalid @enderror"
                                                name="dob" required>
                                        </flat-pickr>
                                        @error('dob')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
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
                                                id="client_identification_type_id" v-model="client_identification_type_id">
                                            <option value="" disabled
                                                    selected>{{trans_choice('core::general.select',1)}}</option>
                                            @foreach($client_identification_types as $key)
                                                <option value="{{$key->id}}">{{$key->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('title_id')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="member"
                                            class="control-label">ចំនួនសមាជិកក្នុងបន្ទុកគ្រួសារ</label>
                                        <input type="number" name="member" id="member" v-model="member"
                                            class="form-control @error('member') is-invalid @enderror" required>
                                        @error('member')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="monthly_income"
                                            class="control-label">អ្នករកចំណូលបាន</label>
                                        <input type="number" name="monthly_income" id="monthly_income" v-model="monthly_income"
                                            class="form-control @error('monthly_income') is-invalid @enderror" required>
                                        @error('monthly_income')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                               
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="duration"
                                            class="control-label">រយៈពេលរស់នៅ</label>
                                        <input type="number" name="duration" id="duration" v-model="duration"
                                            class="form-control @error('duration') is-invalid @enderror" required>
                                        @error('duration')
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
                                        <v-select label="name" :options="titles"
                                                :reduce="title => title.id"
                                                v-model="title_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('title_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="title_id"
                                            v-model="title_id">
                                        @error('title_id')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div> -->
                            </div>
                        
                            <div class="row gy-4">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="mobile"
                                            class="control-label">{{trans_choice('core::general.mobile',1)}}</label>
                                        <input type="text" name="mobile" id="mobile" v-model="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror">
                                        @error('mobile')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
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
                                        <label for="country_id"
                                            class="control-label">{{trans_choice('core::general.country',1)}}</label>
                                        <v-select label="name" :options="countries"
                                                :reduce="country => country.id"
                                                v-model="country_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('country_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="country_id"
                                            v-model="country_id">
                                        @error('country_id')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div> -->
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="profession_id"
                                            class="control-label">{{trans_choice('client::general.profession',1)}}</label>
                                        <v-select label="name" :options="professions"
                                                :reduce="profession => profession.id"
                                                v-model="profession_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('profession_id') is-invalid @enderror"
                                                        v-bind="attributes"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="profession_id"
                                            v-model="profession_id">
                                        @error('profession_id')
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
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>                            
                            <div class="row gy-4">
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address"
                                            class="control-label">{{trans_choice('core::general.address',1)}}</label>
                                        <textarea type="text" name="address" v-model="address"
                                                id="address"
                                                class="form-control @error('address') is-invalid @enderror">
                                            </textarea>
                                        @error('address')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="notes"
                                            class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                        <textarea type="text" name="notes" v-model="notes"
                                                id="notes"
                                                class="form-control @error('notes') is-invalid @enderror">
                                            </textarea>
                                        @error('notes')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="guaranteed_amount" class="control-label">{{trans('core::general.amount')}}</label>
                                    <input type="number" name="guaranteed_amount" value="{{ old('guaranteed_amount') }}"
                                        id="guaranteed_amount" v-model="guaranteed_amount"
                                        class="form-control @error('guaranteed_amount') is-invalid @enderror numeric">
                                    @error('guaranteed_amount')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                                
                            </div>       
                            <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="checkbox control-label" style="margin-top:40px;">
                                                @if($coborrower !=null)
                                                    <label>
                                                        <input type="checkbox" name="has_coborrower" onclick="return false;" checked readonly>  មានអ្នករួមខ្ចី
                                                    </label>
                                                @else
                                                    <label>
                                                        <input type="checkbox" name="has_coborrower"> មានអ្នករួមខ្ចី
                                                    </label>
                                                @endif    
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="checkbox control-label" style="margin-top:40px;">
                                                    @if($guarantor !=null)
                                                        <label>
                                                            <input type="checkbox" name="has_guarantor" onclick="return false;" checked> មានអ្នកធានា
                                                        </label>
                                                    @else
                                                        <label>
                                                            <input type="checkbox" name="has_guarantor"> មានអ្នកធានា
                                                        </label>
                                                    @endif
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="checkbox control-label" style="margin-top:40px;">
                                                    @if($coguarantor !=null)
                                                        <label>
                                                            <input type="checkbox" onclick="return false;" checked name="has_coguarantor"> រូមធានា
                                                        </label>
                                                    @else
                                                        <label>
                                                            <input type="checkbox"  name="has_coguarantor"> រូមធានា
                                                        </label>
                                                    @endif
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="checkbox control-label" style="margin-top:40px;">
                                                    @if($collateral !=null)
                                                        <label>
                                                            <input type="checkbox" onclick="return false;" name="has_collateral" checked> ទ្រព្យធានា
                                                        </label>
                                                    @else
                                                        <label>
                                                            <input type="checkbox" name="has_collateral"> ទ្រព្យធានា
                                                        </label>
                                                    @endif
                                                    
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                        </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {

                is_client: "{{old('is_client',1)}}",
                client_id: parseInt("{{old('client_id')}}"),
                client_relationship_id: parseInt("{{old('client_relationship_id')}}"),
                title_id: parseInt("{{old('title_id')}}"),
                first_name: "{{old('first_name')}}",
                last_name: "{{old('last_name')}}",
                gender: "{{old('gender')}}",
                marital_status: "{{old('marital_status')}}",
                country_id: parseInt("{{old('country_id')}}"),
                mobile: "{{old('mobile')}}",
                dob: "{{old('dob')}}",
                email: "{{old('email')}}",
                profession_id: parseInt("{{old('profession_id')}}"),
                client_type_id: parseInt("{{old('client_type_id')}}"),
                active: "{{old('active',1)}}",
                address: `{{old('address')}}`,
                notes: `{{old('notes')}}`,
                guaranteed_amount: "{{old('guaranteed_amount')}}",
                created_date: "{{old('created_date',date('Y-m-d'))}}",
                clients1: {!! json_encode($clients1) !!},
                client_relationships:  {!! json_encode($client_relationships) !!},
                titles:  {!! json_encode($titles) !!},
                professions:  {!! json_encode($professions) !!},
                countries:  {!! json_encode($countries) !!},
                
                duration: "{{old('duration')}}",
                name_eng: "{{old('name_eng')}}",
                middle_name: "{{old('middle_name')}}",
                member: "{{old('member')}}",
                monthly_income: "{{old('monthly_income')}}",
                client_identification_type_id: parseInt("{{old('client_identification_type_id')}}"),


                province_id: parseInt("{{old('province_id')}}"),
                district_id: "{{old('district_id')}}",
                commune_id: "{{old('commune_id')}}",
                village_id: "{{old('village_id')}}",
                branch_id: parseInt("{{old('branch_id',auth::user()->branch_id)}}"),
                external_id: "{{old('external_id')}}",
                title_id: "{{old('title_id')}}",
                first_name: "{{old('first_name')}}",
                last_name: "{{old('last_name')}}",
                facebook: "{{old('facebook')}}",
                gis_code: "{{old('gis_code')}}",
                client_type_id: parseInt("{{old('client_type_id',1)}}"),
                active: "{{old('active',1)}}",
                address: `{{old('address')}}`,
                notes: `{{old('notes')}}`,
                province: province,
                district: [],
                commune: [],
                village: [],
               
            },
            created: function () {

            },
            methods: {                
                change_province() {
                    if (this.province_id != "") {
                        axios.get('get_district/'+this.province_id)
                     .then((response)=>{
                       this.district_id = '';
                       this.commune_id = '';
                       this.village_id = '';
                       this.district = response.data;
                     })
                    }
                },
                change_district() {
                    if (this.district_id != "") {
                        axios.get('get_commune/'+this.district_id)
                     .then((response)=>{
                       this.commune_id = '';
                       this.village_id = '';
                       this.commune = response.data;
                     })
                    }
                },
                change_commune() {
                    if (this.commune_id != "") {
                        axios.get('get_village/'+this.commune_id)
                     .then((response)=>{
                       this.village_id = '';
                       this.village = response.data;
                     })
                    }
                },
            }
        });
    </script>
@endsection