@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
<style>
        .isDisabled {
            color: currentColor;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
            pointer-events: none;
        }
        
    </style>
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
                    <table style="width:100%;" v-if="client_id" >
                        <thead>
                            <tr>
                                <th></th>
                                
                                <th style="text-align:left;">លេខqr<span style="color:red">*</span></th>
                                <th style="text-align:left">ទីតាំង<span style="color:red">*</span></th>
                                {{-- <th style="text-align:left;">កាលបរិច្ឆេទ<span style="color:red">*</span></th> --}}
                                <th style="text-align:left">តម្លៃ<span style="color:red">*</span></th> 
                                <th style="text-align:left">រូបិយប័ណ្ណ <span style="color:red">*</span></th> 
                                <th style="text-align:left">សេវាដឹក<span style="color:red">*</span></th>
                                <th style="text-align:left">លេខអ្នកទទួល<span style="color:red">*</span></th>
                                {{-- <th style="text-align:left;">zone<span style="color:red">*</span></th>
                                <th style="text-align:left">សេវាកម្ម</th> --}}
                                {{-- <th style="text-align:left">អ្នក(pickup)</th>
                                <th style="text-align:left">អ្នកដឹក</th> --}}
                                {{-- <th style="text-align:left">រូបភាព</th>     --}}
                                <th style="text-align:left">ចំណាំ</th>  
                                <th style="text-align:center">សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <tr v-for="(content, index) in tableRows" :key="index">
                                <td></td>
                                <td style="width:15%; vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text" 
                                            v-model="qrcode[index]" 
                                            name="qrcode[]" 
                                            class="form-control " 
                                            readonly>
                                    </div>
                                </td>
                                <td style="width:20%;vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text" name="zone_name[]" v-model="zone_name[index]"
                                            id="zone_name"
                                            class="form-control   @error('zone_name') is-invalid @enderror" step='any' required>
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
                                <td style="width:15%;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="number" name="cod_amount[]" v-model="cod_amount[index]"
                                                id="cod_amount"
                                                class="form-control  numeric @error('cod_amount') is-invalid @enderror" step='any' required
                                                @keyup.enter.prevent="addTableRow">
                                            @error('amount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                <td style="width:15%;vertical-align: middle;"> 
                                    <div class="form-group">
                                        <v-select label="name" :options="currencies"
                                                :reduce="currency => currency.id"
                                                v-model="currency_id[index]"
                                                :clearable="false">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('currency_id') is-invalid @enderror"
                                                        :required="!currency_id"                                           
                                                        v-bind="attributes"
                                                        v-on="events"  
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="currency_id[]"
                                            v-model="currency_id[index]">
                                        @error('currency_id')
                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                        @enderror
                                    </div>
                                </td>
                                <td style="width:10%;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="number" name="service_fee[]" v-model="service_fee[index]"
                                                id="service_fee"
                                                min="0"
                                                class="form-control  numeric @error('service_fee') is-invalid @enderror" step='any' required>
                                            @error('service_fee')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                                <td style="width:20%;vertical-align: middle;">
                                        <div class="form-group">
                                            <input type="text" name="destination_phone[]" v-model="destination_phone[index]"
                                                id="destination_phone"
                                                class="form-control numeric @error('destination_phone') is-invalid @enderror" step='any' required>
                                            @error('amount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
                               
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
                                <td style="width:20%;vertical-align: middle;">
                                        <div class="form-group" id="td-description">
                                            <input type="text" name="description[]" v-model="description[index]"
                                            id="description"
                                            class="form-control  numeric @error('description') is-invalid @enderror" step='any'
                                            @keyup.enter.prevent="addTableRow"
                                            rows="1">
                                            @error('description')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                </td>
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
                        class="btn btn-primary @if (Auth()->user()->eod_enable == 1) isDisabled @endif  float-right">{{trans_choice('core::general.save',1)}}</button>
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
                service_type:[],
                service_fee:[],
                service_fees:0,
                submitted_on_date:[],
                description:[],
                total_qty_dr:[],
                total_qty_cr:[],
                counter: 0, 
                errors: {},
                is_load: false,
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
                        
                            if(existingCodes.includes(cleanCode)) {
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
                     });
                }
                },

                remove_charge(event) {
                    var id = event.currentTarget.getAttribute('data-id');
                    this.selected_charges.splice(id, 1);
                    //charges.push(original_charges[id]);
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
                    const s = this.$refs.zoneSelect;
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
                this.$set(this.description, index, '');
                const fee = this.selectedClientFee ?? 0;
                this.$set(this.service_fee, index, fee);

                if (focus) {
                    this.$nextTick(() => {
                    const inputs = this.$refs.firstInput;
                    const el = Array.isArray(inputs)
                        ? inputs[inputs.length - 1]
                        : inputs;
                    el && (el.$el?.focus?.() ?? el.focus?.());
                    });
                }
                },


                deleteRow(index, invoice_product) {
                    this.tableRows.splice(index, 1);
                    this.zone_id.splice(index, 1);
                    this.pickup_by_id.splice(index, 1);
                    this.delivery_officer_id.splice(index, 1);
                    this.destination_phone.splice(index, 1);
                    this.currency_id.splice(index, 1);
                    this.cod_amount.splice(index, 1);
                    this.description.splice(index, 1);
                    this.qrcode.splice(index, 1);
                    this.service_fee.splice(index, 1);
                    
                    
                    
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

               handleTokenize(index) {
                    const text = this.searchText[index] || '';

                    if (!text) return;
                    const tokens = text.split(/[\s,]+/).filter(Boolean);
                    tokens.forEach(token => {
                        const matched = this.zone_list.find(zone => zone.zone_name_kh === token);

                        if (matched) {
                            this.zone_id[index] = matched.id;
                        } else {
                            const newId = `new-${token}`;
                            const newZone = { id: newId, zone_name_kh: token };
                            this.zone_list.push(newZone);
                            this.zone_id[index] = newId;
                        }
                    });
                    this.searchText[index] = ''; // Clear input
                },
                handleInputBlur() {
                    this.handleTokenize(); // trigger tokenizing on blur too
                },
                
            }
            
            
            
        })
                    
    </script>
@endsection
