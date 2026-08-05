@extends('core::layouts.master')
@section('title')
@lang('general.edit_collateral')
@endsection
@section('content')
<style>
       .hide {
    display: none;
    }
</style>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                    @lang('general.edit_collateral')
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">@lang('general.summary')</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan/'.$loan_collateral->loan_id.'/show')}}">@lang('general.loan_written')</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('general.edit_collateral')</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/collateral/'.$loan_collateral->id.'/update') }}"
              enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">@lang('general.customer_name')</label>
                                <input type="text" name="client_name" v-model="client_name"
                                    id="client_name"
                                    class="form-control  @error('client_name') is-invalid @enderror" disabled>                               
                            </div>
                        </div>
                 
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="loan_collateral_type_id"
                                    class="control-label">{{trans_choice('loan::general.type',1)}}</label>
                                <v-select disabled label="name" :options="loan_collateral_types"
                                        :reduce="loan_collateral_type => loan_collateral_type.id"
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
                                    <label> <input type="radio" value="1" onclick="show1();" name="debt_guarantee" @if($loan_collateral->debt_guarantee==1) checked @endif /> ផ្ទាល់ខ្លួន </label>
                                    <label> <input type="radio" value="2" onclick="show2();" name="debt_guarantee" @if($loan_collateral->debt_guarantee==2) checked @endif/> បញ្ចាំជំនួស   </label>
                                </div>
                            </div>
                        </div>

                        
                    </div>



                    <div id="personal_info">
                        <div class="row gy-4" id="div1" class="hide">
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
                                    <flat-pickr value="{{ $loan_collateral->dob}}"
                                            v-model="dob"
                                            class="form-control  @error('dob') is-invalid @enderror"
                                            name="dob">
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
                                    <input type="text" value="{{ $loan_collateral->external_id}}" name="external_id" v-model="external_id"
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
                            <div class="col-md-2">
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
                            <!----> 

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
                                            name="dob_1" >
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
                                            name="external_date_1" required>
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

                            <div class="col-md-2">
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
                            <div class="col-md-2">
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
                            <div class="col-md-2">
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
                            <div class="col-md-2">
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


                    <!-- v-if="collateral_hide === 'vehicle'" -->
                    <div v-if="collateral_hide === 'vehicle'" class="contract_buy_sale_land">
                        <h6>កម្មវត្ថុនៃកិច្ចសន្យា</h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">


                                <div class="col-lg-12"> 
                                    <h6><strong> ព័ត៌មានទ្រព្យបញ្ចាំ </strong></h6>    
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ម៉ាក/ប្រភេទ</label>
                                                <input type="text" name="vehicles_type" value="{{ $loan_collateral->vehicles_type}}" placeholder="ម៉ាក/ប្រភេទ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ស្លាកលេខ/លេខពន្ធនាំចូល</label>
                                                <input type="text" name="vehicles_plate" value="{{ $loan_collateral->vehicles_plate}}" placeholder="ស្លាកលេខ/លេខពន្ធនាំចូល"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ឆ្នាំផលិត</label>
                                                <input type="number" name="vehicles_year" value="{{ $loan_collateral->vehicles_year}}" placeholder="ឆ្នាំផលិត"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ពណ៌</label>
                                                <input type="text" name="vehicles_color" value="{{ $loan_collateral->vehicles_color}}" placeholder="ពណ៌"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខម៉ាស៊ីន (Engine Number)</label>
                                                <input type="text" name="vehicles_engine" value="{{ $loan_collateral->vehicles_engine}}"  placeholder="លេខម៉ាស៊ីន (Engine Number)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខតួ (Frame Number)</label>
                                                <input type="text" name="vehicles_frame_number" value="{{ $loan_collateral->vehicles_frame_number}}"   placeholder="លេខតួ (Frame Number)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ទំហំស៊ីឡាំង</label>
                                                <input type="text" name="vehicles_cylinder" value="{{ $loan_collateral->vehicles_cylinder}}" placeholder="ទំហំស៊ីឡាំង"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខលតាបត្រ</label>
                                                <input type="text" name="vehicles_passport" value="{{ $loan_collateral->vehicles_passport}}" placeholder="លេខលតាបត្រ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ថ្ងៃចេញប័ណ្ណ</label>
                                                <flat-pickr value="{{ $loan_collateral->card_issuance_date}}" class="form-control  @error('card_issuance_date') is-invalid @enderror" name="card_issuance_date" id="card_issuance_date">
                                                </flat-pickr>
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃទីផ្សារ (Market Price)</label>
                                                <input type="number" name="property_market_price" value="{{ $loan_collateral->property_market_price}}" placeholder="តម្លៃទីផ្សារ (Market Price)"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)</label>
                                                <input type="number" name="property_pawn_amount" value="{{ $loan_collateral->property_pawn_amount}}" placeholder="តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)"  class="form-control numeric">
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="col-lg-12">
                                    <div class="row">

                                        <div class="col-lg-4">
                                            <h6><strong> ទ្រព្យ និងឯកសារដាក់បញ្ចាំ </strong></h6>
                                            <hr>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ol type="1">
                                                        <li><label> យានយន្ត <input type="checkbox" value="1" name="vehicles" @if($loan_collateral->vehicles==1) checked @endif/>  ១ ច្បាប់</label></li>
                                                        <li><label> កាតគ្រី <input type="checkbox" value="1" name="vehicles_card" @if($loan_collateral->loan_collateral==1) checked @endif/> ១ ច្បាប់   </label></li>
                                                        <li><label>ពន្ធផ្លូវ <input type="checkbox" value="1" name="vehicles_tax" @if($loan_collateral->loan_collateral==1) checked @endif/> ១ ច្បាប់  </label></li>
                                                        <li><label> លតាបត្រ <input type="checkbox" value="1" name="vehicles_lorbat" @if($loan_collateral->loan_collateral==1) checked @endif/>  ១ ច្បាប់ </label></li>
                                                        <li><label> វិញ្ញាបនប័ត្រត្រួតពិនិត្យលក្ខណៈបច្ចេកទេសយានយន្ត <input type="checkbox" value="1" name="vehicles_inspection" @if($loan_collateral->vehicles_inspection==1) checked @endif/> ១ ច្បាប់  </label></li>
                                                        <li><label> លិខិតទិញ-លក់យានយន្ត <input type="checkbox" value="1" name="vehicles_sale" @if($loan_collateral->vehicles_sale==1) checked @endif/> ១ ច្បាប់  </label></li>
                                                        <li><label> លិខិតបញ្ជាក់ម្ចាស់កម្មសិទ្ធិ <input type="checkbox" value="1" name="vehicles_certificate" @if($loan_collateral->vehicles_certificate==1) checked @endif/> ១ ច្បាប់  </label></li>
                                                        <li><label> មូលប្បទានប័ត្រ <input type="checkbox" value="1" name="vehicles_check" @if($loan_collateral->vehicles_check==1) checked @endif/> ១ ច្បាប់  </label></li>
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
                                                        <li><label>  <input type="checkbox" value="1" name="property_torn" @if($loan_collateral->property_torn==1) checked @endif/>  រហែក</label></li>
                                                        <li><label> <input type="checkbox" value="2" name="property_clamp" @if($loan_collateral->property_clamp==2) checked @endif/> កឹប   </label></li>
                                                        <li><label> <input type="checkbox" value="3" name="property_scratch" @if($loan_collateral->property_scratch==3) checked @endif/> ស្នាមឆូត  </label></li>
                                                        <li><label> <input type="checkbox" value="4" name="property_pierce" @if($loan_collateral->property_pierce==4) checked @endif/>  ចោះ </label></li>
                                                        <li><label>  <input type="checkbox" value="5" name="property_troks" @if($loan_collateral->property_troks==5) checked @endif/> ទ្រួក  </label></li>
                                                        <li><label> ផ្សេងៗ <input type="text" name="property_other" value="{{$loan_collateral->property_other}}"></label> </li>
                                                    </ol>
                                                </div>
                                            </div>
                                            
                                        </div>


                                        <div class="col-lg-4">
                                            <h6><strong> ការប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ </strong></h6>
                                            <hr>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ol type="1">
                                                        <li><label>  <input type="checkbox" value="1" name="property_only_pawn" @if($loan_collateral->property_only_pawn==1) checked @endif/>  ម្នាក់ក្នុងចំណោមភាគី<b>«ដាក់បញ្ជាំ»</b></label></li>
                                                        <li><label> <input type="checkbox" value="2" name="property_all_pawn" @if($loan_collateral->property_all_pawn==2) checked @endif/> ទាំងអស់គ្នានៃភាគី<b>«ដាក់បញ្ជាំ»</b>   </label></li>
                                                        <li><label> <input type="checkbox" value="3" name="property_name_pawn" @if($loan_collateral->property_name_pawn==3) checked @endif/> មានតែឈ្មោះ <input type="text" value="{{$loan_collateral->has_name}}" name="has_name"/> នៃភាគី «ដាក់បញ្ជាំ»  </label></li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>

                                    
                                    </div>
                                </div>

                               
                                <div class="col-lg-12"> 
                                    <h6><strong> លក្ខខណ្ឌនៃការដាក់បញ្ចាំសែកបន្ថែម </strong></h6>    
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ធនាគារ</label>
                                                <input type="text" name="property_bank" value="{{$loan_collateral->property_bank}}" placeholder="ដាក់បញ្ចាំ ធនាគារ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">តម្លៃ</label>
                                                <input type="number" name="property_price" value="{{$loan_collateral->property_price}}" placeholder="ដាក់បញ្ចាំ តម្លៃ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">លេខ</label>
                                                <input type="number" name="property_number" value="{{$loan_collateral->property_number}}" placeholder="លេខ"  class="form-control numeric">
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="value" class="control-label">ថ្ងៃខែផុតកំណត់</label>
                                                <flat-pickr value="{{$loan_collateral->property_expire_date}}"  class="form-control  @error('property_expire_date') is-invalid @enderror" name="property_expire_date" id="property_expire_date" required>
                                                </flat-pickr>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    
                    <!-- v-else-if="collateral_hide=='realestate'" -->
                    <div v-else-if="collateral_hide=='realestate'" class="collateral_land">
                        <h6><strong>ព័ត៌មានទ្រព្យ និងឯកសារដាក់បញ្ចាំ </strong></h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">
                            <div class="col-lg-12">
                                    <table class="decription table table-bordered" style="width: 100%;">
                                        <thead style="width: 100%; background-color: rgb(209, 249, 255);">
                                            <tr>
                                                <th colspan="2">បរិយាយ</th>
                                                <th>ទ្រព្យដាក់បញ្ចាំ (១)</th>
                                                <th>ទ្រព្យដាក់បញ្ចាំ (២)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2">ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->type_of_collateral_1}}" name="type_of_collateral_1"  class="form-control  @error('type_of_collateral_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->type_of_collateral_2}}" name="type_of_collateral_2"  class="form-control  @error('type_of_collateral_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <select name="proof_of_ownership_1"  class="form-control  @error('proof_of_ownership_1') is-invalid @enderror numeric">
                                                            <option value="">---សូមជ្រើសរើស----</option>
                                                            <option @if($loan_collateral->proof_of_ownership_1 == "កិច្ចសន្យាលក់ផ្តាច់") selected @endif value="កិច្ចសន្យាលក់ផ្តាច់">កិច្ចសន្យាលក់ផ្តាច់</option>
                                                            <option @if($loan_collateral->proof_of_ownership_1 == "លិខិតបញ្ជាក់ប្រវត្តដីធ្លី") selected @endif value="លិខិតបញ្ជាក់ប្រវត្តដីធ្លី">លិខិតបញ្ជាក់ប្រវត្តដីធ្លី</option>
                                                            <option @if($loan_collateral->proof_of_ownership_1 == "លិខិតបញ្ជាក់និង អះអាងសន្យា") selected @endif value="លិខិតបញ្ជាក់និង អះអាងសន្យា">លិខិតបញ្ជាក់និង អះអាងសន្យា</option>
                                                            <option @if($loan_collateral->proof_of_ownership_1 == "វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ") selected @endif value="វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ">វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ</option>
                                                            <option  @if($loan_collateral->proof_of_ownership_1 == "លិខិតកាន់កាប់ដីធ្លី") selected @endif value="លិខិតកាន់កាប់ដីធ្លី">លិខិតកាន់កាប់ដីធ្លី</option>
                                                            <option  @if($loan_collateral->proof_of_ownership_1 == "កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ") selected @endif value="កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ">កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ</option>
                                                            <option  @if($loan_collateral->proof_of_ownership_1 == "អំណោយផ្តាច់") selected @endif value="អំណោយផ្តាច់">អំណោយផ្តាច់</option>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <select name="proof_of_ownership_2"  class="form-control  @error('proof_of_ownership_2') is-invalid @enderror numeric">
                                                            <option value="">---សូមជ្រើសរើស----</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "កិច្ចសន្យាលក់ផ្តាច់") selected @endif value="កិច្ចសន្យាលក់ផ្តាច់">កិច្ចសន្យាលក់ផ្តាច់</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "លិខិតបញ្ជាក់ប្រវត្តដីធ្លី") selected @endif value="លិខិតបញ្ជាក់ប្រវត្តដីធ្លី">លិខិតបញ្ជាក់ប្រវត្តដីធ្លី</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "លិខិតបញ្ជាក់និង អះអាងសន្យា") selected @endif value="លិខិតបញ្ជាក់និង អះអាងសន្យា">លិខិតបញ្ជាក់និង អះអាងសន្យា</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ") selected @endif value="វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ">វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "លិខិតកាន់កាប់ដីធ្លី") selected @endif value="លិខិតកាន់កាប់ដីធ្លី">លិខិតកាន់កាប់ដីធ្លី</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ") selected @endif value="កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ">កិច្ចសន្យាលក់ផ្តាច់ដី ផ្ទះ</option>
                                                            <option @if($loan_collateral->proof_of_ownership_2 == "អំណោយផ្តាច់") selected @endif value="អំណោយផ្តាច់">អំណោយផ្តាច់</option>
                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">លេខឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->proof_of_ownership_num_1}}" name="proof_of_ownership_num_1"  class="form-control  @error('proof_of_ownership_num_1') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_num_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->proof_of_ownership_num_2}}" name="proof_of_ownership_num_2"  class="form-control  @error('proof_of_ownership_num_2') is-invalid @enderror numeric">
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
                                                        <flat-pickr  value="{{ $loan_collateral->date_of_issue_1}}" class="form-control  @error('date_of_issue_1') is-invalid @enderror" name="date_of_issue_1" id="date_of_issue_1" required></flat-pickr>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr value="{{ $loan_collateral->date_of_issue_2}}" class="form-control  @error('date_of_issue_2') is-invalid @enderror" name="date_of_issue_2" id="date_of_issue_2" required></flat-pickr>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ចេញដោយ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->issue_by_1}}"  name="issue_by_1"  class="form-control  @error('issue_by_1') is-invalid @enderror numeric">
                                                        @error('issue_by_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->issue_by_2}}" name="issue_by_2"  class="form-control  @error('issue_by_2') is-invalid @enderror numeric">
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
                                                        <input type="text" value="{{ $loan_collateral->property_location_1}}" name="property_location_1"  class="form-control  @error('property_location_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->property_location_2}}" name="property_location_2"  class="form-control  @error('property_location_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td colspan="2">ទំហំក្រឡាផ្ទៃដី</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_size_1}}" name="area_size_1"  class="form-control  @error('area_size_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_size_2}}" name="area_size_2"  class="form-control  @error('area_size_2') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">ទទឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_width_1}}" name="area_width_1"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_width_2}}" name="area_width_2"  class="form-control numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">បណ្តោយ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_length_1}}" name="area_length_1"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->area_length_2}}" name="area_length_2"  class="form-control  numeric">
                                                    </div>
                                                </td>
                                            </tr>




                                            <tr>
                                                <td rowspan="4">ព្រំប្រទល់</td>
                                                <td>ខាងជើងទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->north_vs_1}}" name="north_vs_1"  class="form-control  @error('north_vs_1') is-invalid @enderror numeric">
                                                        @error('north_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->north_vs_2}}"  name="north_vs_2"  class="form-control  @error('north_vs_2') is-invalid @enderror numeric">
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
                                                        <input type="text" value="{{ $loan_collateral->south_vs_1}}"  name="south_vs_1"  class="form-control  @error('south_vs_1') is-invalid @enderror numeric">
                                                        @error('south_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->south_vs_2}}"  name="south_vs_2"  class="form-control  @error('south_vs_2') is-invalid @enderror numeric">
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
                                                        <input type="text" value="{{ $loan_collateral->east_vs_1}}"  name="east_vs_1"  class="form-control  @error('east_vs_1') is-invalid @enderror numeric">
                                                        @error('east_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->east_vs_2}}"  name="east_vs_2"  class="form-control  @error('east_vs_2') is-invalid @enderror numeric">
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
                                                        <input type="text" value="{{ $loan_collateral->west_vs_1}}" name="west_vs_1"  class="form-control  @error('west_vs_1') is-invalid @enderror numeric">
                                                        @error('west_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->west_vs_2}}" name="west_vs_2"  class="form-control  @error('west_vs_2') is-invalid @enderror numeric">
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
                                                        <input type="text" value="{{ $loan_collateral->purchase_price_1}}"  name="purchase_price_1"  class="form-control  @error('purchase_price_1') is-invalid @enderror numeric">
                                                        @error('purchase_price_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->purchase_price_2}}"  name="purchase_price_2"  class="form-control  @error('purchase_price_2') is-invalid @enderror numeric">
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
                                                        <input type="text"  value="{{ $loan_collateral->property_market_price}}" name="property_market_price"  class="form-control  @error('property_market_price') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text"  value="{{ $loan_collateral->property_market_price_1}}" name="property_market_price_1"  class="form-control  @error('property_market_price_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃលក់បន្ទាន់ (Hot Sale)</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->property_hot_sale}}" name="property_hot_sale"  class="form-control  @error('property_hot_sale') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->property_hot_sale_1}}" name="property_hot_sale_1"  class="form-control  @error('property_hot_sale_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->property_pawn_amount}}"  name="property_pawn_amount"  class="form-control  @error('property_pawn_amount') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" value="{{ $loan_collateral->property_pawn_amount_1}}"  name="property_pawn_amount_1"  class="form-control  @error('property_pawn_amount_1') is-invalid @enderror numeric">
                                                    </div>
                                                </td>
                                            </tr>
                                            


                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទទិញ-លក់</td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr value="{{ $loan_collateral->purchase_date_1}}" class="form-control  @error('purchase_date_1') is-invalid @enderror" name="purchase_date_1" id="purchase_date_1" required></flat-pickr>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <flat-pickr value="{{ $loan_collateral->purchase_date_2}}" class="form-control  @error('purchase_date_2') is-invalid @enderror" name="purchase_date_2" id="purchase_date_2" required></flat-pickr>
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
                                <h6><strong> ព័ត៌មានទ្រព្យបញ្ចាំ </strong></h6>    
                                <hr>
                                <div class="row">

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ	</label>
                                            <flat-pickr class="form-control  @error('property_date_of_issue') is-invalid @enderror" name="property_date_of_issue" value="{{ $loan_collateral->property_date_of_issue}}" id="property_date_of_issue" required>
                                            </flat-pickr>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ចេញដោយ		</label>
                                            <input type="text" name="property_issue_by" value="{{ $loan_collateral->property_issue_by}}" placeholder="ចេញដោយ	"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ទំហំក្រឡាផ្ទៃ			</label>
                                            <input type="text" name="property_area" value="{{ $loan_collateral->property_area}}" placeholder="ទំហំក្រឡាផ្ទៃ	"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងជើងទល់នឹង		</label>
                                            <input type="text" name="property_north"  value="{{ $loan_collateral->property_north}}"  placeholder="ខាងជើងទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងត្បួងទល់នឹង			</label>
                                            <input type="text" name="property_south"  value="{{ $loan_collateral->property_south}}" placeholder="ខាងត្បួងទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងកើតទល់នឹង			</label>
                                            <input type="text" name="property_east" value="{{ $loan_collateral->property_east}}" placeholder="ខាងកើតទល់នឹង		"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>ខាងលិចទល់នឹង</label>
                                            <input type="text" name="property_west" value="{{ $loan_collateral->property_west}}" placeholder="ខាងលិចទល់នឹង			"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃទីផ្សារ (Market Price)					</label>
                                            <input type="number" name="property_market_price" value="{{ $loan_collateral->property_market_price}}" placeholder="តម្លៃទីផ្សារ (Market Price)		"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃលក់បន្ទាន់ (Hot Sale)				</label>
                                            <input type="number" name="property_hot_sale" value="{{ $loan_collateral->property_hot_sale}}" placeholder="តម្លៃលក់បន្ទាន់ (Hot Sale)"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)	</label>
                                            <input type="number" name="property_pawn_amount" value="{{ $loan_collateral->property_pawn_amount}}" placeholder="តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)	"  class="form-control numeric">
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div> -->


                        <div class="row">
                            <div class="col-lg-4">
                                <h6><strong> ទ្រព្យ និងឯកសារដាក់បញ្ចាំ </strong></h6>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <ol type="1">
                                            <li><label> វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ	 <input type="checkbox" value="1" name="reo_certificate" @if($loan_collateral->reo_certificate == 1) checked @endif/>  ១ ច្បាប់</label></li>
                                            <li><label> ប័ណ្ណសម្គាល់សិទ្ធិកាន់កាប់ប្រើប្រាស់ដីធ្លី	 <input type="checkbox" value="1" name="land_deed" @if($loan_collateral->land_deed == 1) checked @endif/> ១ ច្បាប់   </label></li>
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
                                                <li><label>  <input type="checkbox" value="1" name="property_torn" @if($loan_collateral->property_torn == 1) checked @endif/>  រហែក</label></li>
                                                <li><label> <input type="checkbox" value="2" name="property_clamp" @if($loan_collateral->property_clamp == 2) checked @endif/> កឹប   </label></li>
                                                <li><label> <input type="checkbox" value="3" name="property_scratch" @if($loan_collateral->property_scratch == 3) checked @endif/> ស្នាមឆូត  </label></li>
                                                <li><label> <input type="checkbox" value="4" name="property_pierce" @if($loan_collateral->property_pierce == 4) checked @endif/>  ចោះ </label></li>
                                                <li><label>  <input type="checkbox" value="5" name="property_troks" @if($loan_collateral->property_troks == 5) checked @endif/> ទ្រួក  </label></li>
                                                <li><label>   ផ្សេងៗ  <input type="text" name="property_other" value="{{ $loan_collateral->property_other }}"/></label></li>
                                            
                                            </ol>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                    <h6><strong> ការប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ </strong></h6>
                                <hr>
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ol type="1">
                                                <li><label>  <input type="checkbox" value="1" name="property_only_pawn" @if($loan_collateral->property_only_pawn == 1) checked @endif/>  ម្នាក់ក្នុងចំណោមភាគី<b>«ដាក់បញ្ជាំ»</b></label></li>
                                                <li><label> <input type="checkbox" value="2" name="property_all_pawn" @if($loan_collateral->property_all_pawn == 2) checked @endif/> ទាំងអស់គ្នានៃភាគី<b>«ដាក់បញ្ជាំ»</b>   </label></li>
                                                <li><label> <input type="checkbox" value="3" name="property_name_pawn" @if($loan_collateral->property_name_pawn == 3) checked @endif/> មានតែឈ្មោះ <input type="text" name="has_name" value="{{ $loan_collateral->has_name }}"/> នៃភាគី «ដាក់បញ្ជាំ»  </label></li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12"> 
                                <h6><strong> លក្ខខណ្ឌនៃការដាក់បញ្ចាំសែកបន្ថែម </strong></h6>    
                                <hr>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">ធនាគារ</label>
                                            <input type="text" name="property_bank" value="{{ $loan_collateral->property_bank }}" placeholder="ដាក់បញ្ចាំ ធនាគារ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">តម្លៃ</label>
                                            <input type="number" name="property_price" value="{{ $loan_collateral->property_price }}" placeholder="ដាក់បញ្ចាំ តម្លៃ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">លេខ</label>
                                            <input type="number" name="property_number" value="{{ $loan_collateral->property_number }}" placeholder="លេខ"  class="form-control numeric">
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="value" class="control-label">ថ្ងៃខែផុតកំណត់</label>
                                            <flat-pickr value="{{ $loan_collateral->property_expire_date }}" class="form-control  @error('property_expire_date') is-invalid @enderror" name="property_expire_date" id="property_expire_date" required>
                                            </flat-pickr>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>


              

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
                loan_collateral_type_id: parseInt("{{ old('loan_collateral_type_id',$loan_collateral->loan_collateral_type_id) }}"),
                name: "{{ old('name',$loan_collateral->name) }}",
                value: "{{ old('value',$loan_collateral->value) }}",
                description: `{{ old('description',$loan_collateral->description) }}`,
                collateral_number: "{{ old('collateral_number',$loan_collateral->collateral_number)}}",
                gis_code: "{{ old('gis_code',$loan_collateral->gis_code)}}",
                loan_collateral_types: {!! json_encode($loan_collateral_types) !!},
                collateral_owe: "{{ old('collateral_owe',$loan_collateral->collateral_owe)}}",
                collateral_date_create: "{{ old('collateral_date_create',$loan_collateral->collateral_date_create)}}",
                collateral_expiry_date: "{{ old('collateral_expiry_date',$loan_collateral->collateral_expiry_date)}}",
                client_name: "{{ $client->first_name }} {{ $client->last_name }}",
                collateral_hide: "{{ old('collateral_hide',$loan_collateral->collateral_type->types)}}",
                dob: "{{ old('dob',$loan_collateral->dob)}}",
                external_id: "{{ old('external_id',$loan_collateral->external_id)}}",
                external_date: "{{ old('external_date',$loan_collateral->external_date)}}",
                gender: "{{ old('gender',$loan_collateral->gender)}}",
                marital_status: "{{ old('marital_status',$loan_collateral->marital_status)}}",
                mobile: "{{ old('mobile',$loan_collateral->mobile)}}",
                collateral_owe_1: "{{ old('collateral_owe_1',$loan_collateral->collateral_owe_1)}}",
                dob_1: "{{ old('dob_1',$loan_collateral->dob_1)}}",
                external_id_1: "{{ old('external_id_1',$loan_collateral->external_id_1)}}",
                external_date_1: "{{ old('external_date_1',$loan_collateral->external_date_1)}}",
                gender_1: "{{ old('gender_1',$loan_collateral->gender_1)}}",
                mobile_1: "{{ old('mobile_1',$loan_collateral->mobile_1)}}",
                marital_status_1: "{{ old('marital_status_1',$loan_collateral->marital_status_1)}}",
                profession_id: "{{ old('profession_id',$loan_collateral->profession_id)}}",
                client_relationship_id: "{{ old('client_relationship_id',$loan_collateral->client_relationship_id)}}",
                province_id: "{{ old('province_id',$loan_collateral->province_id)}}",
                
                client_relationships:  {!! json_encode($client_relationships) !!},
                professions:  {!! json_encode($professions) !!},
                province_id: parseInt("{{old('province_id')}}"),
                district_id: "{{old('district_id')}}",
                commune_id: "{{old('commune_id')}}",
                village_id: "{{old('village_id')}}",
                province: province,
                district: [],
                commune: [],
                village: [],
            },
            methods: {
                change_charge() {
                    this.amount = charges[this.loan_charge_id].amount;
                },
                onSubmit() {

                },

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
                }

            }
        })

        function show1(){
        document.getElementById('div1').style.display ='none';
        }
        function show2(){
        document.getElementById('div1').style.display = '';
        }
    </script>
@endsection