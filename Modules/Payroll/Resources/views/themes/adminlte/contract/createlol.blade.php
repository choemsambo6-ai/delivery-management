<div class="card-body">
             
             <div class="row">
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.employee')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('employee')) has-error @endif">
                             <select name="employee"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($employee as $k => $v)
                                     <option @if(old('employee') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->first_name }} {{ $v->last_name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('employee'))
                                 <span class="text-danger">{{$errors->first('employee')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>

                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.contract_type') </label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('contract_type')) has-error @endif">
                             <select name="contract_type"  class="form-control select2 contract_type" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($contract_type as $k => $v)
                                     <option @if(old('contract_type') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->full_name }}</option>
                                 @endforeach
                                 
                             </select>
                             @if($errors->first('contract_type'))
                                 <span class="text-danger">{{$errors->first('contract_type')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
                 

                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.department')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('department')) has-error @endif">
                             <select name="department"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($department as $k => $v)
                                     <option @if(old('department') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('department'))
                                 <span class="text-danger">{{$errors->first('department')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>

                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.position')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('position')) has-error @endif">
                             <select name="position"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($position as $k => $v)
                                     <option @if(old('position') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('position'))
                                 <span class="text-danger">{{$errors->first('position')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
               
             </div>

             <div class="row">
                 <div class="col-sm-12 col-lg-3 transfer_work_to" style="display: none;">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.transfer_work_to')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('transfer_work_to')) has-error @endif">
                             <select name="transfer_work_to"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($employee as $k => $v)
                                     <option @if(old('transfer_work_to') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->first_name }} {{ $v->last_name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('transfer_work_to'))
                                 <span class="text-danger">{{$errors->first('transfer_work_to')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
                 <div class="col-sm-12 col-lg-3 get_work_from" style="display: none;">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.get_work_from')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('get_work_from')) has-error @endif">
                             <select name="get_work_from"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($employee as $k => $v)
                                     <option @if(old('get_work_from') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->first_name }} {{ $v->last_name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('get_work_from'))
                                 <span class="text-danger">{{$errors->first('get_work_from')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
             </div>

             <div class="row salary_block">
                 
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.salary')</label></div>
                         <div class="col-sm-12 @if($errors->has('salary')) has-error @endif">
                             <div class="controls">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                     {!! Form::text('salary', null, array('placeholder' => 'Ex: 400','class' => 'form-control')) !!}
                                     <div class="input-group-prepend"><span class="input-group-text">.00</span></div>
                                 </div>
                             </div>
                            
                             @if($errors->first('salary'))
                                 <span class="text-danger">{{$errors->first('salary')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>



                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.gasoline')</label></div>
                         <div class="col-sm-12 @if($errors->has('gasoline')) has-error @endif">
                             <div class="controls">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                     {!! Form::text('gasoline', null, array('placeholder' => 'Ex: 30','class' => 'form-control')) !!}
                                     <div class="input-group-prepend"><span class="input-group-text">.00</span></div>
                                 </div>
                             </div>
                             @if($errors->first('gasoline'))
                                 <span class="text-danger">{{$errors->first('gasoline')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.card')</label></div>
                         <div class="col-sm-12 @if($errors->has('card')) has-error @endif">
                             <div class="controls">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                     {!! Form::text('card', null, array('placeholder' => 'Ex: 30','class' => 'form-control')) !!}
                                     <div class="input-group-prepend"><span class="input-group-text">.00</span></div>
                                 </div>
                             </div>
                             @if($errors->first('card'))
                                 <span class="text-danger">{{$errors->first('card')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>

                 
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.currency') </label> </div>
                         <div class="col-sm-12 @if($errors->has('currency')) has-error @endif">
                             <select name="currency"  class="form-control select2" style="width: 100% !important;">
                                 <option value="" disabled selected>@lang('message.select')</option>
                                 @foreach($currency as $k => $v)
                                     <option @if(old('currency') == $v->id) selected @endif value="{{ $v->id }}">{{ $v->full_name }}</option>
                                 @endforeach
                             </select>
                             @if($errors->first('currency'))
                                 <span class="text-danger">{{$errors->first('currency')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>

             </div>

             <div class="row cc">

                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.contract_start_date') </label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('contract_start_date')) has-error @endif">
                             <div class="controls"  id="contract_start_date">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                     <input placeholder="yyyy/mm/dd" class="form-control input-group contract_start_date" autocomplete="off" name="contract_start_date" type="date">
                                 </div>
                             </div>
                             @if($errors->first('contract_start_date'))
                                 <span class="text-danger">{{$errors->first('contract_start_date')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.contract_end_date')</label></div>
                         <div class="col-sm-12 @if($errors->has('contract_end_date')) has-error @endif">
                             <div class="controls"  id="contract_end_date">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                     <input placeholder="yyyy/mm/dd" class="form-control input-group contract_end_date" autocomplete="off" name="contract_end_date" type="date">
                                 </div>
                             </div>
                             @if($errors->first('contract_end_date'))
                                 <span class="text-danger">{{$errors->first('contract_end_date')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.probation_end_date')</label></div>
                         <div class="col-sm-12 @if($errors->has('probation_end_date')) has-error @endif">
                             <div class="controls"  id="probation_end_date">
                                 <div class="input-group">
                                     <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                     <input placeholder="yyyy/mm/dd" class="form-control input-group probation_end_date" autocomplete="off" name="probation_end_date" type="date">
                                 </div>
                             </div>
                             @if($errors->first('probation_end_date'))
                                 <span class="text-danger">{{$errors->first('probation_end_date')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>

                 <div class="col-sm-12 col-lg-3">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.pay_tax_by_company')</label> <span class="text-danger">*</span></div>
                         <div class="col-sm-12 @if($errors->has('tax')) has-error @endif">
                             <input name="tax" type="checkbox" value="1"> Check
                             @if($errors->first('tax'))
                                 <span class="text-danger">{{$errors->first('tax')}}</span>
                             @endif
                         </div>
                     </div>
                 </div>
             </div>

             <div class="row other">
                 <div class="col-sm-12 col-lg-12">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.education') </label></div>
                         <div class="col-sm-12 @if($errors->has('education')) has-error @endif">
                             {!! Form::textarea('education', null, array('placeholder' => '','class' => 'form-control','rows' => 2)) !!}
                         </div>
                     </div>
                 </div>
            
                 <div class="col-sm-12 col-lg-12">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.experience') </label></div>
                         <div class="col-sm-12 @if($errors->has('experience')) has-error @endif">
                             {!! Form::textarea('experience', null, array('placeholder' => '','class' => 'form-control','rows' => 2)) !!}
                         </div>
                     </div>
                 </div>
           
                 <div class="col-sm-12 col-lg-12">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.skills') </label></div>
                         <div class="col-sm-12 @if($errors->has('skills')) has-error @endif">
                             {!! Form::textarea('skills', null, array('placeholder' => '','class' => 'form-control','rows' => 2)) !!}
                         </div>
                     </div>
                 </div>
            </div>
            <div class="col-sm-12 col-lg-12">
                 <div class="form-group row">
                     <label for="inputExperience" class="col-sm-1 col-form-label">@lang('message.attachment_file')</label>
                     <div class="col-sm-11">
                         <label for="exampleInputFile">File input</label>
                         <input type="file" id="exampleInputFile" name="file">
                     </div>
                 </div>
            </div>

             <div class="row reason" style="display: none">
                 <div class="col-sm-12 col-lg-12">
                     <div class="form-group row">
                         <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.reason') </label></div>
                         <div class="col-sm-12 @if($errors->has('reason')) has-error @endif">
                             {!! Form::textarea('reason', null, array('placeholder' => '','class' => 'form-control','rows' => 2)) !!}
                         </div>
                     </div>
                 </div>
             </div>


         </div>



            <h4 class="mt-3">​បង្កើតអ្នកធានាសម្រាប់បុគ្គលិក</h4> 
            </br>
            </br>
            </br>
            </br>
            <div class="row gy-4">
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