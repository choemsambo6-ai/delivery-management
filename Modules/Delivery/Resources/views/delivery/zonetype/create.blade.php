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
        <form method="post" action="{{ url('setting/zone_type/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label for="zone_type_en"
                                    class="control-label">ឈ្មោះតំបន់ <span style="color:red">*</span></label>
                                <input type="text" name="zone_type_en"
                                    id="zone_type_en"
                                    class="form-control @error('zone_type_en') is-invalid @enderror numeric"
                                    v-model="zone_type_en" required>
                                @error('zone_type_en')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-6">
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
                        <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label for="zone_type_kh"
                                    class="control-label">{{ trans_choice('loan::general.zone_name_kh',2) }}</label>
                                <input type="text" name="zone_type_kh"
                                    id="zone_type_kh"
                                    class="form-control @error('zone_type_kh') is-invalid @enderror numeric"
                                    v-model="zone_type_kh">
                                @error('zone_type_kh')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-6" style="display:none">
                            <div class="form-group">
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
                        <div class="col-md-6">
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
                zone_id: parseInt("{{old('zone_id')}}"),  
                branch_id: parseInt("{{old('branch_id',Auth::user()->branch_id)}}"),
                menager_id: parseInt("{{old('menager_id')}}"),
                service_fee: 0,
                users: users
            },
            created: function () {                
            },
            watch: {
                applied_amount: function(newValue) {
                const result = newValue.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.applied_amount = result);
                },
                cod_amount: function(newValue) {
                const result = newValue.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    Vue.nextTick(() => this.cod_amount = result);
                }
                
            },
            computed: {
              
                
            },
            methods: {   
                change_client() {
                    if (this.client_id != "") {
                        axios.get('get_cycle/'+this.client_id)
                        .then((response)=>{
                            this.cycle = response.data.is_cycle;
                            if(response.data.is_fee > 0){
                                this.applied_amount = response.data.is_fee;
                            }
                        })     
                    }
                },
                change_zone() {
                    if (this.zone_id != "") {
                        this.zone.forEach(item => {
                            if (item.id == this.zone_id) {
                                this.zone_name = item;
                                this.applied_amount = this.zone_name.service_fee;
                            }
                        })
                    }
                }
            }
        });
    </script>
@endsection