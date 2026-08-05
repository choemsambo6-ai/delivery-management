@extends('core::layouts.master')
@section('title')
    ស្កេន​ចែកចាយកញ្ចប់ឥវ៉ាន់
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
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i>ស្កេន​ចែកចាយកញ្ចប់ឥវ៉ាន់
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
    <form method="post" action="{{url('delivery/store_scan_assign')}}"  enctype="multipart/form-data"  @keydown.enter.prevent>
        {{csrf_field()}}
        <div class="card card-bordered card-preview">
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="driver_id" class="control-label">
                                ឈ្មោះអ្នកដឹក <span style="color:red">*</span>
                            </label>

                            <v-select
                            label="full_name"
                            :options="users"
                            :reduce="user => user.id"
                            v-model="driver_id"
                            >
                                <template #search="{ attributes, events }">
                                    <input
                                        autocomplete="off"
                                        class="vs__search  @error('driver_id') is-invalid @enderror"
                                        v-bind="attributes"
                                        v-bind:required="!driver_id"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="driver_id" v-model="driver_id">
                            @error('driver_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12" v-if="driver_id">
                        <label for="">វាយលេខqr/ ស្កែនលេខqr</label>
                        <input type="text" ref="barcodeInput" id="lims_productcodeSearch" placeholder="Search Product Name / Barcode" class="form-control form-control-sm lims_productcodeSearch"
                        @keyup.enter.prevent="add_rows"
                        v-model="productCode"
                        >
                    </div>
                </div>
                <hr>
                <div class="card-body p-2 table-responsive">
                    <table style="width:100%;" v-if="driver_id" id="" class="table table-striped table-condensed table-hover">
                        <thead>
                             <tr>  
                                    <th>
                                        <span>{{ trans_choice('core::general.id',1) }}</span>
                                    </th> 
                                    
                                     <th style="white-space: nowrap;">
                                        <span>លេខqr</span>
                                    </th>                     
                                    <th style="white-space: nowrap;">
                                        <span>លេខកូដ</span>
                                    </th>
                                    
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.date',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;width:100px">
                                        <span>{{ trans_choice('client::general.client',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.zone',1) }}</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>លេខទូរស័ព្ទ</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} $</span>
                                    </th>
                                      <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.amount',1) }} ៛</span>
                                    </th>
                                    <th style="white-space: nowrap;">
                                        <span>{{ trans_choice('loan::general.status',1) }}</span>
                                    </th>
                                   
                                </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in items" :key="index">
                                <td><span style="white-space: nowrap;">@{{ index + 1 }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.qrcode_number }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.delivery_number }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.submitted_on_date }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.client }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.zone_name }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.destination_phone }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.cod_usd }}</span></td>
                                <td><span style="white-space: nowrap;">@{{ item.cod_khr }}</span></td>
                                <td><span style="white-space: nowrap;">
                                            <span v-if="item.status == 'Dispatch'" class="badge badge-secondary">{{trans_choice('loan::general.dispatch', 1)}}</span>
                                            <span v-else-if="item.status == 'Booking'" class="badge badge-secondary">{{trans_choice('loan::general.booking', 1)}}</span>
                                            <span v-else-if="item.status == 'PickUp'" class="badge badge-secondary">{{trans_choice('loan::general.pickUp', 1)}}</span>
                                            <span v-else-if="item.status == 'active'" class="badge badge-info">{{trans_choice('loan::general.active', 1)}}</span>
                                            <span v-else-if="item.status == 'Delivery'" class="badge badge-info">{{trans_choice('loan::general.delivery', 1)}}</span>
                                            <span v-else-if="item.status == 'closed'" class="badge badge-danger">{{trans_choice('loan::general.closed', 1)}}</span>
                                            <span v-else-if="item.status == 'Completed'" class="badge badge-success">{{trans_choice('loan::general.completed', 1)}}</span>
                                            <span v-else-if="item.status == 'Cancel'" class="badge badge-warning">{{trans_choice('loan::general.cancel', 1)}}</span>
                                            <span v-else-if="item.status == 'Return'" class="badge badge-warning">{{trans_choice('loan::general.return', 1)}}</span>
                                            <span v-else class="badge badge-light">@{{ item.status }}</span>
                                </span>
                                </td>
                                <td class="text-center">
                                    <span style="white-space: nowrap;">
                                    <button type="button" class="btn btn-danger btn-sm" @click="removeRow(index)">Remove</button>
                                    </span>
                                </td>
                                <input type="hidden" name="delivery_ids[]" :value="item.id">
                            </tr>
                        </tbody>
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
                driver_id: "{{old('driver_id')}}",
                notes: "{{old('notes')}}",
                users: users,
                productCode: '',      
                scanBuffer: '',    
                items: [],
                driver_id: '',
                is_loads: false,
            },
            methods: {

                add_rows() {
                    if (!this.productCode) return;
                    axios.get('delivery_qrcode/' + this.productCode)
                        .then((response) => {
                        const data = response.data;
                        // If not found
                        //console.log('Response data:', data);

                        if (
                        (!data.delivery_number || data.delivery_number === '0') && 
                        (!data.numberqrcode || data.numberqrcode === '0')
                        ) {
                            alert('កូដមិនទាន់ធ្វើការបញ្ចូល');
                            this.productCode = '';
                            this.$refs.barcodeInput.focus();
                            return;
                        }
                    // ✅ Safe duplicate check
                     const normalizeCode = (code) => {
                            return (code || '')
                                .toString()
                                .trim()
                                .toUpperCase()
                                // លុបអក្សរដើម ប៉ុន្តែមិនលុបបើចាប់ផ្តើមដោយ "KMR"
                                .replace(/^(?!KMR)[A-Z]+/, '');
                        };
                         let fieldToCheck = 'qrcode_number'; // default
                                if (/^KMR/i.test(this.productCode)) {
                                    fieldToCheck = 'delivery_number';
                                }
                        // Check for duplicates
                        const exists = this.items.some(item => 
                            normalizeCode(item[fieldToCheck]) === normalizeCode(this.productCode)
                        );
                        if (exists) {
                            alert('⚠️ បានធ្វើការ ស្កេនរួចរាល់ហើយ');
                            this.productCode = '';
                            this.$refs.barcodeInput.focus();
                            return;
                        }
                        // Add row to table
                        this.items.push({
                            id: data.id,
                            qrcode_number: data.numberqrcode,
                            zone_name: data.zone_name || '-',
                            cod: data.cod || 0,
                            cod_usd: data.cod_usd || 0,
                            cod_khr: data.cod_khr || 0,
                            currency_id: data.currency_id || '-',
                            service_fee: data.service_fee || 0,
                            destination_phone: data.destination_phone,
                            delivery_by: data.delivery_by || '-',
                            client: data.client,
                            status: data.status,
                            submitted_on_date: data.submitted_on_date,
                            delivery_number: data.delivery_number
                        });

                        // Reset input
                        this.productCode = '';
                        this.$refs.barcodeInput.focus();
                        })
                       .catch((error) => {
                                console.error('🚨 Error fetching data:', error);
                                // បង្ហាញ error ពី server ដោយលម្អិត
                                if (error.response) {
                                    console.log('🧾 Response Data:', error.response.data);
                                    console.log('📡 Status Code:', error.response.status);
                                    console.log('📩 Headers:', error.response.headers);

                                    alert(`⚠️ Server Error (${error.response.status}): ${error.response.data.message || 'Something went wrong on the server.'}`);
                                } 
                                else if (error.request) {
                                    // បើមាន request ប៉ុន្តែមិនបាន response
                                    console.log('📭 No Response received:', error.request);
                                    alert('⚠️ No response from server. Please check your network connection.');
                                } 
                                else {
                                    // បញ្ហា setup request
                                    console.log('⚙️ Request setup error:', error.message);
                                    alert(`⚙️ Request Error: ${error.message}`);
                                }

                                this.productCode = '';
                                this.$refs.barcodeInput.focus();
                            });
                    },
                    removeRow(index) {
                    this.items.splice(index, 1);
                    },
                    is_loads(){
                    this.is_load = true;     
                    $("#is_confrim").hide(); 
                    $("#is_show").show();       
                    $("#is_close").hide();      
                },
            }
        })
                    
    </script>
@endsection
