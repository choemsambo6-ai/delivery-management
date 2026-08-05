@extends('core::layouts.master')
@section('title')
បោះពុម្ភតារាង
@endsection
<style>
    fieldset
{
  background-color:#CCC;
  width:100%;
  padding:16px;	
}
.legend1
{
  margin-bottom:0px;
  margin-left:16px;
}
.preload{
  position: absolute;
  margin:0;
  top: 50%;
  margin-right:-50%;
  transform:translate(-50%,-50%);
  left: 50%;
  z-index: 10;  
  height:100%;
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
   
                        <li class="breadcrumb-item active"><i class="fas fa-print"></i> ព្រីនកុងត្រា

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
   
        <form method="get" action="{{url('loan/printschedule-list')}}">
          
            <div class="card card-bordered card-preview">
                <div class="card-body">                   
                    <div class="row gy-12">
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="loan_id"
                                class="control-label">{{trans_choice('client::general.client',1)}}</label>
                            <v-select label="names" :options="clients"
                                    :reduce="client => client.id"                                   
                                    v-model="loan_id">
                                <template #search="{attributes, events}">
                                    <input
                                        autocomplete="off"
                                        class="vs__search @error('loan_id') is-invalid @enderror"
                                        v-bind="attributes"
                                        v-bind:required="!loan_id"
                                        v-on="events"
                                    />
                                </template>
                            </v-select>
                            <input type="hidden" name="loan_id"
                                v-model="loan_id">
                            @error('loan_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="tab-pane"  style="margin-top:31px">
                    <button type="submit" name="print" value='1' class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                            <i class="fas fa-print"></i> កុងត្រាអតិថិជន
                    </button>
                    <button  type="submit" name="print" value='2' class="btn btn-info btn-sm @if(Auth()->user()->eod_enable==1) isDisabled @endif">
                                                <i class="fas fa-print"></i> Quotation
                    </button>                                                                                                                     
                    </div>                        
            </div>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                
                loan_id: parseInt("{{old('loan_id')}}"),
                print_schedule: parseInt("{{old('print_schedule')}}"),
                print_recipt: parseInt("{{old('print_recipt')}}"),
                clients:clients,

            },
            methods: {                
               
            },
        })
    </script>
@endsection

                               
                        