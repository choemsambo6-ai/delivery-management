@extends('core::layouts.master')
@section('title') ប្រតិបត្ដិការសង់ត្រឡប់
@endsection
@section('styles')
@stop
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-10">
                    <h5>ប្រតិបត្ដិការបិទបញ្ជីរសាច់ប្រាក់</h5>
                </div> -->
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ប្រតិបត្ដិការបិទបញ្ជីរសាច់ប្រាក់ប្រចាំឆ្នាំ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    @if($end_off_days>0)
        <div class="card">
            <div class="card-header" style="text-align:center;color:red;font-size:22px;">    
                លោកអ្នកបានធ្វើការបិទបញ្ជីររួចរាល់ហើយ អ្នកមិនអាចធ្វើការបិទម្ដង់ទៀតបានទេ។​ សូមអរគុណ!  
                <p><a href="{{url('accounting/end_off_days')}}" type="button" class="btn btn-primary">ត្រឡប់ក្រោយ</button></a>          
            </div>
        </div>
    @else
    

    <section class="content">
        <div class="card">
            <div class="card-header">                
            </div>
            <div class="card-body p-0">
            <form method="get" class="form-inline">     
                <div class="col-sm-12">
                    <br/>
                    
                    <div class="form-group">
                        <label for="date" >កាលបរិច្ឆេទបិទបញ្ជីរ</label>
                        <select style="margin-left:20px" class="form-control @error('year') is-invalid @enderror"
                                name="year"
                                v-model="year"
                                id="year" required>
                            <option value="" disabled
                                    selected>{{trans_choice('core::general.select',1)}}</option>
                                    <?php
                                        for ($years = 2020; $years <= date('Y'); $years++) {
                                        echo '<option value="'.$years.'">' . $years . '</option>';
                                        }
                                    ?>
                        </select>
                        @error('year')
                        <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        
                        <button type="submit" class="btn btn-primary" style="margin-left:10px;">ជ្រើសរើសឆ្នាំ</button>
                        <?php 
                            $time_now = date("Y");
                            $year = @$_GET['year'];
                           
                        ?>
                        @if( !empty($year) && $year < $time_now )
                        <a href="{{url('accounting/end_off_year/backyear/'.$year.'')}}" class="btn btn-success" style="margin-left:5px"><i class="fas fa-print"></i>Print</a>
                        @endif
                    </div>
                    <br/>
                </div>
            </form>
            <?php 
                $year = @$_GET['year'];
            
                if(empty($year)){
                    $year = Date("Y");
                }else{
                    $year = $_GET['year'];
                }
                
                $date =date('Y-m-d');
            ?>
            <form method="post" action="{{url('accounting/end_off_year/store')}}" class="form-inline">                
              
                {{csrf_field()}}
                <br/>
                <br/>
                <br/>
                <input type="hidden" value="0" name="end_off_day">
                <table id="data-table" class="table table-bordered">
                    <thead>
                    <tr>
                        <th rowspan="2" style="vertical-align: middle;">
                            <a href="{{table_order_link('id')}}">
                                ល.រ
                            </a>
                        </th>
                        <th rowspan="2" style="vertical-align: middle;">
                            ប្រភេទប្រតិបត្ដិការប្រចាំខែ
                        </th>
                        <th  rowspan="2" style="text-align:center;  line-height:normal;vertical-align: middle;">
                            ចំណូលប្រចាំខែ
                        </th>
                        <th rowspan="2" style="text-align:center;vertical-align: middle;">
                            ចំណាយប្រចាំខែ
                        </th>
                        <th colspan="2" style="text-align:center;vertical-align: middle;">
                            Fixed Asset មិនទាន់រំលោះ
                        </th>       
                    </tr>
                    <tr>
                        <th style="vertical-align: middle;">
                            <div class="row">
                                <div class="col-md-4">ប្រភេទ Asset</div>
                                <div class="col-md-4">ទឹកប្រាក់សរុបរំលស់</div>
                                <div class="col-md-4">ស្ថានភាព</div>

                            </div>
                        </th>
                        
                    </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($year)){?>
                        <?php
                          $Month_in_year = DB::select("SELECT * FROM `calendar` c WHERE c.`YearNumber`='".$year."'");
                           foreach($Month_in_year as $month) {
                            $date_start =date('Y-m-01',strtotime($month->EOMDate));
                            $date_end = date('Y-m-d',strtotime($month->EOMDate));
                            $incomes = DB::select("SELECT 
                            SUM(fun_totalincomeByGl(id,'".$date_start."','".$date_end."')) AS income
                            FROM chart_of_accounts WHERE branch_id='".auth::user()->branch_id."' AND account_type ='income'");
                      
                           $expsances = DB::select("
                            SELECT 
                             SUM(fun_totalexpenseByGl(id,'".$date_start."','".$date_end."')) AS exspace
                             FROM chart_of_accounts WHERE branch_id='".auth::user()->branch_id."' AND account_type ='expense'
                             ");
                            
                            $asset = DB::select("
                                SELECT 
                                    atp.`name`,
                                    SUM(ad.`depreciation_value`) AS amounts
                                FROM asset_depreciation ad
                                INNER JOIN assets a ON a.id = ad.asset_id
                                INNER JOIN asset_types atp ON atp.id = a.asset_type_id
                                WHERE eom='".$date_end."' AND depreciation_status IS NULL AND a.branch_id='".auth::user()->branch_id."'
                                GROUP BY atp.id ");
                            $dateTime = \KhmerDateTime\KhmerDateTime::parse($month->EOMDate);
                        ?>

                        <tr>
                            <td style="vertical-align: middle;margin:0;text-align:center">{{$month->MonthNumber}}</td>
                            <td style="margin:0;vertical-align: middle;"><span style="margin-left:10px;">{{  $dateTime->fullMonth() }}</span></td>
                            <td style="vertical-align: middle;margin:0;text-align:right"><span>@if(!empty($incomes)) {{number_format($incomes[0]->income,0)}} @else 0 @endif
                            </span></td>
                            <td style="vertical-align: middle;margin:0;padding:5px;text-align:right">@if(!empty($expsances)) {{number_format($expsances[0]->exspace,0)}} @else 0 @endif</td>
                            <td colspan="2" style="vertical-align: middle;">
                               <div class="row">
                                   <?php $i=0; if(!empty($asset)){ ?>
                                    @foreach($asset as $item)
                                     <?php $i++ ?>
                                    <div class="col-md-4">{{$i}}-{{$item->name}}</div>
                                    <div class="col-md-4 text-center">{{$item->amounts}}</div>
                                    <div class="col-md-4"><span class="badge badge-warning">មិនទាន់ចុះចំណាយ</span></div>
                                    @endforeach
                                    <?php } ?>
                               </div>
                                
                            </td>
                        </tr>
                        <?php }}?>
                       
                    </tbody>
                 
                    <footer>
                        <tr>
                            <td colspan="5" style="background-color: #dee2e6;text-align:center"></td>
                        </tr>
                        <tr>   
                                                 
                            <td style="text-align:right;font-weight:bold;font-style: italic;"></td>                            
                            <td>
                                <input type="number" name="balance_cash_on_head"
                                    id="balance_cash_on_head"
                                    placeholder="បញ្ចលទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង"
                                    class="form-control numeric @error('balance_cash_on_head') is-invalid @enderror" step='any'>
                            </td>
                            <td >
                                <input type="number" name="balance_cash_on_head_usd"
                                    id="balance_cash_on_head_usd"
                                    placeholder="បញ្ចលទឹកប្រាក់ក្នុងដៃជាក់ស្ដែង"
                                    class="form-control numeric @error('balance_cash_on_head_usd') is-invalid @enderror" step='any'>
                            </td>
                            <td colspan="2">
                                <?php 
                                 $time_now = date("Y-m-d");
                                ?>
                                  <button type="submit" class="btn btn-success ">Confirm Balance</button>
                                @if($time_now==$date)
                                    <button type="submit" class="btn btn-success d-none">Confirm Balance</button>
                                @else
                                <button type="submit" class="btn btn-success d-none">Confirm Balance</button>
                                    <!-- <button type="submit" class="btn btn-success" disabled>Confirm Balance</button> -->
                                @endif
                            </td>
            
                        </tr>        
                    </footer>
                </table>
            </form>
            </div>
            
        </div>
    </section>
    @endif

@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                records:'',
                selectAll: false,
                date: "{{old('date',@$date)}}",
                year: parseInt("{{old('year')}}"),
                
                selectedRecords: []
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
    </script>
@endsection
