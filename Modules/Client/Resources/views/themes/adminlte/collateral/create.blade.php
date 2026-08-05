@extends('core::layouts.master')
@section('title')
@lang('general.create_collateral')
@endsection
<style type="css">
    .decription td, 
    .decription th{ vertical-align: middle !important; text-align: right;}
    .hide {
    display: none;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>
                    @lang('general.create_collateral')
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">@lang('general.summary')</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('client')}}">បញ្ចីរគ្រប់គ្រងអតិថិជន</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('general.create_collateral')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    
    <section class="content" id="app">
        <form method="post" action="{{ url('client/collateral/'.$client->id.'/store') }}" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">@lang('general.customer_name')</label>
                                <input type="text" name="client_name" v-model="client_name"
                                    id="client_name"
                                    class="form-control  @error('client_name') is-invalid @enderror" disabled> 
                                <input type="hidden" name="client_id"
                                v-model="client_id">                              
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="loan_collateral_type_id"
                                    class="control-label">ប្រភេទទ្រព្យដាក់ធានា​ * </label>
                                <v-select label="name" :options="loan_collateral_types"
                                        :reduce="loan_collateral_type => loan_collateral_type.id"
                                        v-on:input="change_lcollateral_type"
                                        v-model="loan_collateral_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_collateral_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!loan_collateral_type_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_collateral_type_id"
                                    v-model="loan_collateral_type_id">
                                @error('loan_collateral_type_id')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="loan_collateral_type_id" class="control-label">ដើម្បីធានាបំណុលៈ * </label>
                                <br>
                                <div style="margin-top:10px;">
                                    <label> <input type="radio" value="1" @click="show1" name="debt_guarantee"/> ផ្ទាល់ខ្លួន </label>
                                    <label> <input type="radio" value="2" @click="show2" name="debt_guarantee"/> ធានាជំនួស   </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="personal_info" v-if="personal==false">
                        <div class="row gy-4">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="collateral_owe" class="control-label">ឈ្មោះម្ចាស់កម្មសិទ្ធ * </label>
                                    <input type="text" name="collateral_owe" v-model="collateral_owe"
                                        id="collateral_owe"
                                        class="form-control  @error('collateral_owe') is-invalid @enderror">
                                    @error('collateral_owe')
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="external_date"
                                        class="control-label">ថ្ងៃចុះ</label>
                                    <flat-pickr
                                            v-model="external_date"
                                            class="form-control  @error('external_date') is-invalid @enderror"
                                            name="external_date" >
                                    </flat-pickr>
                                </div>
                            </div>
                            <!-- ok -->
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="gender"
                                        class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                    <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                            id="gender" v-model="gender" >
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
                            <!-- ok -->
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="collateral_owe_1" class="control-label">និងឈ្មោះ * </label>
                                    <input type="text" name="collateral_owe_1" v-model="collateral_owe_1"
                                        id="collateral_owe_1"
                                        class="form-control  @error('collateral_owe_1') is-invalid @enderror">
                                    @error('collateral_owe_1')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="dob_1"
                                        class="control-label">{{trans_choice('core::general.dob',1)}}</label>
                                    <flat-pickr
                                            v-model="dob_1"
                                            class="form-control  @error('dob_1') is-invalid @enderror"
                                            name="dob_1" required>
                                    </flat-pickr>
                                    @error('dob_1')
                                    <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="external_id_1"
                                        class="control-label">{{trans_choice('core::general.external_id',1)}}</label>
                                    <input type="text" name="external_id_1" v-model="external_id_1"
                                        id="external_id_1"
                                        class="form-control @error('external_id_1') is-invalid @enderror">
                                    @error('external_id_1')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="external_date_1"
                                        class="control-label">ថ្ងៃចុះ</label>
                                    <flat-pickr
                                            v-model="external_date_1"
                                            class="form-control  @error('external_date_1') is-invalid @enderror"
                                            name="external_date_1" >
                                    </flat-pickr>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="gender_1"
                                        class="control-label">{{trans_choice('core::general.gender',1)}}</label>
                                    <select class="form-control @error('gender_1') is-invalid @enderror" name="gender_1"
                                            id="gender_1" v-model="gender_1" >
                                        <option value="male">{{trans_choice("core::general.male",1)}}</option>
                                        <option value="female">{{trans_choice("core::general.female",1)}}</option>
                                    </select>
                                    @error('gender_1')
                                    <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- ok -->
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="marital_status_1"
                                        class="control-label">{{trans_choice('client::general.marital_status',1)}}</label>
                                    <select class="form-control @error('marital_status') is-invalid @enderror"
                                            name="marital_status_1"
                                            id="marital_status_1" v-model="marital_status_1">
                                        <option value=""></option>
                                        <option value="single">{{trans_choice("client::general.single",1)}}</option>
                                        <option value="married">{{trans_choice("client::general.married",1)}}</option>
                                        <option value="divorced">{{trans_choice("client::general.divorced",1)}}</option>
                                        <option value="widowed">{{trans_choice("client::general.widowed",1)}}</option>
                                    </select>
                                    @error('marital_status_1')
                                    <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="mobile_1"
                                        class="control-label">{{trans_choice('core::general.mobile',1)}}</label>
                                    <input type="text" name="mobile_1" id="mobile_1" v-model="mobile_1"
                                        class="form-control @error('mobile_1') is-invalid @enderror">
                                    @error('mobile_1')
                                    <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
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
                            <!-- ok -->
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
                            
                        </div>
                    </div>

                    <div v-if="collateral_hide == 'vehicle'" class="contract_buy_sale_land">
                        <h6>កម្មវត្ថុនៃកិច្ចសន្យា</h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-12"> 
                                    <h6><strong> ព័ត៌មានទ្រព្យធានា </strong></h6>    
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ម៉ាក/ប្រភេទ</label>
                                                <input type="text" name="vehicles_type" placeholder="ម៉ាក/ប្រភេទ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ស្លាកលេខ/លេខពន្ធនាំចូល</label>
                                                <input type="text" name="vehicles_plate" placeholder="ស្លាកលេខ/លេខពន្ធនាំចូល"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ឆ្នាំផលិត</label>
                                                <input type="number" name="vehicles_year" placeholder="ឆ្នាំផលិត"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ពណ៌</label>
                                                <input type="text" name="vehicles_color" placeholder="ពណ៌"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខម៉ាស៊ីន (Engine Number)</label>
                                                <input type="text" name="vehicles_engine" placeholder="លេខម៉ាស៊ីន (Engine Number)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខតួ (Frame Number)</label>
                                                <input type="text" name="vehicles_frame_number" placeholder="លេខតួ (Frame Number)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ទំហំស៊ីឡាំង</label>
                                                <input type="text" name="vehicles_cylinder" placeholder="ទំហំស៊ីឡាំង"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខពន្ធនាំចូល</label>
                                                <input type="text" name="vehicles_passport" placeholder="លេខពន្ធនាំចូល"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ថ្ងៃចេញប័ណ្ណ</label>
                                                <flat-pickr value="" class="form-control  @error('card_issuance_date') is-invalid @enderror" name="card_issuance_date" id="card_issuance_date">
                                                </flat-pickr>
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃទីផ្សារ (Market Price)</label>
                                                <input type="number" name="property_market_price" placeholder="តម្លៃទីផ្សារ (Market Price)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃលក់បន្ទាន់ (Hot Sale)</label>
                                                <input type="text" name="property_hot_sale"  class="form-control  @error('property_hot_sale') is-invalid @enderror numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃទ្រព្យដាក់ធានា (collateral Amount)</label>
                                                <input type="number" name="property_pawn_amount" placeholder="តម្លៃទ្រព្យដាក់ធានា (collateral Amount)"  class="form-control numeric">
                                            </div>
                                        </div>


                                    </div>
                                </div>


                                <div class="col-lg-12">
                                    <div class="row">

                                        <div class="col-lg-4">
                                            <h6><strong> ទ្រព្យ និងឯកសារដាក់ធានា </strong></h6>
                                            <hr>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ol type="1">
                                                        <li><label> យានយន្ត <input type="checkbox" value="1" name="vehicles"/>  ១ ច្បាប់</label></li>
                                                        <li><label> កាតគ្រី <input type="checkbox" value="1" name="vehicles_card"/> ១ ច្បាប់   </label></li>
                                                        <li><label>ពន្ធផ្លូវ <input type="checkbox" value="1" name="vehicles_tax"/> ១ ច្បាប់  </label></li>
                                                        <li><label> លតាបត្រ <input type="checkbox" value="1" name="vehicles_lorbat"/>  ១ ច្បាប់ </label></li>
                                                        <li><label> វិញ្ញាបនប័ត្រត្រួតពិនិត្យលក្ខណៈបច្ចេកទេសយានយន្ត <input type="checkbox" value="1" name="vehicles_inspection"/> ១ ច្បាប់  </label></li>
                                                        <li><label> លិខិតទិញ-លក់យានយន្ត <input type="checkbox" value="1" name="vehicles_sale"/> ១ ច្បាប់  </label></li>
                                                        <li><label> លិខិតបញ្ជាក់ម្ចាស់កម្មសិទ្ធិ <input type="checkbox" value="1" name="vehicles_certificate"/> ១ ច្បាប់  </label></li>
                                                        <li><label> មូលប្បទានប័ត្រ <input type="checkbox" value="1" name="vehicles_check"/> ១ ច្បាប់  </label></li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-lg-4">
                                            <h6><strong> ភាពមិនប្រក្រតីនៃទ្រព្យ </strong></h6>
                                            <hr>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ol type="1">
                                                        <li><label>  <input type="checkbox" value="1" name="property_torn"/>  រហែក</label></li>
                                                        <li><label> <input type="checkbox" value="2" name="property_clamp"/> កឹប   </label></li>
                                                        <li><label> <input type="checkbox" value="3" name="property_scratch"/> ស្នាមឆូត  </label></li>
                                                        <li><label> <input type="checkbox" value="4" name="property_pierce"/>  ចោះ </label></li>
                                                        <li><label>  <input type="checkbox" value="5" name="property_troks"/> ទ្រួក  </label></li>
                                                        <li><label> ផ្សេងៗ <input type="text" name="property_other"></label> </li>
                                                    </ol>
                                                </div>
                                            </div>
                                            
                                        </div>


                                        <div class="col-lg-4">
                                            <h6><strong> ការប្រគល់-ទទួលទ្រព្យដាក់ធានា</strong></h6>
                                            <hr>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ol type="1">
                                                        <li><label>  <input type="checkbox" value="1" name="property_only_pawn"/>  ម្នាក់ក្នុងចំណោមភាគី<b>«ដាក់ធានា»</b></label></li>
                                                        <li><label> <input type="checkbox" value="2" name="property_all_pawn"/> ទាំងអស់គ្នានៃភាគី<b>«ដាក់ធានា»</b>   </label></li>
                                                        <li><label> <input type="checkbox" value="3" name="property_name_pawn"/> មានតែឈ្មោះ <input type="text" name="has_name"/> នៃភាគី «ដាក់ធានា»  </label></li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>

                                    
                                    </div>
                                </div>

                               
                                <div class="col-lg-12"> 
                                    <h6><strong> លក្ខខណ្ឌនៃការដាក់ធានាសែកបន្ថែម </strong></h6>    
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ធនាគារ</label>
                                                <input type="text" name="property_bank" placeholder="ដាក់ធានា ធនាគារ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃ</label>
                                                <input type="number" name="property_price" placeholder="ដាក់ធានា តម្លៃ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខ</label>
                                                <input type="number" name="property_number" placeholder="លេខ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ថ្ងៃខែផុតកំណត់</label>
                                                <flat-pickr value="" class="form-control  @error('property_expire_date') is-invalid @enderror" name="property_expire_date" id="property_expire_date" required>
                                                </flat-pickr>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div v-else-if="collateral_hide=='document'">
                        <div class="row">
                           
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="loan_collateral_types_two_id" class="control-label">ប្រភេទទ្រព្យ</label>
                                    <v-select label="name" :options="loan_collateral_types_two"
                                    :reduce="loan_collateral_types_two => loan_collateral_types_two.id"
                                    v-model="loan_collateral_types_two_id"                                                                  
                                    >
                                <template #search="{attributes, events}">
                                    <input
                                            autocomplete="off"
                                            class="vs__search @error('loan_collateral_types_two_id') is-invalid @enderror"
                                            v-bind="attributes"
                                            v-bind:required="!loan_collateral_types_two_id"
                                            v-on="events"
                                    />
                                </template>
                                
                            </v-select>
                            <input type="hidden" name="loan_collateral_types_two_id"
                                    v-model="loan_collateral_types_two_id">
                                @error('loan_collateral_types_two_id')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="collateral_owe" class="control-label">ឈ្មោះរបស់ម្ចាស់កម្មសិទ្ធ</label>
                                    <input type="text" name="collateral_owe" v-model="collateral_owe"
                                        id="collateral_owe"
                                        class="form-control  @error('collateral_owe') is-invalid @enderror">
                                    @error('collateral_owe')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="collateral_number" class="control-label">លេខទ្រព្យ</label>
                                    <input type="number" name="collateral_number" v-model="collateral_number"
                                        id="collateral_number"
                                        class="form-control  @error('collateral_number') is-invalid @enderror numeric">
                                    @error('collateral_number')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>
                            

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="value" class="control-label">កាលបរិច្ឆេទចុះ</label>
                                    <flat-pickr value=""
                                                class="form-control  @error('collateral_date_create') is-invalid @enderror"
                                                name="collateral_date_create" id="collateral_date_create" required>
                                    </flat-pickr>
                                
                                    @error('collateral_date_create')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label for="value" class="control-label">កាលបរិច្ឆេទផុតកំណុត</label>
                                    <flat-pickr value=""
                                                class="form-control  @error('collateral_expiry_date') is-invalid @enderror"
                                                name="collateral_expiry_date" id="collateral_expiry_date" required>
                                    </flat-pickr>
                                
                                    @error('collateral_expiry_date')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>

                            </div> --}}

                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label for="gis_code" class="control-label">GIS Code</label>
                                    <input type="gis_code" name="gis_code" v-model="gis_code"
                                        id="gis_code"
                                        class="form-control  @error('gis_code') is-invalid @enderror numeric">
                                    @error('gis_code')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                    
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div v-else-if="collateral_hide=='realestate'" class="collateral_land">
                        <h6><strong>ព័ត៌មានទ្រព្យ និងឯកសារដាក់ធានា </strong></h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">
                            <div class="col-lg-12">
                                    <table class="decription table table-bordered" style="width: 100%;">
                                        <thead style="width: 100%; background-color: rgb(209, 249, 255);">
                                            <tr>
                                                <th colspan="2">បរិយាយ</th>
                                                <th>ទ្រព្យដាក់ធានា (១)</th>
                                                <th>ទ្រព្យដាក់ធានា​ (២)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2">ប្រភេទទ្រព្យដាក់ធានា</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="type_of_collateral_1"  class="form-control  @error('type_of_collateral_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="type_of_collateral_2"  class="form-control  @error('type_of_collateral_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td colspan="2">លេខឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_num_1"  class="form-control  @error('proof_of_ownership_num_1') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_num_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_num_2"  class="form-control  @error('proof_of_ownership_num_2') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_num_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>



                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr class="form-control  @error('date_of_issue_1') is-invalid @enderror" name="date_of_issue_1" id="date_of_issue_1" required></flat-pickr>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr class="form-control  @error('date_of_issue_2') is-invalid @enderror" name="date_of_issue_2" id="date_of_issue_2" required></flat-pickr>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ចេញដោយ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="issue_by_1"  class="form-control  @error('issue_by_1') is-invalid @enderror numeric">
                                                        @error('issue_by_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="issue_by_2"  class="form-control  @error('issue_by_2') is-invalid @enderror numeric">
                                                        @error('issue_by_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">ទីតាំងទ្រព្យ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_location_1"  class="form-control  @error('property_location_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_location_2"  class="form-control  @error('property_location_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td colspan="2">ទំហំក្រឡាផ្ទៃដី</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_size_1"  class="form-control  @error('area_size_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_size_2"  class="form-control  @error('area_size_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">ទទឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_width_1"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_width_2"  class="form-control numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">បណ្តោយ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_length_1"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_length_2"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                            </tr>




                                            <tr>
                                                <td rowspan="4">ព្រំប្រទល់</td>
                                                <td>ខាងជើងទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="north_vs_1"  class="form-control  @error('north_vs_1') is-invalid @enderror numeric">
                                                        @error('north_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="north_vs_2"  class="form-control  @error('north_vs_2') is-invalid @enderror numeric">
                                                        @error('north_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងត្បូងទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="south_vs_1"  class="form-control  @error('south_vs_1') is-invalid @enderror numeric">
                                                        @error('south_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="south_vs_2"  class="form-control  @error('south_vs_2') is-invalid @enderror numeric">
                                                        @error('south_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងកើតទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="east_vs_1"  class="form-control  @error('east_vs_1') is-invalid @enderror numeric">
                                                        @error('east_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="east_vs_2"  class="form-control  @error('east_vs_2') is-invalid @enderror numeric">
                                                        @error('east_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងលិចទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="west_vs_1"  class="form-control  @error('west_vs_1') is-invalid @enderror numeric">
                                                        @error('west_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="west_vs_2"  class="form-control  @error('west_vs_2') is-invalid @enderror numeric">
                                                        @error('west_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr> 

                                            <tr>
                                                <td colspan="2">តម្លៃទិញ-លក់</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_price_1"  class="form-control  @error('purchase_price_1') is-invalid @enderror numeric">
                                                        @error('purchase_price_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_price_2"  class="form-control  @error('purchase_price_2') is-invalid @enderror numeric">
                                                        @error('purchase_price_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃទីផ្សារ (Market Price)</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_market_price"  class="form-control  @error('property_market_price') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_market_price_1"  class="form-control  @error('property_market_price_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃលក់បន្ទាន់ (Hot Sale)</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_hot_sale"  class="form-control  @error('property_hot_sale') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_hot_sale_1"  class="form-control  @error('property_hot_sale_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃទ្រព្យដាក់ធានា (Pawn Amount)</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_pawn_amount"  class="form-control  @error('property_pawn_amount') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_pawn_amount_1"  class="form-control  @error('property_pawn_amount_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            


                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទទិញ-លក់</td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr class="form-control  @error('purchase_date_1') is-invalid @enderror" name="purchase_date_1" id="purchase_date_1" required></flat-pickr>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr class="form-control  @error('purchase_date_2') is-invalid @enderror" name="purchase_date_2" id="purchase_date_2" required></flat-pickr>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <h6><strong> ព័ត៌មានទ្រព្យធានា </strong></h6>    
                                <hr>
                                <div class="row">

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ	</label>
                                            <flat-pickr class="form-control  @error('property_date_of_issue') is-invalid @enderror" name="property_date_of_issue" id="property_date_of_issue" required>
                                            </flat-pickr>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ចេញដោយ		</label>
                                            <input type="text" name="property_issue_by" placeholder="ចេញដោយ	"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ទំហំក្រឡាផ្ទៃ			</label>
                                            <input type="text" name="property_area" placeholder="ទំហំក្រឡាផ្ទៃ	"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងជើងទល់នឹង		</label>
                                            <input type="text" name="property_north" placeholder="ខាងជើងទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងត្បួងទល់នឹង			</label>
                                            <input type="text" name="property_south" placeholder="ខាងត្បួងទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងកើតទល់នឹង			</label>
                                            <input type="text" name="property_east" placeholder="ខាងកើតទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងលិចទល់នឹង</label>
                                            <input type="text" name="property_west" placeholder="ខាងលិចទល់នឹង			"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃទីផ្សារ (Market Price)					</label>
                                            <input type="number" name="property_market_price" placeholder="តម្លៃទីផ្សារ (Market Price)		"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃលក់បន្ទាន់ (Hot Sale)				</label>
                                            <input type="number" name="property_hot_sale" placeholder="តម្លៃលក់បន្ទាន់ (Hot Sale)"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃទ្រព្យដាក់ធានា (Pawn Amount)	</label>
                                            <input type="number" name="property_pawn_amount" placeholder="តម្លៃទ្រព្យដាក់ធានា (Pawn Amount)	"  class="form-control numeric">
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div> -->
                       

                        <div class="row">
                            <div class="col-lg-4">
                                <h6><strong> ទ្រព្យ និងឯកសារដាក់ធានា </strong></h6>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <ol type="1">
                                            <li><label> វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ	 <input type="checkbox" value="1" name="reo_certificate"/>  ១ ច្បាប់</label></li>
                                            <li><label> ប័ណ្ណសម្គាល់សិទ្ធិកាន់កាប់ប្រើប្រាស់ដីធ្លី	 <input type="checkbox" value="1" name="land_deed"/> ១ ច្បាប់   </label></li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <h6><strong> ភាពមិនប្រក្រតីនៃទ្រព្យ </strong></h6>
                                <hr>
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ol type="1">
                                                <li><label>  <input type="checkbox" value="1" name="property_torn"/>  រហែក</label></li>
                                                <li><label> <input type="checkbox" value="2" name="property_clamp"/> កឹប   </label></li>
                                                <li><label> <input type="checkbox" value="3" name="property_scratch"/> ស្នាមឆូត  </label></li>
                                                <li><label> <input type="checkbox" value="4" name="property_pierce"/>  ចោះ </label></li>
                                                <li><label>  <input type="checkbox" value="5" name="property_troks"/> ទ្រួក  </label></li>
                                                <li><label>   ផ្សេងៗ  <input type="text" name="property_other"/></label></li>
                                            
                                            </ol>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                    <h6><strong> ការប្រគល់-ទទួលទ្រព្យដាក់ធានា </strong></h6>
                                <hr>
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ol type="1">
                                                <li><label>  <input type="checkbox" value="1" name="property_only_pawn"/>  ម្នាក់ក្នុងចំណោមភាគី<b>«ដាក់ធានា»</b></label></li>
                                                <li><label> <input type="checkbox" value="2" name="property_all_pawn"/> ទាំងអស់គ្នានៃភាគី<b>«ដាក់ធានា»</b>   </label></li>
                                                <li><label> <input type="checkbox" value="3" name="property_name_pawn"/> មានតែឈ្មោះ <input type="text" name="has_name"/> នៃភាគី «ដាក់ធានា»  </label></li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12"> 
                                <h6><strong> លក្ខខណ្ឌនៃការដាក់ធានាសែកបន្ថែម </strong></h6>    
                                <hr>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">ធនាគារ</label>
                                            <input type="text" name="property_bank" placeholder="ដាក់ធានា ធនាគារ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">តម្លៃ</label>
                                            <input type="number" name="property_price" placeholder="ដាក់ធានា តម្លៃ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">លេខ</label>
                                            <input type="number" name="property_number" placeholder="លេខ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">ថ្ងៃខែផុតកំណត់</label>
                                            <flat-pickr value="" class="form-control  @error('property_expire_date') is-invalid @enderror" name="property_expire_date" id="property_expire_date" required>
                                            </flat-pickr>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                      
                    </div>
                    <div class="form-group">
                        <label for="file" class="control-label">@lang('general.file')</label>
                        <input type="file" name="file"
                               id="file"
                               class="form-control @error('file') is-invalid @enderror">
                        @error('file')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="description"
                               class="control-label">@lang('general.description')</label>
                        <textarea type="text" name="description" id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3" v-model="description"></textarea>
                        @error('description')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-2">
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
                            <div class="col-md-2">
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
                            <div class="col-md-2">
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="checkbox control-label" style="margin-top:40px;">
                                        @if($collateral !=null)
                                            <label>
                                                <input type="checkbox" onclick="return false;" checked name="has_collateral"> ទ្រព្យធានា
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
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">@lang('general.save')</button>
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
                loan_collateral_type_id: "{{ old('loan_collateral_type_id') }}",
                loan_collateral_types_two_id: "{{ old('loan_collateral_types_two_id') }}",
                name: "{{ old('name') }}",
                client_name: "{{ $client->first_name }} {{ $client->last_name }}",
                client_id: "{{ $client->id }}",
                collateral_owe: "{{ old('collateral_owe')}}",
                collateral_number: "{{ old('collateral_number')}}",
                value: "{{ old('value') }}",
                gis_code: "{{ old('gis_code')}}",
                description: `{{ old('description') }}`,
                loan_collateral_types: {!! json_encode($loan_collateral_types) !!},
                collateral_date_create: "{{ old('collateral_date_create')}}",
                collateral_expiry_date: "{{ old('collateral_expiry_date')}}",
                collateral_hide: '',
                loan_collateral_types_two: {!! json_encode($loan_collateral_types_two) !!},
                client_relationships:  {!! json_encode($client_relationships) !!},
                professions:  {!! json_encode($professions) !!},
                province_id: parseInt("{{old('province_id')}}"),
                district_id: "{{old('district_id')}}",
                commune_id: "{{old('commune_id')}}",
                village_id: "{{old('village_id')}}",
                debt_guarantee: "{{old('debt_guarantee')}}",
                dob: "{{old('dob')}}",
                external_id: "{{old('external_id')}}",
                external_date: "{{old('external_date')}}",
                marital_status: "{{old('marital_status')}}",
                mobile: "{{old('mobile')}}",
                collateral_owe_1: "{{old('collateral_owe_1')}}",
                dob_1: "{{old('dob_1')}}",
                external_id_1: "{{old('external_id_1')}}",
                external_date_1: "{{old('external_date_1')}}",
                gender_1: "{{old('gender_1')}}",
                marital_status_1: "{{old('marital_status_1')}}",
                mobile_1: "{{old('mobile_1')}}",
                profession_id: "{{old('profession_id')}}",
                client_relationship_id: "{{old('client_relationship_id')}}",
                vehicles_type: "{{old('vehicles_type')}}",
                vehicles_plate: "{{old('vehicles_plate')}}",
                vehicles_year: "{{old('vehicles_year')}}",
                vehicles_color: "{{old('vehicles_color')}}",
                vehicles_engine: "{{old('vehicles_engine')}}",
                vehicles_frame_number: "{{old('vehicles_frame_number')}}",
                vehicles_cylinder: "{{old('vehicles_cylinder')}}",
                vehicles_passport: "{{old('vehicles_passport')}}",
                card_issuance_date: "{{old('card_issuance_date')}}",
                property_market_price: "{{old('property_market_price')}}",
                property_hot_sale: "{{old('property_hot_sale')}}",
                property_pawn_amount: "{{old('property_pawn_amount')}}",
                vehicles_card: "{{old('vehicles_card')}}",
                property_other: "{{old('property_other')}}",
                
                gender: "{{old('gender')}}",
                province: province,
                district: [],
                commune: [],
                village: [],
                personal: '',
            },
            computed: {
                change_lcollateral_type() {
                    if (this.loan_collateral_type_id != "") {
                        this.loan_collateral_types.forEach(item => {
                            if (item.id == this.loan_collateral_type_id) {
                                this.collateral_hide = item.types;
                            }
                        });
                    }
                   
                },
                // change_lcollateral_type_own() {
                
                //     if (this.loan_collateral_types_two_id != "") {
                //         this.loan_collateral_types_two.forEach(item => {
                //             if (item.id == this.loan_collateral_types_two_id) {
                //                 this.collateral_hide = item.types;
                //             }
                //         });
                //     }
                // },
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
                show1(){
                    this.personal = true;                   
                },     
                show2(){
                    this.personal = false;                    
                }     
            }

        });

    </script>
@endsection