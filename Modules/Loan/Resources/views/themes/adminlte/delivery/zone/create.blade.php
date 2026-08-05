@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('loan::general.loan',1) }}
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
                        <li class="breadcrumb-item"><a
                            href="{{url('loan')}}"><i class="fas fa-info"></i>  ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតទីតាំងថ្មី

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
    <section class="content" id="app">
        <form method="post" action="{{ url('setting/zone/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="zone_type_id" class="control-label">ប្រភេទតំបន់ប្រតិបត្ដិការ <span class="text-danger">*</span></label>
                                <v-select label="name" :options="zonetype"
                                        :reduce="zonetype => zonetype.id"
                                        v-model="zone_type_id" :disabled="true">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('zone_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!zone_type_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="zone_type_id"
                                    v-model="zone_type_id">
                                @error('zone_type_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                        </div>
                    </div>
                    <div class="col-md-10">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="zone_id" class="control-label">ឈ្មោះតំបន់ប្រតិបត្ដិការរង់ <span class="text-danger">*</span> </label>
                                    <v-select label="zone_name_kh" :options="zone_list" 
                                            :taggable="true"
                                             multiple
                                            :reduce="zone_list => zone_list.id"
                                            v-model="zone_id"
                                            @search:blur="handleInputBlur"
                                            >
                                        <template #search="{attributes, events}">
                                                <input
                                                autocomplete="off"
                                                class="vs__search"
                                                v-bind="attributes"
                                                v-bind:required="!zone_id"
                                                v-on="events"
                                                @keyup.enter="handleTokenize"
                                                @blur="handleTokenize"
                                                @keydown.tab.prevent="handleTokenize"
                                                v-model="searchText"
                                                />
                                            </template>
                                    </v-select>
                                    <input type="hidden" name="zone_id"
                                        v-model="zone_id">
                                    @error('zone_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <!-- <label for="zone_name_en"
                                    class="control-label">{{ trans_choice('loan::general.zone_name_en',2) }} <span style="color:red">*</span></label>
                                <input type="text" name="zone_name_en"
                                    id="zone_name_en"   
                                    class="form-control @error('zone_name_en') is-invalid @enderror numeric"
                                    v-model="zone_name_en" required>
                                @error('zone_name_en')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror -->
                            </div>
                        </div> 
                    <div class="col-md-6" style="display:none">
                        <div class="form-group">
                            <label for="branch_id" class="control-label">{{trans_choice('core::general.branch',1)}}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                    id="branch_id" v-model="branch_id" required>
                                   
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
                <div class="row gy-3">  
                       
                        <div class="col-md-6" style="display:none">
                            <div class="form-group">
                                <label for="zone_name_kh"
                                    class="control-label">{{ trans_choice('loan::general.zone_name_kh',2) }}</label>
                                <input type="text" name="zone_name_kh"
                                    id="zone_name_kh"
                                    class="form-control @error('zone_name_kh') is-invalid @enderror numeric"
                                    v-model="zone_name_kh">
                                @error('zone_name_kh')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                         <div class="col-md-6 d-none">
                        <div class="form-group">
                            <label class="control-label"
                                for="menager_id">ឈ្មោះភ្នាក់ងារដឹក</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"
                                        v-model="menager_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('menager_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="menager_id"
                                    v-model="menager_id">
                                @error('menager_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            
                        
                        </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" style="display:none">
                                <label for="service_fee"
                                    class="control-label">{{ trans_choice('loan::general.service_fee',1) }}</label>
                                <input type="text" name="service_fee"
                                    id="service_fee"
                                    class="form-control @error('service_fee') is-invalid @enderror numeric"
                                    v-model="service_fee">
                                @error('service_fee')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                        </div> 
                        </div>
                        
                    
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                        class="btn btn-primary  float-right @if(Auth()->user()->eod_enable==1) isDisabled @endif">{{trans_choice('core::general.save',1)}}</button>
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

                branch_id: parseInt("{{old('branch_id',Auth::user()->branch_id)}}"),
                zone_list: zone_list,
                service_fee: 0,
                zone_type_id: parseInt("{{old('zone_type_id',@$_GET['zone_type_id'])}}"),
                zone_name_kh: '',
                zone_id: [],
                menager_id: parseInt("{{old('menager_id')}}"),
                users: users,
                searchText: '',
                zonetype: zonetype,
            },
            methods: {
                // handleTokenize(event) {
                //     if (!this.searchText) return;

                //     // Split by comma or space
                //     const tokens = this.searchText.split(/[\s,]+/).filter(Boolean);

                //     tokens.forEach(token => {
                //     // Try to match existing option
                //     const matched = this.zone_list.find(
                //         zone => zone.zone_name_kh === token
                //     );

                //     // If match found, add its ID, else if taggable: push custom token
                //     if (matched) {
                //         if (!this.zone_id.includes(matched.id)) {
                //         this.zone_id.push(matched.id);
                //         }
                //     } else {
                //         // Handle as new tag: optionally push token directly or create new object
                //         const newId = `new-${token}`;
                //         const newZone = { id: newId, zone_name_kh: token };
                //         this.zone_list.push(newZone);
                //         this.zone_id.push(newId);
                //     }
                //     });

                //     this.searchText = ''; // clear input
                // },
                handleTokenize(event) {
                if (!this.searchText) return;

                // Split only by commas (and trim each token)
                const tokens = this.searchText
                    .split(',')
                    .map(token => token.trim())
                    .filter(Boolean); // Remove empty tokens

                tokens.forEach(token => {
                    // Try to match existing option
                    const matched = this.zone_list.find(
                        zone => zone.zone_name_kh === token
                    );

                    // If match found, add its ID; else if taggable: push custom token
                    if (matched) {
                        if (!this.zone_id.includes(matched.id)) {
                            this.zone_id.push(matched.id);
                        }
                    } else {
                        // Handle as new tag
                        const newId = `new-${token}`;
                        const newZone = { id: newId, zone_name_kh: token };
                        this.zone_list.push(newZone);
                        this.zone_id.push(newId);
                    }
                });
                    
                    this.searchText = ''; // clear input
                },

                handleInputBlur() {
                    this.handleTokenize(); // trigger tokenizing on blur too
                }
            }
        });
    </script>
@endsection