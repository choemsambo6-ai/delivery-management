@extends('core::layouts.master')
@section('title')
{{trans_choice('accounting::general.add_deno',1)}}
@endsection
@section('content')

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                
                <!-- <div class="col-sm-6">
                    <h6>
                        ប្រតិបត្ដិការផ្ទៀងផ្ទាត់សាច់ប្រាក់
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div> -->

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"> <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('accounting/deno/create')}}"> <i class="fas fa-eye"></i> ប្រតិបត្ដិការផ្ទៀងផ្ទាត់សាច់ប្រាក់</a>
                        </li>
                        <li class="breadcrumb-item active"> <i class="fas fa-plus"></i> បន្ថែមថ្មី</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{url('accounting/deno/store')}}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <!-- <h4 class="text-center">ប្រគល់ទទួលក្រដាស់ប្រាក់</h4>
                <p class="text-center">ថ្ងៃ ពុធ ទី ២៥ខែ   មករា   ឆ្នាំ 2023</p> -->
                <div class="card-body">                    
                    <div class="row gy-4">
                        <div class="col-sm-4">
                            <div class="radio">
                            <label>
                                <!-- <input type="radio" name="clear_deno_from_id" id="optionsRadios2" value="2" v-model="clear_deno" v-on:change="is_clear_deno"> -->
                                  <span style="margin-left:10px;">​ទទួលសាច់ប្រាក់ជាមួយបុគ្គលិក</span>
                            </label>
                            </div>
                        </div>
                        
                        <div class="col-sm-4">
                           
                            <label>
                                កាលបរិច្ឆេទ
                            </label>
                            
                        </div>
                        
                    </div>
                    <div class="row gy-4">
                       
                        <div class="col-sm-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                   
                                    <v-select label="name" :options="users"
                                            :reduce="user => user.id"       
                                            v-on:input="getClearAdv"                                  
                                            v-model="users_id" :disabled = "disabled">
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('users_id') is-invalid @enderror"
                                                    v-bind="attributes"
                                                    v-bind:required="!users_id"
                                                                                           
                                                    v-on="events"
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="users_id"
                                        v-model="users_id">
                                    @error('users_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>   
                        </div>
                        <div class="col-sm-3">
                        
                                <flat-pickr
                                        v-model="submit_deno_date"
                                        class="form-control  @error('submit_deno_date') is-invalid @enderror"
                                        name="submit_deno_date" id="submit_deno_date" required>
                                </flat-pickr>
                                @error('submit_deno_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            
                        </div>
                    </div>
                    <div class="row gy-4">
                        <div class="col-sm-3">
                            <table>
                                <thead>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th colspan="4" class="text-center bg-info">តារាងផ្ទៀងផ្ទាត់(ប្រាក់រៀល)</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">ប្រភេទលុយ</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">គុណ</td>
                                        <td style="border-right:1px solid;white-space: nowrap;width:80px;text-align:center">ចំនួន</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">សរុប</td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">100,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_100000" v-model="khr_100000" v-on:input="khr100000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_100000" v-model="total_khr_100000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">50,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_50000" v-model="khr_50000"  v-on:input="khr50000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_50000" v-model="total_khr_50000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">30,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_30000" v-model="khr_30000"  v-on:input="khr30000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_30000" v-model="total_khr_30000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">20,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_20000" v-model="khr_20000" v-on:input="khr20000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_20000" v-model="total_khr_20000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">15,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_15000" v-model="khr_15000" v-on:input="khr15000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_15000" v-model="total_khr_15000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">10,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_10000" v-model="khr_10000" v-on:input="khr10000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_10000" v-model="total_khr_10000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">5,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_5000" v-model="khr_5000" v-on:input="khr5000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_5000" v-model="total_khr_5000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">2,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_2000" v-model="khr_2000" v-on:input="khr2000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_2000" v-model="total_khr_2000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">1,000</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_1000" v-model="khr_1000" v-on:input="khr1000" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_1000" v-model="total_khr_1000" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">500</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;width:150px"><input type="number" name="khr_500" v-model="khr_500" v-on:input="khr500" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_500" v-model="total_khr_500" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">100</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="khr_100" v-model="khr_100" v-on:input="khr100" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_khr_100" v-model="total_khr_100" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:right" colspan="2" class=" bg-info"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center" class="bg-info">ទឹកប្រាក់ក្នុង Deno <br/><input type="text" name="grand_total_khr" style="width:80px;" v-model="grand_total_khr" readonly class="total_denokh"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center" class="bg-info">ទឹកប្រាក់ទទួលបានពី<br/><input type="text" name="grand_total_khr_co" style="width:100px;" v-model="grand_total_khr_co" readonly class="total_denokh" ></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-sm-3">
                            <table>
                                <thead>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <th colspan="4" class="text-center bg-info">តារាងផ្ទៀងផ្ទាត់(ប្រាក់ដុល្លារ)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">ប្រភេទលុយ</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">គុណ</td>
                                        <td style="border-right:1px solid;white-space: nowrap;width:80px;text-align:center">ចំនួន</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">សរុប</td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">100</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_100" v-model="usd_100" v-on:input="usd100" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_100" v-model="total_usd_100" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">50</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_50" v-model="usd_50" v-on:input="usd50" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_50" v-model="total_usd_50" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">20</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_20" v-model="usd_20" v-on:input="usd20" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_20" v-model="total_usd_20" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">10</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_10" v-model="usd_10" v-on:input="usd10" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_10" v-model="total_usd_10" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">5</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_5" v-model="usd_5" v-on:input="usd5" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_5" v-model="total_usd_5" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">2</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_2" v-model="usd_2" v-on:input="usd2" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_2" v-model="total_usd_2" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">1</td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center">X</td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="number" name="usd_1" v-model="usd_1" v-on:input="usd1" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;"><input type="text" name="total_usd_1" v-model="total_usd_1" readonly style="width:80px;"></td>
                                    </tr>
                                    <tr style="border:1px solid;background-color: #D1F9FF;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:right" colspan="2" class=" bg-info"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center" class="bg-info">ទឹកប្រាក់ក្នុង Deno<br/><input type="text" name="grand_total_usd" v-model="grand_total_usd" readonly class="total_denokh" style="width:80px;"></td>
                                        <td style="border-right:1px solid;white-space: nowrap;text-align:center" class="bg-info">
                                            ទឹកប្រាក់ទទួលបានពី 
                                            <br/><input type="text" name="grand_total_co_usd" v-model="grand_total_usd_co" readonly style="width:100px;">
                                        </td>
                                    </tr>                              
                                </tbody>
                            </table>                       
                        </div>  
                        
                        <div class="col-md-12">
                            <br/>
                            <table>
                                <tr>
                                    <td style="text-align:center"></td>
                                    <td>ប្រភេទប្រតិបត្ដិការ</td>
                                    <td>ទឹកប្រាក់</td>
                                
                                </tr>
                                <tr>
                                    <td style="text-align:center">1-</td>
                                    <td>ទឹកប្រាក់ស្នើរសុំ</td>
                                    <td><input type="text" v-model="advanceAmt" style="border:none"> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:center">2-</td>
                                    <td>ទឹកប្រាក់បើកកម្ចីអោយអតិថិជន</td>
                                    <td><input type="text" v-model="disbursementAmt" style="border:none"></td>
                                </tr>
                                <tr>
                                    <td style="text-align:center">3-</td>
                                    <td>ទឹកប្រាក់ទទួលបានពីអតិថិជន​(សេវា,ពិន័យ,ការប្រាក់,ប្រាក់ដើម)</td>
                                    <td><input type="text" v-model="repaymentAmt" style="border:none"></td>
                                </tr>
                                <tr>
                                    <td style="text-align:center">4-</td>
                                    <td>ទឹកប្រាក់ទទួលបានពីអតិថិជនពេលបើកកម្ចី​(សេវារដ្ធបាល)</td>
                                    <td><input type="text" v-model="feeAmt" style="border:none"></td>
                                </tr>
                            </table>
                        </div>

                    </div>                    
                </div>  
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                    class="btn btn-primary  float-right">@lang('general.save')</button>
                </div>             
            </div><!-- .card-preview -->
        </form>
    </section> 
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                date: "{{old('date')}}",
                khr_100000: 0,               
                khr_50000: 0,
                khr_30000: 0,
                khr_20000: 0,
                khr_15000: 0,
                khr_10000: 0,
                khr_5000: 0,
                khr_2000: 0,
                khr_1000: 0,                
                khr_500: 0,
                khr_100: 0,                
                total_khr_100000: 0,
                total_khr_50000: 0,
                total_khr_30000: 0,
                total_khr_20000: 0,
                total_khr_15000: 0,
                total_khr_10000: 0,
                total_khr_5000: 0,
                total_khr_2000: 0,
                total_khr_1000: 0,
                total_khr_500: 0,
                total_khr_100: 0,
                grand_total_khr: 0,
                grand_total_khr_co:0,

                orggrand_total_khr: 0,
                // USD
                usd_100: 0,
                usd_50: 0,
                usd_20: 0,
                usd_10: 0,
                usd_5: 0,
                usd_2: 0,
                usd_1: 0,
                total_usd_100: 0,
                total_usd_50: 0,
                total_usd_20: 0,
                total_usd_10: 0,
                total_usd_5: 0,
                total_usd_2: 0,
                total_usd_1: 0,               
                orggrand_total_usd:0,
                grand_total_usd:0,
                grand_total_usd_co:0,
                users: users,
                clear_deno: 0,
                users_id: parseInt("{{old('users_id')}}"),
                submit_deno_date: "{{old('submit_deno_date',date("Y-m-d"))}}",
                disabled: false,
                clear_deno_from: '',
                advanceAmt: 0 ,
                disbursementAmt: 0,
                repaymentAmt: 0,
                feeAmt:0,
            },
           
            methods: {   
                is_clear_deno(){
                    if(this.clear_deno==2){
                      this.disabled= false;
                      this.clear_deno_from = "o";
                    }else{
                      this.disabled= true;
                      this.clear_deno_from = "Teller Deno";
                    }
                },
                khr100000(){
                    this.total_khr_100000 = this.khr_100000 * 100000; 
                    this.totalDenokhr();                   
                },
                khr50000(){
                    this.total_khr_50000 = this.khr_50000 * 50000;
                    this.totalDenokhr();
                },
                khr30000(){
                    this.total_khr_30000 = this.khr_30000 * 30000;
                    this.totalDenokhr();
                },
                khr20000(){
                    this.total_khr_20000 = this.khr_20000 * 20000;
                    this.totalDenokhr();
                },
                khr15000(){
                    this.total_khr_15000 = this.khr_15000 * 15000;
                    this.totalDenokhr();
                },
                khr10000(){
                    this.total_khr_10000 = this.khr_10000 * 10000;
                    this.totalDenokhr();
                },
                khr5000(){
                    this.total_khr_5000 = this.khr_5000 * 5000;
                    this.totalDenokhr();
                },
                khr2000(){
                    this.total_khr_2000 = this.khr_2000 * 2000;
                    this.totalDenokhr();
                },
                khr1000(){
                    this.total_khr_1000 = this.khr_1000 * 1000;
                    this.totalDenokhr();
                },
                khr500(){
                    this.total_khr_500 = this.khr_500 * 500;
                    this.totalDenokhr();
                },
                khr100(){
                    this.total_khr_100 = this.khr_100 * 100;
                    this.totalDenokhr();
                },
                totalDenokhr(){
                    this.orggrand_total_khr = this.total_khr_100000 +
                    this.total_khr_50000+
                    this.total_khr_30000+
                    this.total_khr_20000+
                    this.total_khr_15000+
                    this.total_khr_10000+
                    this.total_khr_5000+
                    this.total_khr_2000+
                    this.total_khr_1000+
                    this.total_khr_500+
                    this.total_khr_100;
                    this.grand_total_khr = this.orggrand_total_khr;
                },

                // USD
                usd100(){
                    this.total_usd_100 = this.usd_100 * 100;
                    this.totaldenousd();
                },
                usd50(){
                    this.total_usd_50 = this.usd_50 * 50;
                    this.totaldenousd();
                },
                usd20(){
                    this.total_usd_20 = this.usd_20 * 20;
                    this.totaldenousd();
                },
                usd10(){
                    this.total_usd_10 = this.usd_10 * 10;
                    this.totaldenousd();
                },
                usd5(){
                    this.total_usd_5 = this.usd_5 * 5;
                    this.totaldenousd();
                },
                usd2(){
                    this.total_usd_2 = this.usd_2 * 2;
                    this.totaldenousd();
                },
                usd1(){
                    this.total_usd_1 = this.usd_1 * 1;
                    this.totaldenousd();
                },
                totaldenousd(){
                    this.orggrand_total_usd = this.total_usd_100 +
                    this.total_usd_50+
                    this.total_usd_20+
                    this.total_usd_10+
                    this.total_usd_5+
                    this.total_usd_2+
                    this.total_usd_1;
                    this.grand_total_usd = this.orggrand_total_usd;
                },
                change_co() {

                    if (this.users_id != "") {
                        this.is_load = true;
                        axios.get('getCoRepay/'+this.users_id)
                        .then((response)=>{                      
                        this.grand_total_usd_co = response.data.denoAmountUSD;
                        this.grand_total_khr_co = response.data.denoAmountKHR;
                        
                        this.is_load = false;
                        });
                    
                    }
                },
                getClearAdv(){
                    axios.get('get_ClearAdv/'+this.users_id+'/'+this.submit_deno_date)
                     .then((response)=>{
                       this.advanceAmt = response.data.CashAdv;
                       this.disbursementAmt = response.data.Disb;
                       this.repaymentAmt = response.data.Repay;
                       this.feeAmt = response.data.FeeAmt;
                     })
                }
             }
        })
    </script>
@endsection
