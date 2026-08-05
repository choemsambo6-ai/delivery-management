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
        <form method="post" action="{{ url('setting/zone_type/storeAssigpickup') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label"
                                    for="client_id">ហាង</label>
                                    <v-select label="names" :options="clients"
                                            :reduce="client => client.id"
                                            v-model="client_id">
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('client_id') is-invalid @enderror"
                                                    v-bind="attributes"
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"
                                for="pickup_id">អ្នកដឹក</label>
                                <v-select label="name" :options="users"
                                        :reduce="user => user.id"
                                        v-model="pickup_id" multiple>
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('pickup_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="pickup_id"
                                    v-model="pickup_id">
                                @error('pickup_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            
                        
                        </div>
                    </div>
                       
                        <div class="col-md-4">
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
          <div class="card">
        <div class="card" style="padding:10px;">
            <div class="row gy-4">
                <div class="col-md-9 col-sm-9">
                    @can('loan.loans.create')
                    <a href="{{ url('setting/zone_type/create') }}"
                        class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                        <i class="fas fa-plus"></i> បន្ថែមថ្មី
                    </a>
                    @endcan
                    
                    <div class="btn-group">
                        <div class="dropdown">
                            <a href="#" class="btn btn-trigger btn-icon dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-eye"></i> <span
                                    style="font-style: italic;font-size:14px;">ចំនួនចង់បង្ហាញ</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-xs">
                                <a class="dropdown-item"><span
                                        style="font-size:12px;font-style: italic;">បង្ហាញ</span></a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>10])}}"
                                    class="dropdown-item {{request('per_page')==10?'active':''}}"
                                    style="font-size:12px;">
                                    ចំនួន​១០
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>20])}}"
                                    class="dropdown-item {{(request('per_page')==20||!request('per_page'))?'active':''}}"
                                    style="font-size:12px;">
                                    ចំនួន ២០
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['per_page'=>50])}}"
                                    class="dropdown-item {{request('per_page')==50?'active':''}}"
                                    style="font-size:12px;">ចំនួន ៥០</a>

                                <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'asc'])}}"
                                    class="dropdown-item {{(request('order_by_dir')=='asc'||!request('order_by_dir'))?'active':''}}"
                                    style="font-size:12px;">
                                    ពីតូចទៅធំ
                                </a>
                                <a href="{{request()->fullUrlWithQuery(['order_by_dir'=>'desc'])}}"
                                    class="dropdown-item {{request('order_by_dir')=='desc'?'active':''}}"
                                    style="font-size:12px;">
                                    ពីធំទៅតូច
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-tools">
                        <form class="form-inline ml-0 ml-md-3" action="{{url('delivery/zone_type/')}}">
                            <div class="input-group input-group-sm">
                                <input type="text" name="s" class="form-control" value="{{request('s')}}"
                                    placeholder="ស្វែងរក">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table id="data-table" class="table table-striped table-condensed table-hover">
                <thead>
                    <tr>
                        <th>
                            <span>{{ trans_choice('core::general.id',1) }}</span>
                        </th>
                      
                        <th style="white-space: nowrap;">
                            <span>ឈ្មោះហាង</span>
                        </th>
                         <th style="white-space: nowrap;">
                            <span>ឈ្មោះអ្នកដឹក</span>
                        </th>
                        {{-- <th style="white-space: nowrap;">
                            <span>{{ trans_choice('core::general.action',1) }}</span>
                        </th> --}}
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i=1;
                        ?>
                    @foreach($data as $key)
                    <tr>
                        <td>
                            <span>{{$i++}}</span>
                        </td>
                        <td>
                            <span style="white-space: nowrap;">{{$key->client_name}}</span>
                        </td>
                         {{-- <td>
                            <span style="white-space: nowrap;">{{$key->driver_name}}</span>
                        </td> --}}
                        <td>
                            <span>
                                    @php
                                        $ids = explode(',', $key->all_ids);
                                        $firstNames = explode(',', $key->all_first_names);
                                        $lastNames = explode(',', $key->all_last_names);
                                    @endphp

                                    @foreach($ids as $index => $id)
                                        <button type="button"
                                                class="btn btn-primary btn-xs"
                                                data-toggle="modal"
                                                data-target="#modalCancel-{{ $id }}">
                                            {{ $firstNames[$index] }} {{ $lastNames[$index] }} <i class="fas fa-times"></i>
                                        </button>

                                        <div class="modal fade" id="modalCancel-{{ $id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <form method="POST" action="{{ url('setting/zone/'.$id.'/destroy') }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">លុបតំបន់រង!</h5>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            តើអ្នកចង់លុបឈ្មោះ (<strong>{{ $firstNames[$index] }} {{ $lastNames[$index] }}</strong>) នេះមែនទេ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">បោះបង់</button>
                                                            <button type="submit" class="btn btn-success">បញ្ជាក់</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach

                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-4">
                    <div>{{ trans_choice('core::general.page',1) }} {{$data->currentPage()}}
                        {{ trans_choice('core::general.of',1) }} {{$data->lastPage()}}</div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-center">
                        {{$data->links()}}
                    </div>
                </div>
                <div class="col-md-4">

                </div>
            </div>

        </div>

    </div>

    </section>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                zone_id: parseInt("{{old('zone_id')}}"),  
                branch_id: parseInt("{{old('branch_id',Auth::user()->branch_id)}}"),
                pickup_id: parseInt("{{old('pickup_id')}}"),
                client_id: parseInt("{{old('client_id')}}"),
                service_fee: 0,
                users: users,
                clients:clients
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