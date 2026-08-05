@extends('core::layouts.master')
@section('title')
    {{ trans_choice('delivery::general.entry_data',1) }} 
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
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> {{ trans_choice('delivery::general.entry_data',1) }} 
                            {{-- <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a> --}}
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('delivery/store_data_item')}}" @keydown.enter.prevent>
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="client_id"
                                       class="control-label">{{ trans_choice('delivery::general.customer',1) }} <span style="color:red">*</span></label>
                                <v-select label="names" :options="clients"
                                          :reduce="client => client.id"
                                          v-on:input="change_client"
                                          v-model="client_id" required
                                          
                                          >
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('client_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!client_id"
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date"
                                       class="control-label">{{ trans_choice('delivery::general.enty_date',1) }}</label>
                                       @if(Auth::user()->allow_backdate==1)
                                       <flat-pickr
                                                v-model="date"
                                                class="form-control  @error('date') is-invalid @enderror"
                                                name="date" required>
                                        </flat-pickr>
                                       @else
                                       <flat-pickr
                                            v-model="date"
                                            class="form-control  @error('date') is-invalid @enderror"
                                            :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"
                                            name="date" required>
                                        </flat-pickr>
                                       @endif
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>  
                      
                        <div class="col-md-3">
                            <label for="client_id" class="control-label">{{ trans_choice('delivery::general.service_fee',1) }} <span style="color:red">*</span></label>
                                <div class="form-group">
                                    <input type="number" name="service_fee" v-model="service_fee"
                                        id="service_fee"
                                        class="form-control numeric @error('service_fee') is-invalid @enderror" step='any' required readonly>
                                    @error('service_fee')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                           
                        </div>
                        <div class="col-md-3 d-none">
                            <label  class="control-label">{{ trans_choice('delivery::general.service_fee',1) }} <span style="color:red">*</span></label>
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="service_fee_type_shop"  id="inlineRadio1" value="fee_shop" checked> ពីហាង
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="service_fee_type_client" id="inlineRadio2" value="fee_client"> ពីភ្ងៀវ
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label  class="control-label">Type Entry Data <span style="color:red">*</span></label>
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="service_fee_type"  v-model="service_fee_type" id="inlineRadio1" value="by_zone"> By Zone
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="service_fee_type" v-model="service_fee_type"  id="inlineRadio1" value="by_delivery"> By Delivery
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 d-none">
                            <div class="form-group">
                                <label for="branch_id"
                                       class="control-label">{{trans_choice('core::general.branch',1)}} (Branch)</label>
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
                    </div>
                    <hr>
                    <table style="width:100%;">
                        <thead>
                            <tr>
                                <th></th>
                                <th style="text-align:left;">{{ trans_choice('delivery::general.zone',1) }} <span style="color:red">*</span></th>
                                <th style="text-align:left;">{{ trans_choice('delivery::general.service_fee',1) }}</th>
                                <th style="text-align:left">{{ trans_choice('delivery::general.receive_number',1) }} <span style="color:red">*</span></th>
                                <th style="text-align:left">{{ trans_choice('core::general.currency',1) }} <span style="color:red">*</span></th>
                                <th style="text-align:left">{{ trans_choice('delivery::general.cash_receive',1) }} <span style="color:red">*</span></th>  
                                <!-- <th style="text-align:left">{{ trans_choice('delivery::general.pick_up_by',1) }}</th> -->
                                <th style="text-align:left" v-if="service_fee_type === 'by_delivery'">{{ trans_choice('delivery::general.delivery_by',1) }}</th> 
                                <th style="text-align:left">{{ trans_choice('delivery::general.note',1) }}</th>  
                                <th style="text-align:center">{{ trans_choice('core::general.action',1) }}</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <tr v-for="(content, index) in tableRows" :key="index">
                                <td>
                              
                                </td>
                                    <td style="width: 20%">
                                       <div class="form-group">
                                            <v-select
                                                :options="zone"
                                                label="name"
                                                :reduce="zone => zone.id"
                                                v-model="zone_id[index]"
                                                 :select-on-tab="true"
                                                @search:focus="onFocus"
                                            >
                                                <template #search="{ attributes, events }">
                                                    <input
                                                        class="vs__search"
                                                        ref="firstInput"
                                                        :class="{ 'is-invalid': errors[`zone_id.${index}`] }"
                                                        v-bind="attributes"
                                                        :required="!zone_id[index]"
                                                        v-on="events"
                                                    />
                                                </template>
                                            </v-select>
                                            <input type="hidden"  :name="'zone_id[' + index + ']'" v-model="zone_id[index]" >
                                            <span v-if="errors[`zone_id.${index}`]" class="invalid-feedback d-block">
                                                <strong>@{{ errors[`zone_id.${index}`][0] }}</strong>
                                            </span>
                                        </div>
                                    </td>
                                <td style="width:15%;vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="number" name="service_fees[]" v-model="service_fees[index]"
                                            id="service_fees"
                                            class="form-control numeric @error('service_fees') is-invalid @enderror" step='any' required>
                                        @error('service_fees')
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
                                            class="form-control numeric @error('destination_phone') is-invalid @enderror" step='any' required
                                             @mouseleave="handleEnter_a(index)"
                                            @keydown.tab="handleEnter_a(index)"
                                            >
                                        @error('amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </td>
                                <td style="width:10%;vertical-align: middle;"> 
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
                                <td style="width:15%;vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text" name="cod_amount[]" v-model="cod_amount[index]"
                                            id="cod_amount"
                                            class="form-control numeric @error('cod_amount') is-invalid @enderror" step='any' required
                                            @keyup.enter.prevent="handleEnter(index)"
                                            @mouseleave="handleEnter_a(index)"
                                            @keydown.tab="handleEnter_a(index)"
                                            >
                                        @error('amount')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </td>
                                <td style="width:15%;display:none" > 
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
                            
                               <td style="width:15%;" v-if="service_fee_type === 'by_delivery'"> 
                                    <div class="form-group">
                                        <v-select label="full_name" :options="users"
                                            :reduce="user => user.id"
                                            name="delivery_officer_id[]"
                                            v-model="delivery_officer_id[index]">
                                            <template #search="{attributes, events}">
                                                <input
                                                    autocomplete="off"
                                                    id="delivery_officer_id"
                                                    class="vs__search @error('delivery_officer_id') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    v-bind:required="!delivery_officer_id[index]"
                                                    v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="delivery_officer_id[]" v-model="delivery_officer_id[index]">
                                    </div>
                                </td>
                                <td style="width:30%;vertical-align: middle;">
                                    <div class="form-group">
                                        <input type="text" name="description[]" v-model="description[index]"
                                        id="description"
                                        class="form-control numeric @error('description') is-invalid @enderror" step='any'
                                        @keyup.enter.prevent="handleEnter_1(index)"
                                        >
                                        @error('description')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </td> 
                                <td style="white-space: nowrap;vertical-align: middle;">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                        {{-- <button class="btn btn-info" @click='addTableRow()' type="button">Add</button> --}}
                                        <a v-if="index === tableRows.length - 1" href="#" class="btn btn-primary btn-sm" @click.prevent="addTableRow" @keyup.enter="addTableRow()">
                                            <i class="fas fa-plus"></i> {{ trans_choice('core::general.add',1) }}
                                        </a>
                                         <a  href="#" class="btn btn-danger btn-sm" @click="deleteRow(index, content)">
                                            <i class="far fa-trash-alt"></i>
                                        </a>
                                        {{-- <button class="btn btn-danger" type="button" @click="deleteRow(index, content)"><i class="far fa-trash-alt"></i></button> --}}
                                        </div>
                                    </div>
                                </td> 
                                                    
                                <td style="">
                                    <div class="row" style="text-align:center">
                                        <div class="form-group" style="text-align:center">                                        
                                           
                                            
                                        </div>
                                    </div>
                                </td>
                            </tr>
                           
                        </tbody>
                        
                    </table>
                </div>
               <div class="card-footer border-top">
                    <button type="submit" 
                            @click="is_loads(true)"
                            class="btn btn-primary float-right"
                            id="is_close"
                            >{{ trans_choice('core::general.save',1) }}
                    </button>
                    <button
                            class="btn btn-primary float-right"
                            id="is_show"
                            :disabled="is_load"
                            style="display:none"
                            >
                        <span v-if="is_load">
                            <i class="fa fa-spinner fa-spin"></i> កំពុងរក្សាទុក......
                        </span>

                       
                    </button>
                </div>

            </div><!-- .card-preview -->
        </form>
    </section>
    <div class="modal fade" id="confrim_approve_loan_modal">                
        <div class="modal-dialog">
            <div class="modal-content" style="background-color: transparent !important; box-shadow: none !important; border: none !important;">
                    
                <div class="modal-body" style="text-align:center">   
                    <div class="swal2-icon-content"></div>                        
                    <h6>សូមរង់ចាំប្រតិបត្ដិការកំពុងដំណើរការ.....</h6>
                    <img src="{{asset('uploads/loading-loading-forever.gif')}}" style="width:50px" />
                </div>
                
            </div>
        </div>
    </div>
    
       
    <div class="modal fade" id="clientAlertModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-sm " role="document">
            <div class="modal-content text-center">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">ការប្រុងប្រយ័ត្ន!</h5>
            </div>
            <div class="modal-body">
                <p>សូមធ្វើការជ្រើសរើសហាងជាមុនសិន</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary btn-square" data-dismiss="modal">យល់ព្រម</button>
            </div>
            </div>
        </div>
    </div>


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
                date: "{{old('date',date('Y-m-d'))}}",
                client_id: "{{old('client_id')}}",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                zone: zone,
                service_fee_type:'by_zone',
                users: users,
                clients: clients,
                tableRows:['Table Row 1'],
                zone_id:[],
                pickup_by_id:[],
                delivery_officer_id:[],
                destination_phone:[],
                currency_id:[1],
                cod_amount:[],
                service_fee:[],
                description:[],
                total_qty_dr:[],
                service_fees: [],
                total_qty_cr:[],
                counter: 1,
                errors: {},
                is_load: false,
                searchText: [],
                showTopUpModal: false,
            },
        
            methods: {
                handleEnter(index) {
                    this.forceEnglish(index);   // ប្តូរទៅ English
                    
                    this.addTableRow();
                },
                handleEnter_a(index){
                    $("#is_show").hide();       
                     $("#is_close").show();  
                },
                handleEnter_1(index){
                     this.forceEnglish(index);   // ប្តូរទៅ English
                     this.addTableRow();
                },
                
                forceEnglish(index) {
                    // បើអ្នកចង់ clear Khmer ចេញ (unicode 1780–17FF)
                    let value = String(this.cod_amount[index]);
                    value = value.replace(/,/g, '.');
                        // Remove Khmer letters if typed
                    value = value.replace(/[\u1780-\u17FF]/g, '');
                     this.cod_amount[index] = value;
                },
                onFocus(event, vm) { // `vm` is the vue‑select instance
                    const s = this.$refs.zoneSelect;
                     $("#is_show").hide();       
                     $("#is_close").show();   
                    // wait for dropdown to open and filteredOptions to be available
                    this.$nextTick(() => {
                        // if (s.filteredOptions.length > 0) {
                        //     // highlight the first (filtered) option
                        //     s.typeAheadPointer = 0;
                            
                        //     // optionally immediately select it
                        //     // s.typeAheadSelect();

                        //     // If you only want Tab to confirm, comment out s.typeAheadSelect()
                        // }
                    });
                },

                addTableRow(focus = true) {
                    this.counter++;
                    this.tableRows.push("Table Row " + this.counter);
                    this.$set(this.zone_id, this.counter - 1, '');
                    this.$set(this.delivery_officer_id, this.counter - 1, '');
                    this.$set(this.pickup_by_id, this.counter - 1, '');
                    this.$set(this.destination_phone, this.counter - 1, '');
                    this.$set(this.currency_id, this.counter - 1, 1);
                    this.$set(this.cod_amount, this.counter - 1, 0);
                    this.$set(this.description, this.counter - 1, '');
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
                    this.delivery_officer_id.splice(index, 1);
                    this.pickup_by_id.splice(index, 1);
                    this.destination_phone.splice(index, 1);
                    this.currency_id.splice(index, 1);
                    this.cod_amount.splice(index, 1);
                    this.description.splice(index, 1);
                    // var idx = this.tableRows.indexOf(invoice_product);
                    // console.log(idx, index);
                    // if (idx > -1) {
                    //     this.tableRows.splice(idx, 1);
                    // }
                },

                

              is_loads() {
                $("#is_confrim").hide(); 
                $("#is_show").show();       
                $("#is_close").hide();      
                this.is_load = true;
            },
                 change_client() {
                    this.service_fee = 0;
                    if (this.client_id !== "") {
                        axios.get('get_cycle/' + this.client_id)
                            .then((response) => {
                            //    this.service_fee = this.tableRows.map(() => response.data.is_fee);
                            this.service_fee = response.data.is_fee;
                            });
                             $("#is_show").hide();       
                            $("#is_close").show();  
                    }
                    
                },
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
