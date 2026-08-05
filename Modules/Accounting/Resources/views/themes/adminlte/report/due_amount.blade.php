@extends('core::layouts.master')
@section('title')
របាយការណ៍ជំពាក់ប្រាក់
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
                      
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/accounting')}}"><i class="fas fa-list"></i> {{trans_choice('report::general.report',2)}}{{trans_choice('accounting::general.accounting',1)}} </a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-cogs"></i> របាយការណ៍ជំពាក់ប្រាក់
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
        <div class="card">
            <div class="card-header">
                <!-- <h3 class="card-title">
                    របាយការណ៍ចំណូល
                    @if(!empty($start_date))
                        for period: <b>{{$start_date}} to {{$end_date}}</b>
                    @endif
                </h3> -->
               
            </div>
            <div class="card-body">
                <form method="get" action="{{Request::url()}}" class="">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="driver_id">{{trans_choice('loan::general.driver',1)}}</label>
                                <v-select label="name" :options="users" :reduce="user => user.id"
                                    v-model="driver_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off" class="vs__search @error('driver_id') is-invalid @enderror"
                                            v-bind="attributes"  v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="driver_id" v-model="driver_id">
                                @error('driver_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="start_date">កាលបរិច្ឆេទចាប់ផ្ដើម</label>
                                <flat-pickr value="{{$start_date}}"
                                            class="form-control  @error('start_date') is-invalid @enderror"
                                            name="start_date" id="start_date">
                                </flat-pickr>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label"
                                       for="end_date">កាលបរិច្ឆេទចាប់បញ្ចប់</label>
                                <flat-pickr value="{{$end_date}}"
                                            class="form-control  @error('end_date') is-invalid @enderror"
                                            name="end_date" id="end_date" required>
                                </flat-pickr>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-filter"></i> {{trans_choice('core::general.filter',1)}}
                                </button>
                            </span>
                        </div>
                        @if(!empty($end_date))
                        <div class="col-md-2 d-none" style="margin-left:-25px;margin-top:-18px;">
                            <span class="input-group-btn" style="margin-left:-20px;">
                                <div class="card-tools hidden-print">
                                    <div class="dropdown">
                                    <a href="{{url('report/accounting/income_print?start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'')}}" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> PDF</a>

                                    <a href="{{url('report/accounting/income?download=1&type=excel&start_date='.$start_date.'&end_date='.$end_date.'&driver_id='.$driver_id.'')}}" class="btn btn-success btn-sm"> <i class="fa fa-file-excel"></i> Excel</a>    
                                </div>
                                </div>
                            </span>
                        </div>
                        @endif
                    </div>
                </form>

            </div>
            <!-- /.box-body -->

        </div>
        <!-- /.box -->
        <?php 
            use KhmerDateTime\KhmerDateTime;
            if(!empty(@$_GET['start_date'])){
                if(@$_GET['start_date'] == @$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                }elseif(@$_GET['start_date'] != @$_GET['end_date']){
                    $dateTime = KhmerDateTime::parse($_GET['end_date']);
                
                }else{
                    $dateTime = KhmerDateTime::parse(now());
                }
            }else{
                $dateTime = KhmerDateTime::parse(now());
            }
           
            use Modules\Loan\Entities\Loan;
                $i=1;
            $start_date = @$_GET['start_date'];
           
        ?>
        @if(!empty($start_date))
            <div class="card" style="            
            
            ">
                <div class="card-body table-responsive p-0">
                    <div size="A4" style="padding:10px;" id="page expanse-details">                  
                        <!-- @if(!empty($logo=\Modules\Setting\Entities\Setting::where('setting_key','core.company_logo')->first()->setting_value))
                            <img src="{{asset('uploads/'.$logo)}}" alt="logo" class="text-center" style="width:5%;margin-top:20px;margin-left:65px;"/>
                        @endif    -->
                        <table style="width:100%;">
                            <tr style="margin-top:-10px;">
                                <td style="text-align:center;">                       
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;">
                                        {{$company_name}}
                                    </span>
                                </td>                               
                            </tr>
                            <tr>              
                                <td style="text-align:center;">
                                    <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:12px !important;margin-top:-15px;">
                                        {{$company_name_eng}}
                                    </span>
                                    <p  style="text-align:center;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        របាយការណ៍ជំពាក់ប្រាក់           
                                    </p>  
                                </td>                    
                            </tr>  
                            <tr>
                                <td>
                                
                                    <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:8px;"></span> 
                                                        
                                </td>
                            </tr>                
                            <tr>
                                <td>      
                                    <p  style="margin-top:10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:12px;">
                                        សាខា៖  <span style="font-style: italic;">{{ get_branchName(Auth::user()->branch_id)->name_kh }}</span>                
                                    </p>                   
                                   
                                    <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                                </td>
                            </tr>          
                            <tr>
                                
                                <td>
                                    @if($_GET['start_date']!=$_GET['end_date'])
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @elseif($_GET['start_date']==$_GET['end_date'])
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['start_date'])) }} ដល់ ថ្ងៃទី {{ date('d-m-Y', strtotime($_GET['end_date'])) }}</p>
                                    @else
                                        <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                                    @endif
                                    {{-- <p style="text-align:left;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p> --}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    
                                </td>
                            </tr>            
                            <tr>
                                <td>
                                   @php
                                    $currentName = null;

                                    $i = 1;

                                    $groupUsd = 0;
                                    $groupKhr = 0;

                                    $grandUsd = 0;
                                    $grandKhr = 0;
                                @endphp

                                <table class="table table-bordered">
                                    <tr style="background-color: #eef0f2;">
                                        <th style="font-weight:bold;font-size:12px;text-align:center">ល.រ</th>
                                        <th style="font-weight:bold;font-size:12px;text-align:center">កាលបរិច្ឆេទ</th>
                                        <th style="font-weight:bold;font-size:12px;text-align:center">អ្នកដឹក</th>
                                        <th style="font-weight:bold;font-size:12px;text-align:center">ស្ថានភាព</th>
                                        <th style="font-weight:bold;font-size:12px;text-align:center">ទឹកប្រាក់ដុល្លារ</th>
                                        <th style="font-weight:bold;font-size:12px;text-align:center">ទឹកប្រាក់ខ្មែរ</th>
                                    </tr>

                                    @foreach($data as $row)

                                        @if($currentName !== $row->delivery_name)

                                            
                                            @if($currentName !== null)
                                                <tr style="background:#f9f9f9;">
                                                    <td colspan="4" style="text-align:right; font-weight:bold;">
                                                        {{ $currentName }} Total :
                                                    </td>
                                                    <td style="font-weight:bold; text-align:center;">
                                                        {{ number_format($groupUsd, 2) }}
                                                    </td>
                                                    <td style="font-weight:bold; text-align:center;">
                                                        {{ number_format($groupKhr, 0) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @php
                                                $currentName = $row->delivery_name;
                                                $groupUsd = 0;
                                                $groupKhr = 0;
                                                $i = 1;
                                            @endphp

                                            {{-- <tr>
                                                <td colspan="6" style="font-weight:bold; color:#c00; font-size:13px;">
                                                    {{ $currentName }}
                                                </td>
                                            </tr> --}}
                                        @endif

                                        <tr>
                                            <td style="text-align:center">{{ $i++ }}</td>
                                            <td style="text-align:center">{{ $row->created_date }}</td>
                                            <td style="text-align:center">{{ $row->delivery_name }}</td>
                                            <td>
                                                @if($row->compaire == 1)
                                                    គ្រប់ចំនួន
                                                @elseif($row->compaire == 3)
                                                    លើសចំនួន
                                                @else
                                                    មិនទាន់គ្រប់ចំនួន
                                                @endif
                                            </td>

                                            <td style="text-align:center">{{ number_format($row->balance_amount_usd,2) }}</td>
                                            <td style="text-align:center">{{ number_format($row->balance_amount_khr,0) }}</td>
                                        </tr>
                                        @php
                                            $groupUsd += $row->balance_amount_usd;
                                            $groupKhr += $row->balance_amount_khr;

                                            $grandUsd += $row->balance_amount_usd;
                                            $grandKhr += $row->balance_amount_khr;
                                        @endphp

                                    @endforeach

                                    <tr style="background:#f9f9f9;">
                                        <td colspan="4" style="text-align:right; font-weight:bold;">
                                            {{ $currentName }} Total :
                                        </td>
                                        <td style="font-weight:bold; text-align:center;">
                                            {{ number_format($groupUsd, 2) }}
                                        </td>
                                        <td style="font-weight:bold; text-align:center;">
                                            {{ number_format($groupKhr, 0) }}
                                        </td>
                                    </tr>
                                    <tr style="background-color:#eef0f2;">
                                        <td colspan="4" style="text-align:right; font-weight:bold;">
                                            Grand Total :
                                        </td>
                                        <td style="font-weight:bold; text-align:center;">
                                            {{ number_format($grandUsd, 2) }}
                                        </td>
                                        <td style="font-weight:bold; text-align:center;">
                                            {{ number_format($grandKhr, 0) }}
                                        </td>
                                    </tr>
                                </table>
                                </td>
                            </tr>               
                            <tr>
                                <td>
                                    <table style="text-align:center;" class="table table-borderless">
                                        <tr>
                                            <td style="width:25%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">បានឃើញនឺងឯកភាព</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">..................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">ត្រួតពិនិត្យដោយ</h6>
                                                        <div style="padding-top: 60px;font-size:12px;">...................</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width:50%" align="center">
                                                <div class="text-right" style="font-size:12px;margin-top:-15px;">
                                                    ថ្ងៃទី...............ខែ..........................ឆ្នាំ២០២.....
                                                </div>
                                                <div>
                                                    <div class="text-center">
                                                        <h6 style="font-weight:600;font-size:12px;">គណនេយ្យករ</h6>
                                                        <div style="padding-top: 60px;;font-size:12px;">......................</div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>           
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
@section('scripts')
<script>
    var users = @json($users);
</script>

    <script>
        var app = new Vue({
            el: "#app",
            data: { 
                users:users,
                start_date: "{{old('start_date',@$_GET['start_date'])}}",
                end_date: "{{old('end_date',@$_GET['end_date'])}}",
                driver_id: Number("{{ old('driver_id', @$driver_id) }}") || null,   
            },
            methods: {
            },
        });
    </script>
@endsection
