@extends('core::layouts.master')
@section('title')
    បង្កើតព័ត៌មានទ្រព្យបញ្ចាំ
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                    បង្កើតព័ត៌មានទ្រព្យបញ្ចាំ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('loan/'.$id.'/show')}}">ព័ត៌មានឥណទាន</a>
                        </li>
                        <li class="breadcrumb-item active">បង្កើតព័ត៌មានទ្រព្យបញ្ចាំ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('loan/'.$id.'/collateral/store') }}" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">ឈ្មោះអតិថិជន</label>
                                <input type="text" name="client_name" v-model="client_name"
                                    id="client_name"
                                    class="form-control  @error('client_name') is-invalid @enderror" disabled> 
                                <input type="hidden" name="client_id"
                                v-model="client_id">                              
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">                       
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="loan_collateral_type_id"
                                    class="control-label">ប្រភេទទ្រព្យដាក់បញ្ជាំ</label>
                                <v-select label="name" :options="loan_collateral_types"
                                        :reduce="loan_collateral_type => loan_collateral_type.id"
                                        v-on:input="change_lcollateral_type"
                                        v-model="loan_collateral_type_id">
                                    <template #search="{attributes, events}">
                                        <input
                                                autocomplete="off"
                                                class="vs__search @error('loan_collateral_type_id') is-invalid @enderror"
                                                v-bind="attributes"
                                                v-bind:required="!loan_collateral_type_id"
                                                v-on="events"
                                        />
                                    </template>
                                </v-select>
                                <input type="hidden" name="loan_collateral_type_id"
                                    v-model="loan_collateral_type_id">
                                @error('loan_collateral_type_id')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">ឈ្មោះម្ចាស់កម្មសិទ្ធ</label>
                                <input type="text" name="collateral_owe" v-model="collateral_owe"
                                    id="collateral_owe"
                                    class="form-control  @error('collateral_owe') is-invalid @enderror">
                                @error('collateral_owe')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="collateral_owe" class="control-label">លេខទ្រព្យ</label>
                                <input type="text" name="collateral_number" v-model="collateral_number"
                                    id="collateral_number"
                                    class="form-control  @error('collateral_number') is-invalid @enderror">
                                @error('collateral_number')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">តម្លៃទ្រព្យ</label>
                                <input type="number" name="value" v-model="value"
                                    id="value"
                                    class="form-control  @error('value') is-invalid @enderror numeric">
                                @error('value')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">កាលបរិច្ឆេទចុះ</label>
                                <flat-pickr value=""
                                            class="form-control  @error('collateral_date_create') is-invalid @enderror"
                                            name="collateral_date_create" id="collateral_date_create" required>
                                </flat-pickr>
                            
                                @error('collateral_date_create')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value" class="control-label">កាលបរិច្ឆេទផុតកំណុត</label>
                                <flat-pickr value=""
                                            class="form-control  @error('collateral_expiry_date') is-invalid @enderror"
                                            name="collateral_expiry_date" id="collateral_expiry_date" required>
                                </flat-pickr>
                            
                                @error('collateral_expiry_date')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="gis_code" class="control-label">GIS Code</label>
                                <input type="gis_code" name="gis_code" v-model="gis_code"
                                    id="gis_code"
                                    class="form-control  @error('gis_code') is-invalid @enderror numeric">
                                @error('gis_code')
                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                @enderror
                                
                            </div>
                        </div>
                    </div>


                    <div v-if="collateral_hide == 'vehicle'" class="contract_buy_sale_land">
                        <h6>កម្មវត្ថុនៃកិច្ចសន្យា</h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">

                                <div class="col-lg-12">
                                    <table class="decription table table-bordered" style="width: 100%;">
                                        <thead style="width: 100%; background-color: rgb(209, 249, 255);">
                                            <tr>
                                                <th colspan="2">បរិយាយ</th>
                                                <th>ទ្រព្យដាក់បញ្ចាំ (១)</th>
                                                <th>ទ្រព្យដាក់បញ្ចាំ (២)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2">ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="type_of_collateral_1"  class="form-control  @error('type_of_collateral_1') is-invalid @enderror numeric">
                                                        @error('type_of_collateral_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="type_of_collateral_2"  class="form-control  @error('type_of_collateral_2') is-invalid @enderror numeric">
                                                        @error('type_of_collateral_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_1"  class="form-control  @error('proof_of_ownership_1') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_2"  class="form-control  @error('proof_of_ownership_2') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">លេខឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_num_1"  class="form-control  @error('proof_of_ownership_num_1') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_num_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="proof_of_ownership_num_2"  class="form-control  @error('proof_of_ownership_num_2') is-invalid @enderror numeric">
                                                        @error('proof_of_ownership_num_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="date" name="date_of_issue_1"  class="form-control  @error('date_of_issue_1') is-invalid @enderror numeric">
                                                        @error('date_of_issue_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="date" name="date_of_issue_2"  class="form-control  @error('date_of_issue_2') is-invalid @enderror numeric">
                                                        @error('date_of_issue_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ចេញដោយ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="issue_by_1"  class="form-control  @error('issue_by_1') is-invalid @enderror numeric">
                                                        @error('issue_by_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="issue_by_2"  class="form-control  @error('issue_by_2') is-invalid @enderror numeric">
                                                        @error('issue_by_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ទំហំក្រឡាផ្ទៃដី</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_size_1"  class="form-control  @error('area_size_1') is-invalid @enderror numeric">
                                                        @error('area_size_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="area_size_2"  class="form-control  @error('area_size_2') is-invalid @enderror numeric">
                                                        @error('area_size_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="4">ព្រំប្រទល់</td>
                                                <td>ខាងជើងទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="north_vs_1"  class="form-control  @error('north_vs_1') is-invalid @enderror numeric">
                                                        @error('north_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="north_vs_2"  class="form-control  @error('north_vs_2') is-invalid @enderror numeric">
                                                        @error('north_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងត្បូងទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="south_vs_1"  class="form-control  @error('south_vs_1') is-invalid @enderror numeric">
                                                        @error('south_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="south_vs_2"  class="form-control  @error('south_vs_2') is-invalid @enderror numeric">
                                                        @error('south_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងកើតទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="east_vs_1"  class="form-control  @error('east_vs_1') is-invalid @enderror numeric">
                                                        @error('east_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="east_vs_2"  class="form-control  @error('east_vs_2') is-invalid @enderror numeric">
                                                        @error('east_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ខាងលិចទល់នឹង</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="west_vs_1"  class="form-control  @error('west_vs_1') is-invalid @enderror numeric">
                                                        @error('west_vs_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="west_vs_2"  class="form-control  @error('west_vs_2') is-invalid @enderror numeric">
                                                        @error('west_vs_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">តម្លៃទិញ-លក់</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_price_1"  class="form-control  @error('purchase_price_1') is-invalid @enderror numeric">
                                                        @error('purchase_price_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_price_2"  class="form-control  @error('purchase_price_2') is-invalid @enderror numeric">
                                                        @error('purchase_price_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទទិញ-លក់</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_date_1"  class="form-control  @error('purchase_date_1') is-invalid @enderror numeric">
                                                        @error('purchase_date_1')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="purchase_date_2"  class="form-control  @error('purchase_date_2') is-invalid @enderror numeric">
                                                        @error('purchase_date_2')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div v-else-if="collateral_hide=='realestate'" class="collateral_land">
                        <h6><strong>ព័ត៌មានទ្រព្យ និងឯកសារដាក់បញ្ចាំ </strong></h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">

                                <div class="col-lg-12">
                                    <table class="decription table table-bordered" border="1" style="width: 100%;">
                                        <thead style="width: 100%; background-color: rgb(209, 249, 255);">
                                            <tr>
                                                <th colspan="3">ព័ត៌មានទ្រព្យបញ្ចាំ</th>
                                                <th colspan="3">ទ្រព្យ និងឯកសារដាក់បញ្ចាំ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2">ប្រភេទទ្រព្យដាក់បញ្ចាំ</td>
                                                <td></td>
                                                <td>វិញ្ញាបនប័ត្រសម្គាល់ម្ចាស់អចលនវត្ថុ</td>
                                                <td><input type="checkbox" name="reo_certificate" value="1"/></td>
                                                <td>១ ច្បាប់</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ប្រភេទឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td></td>
                                                <td>ប័ណ្ណសម្គាល់សិទ្ធិកាន់កាប់ប្រើប្រាស់ដីធ្លី</td>
                                                <td><input type="checkbox" name="land_deed" value="1"/></td>
                                                <td>១ ច្បាប់</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">កាលបរិច្ឆេទចេញឯកសារបញ្ជាក់កម្មសិទ្ធិ</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="date" name="property_date_of_issue"  class="form-control  @error('property_date_of_issue') is-invalid @enderror numeric">
                                                        @error('property_date_of_issue')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ចេញដោយ</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_issue_by"  class="form-control  @error('property_issue_by') is-invalid @enderror numeric">
                                                        @error('property_issue_by')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ទំហំក្រឡាផ្ទៃ</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_area"  class="form-control  @error('property_area') is-invalid @enderror numeric">
                                                        @error('property_area')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td rowspan="4">ព្រំប្រទល់</td>
                                                <td>ខាងជើងទល់នឹង</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_north"  class="form-control  @error('property_north') is-invalid @enderror numeric">
                                                        @error('property_north')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>ខាងត្បួងទល់នឹង</td>
                                                <td></td>
                                                
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_south"  class="form-control  @error('property_south') is-invalid @enderror numeric">
                                                        @error('property_south')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                
                                            </tr>
                                            <tr>
                                                <td>ខាងកើតទល់នឹង</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_east"  class="form-control  @error('property_east') is-invalid @enderror numeric">
                                                        @error('property_east')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>ខាងលិចទល់នឹង</td>
                                                <td></td>
                                                
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_west"  class="form-control  @error('property_west') is-invalid @enderror numeric">
                                                        @error('property_west')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃទីផ្សារ (Market Price)</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_market_price"  class="form-control  @error('property_market_price') is-invalid @enderror numeric">
                                                        @error('property_market_price')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>

                                            </tr>

                                            <tr>
                                                <td colspan="2">តម្លៃលក់បន្ទាន់ (Hot Sale)</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_hot_sale"  class="form-control  @error('property_hot_sale') is-invalid @enderror numeric">
                                                        @error('property_hot_sale')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>

                                            </tr>
                                            <tr>
                                                <td colspan="2">តម្លៃទ្រព្យដាក់បញ្ចាំ (Pawn Amount)</td>
                                                <td></td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_pawn_amount"  class="form-control  @error('property_pawn_amount') is-invalid @enderror numeric">
                                                        @error('property_pawn_amount')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>

                                            </tr>
                                        
                                            
                                            <tr>
                                            <td colspan="6"><h6><strong>លក្ខខណ្ឌនៃការដាក់បញ្ចាំសែកបន្ថែម</strong></h6></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">ដាក់បញ្ចាំ</td>
                                                <td>ធនាគារ</td>
                                                <td>តម្លៃ</td>
                                                <td>លេខ</td>
                                                <td>ថ្ងៃខែផុតកំណត់</td>

                                            </tr>
                                            <tr>
                                                <td colspan="2">មូលប្បទានប័ត្រ</td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_bank"  class="form-control  @error('property_bank') is-invalid @enderror numeric">
                                                        @error('property_bank')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_price"  class="form-control  @error('property_price') is-invalid @enderror numeric">
                                                        @error('property_price')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="property_number"  class="form-control  @error('property_number') is-invalid @enderror numeric">
                                                        @error('property_number')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="date" name="property_expire_date"  class="form-control  @error('property_expire_date') is-invalid @enderror numeric">
                                                        @error('property_expire_date')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </td>

                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>

                        <h6><strong> ភាពមិនប្រក្រតីនៃទ្រព្យ </strong></h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-12">
                                    <ol type="1">
                                        <li><label>  <input type="checkbox" value="1" name="property_torn"/>  រហែក</label></li>
                                        <li><label> <input type="checkbox" value="2" name="property_clamp"/> កឹប   </label></li>
                                        <li><label> <input type="checkbox" value="3" name="property_scratch"/> ស្នាមឆូត  </label></li>
                                        <li><label> <input type="checkbox" value="4" name="property_pierce"/>  ចោះ </label></li>
                                        <li><label>  <input type="checkbox" value="5" name="property_troks"/> ទ្រួក  </label></li>
                                       
                                    </ol>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>6. ផ្សេងៗ</label>
                                        <input type="text" name="property_other"  class="form-control  @error('property_other') is-invalid @enderror numeric">
                                        @error('property_other')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h6><strong> ការប្រគល់-ទទួលទ្រព្យដាក់បញ្ចាំ </strong></h6>
                        <hr>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-12">
                                    <ol type="1">
                                        <li><label>  <input type="checkbox" value="1" name="property_only_pawn"/>  ម្នាក់ក្នុងចំណោមភាគី<b>«ដាក់បញ្ជាំ»</b></label></li>
                                        <li><label> <input type="checkbox" value="2" name="property_all_pawn"/> ទាំងអស់គ្នានៃភាគី<b>«ដាក់បញ្ជាំ»</b>   </label></li>
                                        <li><label> <input type="checkbox" value="3" name="property_name_pawn"/> មានតែឈ្មោះ................................................នៃភាគី «ដាក់បញ្ជាំ»  </label></li>
                                    </ol>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>6. ផ្សេងៗ</label>
                                        <input type="text" name="property_other"  class="form-control  @error('property_other') is-invalid @enderror numeric">
                                        @error('property_other')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    
                    <div class="form-group">
                        <label for="file" class="control-label">{{trans_choice('client::general.file',1)}}</label>
                        <input type="file" name="file"
                               id="file"
                               class="form-control @error('file') is-invalid @enderror">
                        @error('file')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="description"
                               class="control-label">{{trans_choice('core::general.description',1)}}</label>
                        <textarea type="text" name="description" id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3" v-model="description"></textarea>
                        @error('description')
                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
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
                loan_collateral_type_id: "{{ old('loan_collateral_type_id') }}",
                name: "{{ old('name') }}",
                client_name: "{{ $client->first_name }} {{ $client->last_name }}",
                client_id: "{{ $client->id }}",
                collateral_owe: "{{ old('collateral_owe')}}",
                collateral_number: "{{ old('collateral_number')}}",
                value: "{{ old('value') }}",
                gis_code: "{{ old('gis_code')}}",
                description: `{{ old('description') }}`,
                loan_collateral_types: {!! json_encode($loan_collateral_types) !!},
                collateral_date_create: "{{ old('collateral_date_create')}}",
                collateral_expiry_date: "{{ old('collateral_expiry_date')}}",
                collateral_hide: '',
            },
            computed: {
                change_lcollateral_type() {
                    if (this.loan_collateral_type_id != "") {
                        this.loan_collateral_types.forEach(item => {
                            if (item.id == this.loan_collateral_type_id) {
                                this.collateral_hide = item.types;
                            }
                        });
                    }
                },
            },
            methods: {
                change_charge() {
                    this.amount = charges[this.loan_charge_id].amount;
                },
                onSubmit() {

                },
            }
        });
    </script>
@endsection