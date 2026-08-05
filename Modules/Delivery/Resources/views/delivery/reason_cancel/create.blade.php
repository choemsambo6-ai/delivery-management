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
        <form method="post" action="{{ url('delivery/reason_cancel/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_en"
                                    class="control-label">ឈ្មោះជាភាសាអង់គ្លេស</label>
                                <input type="text" name="name_en"
                                    id="name_en"
                                    class="form-control @error('name_en') is-invalid @enderror numeric"
                                    v-model="name_en" required>
                                @error('name_en')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_kh"
                                    class="control-label">ឈ្មោះជាភាសាខ្មែរ</label>
                                <input type="text" name="name_kh"
                                    id="name_kh"
                                    class="form-control @error('name_kh') is-invalid @enderror numeric"
                                    v-model="name_kh" required>
                                @error('name_kh')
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
                stage: 1,
                applied_amount: "{{old('applied_amount')}}",
                cod_amount: "{{old('cod_amount',0)}}",
                destination_phone: "{{old('destination_phone')}}",
                notes: "{{old('notes')}}",
                client_type: "{{old('client_type','client')}}",
                currency_id: parseInt("{{old('currency_id',2)}}"),
                client_id: parseInt("{{old('client_id')}}"),  
                delivery_officer_id: parseInt("{{old('delivery_officer_id')}}"),   
                date: "{{old('date',date("Y-m-d"))}}",
                zone_id: parseInt("{{old('zone_id')}}"),  
                fund_id: parseInt("{{old('fund_id')}}"),
                cycle:parseInt("{{old('cycle')}}"),
                clients: clients,
                currencies: currencies,
                users: users,
                zone: zone,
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