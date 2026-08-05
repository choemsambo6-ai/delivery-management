@extends('core::layouts.master')
@section('title') អត្រាប្ដូរប្រាក់ប្រចាំថ្ងៃ
@endsection
@section('content')
<?php use Illuminate\Support\Facades\Auth; ?>

    <section class="content">
        <div class="container">
            <div class="modal" id="myModal" tabindex="-1"  data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-md modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title"><i class="fa fa-folder-open" aria-hidden="true"></i> {{trans_choice('core::general.start_off_day',1)}} </h4><span class="loader"></span>
                            <button type="button" class="close text-danger" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row gy-4">
                                <div class="col-sm-4 d-none">
                                    <div class="form-group">
                                        <label for="last_run_date" class="control-label col-sm-12">PREVIOUS DATE</label>
                                        <flat-pickr
                                                v-model="last_run_date"
                                                class="form-control col-sm-12  @error('last_run_date') is-invalid @enderror"
                                                name="last_run_date" required>
                                        </flat-pickr>
                                        @error('last_run_date')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        
                                    </div>
                                    <div class="form-group">
                                        <label for="run_date" class="control-label col-sm-12">CURRENT DATE</label>
                                        <flat-pickr
                                                v-model="run_date"
                                                class="form-control col-sm-12  @error('run_date') is-invalid @enderror"
                                                name="run_date" required>
                                        </flat-pickr>
                                        @error('run_date')
                                        <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group d-none">
                                        <label for="dob" class="control-label col-sm-2">{{trans_choice('core::general.branch',1)}}</label>
                                        <v-select label="name" :options="branches"
                                            :reduce="branche => branche.id"
                                            v-model="branch_id">
                                            <template #search="{attributes, events}">
                                                <input
                                                        autocomplete="off"
                                                        class="vs__search @error('branch_id') is-invalid @enderror"
                                                        :required="!branch_id"
                                                        v-bind="attributes"
                                                        v-on="events"
                                                />
                                            </template>
                                        </v-select>
                                        <input type="hidden" name="branch_id"
                                            v-model="branch_id">
                                        @error('branch_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12">                                           
                                            <form method="post" action="{{url('setting/exchangerate_store')}}" enctype="multipart/form-data">
                                            {{csrf_field()}}
                                                <div class="row">
                                                {{-- <div class="col-md-3 d-none">
                                                    <div class="form-group">
                                                        <label for="rate_bid"
                                                            class="control-label">ទិញ (Bid)<br/><span style="font-size:8px"> Price at which the buyer is willing to pay</span></label>
                                                        <input type="number" name="rate_bid" v-model="rate_bid"
                                                            id="rate_bid"
                                                            class="form-control numeric @error('rate_bid') is-invalid @enderror" step='any' required>
                                                        @error('rate_bid')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3 d-none">
                                                    <div class="form-group">
                                                        <label for="rate_Ask"
                                                            class="control-label">លក់ (Ask)<br/><span style="font-size:8px"> Price at which the seller is willing to sell</span></label>
                                                        <input type="number" name="rate_Ask" v-model="rate_Ask"
                                                            id="rate_Ask"
                                                            class="form-control numeric @error('rate_Ask') is-invalid @enderror" step='any' required>
                                                        @error('rate_Ask')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div> --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="rate_date"
                                                            class="control-label">{{trans_choice('core::general.date',1)}}</label>
                                                        <flat-pickr
                                                                v-model="rate_date"
                                                                class="form-control  @error('rate_date') is-invalid @enderror"
                                                                name="rate_date" required>
                                                        </flat-pickr>
                                                        @error('rate_date')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="opening_balance"
                                                            class="control-label">{{trans_choice('core::general.begin_balance',1)}} (USD)</label>
                                                        <input type="number" name="opening_balance" v-model="opening_balance"
                                                            id="opening_balance"
                                                            class="form-control numeric @error('opening_balance') is-invalid @enderror" step='any' required>
                                                        @error('opening_balance')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    @if(Auth::user()->eod_enable==0)
                                                        <button 
                                                        class="btn btn-primary float-left" :disabled="true"><i class="fa fa-save" aria-hidden="true"></i> {{trans_choice('core::general.is_open_already',1)}}</button>
                                                    @else
                                                    <button type="submit"
                                                    class="btn btn-primary float-left"><i class="fa fa-save" aria-hidden="true"></i> {{trans_choice('core::general.save',1)}}</button>
                                                    @endif
                                                </div>
                                            </div>
                                        
                                            </form>                                            
                                        <br/>
                                    </div>
                                </div>
                            </div>
                            <div class="row gy-4 d-none">
                                <div class="col-sm-12">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Proccess Name</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Apply penalties to all due loans</td>
                                                <td>OKAY</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Add new Exchange Rate</td>
                                                <td>OKAY</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                    
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records:'',
                branch_id: parseInt("{{old('branch_id',auth::user()->branch_id)}}"),
                selectAll: false,
                run_date: new Date(),
                opening_balance: "{{old('opening_balance')}}",
                last_run_date: "{{ old('last_run_date',@$end_off_days->end_off_day_date)}}",
                selectedRecords: [],
                branches: {!! json_encode($branches) !!},
                rate_bid: "{{old('amount_usd',4000)}}",
                rate_Ask: "{{old('amount_kh',4000)}}",
                rate_nbc: "{{old('rate_nbc',4000)}}",
                rate_date: "{{old('date',date('Y-m-d'))}}", 
            },
            methods: {
                selectAllRecords() {
                    this.selectedRecords = [];
                    if (this.selectAll) {
                        this.records.data.forEach(item => {
                            this.selectedRecords.push(item.id);
                        });
                    }
                },
                confirm_balance() {
                    alert("test");
                },
            },
        })
        $('#myModal').modal('show'); 
    </script>
@endsection
