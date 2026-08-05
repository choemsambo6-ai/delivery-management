@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
@section('content')
<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
               
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i>កក់កញ្ចប់ឥវ៉ាន់
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
</section>
<section class="content" id="app">
    <form method="post" action="{{url('delivery/store_scan_qrcode')}}"  enctype="multipart/form-data"  @keydown.enter.prevent>
        {{csrf_field()}}
        <div class="card card-bordered card-preview">
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="client_id" class="control-label">
                                ឈ្មោះហាង (អតិថិជន) <span style="color:red">*</span>
                            </label>

                            <v-select
                            label="names"
                            :options="clients"
                            :reduce="client => client.id"
                            v-on:input="clientChanged"
                            v-model="client_id"
                            >
                                <template #search="{ attributes, events }">
                                    <input
                                        autocomplete="off"
                                        class="vs__search  @error('client_id') is-invalid @enderror"
                                        v-bind="attributes"
                                        v-bind:required="!client_id"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="client_id" v-model="client_id">
                            @error('client_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                            <label for="pickup_id" class="control-label">
                                ឈ្មោះអ្នក(pickup) <span style="color:red"></span>
                            </label>
                            <v-select
                            label="full_name"
                            :options="users"
                            :reduce="user => user.id"
                            v-model="pickup_id"
                            >
                                <template #search="{ attributes, events }">
                                    <input
                                        autocomplete="off"
                                        class="vs__search  @error('pickup_id') is-invalid @enderror"
                                        v-bind="attributes"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="pickup_id" v-model="pickup_id">
                            @error('pickup_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12" v-if="client_id">
                        <label for="">វាយលេខqr/ ស្កែនលេខqr</label>
                        <input type="text" ref="barcodeInput" id="lims_productcodeSearch" placeholder="Search Product Name / Barcode" class="form-control form-control-sm lims_productcodeSearch"
                        @keyup.enter.prevent="add_rows"
                        v-model="productCode"
                        >
                    </div>
                    <hr>
                    <br><br><br> 
                    <table style="width:100%;" v-if="client_id">
                        <thead>
                            <tr>
                                <th rowspan="2" ></th>
                                
                                <th rowspan="2" style="text-align:center;border: 1px solid gray;" >លេខqr<span style="color:red">*</span></th>
                                <th rowspan="2" style="text-align:left;border: 1px solid gray;">ទីតាំង<span style="color:red">*</span></th>
                                <th rowspan="2" style="text-align:left;border: 1px solid gray;">លេខអ្នកទទួល<span style="color:red">*</span></th>
                                <th style="text-align:left;border: 1px solid gray;" colspan="2">តម្លៃ<span style="color:red">*</span></th> 
                                <th colspan="2" style="text-align:left;border: 1px solid gray;">សេវាដឹក<span style="color:red">*</span></th>
                                <th colspan="2" style="text-align:left;border: 1px solid gray;">សេវាខេត្ត<span style="color:red">*</span></th>
                                <th rowspan="2" style="text-align:center;border: 1px solid gray;">សកម្មភាព</th>
                            </tr>
                            <tr>
                                <th style="border: 1px solid gray; ">USD</th>
                                <th style="border: 1px solid gray;">KHR</th>
                                <th style="border: 1px solid gray; ">USD</th>
                                <th style="border: 1px solid gray;">KHR</th>
                                <th style="border: 1px solid gray; ">USD</th>
                                <th style="border: 1px solid gray;">KHR</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <tr v-for="(content, index) in tableRows" :key="index">
                                <td></td>
                                <td style="width:20%; vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text"  style="width:120px;"
                                            v-model="qrcode[index]" 
                                            name="qrcode[]" 
                                            class="form-control " 
                                            readonly> 
                                    </div>
                                </td>
                                <td style="width:20%;">
                                    <div class="form-group">
                                        <v-select
                                            :options="zone"
                                            label="name"
                                            :reduce="zone => zone.id"
                                            v-model="zone_id[index]"
                                            :select-on-tab="true"
                                            :multiple="false"  style="width: 200px;"
                                        >
                                            <template #search="{ attributes, events }">
                                                <input
                                                    class="vs__search"
                                                    ref="firstInput"
                                                    :class="{ 'is-invalid': errors[`zone_id.${index}`] }"
                                                    v-bind="attributes"
                                                    :required="!zone_id[index]"
                                                    v-on="events"
                                                    @blur="handleTokenize(events,index)"
                                                    v-model="searchText[index]"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden"  :name="'zone_id[' + index + ']'" v-model="zone_id[index]" >
                                        <span v-if="errors[`zone_id.${index}`]" class="invalid-feedback d-block">
                                            <strong>@{{ errors[`zone_id.${index}`][0] }}</strong>
                                        </span>
                                    </div>
                                </td>
                                <td style="width:20%;vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text" name="destination_phone[]" v-model="destination_phone[index]"
                                            id="destination_phone" style="width: 130px;"
                                            class="form-control numeric @error('destination_phone') is-invalid @enderror" step='any' required>
                                        @error('amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </td>
                                {{-- <td style="width:15%;vertical-align: middle;">
                                    <div class="form-group">
                                        @if(Auth::user()->allow_backdate==1)
                                            <flat-pickr
                                                v-model="submitted_on_date[index]"
                                                class="form-control form-control-sm @error('date') is-invalid @enderror"
                                                :config="{
                                                    enableTime: true,
                                                    noCalendar: false,
                                                    dateFormat: 'Y-m-d h:i K', 
                                                    time_24hr: false,          
                                                    defaultDate: new Date()    
                                                }"
                                                name="submitted_on_date[]"
                                                required>
                                            </flat-pickr>
                                        @else
                                            <flat-pickr
                                                    v-model="submitted_on_date[index]"
                                                    class="form-control-sm @error('date') is-invalid @enderror"
                                                    :config="{
                                                        enableTime: true,
                                                        noCalendar: false,
                                                        dateFormat: 'Y-m-d h:i K',
                                                        time_24hr: false,
                                                        defaultDate: new Date(),   // 👈 sets current date & time
                                                        maxDate: 'today',
                                                        minDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1)
                                                    }"
                                                    name="submitted_on_date[]"
                                                    required
                                                />
                                            </flat-pickr>
                                        @endif

                                        @error('submitted_on_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </td> --}}
                                <td style="vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="cod_amount[]" v-model="cod_amount[index]"
                                                id="cod_amount" style="width: 90px;"
                                                class="form-control  numeric @error('cod_amount') is-invalid @enderror" step='any' required
                                                @keyup.enter.prevent="addTableRow"
                                                @input="convertKhmerToEnglish(index)"
                                                >
                                            @error('cod_amount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                 <td style="width:15%;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="cod_amountkhr[]" v-model="cod_amountkhr[index]"
                                                id="cod_amountkhr" style="width: 120px;"
                                                class="form-control  numeric @error('cod_amountkhr') is-invalid @enderror" step='any' required
                                                @keyup.enter.prevent="addTableRow"
                                                @input="convertKhmer(index)"
                                                >
                                            @error('amount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                
                                <td style="width: 90px;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="service_fee[]" v-model="service_fee[index]"
                                                id="service_fee" style="width: 90px;"
                                                min="0"
                                                class="form-control  numeric @error('service_fee') is-invalid @enderror" step='any' required
                                                @input="convertKhmerToEnglishFee(index)">
                                            @error('service_fee')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                <td style="vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="service_feekhr[]" v-model="service_feekhr[index]"
                                                id="service_feekhr" style="width: 120px;"
                                                min="0"
                                                class="form-control  numeric @error('service_feekhr') is-invalid @enderror" step='any' required
                                                 @input="convertKhmerToEnglishFeeKHR(index)">
                                            @error('service_feekhr')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                <td style="width: 90px;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="service_feecar[]" v-model="service_feecar[index]"
                                                id="service_feecar" style="width: 90px;"
                                                min="0"
                                                class="form-control  numeric @error('service_feecar') is-invalid @enderror" step='any'
                                                 @input="convertKhmerToEnglishFeeCar(index)">
                                            @error('service_feecar')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                <td style="vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="service_feecar_khr[]" v-model="service_feecar_khr[index]"
                                                id="service_feecar_khr"
                                                min="0" style="width: 120px;"
                                                class="form-control  numeric @error('service_feecar_khr') is-invalid @enderror" step='any'
                                                @input="convertKhmerToEnglishFeeCarKHR(index)">
                                            @error('service_feecar_khr')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                               
                                {{-- <td style="width:15%;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="zone_name[]" v-model="zone_name[index]"
                                                id="zone_name"
                                                class="form-control form-control-sm  @error('zone_name') is-invalid @enderror" step='any' required>
                                            @error('amount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td> --}}
                                {{-- <td style="width:10%;vertical-align: middle;" v-if="service_type != deposit_for_goods"> 
                                    <div class="form-group">
                                        <v-select label="name_zone_type" :options="zone_type"
                                                :reduce="zone_type => zone_type.id"
                                                v-model="zone_type_id[index]"
                                                :clearable="false"
                                                :disabled="service_type[index] === 'deposit_for_goods'"
                                                >
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('zone_type_id') is-invalid @enderror"
                                                        :required="!zone_type_id"                                           
                                                        v-bind="attributes"
                                                        v-on="events"  
                                                        
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="zone_type_id[]"
                                            v-model="zone_type_id[index]">
                                        @error('zone_type_id')
                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                        @enderror
                                    </div>
                                </td> --}}
                                {{-- <td style="width:10%;">
                                        <div class="form-group">
                                            <select name="service_type[]" 
                                                    v-model="service_type[index]" 
                                                    class="form-control form-control-sm @error('service_type') is-invalid @enderror" 
                                                    required
                                                    @change="onServiceTypeChange(index)"
                                                    >
                                                <option value="standard">Standard</option>
                                                <option value="express">Express</option>
                                                <option value="deposit_for_goods">ក្រុមហ៊ុនបញ្ញើរ</option>
                                            </select>
                                            @error('service_type')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                </td> --}}
                                <td style="width:15%; display:none" > 
                                    <div class="form-group">
                                        <v-select label="full_name" :options="users"
                                            :reduce="user => user.id"
                                            name="pickup_by_id[]"
                                            v-model="pickup_by_id[index]"                                                                                                            
                                            >
                                            <template #search="{attributes, events}">
                                                <input
                                                    autocomplete="off"
                                                    id="pickup_by_id"
                                                    class="vs__search @error('pickup_by_id') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    v-bind:required="!pickup_by_id"
                                                    v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="pickup_by_id[]"
                                        v-model="pickup_by_id">
                                        @error('pickup_by_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </td> 
                                <td style="width:15%; display:none"> 
                                        <div class="form-group">
                                            <v-select label="full_name" :options="users"
                                                :reduce="user => user.id"
                                                name="delivery_officer_id[]"
                                                v-model="delivery_officer_id[index]" 
                                                >
                                                <template #search="{attributes, events}">
                                                    <input
                                                            autocomplete="off"
                                                            class="vs__search @error('delivery_officer_id') is-invalid @enderror"
                                                            :required="!delivery_officer_id"                                           
                                                            v-bind="attributes"
                                                            v-on="events"                                           
                                                    />
                                                </template>
                                            </v-select>
                                            <input type="hidden" name="delivery_officer_id[]"
                                            v-model="delivery_officer_id[index]">
                                            @error('delivery_officer_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                </td> 
                                {{-- <td style="width:3%; vertical-align: middle; display:none" class="p-0">
                                        <div 
                                            class="border rounded d-flex align-items-center justify-content-center" 
                                            style="width:50px; height:30px; cursor:pointer; overflow:hidden; margin-top:-15px"
                                            data-toggle="modal" 
                                            data-target="#gallaryModal"
                                            @click="currentRowIndex = index">
                                            <img v-if="gallary[index] && gallary[index].length" 
                                                :src="gallary[index][0].url" 
                                                class="img-fluid" 
                                                style="max-height:100%;">
                                            <span v-else class="text-muted">click</span>
                                        </div>
                                        <!-- hidden input (real file field for Laravel) -->
                                        <input 
                                            type="file" multiple accept="image/*" 
                                            :name="'gallary['+ index +'][]'" 
                                            :ref="'fileInput'+index" style="display:none" @change="handleFiles($event, index)">
                                </td> --}}
                               
                                <td style="white-space: nowrap;vertical-align: middle;">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                            <a class="d-none" v-if="index === tableRows.length - 1" href="#" class="btn btn-primary btn-sm" @click.prevent="addTableRow" @keyup.enter="addTableRow()">
                                                <i class="fas fa-plus"></i> 
                                            </a>
                                            <a  href="#" class="btn btn-danger btn-sm" @click="deleteRow(index, content)">
                                                <i class="far fa-trash-alt"></i>
                                            </a>
                                            </div>
                                        </div>
                                </td> 
                                {{-- <td style="">
                                        <div class="row" style="text-align:center">
                                            <div class="form-group" style="text-align:center">                                        
                                            
                                            </div>
                                        </div>
                                </td> --}}
                            </tr>
                            
                        </tbody>
                        <div class="modal fade" id="gallaryModal" tabindex="-1" aria-labelledby="gallaryModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">បញ្ចូលរូបភាព</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>

                                <div class="modal-body">
                                    <!-- Button trigger -->
                                    <button type="button" class="btn btn-primary mb-3" @click="triggerFile(currentRowIndex)">
                                    ជ្រើសរូបភាព
                                    </button>

                                    <!-- Drag & Drop / Paste Zone -->
                                    <div class="drop-zone border border-primary rounded p-3 mb-3 text-center"
                                        @dragover.prevent="onDragOver"
                                        @dragleave="onDragLeave"
                                        @drop.prevent="onDrop(currentRowIndex, $event)"
                                        @paste="onPaste(currentRowIndex, $event)">
                                    <p class="mb-0">Drag & Drop or Paste Images/Files Here</p>
                                    </div>

                                    <!-- Preview -->
                                    <div class="d-flex flex-wrap gap-2">
                                    <div v-for="(img, i) in gallary[currentRowIndex] || []" 
                                        :key="i"
                                        class="position-relative m-1"
                                        style="width:100px; height:100px;">
                                        <img :src="img.url" class="img-thumbnail" style="width:100%; height:100%; object-fit:cover;">
                                        <button type="button"
                                                class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0 px-1"
                                                @click="removeGallary(currentRowIndex, i)">×</button>
                                    </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">បិទ</button>
                                    <button type="button" class="btn btn-success" data-dismiss="modal">យល់ព្រម</button>
                                </div>
                                </div>
                            </div>
                        </div>
                    </table>
                </div>
            </div>
            <div class="card-footer border-top ">
                <button type="submit" @click="is_loads(true)"
                        class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
            </div>
        </div>
    </form>
</section>
@endsection
@section('styles')
    <style>
        /* Make small version of vue-select */
        .v-select-sm {
        font-size: 12px;
        min-height: 30px;
        line-height: 1.2;
        }

        .v-select-sm .vs__dropdown-toggle {
        padding: 2px 6px;
        min-height: 28px;
        }

        .v-select-sm .vs__selected-options {
        padding: 0 2px;
        }

        .v-select-sm .vs__search {
        font-size: 12px;
        padding: 2px 4px;
        height: 24px;
        }

        .v-select-sm .vs__clear,
        .v-select-sm .vs__open-indicator {
        padding: 2px;
        }

        /* Optional: Laravel invalid field style */
        .is-invalid {
        border-color: #dc3545 !important;
        }
        .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 11px;
        }
        
        .sidebar-menu .nav-link {
            color: #333;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .sidebar-menu .nav-link:hover {
            background-color: #f0f0f0;
            text-decoration: none;
        }

        .sidebar-menu .nav-link.active {
            background-color: #007bff;
            color: #fff !important;
            font-weight: bold;
        }
        #td-description{
            width: 60px !important;
        }
    </style>
@endsection
@section('scripts')
   <script>
    var isFormDirty = false;

    // Mark form as dirty on input or change
    $('#myForm input, #myForm textarea').on('input change', function() {
      isFormDirty = true;
    });

    // On form submit, reset the dirty flag
    $('#myForm').on('submit', function() {
      isFormDirty = false;
    });

    // Before unload event to show confirmation dialog if form is dirty
    $(window).on('beforeunload', function(e) {
      if (isFormDirty) {
        // Most browsers ignore custom message but it's required to set returnValue
        e.preventDefault();
        e.returnValue = '';
        return 'You have unsaved changes. Are you sure you want to leave?';
      }
    });
  </script>
    <script>
    
       var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                client_id: "{{old('client_id')}}",
                pickup_id:"{{old('pickup_id')}}",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                zone: zone,
                zone_type:zone_type,
                users: users,
                productCode: '',      // v-model equivalent buffer
                scanBuffer: '',    
                errorMessage: '',   // temporary buffer for auto-detect
                scanTimeout: null,
                selectedClientFee: 0,
                selectedClientFeekhr: 0,
                clients: clients,
                tableRows:[],
                zone_id:[],
                zone_type_id:[],
                gallary: [[]],
                currentRowIndex:null,
                pickup_by_id:[],
                delivery_officer_id:[],
                destination_phone:[],
                zone_name:[],
                qrcode:[],
                currency_id:[1],
                cod_amount:[],
                cod_amountkhr:[],
                service_type:[],
                service_fee:[],
                service_fees:0,
                service_feekhr:[],
                service_feecar:[],
                service_feecar_khr:[],
                
                submitted_on_date:[],
                description:[],
                total_qty_dr:[],
                total_qty_cr:[],
                counter: 0, 
                errors: {},
                is_load: false,
                searchText: [],
            },
            methods: {
            add_rows(event) {
                if (this.productCode != "") {
                    this.productCode = this.productCode.trim(); // remove spaces/newlines
                    axios.get('get_qrcode/' + this.productCode)
                    .then((response) => {
                        if (response.data.numberqrcode == '0') {
                            alert('QrCode is required');
                            this.productCode = '';
                            this.$refs.barcodeInput.value = '';
                            this.$refs.barcodeInput.focus();
                        return;
                        }
                     axios.get('checking_qrcode/' + this.productCode)
                    .then((response) => {
                        if (response.data.numberqrcode == '0') {
                            alert('កូដមួយនេះបាន ប្រើប្រាស់រួចរាល់ហើយ');
                            this.productCode = '';
                            this.$refs.barcodeInput.value = '';
                            this.$refs.barcodeInput.focus();
                        return;
                        }
                        
                        //  Check for duplicate AFTER backend validation
                        const cleanCode = this.productCode.trim().toLowerCase();
                        const existingCodes = this.qrcode.map(code => code.toString().trim().toLowerCase());
                        if (existingCodes.includes(cleanCode)) {
                                alert('⚠️ This QR code already exists in the list!');
                                this.productCode = '';
                                this.$refs.barcodeInput.value = '';
                                this.$refs.barcodeInput.focus();
                        return;
                        }
                        // Add new row only if not duplicate
                        this.addTableRow(this.productCode, true);
                            this.productCode = '';
                            this.$refs.barcodeInput.value = '';
                            this.$refs.barcodeInput.focus();
                    })
                    .catch((error) => {
                        console.error('Error getting QR code:', error);
                    });
                })
            }
                },

                remove_charge(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_charges.splice(id, 1);
                    //charges.push(original_charges[id]);
                },
                convertKhmerToEnglish(index) {
                    if (!this.cod_amount[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.cod_amount[index] = this.cod_amount[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.cod_amount[index] = this.cod_amount[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.cod_amount[index] = this.cod_amount[index].replace(/ុំ/g, '.');
                },
                convertKhmer(index) {
                    if (!this.cod_amountkhr[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.cod_amountkhr[index] = this.cod_amountkhr[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.cod_amountkhr[index] = this.cod_amountkhr[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.cod_amountkhr[index] = this.cod_amountkhr[index].replace(/ុំ/g, '.');
                },

                convertKhmerToEnglishFee(index) {
                    if (!this.service_fee[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.service_fee[index] = this.service_fee[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.service_fee[index] = this.service_fee[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.service_fee[index] = this.service_fee[index].replace(/ុំ/g, '.');
                },
                convertKhmerToEnglishFeeKHR(index) {
                    if (!this.service_feekhr[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.service_feekhr[index] = this.service_feekhr[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.service_feekhr[index] = this.service_feekhr[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.service_feekhr[index] = this.service_feekhr[index].replace(/ុំ/g, '.');
                },

                 convertKhmerToEnglishFeeCar(index) {
                    if (!this.service_feecar[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.service_feecar[index] = this.service_feecar[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.service_feecar[index] = this.service_feecar[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.service_feecar[index] = this.service_feecar[index].replace(/ុំ/g, '.');
                },
                convertKhmerToEnglishFeeCarKHR(index) {
                    if (!this.service_feecar_khr[index]) return;
                    const khmerNumbers = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
                    const replacements = {
                        ',': '.',    // replace comma with dot
                        'ុំ': '.',    // replace Khmer word with dot
                        '។': '.'    // replace Khmer full stop with dot
                    };
                    this.service_feecar_khr[index] = this.service_feecar_khr[index].split('').map(char => {
                        // Convert Khmer digits
                        let numIndex = khmerNumbers.indexOf(char);
                        if (numIndex !== -1) return numIndex;
                        // Convert specific characters/words
                        if (replacements[char]) return replacements[char];
                        // Keep other characters as is
                        return char;
                    }).join('');

                    this.service_feecar_khr[index] = this.service_feecar_khr[index].replace(/[\u1780-\u17FF]+/g, '');
                    // Additionally, handle replacing "ុំ" if it appears as substring
                    this.service_feecar_khr[index] = this.service_feecar_khr[index].replace(/ុំ/g, '.');
                },
                
                addTableRow(code = '') {
                    
                        if (!code) return;

                    // current index is the end of the array
                    const index = this.tableRows.length;

                    // add new row
                    this.tableRows.push({});

                    // store the barcode/number
                    this.$set(this.qrcode, index, code);

                    // clear input for next scan
                    this.productCode = '';

                    // focus back
                    this.$nextTick(() => {
                        this.$refs.barcodeInput.focus();
                        });
                },
                // Called on every key typed in the barcode input
                onBarcodeInput(e) {
                    clearTimeout(this.scanTimeout);
                    this.scanBuffer = e.target.value;

                    // wait 100ms to detect end of barcode input
                    this.scanTimeout = setTimeout(() => {
                        if (this.scanBuffer.length > 3) {
                            this.handleScan(this.scanBuffer);
                        }
                    }, 100);
                },
                // Handle completed barcode scan
                handleScan(code) {
                    if (!code) return;

                    // Add new row and focus input inside the row
                      this.addTableRow(String(code));

                    // Clear input buffer & DOM element
                    this.productCode = '';
                    this.scanBuffer = '';
                    this.$nextTick(() => {
                        this.$refs.barcodeInput.value = '';
                        this.$refs.barcodeInput.focus();
                    });
                },
                triggerFile(index) {
                    this.$refs['fileInput' + index][0].click();
                    },

                handleFiles(event, index) {
                const files = Array.from(event.target.files);
                if (!this.gallary[index]) this.gallary[index] = [];

                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = e => {
                    this.gallary[index].push({ file, url: e.target.result });
                    };
                    reader.readAsDataURL(file);
                });
                },

                async onDrop(index, event) {
                const items = event.dataTransfer.items;
                const files = [];

                for (const item of items) {
                    if (item.kind === 'file') {
                    const file = item.getAsFile();
                    files.push(file);
                    }
                }

                this.addDroppedFiles(index, files);
                },

                async onPaste(index, event) {
                const items = event.clipboardData.items;
                const files = [];

                for (const item of items) {
                    if (item.type.startsWith('image/')) {
                    const file = item.getAsFile();
                    files.push(file);
                    }
                }

                this.addDroppedFiles(index, files);
                },

                addDroppedFiles(index, files) {
                if (!this.gallary[index]) this.gallary[index] = [];

                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = e => {
                    this.gallary[index].push({ file, url: e.target.result });
                    };
                    reader.readAsDataURL(file);
                });

                // ✅ Update hidden input for Laravel upload
                const input = this.$refs['fileInput' + index][0];
                const dataTransfer = new DataTransfer();
                files.forEach(f => dataTransfer.items.add(f));
                input.files = dataTransfer.files;
                },

                removeGallary(rowIndex, imgIndex) {
                this.gallary[rowIndex].splice(imgIndex, 1);
                },

                onDragOver(e) {
                e.currentTarget.classList.add('bg-light');
                },
                onDragLeave(e) {
                e.currentTarget.classList.remove('bg-light');
                },
  
                onFocus(event, vm) { // `vm` is the vue‑select instance
                    const s = this.$refs.barcodeInput;
                     $("#is_show").hide();       
                     $("#is_close").show();   
                    // wait for dropdown to open and filteredOptions to be available
                    this.$nextTick(() => {
                        if (s.filteredOptions.length > 0) {
                            // highlight the first (filtered) option
                            s.typeAheadPointer = 0;
                            
                            // optionally immediately select it
                            // s.typeAheadSelect();

                            // If you only want Tab to confirm, comment out s.typeAheadSelect()
                        }
                    });
                },
                addTableRow(code = '', focus = true) {
                const index = this.tableRows.length; // Always get correct index
                this.tableRows.push({});
                this.$set(this.qrcode, index, code || '');
                this.$set(this.delivery_officer_id, index, '');
                this.$set(this.pickup_by_id, index, '');
                this.$set(this.destination_phone, index, '');
                this.$set(this.zone_id, index, '');
                this.$set(this.currency_id, index, 1);
                this.$set(this.cod_amount, index, 0);
                this.$set(this.cod_amountkhr, index, 0);
                this.$set(this.description, index, '');
                const fee = this.selectedClientFee ?? 0;
                const feekhr = this.selectedClientFeekhr ?? 0;
                this.$set(this.service_fee, index, fee);
                this.$set(this.service_feekhr, index,feekhr);
                this.$set(this.service_feecar, index, 0);
                this.$set(this.service_feecar_khr, index,0);
                
                

                
                },


                deleteRow(index, invoice_product) {
                    this.tableRows.splice(index, 1);
                    this.zone_id.splice(index, 1);
                    this.pickup_by_id.splice(index, 1);
                    this.delivery_officer_id.splice(index, 1);
                    this.destination_phone.splice(index, 1);
                    this.currency_id.splice(index, 1);
                    this.cod_amount.splice(index, 1);
                    this.cod_amountkhr.splice(index, 1);
                    this.description.splice(index, 1);
                    this.qrcode.splice(index, 1);
                    this.service_fee.splice(index, 1);
                    this.service_feekhr.splice(index, 1);
                    this.service_feecar.splice(index, 1);
                    this.service_feecar_khr.splice(index, 1);
                    
                    // var idx = this.tableRows.indexOf(invoice_product);
                    // console.log(idx, index);
                    // if (idx > -1) {
                    //     this.tableRows.splice(idx, 1);
                    // }
                },
                    
                is_loads(){
                    this.is_load = true;   
                    $("#is_confrim").hide(); 
                    $("#is_show").show();       
                    $("#is_close").hide();      
                },
                change_client() {
                    if (this.client_id !== "") {
                        axios.get('get_cycle/' + this.client_id)
                            .then((response) => {
                                const fee = response.data.is_fee ?? 0;
                                // Save the client fee for future rows
                                this.selectedClientFee = fee; // ✅ store it permanently
                                // Apply to existing rows
                                this.service_fee = this.tableRows.map(() => fee);
                            })
                            .catch((error) => console.error(error));

                        $("#is_show").hide();
                        $("#is_close").show();
                    }
                },
                change_clientkhr() {
                    if (this.client_id !== "") {
                        axios.get('get_cyclekhr/' + this.client_id)
                            .then((response) => {
                                const feekhr = response.data.is_fee ?? 0;
                               
                                // Save the client fee for future rows
                                this.selectedClientFeekhr = feekhr; // ✅ store it permanently
                                // Apply to existing rows
                                this.service_feekhr = this.tableRows.map(() => feekhr);
                               
                            })
                            .catch((error) => console.error(error));


                        $("#is_show").hide();
                        $("#is_close").show();
                    }
                },
                clientChanged() {
                this.change_client();
                this.change_clientkhr();
            },
                
            // change_client() {
            //         this.service_fee = 0;
            //         if (this.client_id !== "") {
            //             axios.get('get_cycle/' + this.client_id)
            //                 .then((response) => {
            //                  this.service_fee = this.tableRows.map(() => response.data.is_fee);
            //                 //this.service_fee = response.data.is_fee;
            //                 });
            //                  $("#is_show").hide();       
            //                 $("#is_close").show();  
            //         }
                    
            //     },

                handleTokenize(event, index) {
                    const tokens = this.searchText[index];
                    const splitTokens = tokens;
                    const matched = this.zone.find(zone => zone.name === tokens);
                        if(matched) {
                            if (!this.zone_id.includes(matched.id)) {
                                this.zone_id.push(matched.id);
                            }
                        }else{
                            if(this.zone_id[index] > 0){
                                this.searchText[index] = '';
                                this.zone_id.push(matched.id);
                            }else{
                                const newId = `new-${tokens}`;
                                const newZone = { id: newId, name: tokens };
                                this.zone.push(newZone);
                                this.zone_id.push(newId);
                                this.searchText[index] = '';
                                this.zone_id[index] = newId;
                            }
                        }
                        this.searchText[index]='';
                },
                handleInputBlur() {
                    this.handleTokenize(); // trigger tokenizing on blur too
                }
                
            }
            
            
            
        })
                    
    </script>
@endsection
