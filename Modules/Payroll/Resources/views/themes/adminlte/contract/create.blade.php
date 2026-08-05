@extends('core::layouts.master')
@section('title')
Add Contract

@endsection
@section('styles')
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
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បន្ថែមកិច្ចសន្យាថ្មី
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>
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
                        <form method="post" action="{{ url('payroll/contract/save') }}">
                            {{csrf_field()}}
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Cosutmer Info -->
                                    <div>
                                        <div class="row gy-4">
                                            <div class="col-md-3">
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
                                            <div class="col-md-3">
                                                <div class="form-group row">
                                                    <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.contract_type') </label> <span class="text-danger">*</span></div>
                                                    <div class="col-sm-12 @if($errors->has('contract_type')) has-error @endif">
                                                        <select name="contract_type" v-model="contract_type"  class="form-control select2 contract_type" style="width: 100% !important;">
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
                                            <div class="col-md-3">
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
                                            <div class="col-md-3">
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
                                            <div class="col-md-3 transfer_work_to" style="display: none;">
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
                                            <div class="col-md-3 get_work_from" style="display: none;">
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
                                            <div class="col-md-3">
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
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="salary"
                                                        class="control-label">@lang('message.salary')</label><span class="text-danger">*</span>
                                                    <input type="number" name="salary" id="salary" v-model="salary" required
                                                        class="form-control @error('salary') is-invalid @enderror">
                                                    @error('salary')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="gasoline"
                                                        class="control-label">@lang('message.gasoline')</label>
                                                    <input type="number" name="gasoline" id="gasoline" v-model="gasoline"
                                                        class="form-control @error('gasoline') is-invalid @enderror">
                                                    @error('gasoline')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="card"
                                                        class="control-label">@lang('message.card')</label>
                                                    <input type="number" name="card" id="card" v-model="card"
                                                        class="form-control @error('card') is-invalid @enderror">
                                                    @error('card')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row cc">
                                           
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="contract_start_date" class="control-label">@lang('message.contract_start_date')</label><span class="text-danger">*</span>
                                                    <flat-pickr v-model="contract_start_date" class="form-control  @error('contract_start_date') is-invalid @enderror"
                                                        name="contract_start_date" required>
                                                    </flat-pickr>
                                                    @error('contract_start_date')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-3 contract_end_date">
                                                <div class="form-group">
                                                    <label for="contract_end_date" class="control-label">@lang('message.contract_end_date')</label><span class="text-danger">*</span>
                                                    <flat-pickr v-model="contract_end_date" class="form-control contract_end_date @error('contract_end_date') is-invalid @enderror"
                                                        name="contract_end_date" required>
                                                    </flat-pickr>
                                                    @error('contract_end_date')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3 probation_end_date">
                                                <div class="form-group">
                                                    <label for="probation_end_date" class="control-label">@lang('message.probation_end_date')</label>
                                                    <flat-pickr v-model="probation_end_date" class="form-control probation_end_date @error('probation_end_date') is-invalid @enderror"
                                                        name="probation_end_date">
                                                    </flat-pickr>
                                                    @error('probation_end_date')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                                <div class="form-group row">
                                                    <div class="col-sm-12 control-label"><label for="nf-email">@lang('message.pay_tax_by_company')</label> <span class="text-danger">*</span></div>
                                                    <div class="col-sm-12 @if($errors->has('tax')) has-error @endif">
                                                        <input name="tax" type="checkbox" style="margin-top:10px;" value="1"> Check
                                                        @if($errors->first('tax'))
                                                            <span class="text-danger">{{$errors->first('tax')}}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row other">
                                            
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="education"
                                                        class="control-label">@lang('message.education')</label>
                                                    <textarea type="text" name="education" id="education" v-model="education"
                                                            class="form-control @error('education') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('education')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="experience"
                                                        class="control-label">@lang('message.experience')</label>
                                                    <textarea type="text" name="experience" id="experience" v-model="experience"
                                                            class="form-control @error('experience') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('experience')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="skills"
                                                        class="control-label">@lang('message.skills')</label>
                                                    <textarea type="text" name="skills" id="skills" v-model="skills"
                                                            class="form-control @error('skills') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('skills')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                           
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group row">
                                                <label for="inputExperience" class="col-sm-1 col-form-label">@lang('message.attachment_file')</label>
                                                <div class="col-sm-11">
                                                    <label for="exampleInputFile">File input</label>
                                                    <input type="file" id="exampleInputFile" name="file">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row reason" style="display: none">
                                            
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="reason"
                                                        class="control-label">@lang('message.reason')</label>
                                                    <textarea type="text" name="reason" id="reason" v-model="reason"
                                                            class="form-control @error('reason') is-invalid @enderror"
                                                            rows="3"></textarea>
                                                    @error('reason')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                           
                                        </div>
                                        
                                    </div>
                                </div>
                                    <div class="card-footer text-right">
                                        <button class="btn btn-md btn-primary btn-square" type="submit"> @lang('message.save')</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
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
                co_country_id: "{{old('co_country_id')}}",
                co_title_id: "{{old('co_title_id')}}",
                co_profession_id: "{{old('co_profession_id')}}",
                co_first_name: "{{old('co_first_name')}}",
                co_last_name: "{{old('co_last_name')}}",
                co_mobile: "{{old('co_mobile')}}",
                // co_dob: "{{old('co_dob')}}",
                co_email: "{{old('co_email')}}",
                co_gender: "{{old('co_gender')}}",
                co_notes: "{{old('co_notes')}}",
                co_address: "{{old('co_address')}}",
                co_photo: "{{old('co_photo')}}",
                co_province_id: parseInt("{{old('co_province_id')}}"),
                co_district_id: "{{old('co_district_id')}}",
                co_commune_id: "{{old('co_commune_id')}}",
                co_village_id: "{{old('co_village_id')}}",
                co_client_identification_type_id: parseInt("{{old('co_client_identification_type_id')}}"),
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
                        axios.get('get_co_district/'+this.co_province_id)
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
                        axios.get('get_co_commune/'+this.co_district_id)
                     .then((response)=>{
                       this.co_commune_id = '';
                       this.co_village_id = '';
                       this.co_commune = response.data;
                     })
                    }
                },
                co_change_commune() {
                    if (this.co_commune_id != "") {
                        axios.get('get_co_village/'+this.co_commune_id)
                     .then((response)=>{
                       this.co_village_id = '';
                       this.co_village = response.data;
                     })
                    }
                },          
            }
        })

         $('.contract_type').change(function () {
             var type = $(this).val();
            if(type == 19) {
                $('.salary_block').show(); 
                $('.cc').show(); 
                $('.other').show();
                $('.transfer_work_to').hide(); 
                $('.get_work_from').hide(); 
                $('.reason').hide(); 
            }else if(type == 20 || type == 21){
                $('.salary_block').hide(); 
                $('.cc').hide(); 
                $('.other').hide();
                $('.transfer_work_to').show(); 
                $('.get_work_from').hide(); 
                $('.reason').show(); 
            }else if(type == 22 || type == 23){
                $('.salary_block').show(); 
                $('.cc').hide(); 
                $('.other').hide();
                $('.transfer_work_to').show();
                $('.get_work_from').hide(); 
                $('.reason').show(); 
            } else if(type == 25){
                $('.contract_end_date').hide();
                $('.probation_end_date').hide();
                
            } else {
                $('.salary_block').hide(); 
                $('.transfer_work_to').show();
                $('.get_work_from').hide(); 
                $('.cc').hide(); 
                $('.other').hide();
                $('.reason').show(); 
            } 
         });

        $('.select2').select2();
        $('.province').change(function () {
            var province = $(this).val().replace(/[^0-9]/gi, '');
            $.ajax({
                type: 'GET',
                url: "{{ route('pt.getDistrict') }}",
                data: {'province': province},
                beforeSend: function(){
                    $("#loading").fadeIn();
                },
                success: function (data) {
                    // console.log(data);
                    $('.district').empty();
                    $('.commune').empty();
                    $('.village').empty();
                   // $('.district').append('<option value="0" selected>__please select District__</option>');
                    var selOpts = '';
                     $.each(data, function(k, v) {
                        selOpts += "<option value='"+v.district_id+"'>"+v.name+"</option>";
                    });
                    $('.district').html(selOpts);
                    $('.district').val(null).trigger('change');
                    $('.commune').val(null).trigger('change');
                    $('.village').val(null).trigger('change');
                },
                complete: function(){
                    $("#loading").fadeOut(100);
                },
                error: function (report){
                    console.log(report);
                }
            });
        });

        $('.district').change(function () {
            var district = $(this).val().replace(/[^0-9]/gi, '');
            $.ajax({
                type: 'GET',
                url: "{{ route('pt.getCommune') }}",
                data: {'district': district},
                beforeSend: function(){
                    $("#loading").fadeIn();
                },
                success: function (data) {
                    // console.log(data);
                    $('.commune').empty();
                    $('.village').empty();
                    var selOpts = '';
                     $.each(data, function(k, v) {
                        selOpts += "<option value='"+v.commune_id+"'>"+v.name+"</option>";
                    });
                    $('.commune').html(selOpts);
                    $('.commune').val(null).trigger('change');
                    $('.village').val(null).trigger('change');
                },
                complete: function(){
                    $("#loading").fadeOut(100);
                },
                error: function (report){
                    console.log(report);
                }
            });
        });
        $('.commune').change(function () {
            var commune = $(this).val().replace(/[^0-9]/gi, '');
            $.ajax({
                type: 'GET',
                url: "{{ route('pt.getVillage') }}",
                data: {'commune': commune},
                beforeSend: function(){
                    $("#loading").fadeIn();
                },
                success: function (data) {
                    // console.log(data);
                    var selOpts = '';
                     $.each(data, function(k, v) {
                        selOpts += "<option value='"+v.village_id+"'>"+v.name+"</option>";
                    });
                    $('.village').html(selOpts);
                    $('.village').val(null).trigger('change');
                },
                complete: function(){
                    $("#loading").fadeOut(100);
                },
                error: function (report){
                    console.log(report);
                }
            });
        });

    </script>
@endsection
