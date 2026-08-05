@extends('core::layouts.master')
@section('title')
     {{ trans_choice('loan::general.create_delivery',1) }}
@endsection
<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
    .sidebar-menu .nav-link {
            color: #333;
            padding: 6px 12px;
            display: block;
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
                    <li class="breadcrumb-item active"><i class="fas fa-eye"></i>  បង្កើត Qrcode Blank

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
<div class="container-fluid">
    <!-- Main content -->
    <div class="row">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success w-100">{{ session('success') }}</div>
        @endif
        @include('loan::themes.adminlte.delivery.print_qrcode.menu_print')
        <div class="col-md-10">
            
            <section class="content" id="app" >
                <form method="post" action="{{ url('delivery/store_qrcodeblank') }}">
                    {{csrf_field()}}
                    <div style="display: flex; justify-content: center; align-items: center;">
                        <div class="card card-bordered card-preview" style="width:100%">
                            <!-- <div class="bg-info ">
                                <p style="text-align:center;margin-top:10px">
                                    <span style="padding:10px;font-size:20px">{{trans_choice('loan::general.print_qrcode_blank', 1)}}</span>
                                </p>
                            </div> -->
                            <div class="card-body" >
                                <div class="row gy-3">
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="client_id"
                                                class="control-label">{{trans_choice('client::general.client',1)}} <span class="text-danger">*</span></label>
                                            <v-select label="names" :options="clients"
                                                    :reduce="client => client.id"
                                                    v-on:input="change_client"
                                                    v-model="client_id">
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
                                    </div> --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="quantity"
                                                class="control-label">{{trans_choice('loan::general.number', 1)}} <span class="text-danger">*</span></label>
                                            <input type="text" name="quantity"
                                                id="quantity"
                                                class="form-control @error('quantity') is-invalid @enderror numeric"
                                                v-model="quantity" required>
                                            @error('quantity')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>  
                                </div>
                            
                            </div>
                            <div class="card-footer border-top ">
                                <button type="submit"  name="submit"  value="print"
                                    class="btn btn-primary  float-right @if(Auth()->user()->eod_enable==1) isDisabled @endif">{{trans_choice('core::general.save',1)}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                stage: 1,
                client_id: parseInt("{{old('client_id')}}"),
               
                clients: clients,
            },
            created: function () {                
            },
            
            computed: { 
            },
            methods: {   
                
            }
        });
        
    </script>

@endsection


