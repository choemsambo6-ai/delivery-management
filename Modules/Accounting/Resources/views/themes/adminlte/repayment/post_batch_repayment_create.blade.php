@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection
<style>
    
    @media screen and (max-width: 600px) {
    #hidden {
        visibility: hidden;
        clear: both;
        float: left;
        margin: 10px auto 5px 20px;
        width: 28%;
        display: none;
    }
}
</style>
@section('content')
<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h6>ធ្វើប្រតិបត្ដិការសង់ត្រឡប់ប្រចាំថ្ងៃ
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                           <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h6>
                </div>
                <div class="col-sm-6" id="hidden">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">ប្រតិបត្ដិការគណនី</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report')}}">បាចប្រតិបត្ដិការ (Batch Repayment)</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('report/loan')}}">ធ្វើប្រតិបត្ដិការសង់ត្រឡប់ប្រចាំថ្ងៃ</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
     
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <form method="get" action="#">
                        {{csrf_field()}}
                        <div class="row gy-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date"
                                        class="control-label">{{trans_choice('core::general.date',1)}} (Date)</label>
                                    <flat-pickr
                                            v-model="date"
                                            class="form-control  @error('date') is-invalid @enderror"
                                            name="date" 
                                            :config="{ maxDate: 'today', minDate:new Date(new Date().getFullYear(), new Date().getMonth(), 1)  }"                         
                                            required>
                                    </flat-pickr>
                                    @error('date')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>  
                            <div class="col-md-3" id="hidden">
                                <div class="form-group">
                                    <label for="currency_id"
                                        class="control-label">{{trans_choice('core::general.currency',1)}} (Currency) </label>
                                    <v-select label="name" :options="currencies"
                                            :reduce="currency => currency.id"                                        
                                            v-model="currency_id">
                                        <template #search="{attributes, events}">
                                            <input
                                                    autocomplete="off"
                                                    class="vs__search @error('currency_id') is-invalid @enderror"
                                                    :required="!currency_id"                                           
                                                    v-bind="attributes"
                                                    v-on="events"                                           
                                            />
                                        </template>
                                    </v-select>
                                    <input type="hidden" name="currency_id"
                                        v-model="currency_id">
                                    @error('currency_id')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="branch_id"
                                        class="control-label">{{trans_choice('core::general.branch',1)}} (Branch)</label>
                                    <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                            id="branch_id" v-model="branch_id" required>
                                        <option value="" disabled
                                                selected>{{trans_choice('core::general.select',1)}}</option>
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
                            <div class="col-md-3" id="hidden">
                                <div class="form-group">
                                    <label for="reference"
                                        class="control-label">លេខយោង (Receipt No)</label>
                                    <input type="text" name="reference" v-model="reference"
                                        id="reference"
                                        class="form-control @error('reference') is-invalid @enderror">
                                    @error('reference')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="debit"
                                        class="control-label">មន្រ្ដីឥណទាន (CO-Name)</label>
                                        <v-select label="name" :options="users"
                                            :reduce="user => user.id"                                                                              
                                            v-model="users_id">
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
                            <div class="col-md-3" id="hidden">
                                <div class="form-group">
                                    <label class="control-label"
                                        for="frequency_types_id">ប្រភេទកម្ចី</label>
                                    <select class="form-control select2" name="frequency_types_id" id="frequency_types_id">
                                        <!-- <option value="" disabled
                                                selected>{{trans_choice('core::general.select',1)}}</option> -->
                                        <option value="All">All</option>
                                        @foreach($loan_frequency_types as $key)
                                            <option value="{{$key->id}}"
                                                    @if($frequency_types_id==$key->id) selected @endif>{{$key->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="hidden">
                                <div class="form-group">
                                    <label for="notes"
                                        class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                    <textarea type="text" name="notes" v-model="notes"
                                            id="notes"
                                            class="form-control @error('notes') is-invalid @enderror">
                                    </textarea>
                                    @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit"
                                class="btn btn-success btn-sm"><i class="fa fa-filter"></i> Fitter</button>
                                @if(!empty($_GET['users_id']))
                                <a href="{{url('accounting/repayment_loan/create_batch_posting?download=excel&date='.@$_GET['date'].'&loan_officer_id='.@$_GET['users_id'].'&branch_id='.@$_GET['branch_id'].'')}}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Excel</a>
                                @else
                                <button type="submit"
                                class="btn btn-success btn-sm" disabled><i class="fa fa-file-excel"></i> Excel</button>
                                @endif
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <?php 
                        if(empty($_GET['date'])){
                            $date = Date("Y-m-d");
                        }else{
                            $date = $_GET['date'];
                        }
                    ?>
                    <form method="post" action="{{url('accounting/repayment_loan/store_batch_posting')}}">
                    {{csrf_field()}}
                        <br/>
                        <?php 
                            use KhmerDateTime\KhmerDateTime;
                                $dateTime = KhmerDateTime::parse(Now());
                            use Modules\Loan\Entities\Loan;
                            
                        ?>
                        <!-- /.box -->
                        @if(!empty($_GET['users_id']))
                            <div class="card" style="          
                                    
                                        padding:10px;
                                        page-break-before: always;
                                                ">
                                    
                                    <?php 
                                    

                                
                                    $loan_officer = $_GET['users_id'];
                                    
                                    $officer_list = DB::table('users')
                                    ->join('loans','loans.loan_officer_id','users.id')
                                    ->where('loans.status','active')    
                                    ->when($loan_officer, function ($query) use ($loan_officer) {
                                        $query->where('loans.loan_officer_id',$loan_officer);
                                    })    
                                    ->selectRaw("concat(users.first_name,' ',users.last_name) as co_name,users.id")
                                    ->distinct()->get();
                                    
                                ?>
                                <input type="hidden" name="date" value="{{ $_GET['date']}}">
                                <textarea type="text" style="display:none" id="is_checked" name="is_checked" v-model="is_checked"></textarea>
                                <div class="card-body table-responsive p-0">
                                    <table>   
                                        <tr>
                                            <td>     
                                                <?php $auto =1;
                                                        $totalOutstaing = 0;
                                                        $totalAmountDue = 0;
                                                ?>
                                                @foreach($officer_list as $offi)   
                                                
                                                <table id="repayment-data" style="width:100%">
                                                    <thead>
                                                        <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Khmer OS Content';border:1px solid;padding:5px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                            <th style="text-align:center">ល.រ</th>
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">អតិថិជន</th>                           
                                                            <th style="white-space: nowrap;text-align:center;border:1px solid;padding:5px;">កូដ</th>
                                                            <th style="text-align:center;width:30px;border:1px solid;padding:5px;">យឺត</th>
                                                            <th style="text-align:center;white-space: nowrap;border:1px solid;padding:5px;">ថ្ងៃប្រមូល</th>
                                                            <th style="white-space: nowrap;text-align:center;border:1px solid;padding:5px;">រូបិយប័ណ្ណ</th>
                                                            <th style="white-space: nowrap;text-align:center;border:1px solid;padding:5px;">ប្រាក់នៅជំពាក់</th>
                                                            <!-- <th style="white-space: nowrap">ប្រាក់ដើម</th>
                                                            <th style="white-space: nowrap">ការប្រាក់</th>
                                                            <th style="white-space: nowrap">ប្រាក់ពិន័យ</th>
                                                            <th style="white-space: nowrap">សេវារដ្ឋបាល</th> -->
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">ប្រាក់ត្រូវបង់</th>
                                                            <!-- <th style="white-space: nowrap">ប្រាក់នៅសល់</th> -->
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">ជ្រើសរើស</th>
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">ប្រាក់ជាក់ស្ដែង</th>
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">ពិន័យ</th>
                                                            <th style="white-space: nowrap;border:1px solid;padding:5px;">លេខប័ណ្ណ</th>
                                                        </tr>
                                                    </thead>     
                                                    <tbody>

                                                        <?php 
                                                            $datas = DB::select("
                                                                SELECT
                                                                    CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                                                    c.mobile AS phone_number,
                                                                    v.name_kh AS village_name,
                                                                    lr.installment,
                                                                    c.id AS acc,
                                                                    l.id as loan_id,
                                                                    l.account_number,
                                                                    l.repayment_frequency_type,
                                                                    lr.due_date,
                                                                    lr.paid_by_date,
                                                                    sum(lr.principal) as principal,
                                                                    sum(lr.interest) AS interest,
                                                                    sum(lr.penalties) AS penalties,
                                                                    sum(lr.fees) as fees,
                                                                    l.currency_id,
                                                                    lr.total_due, 
                                                                    lr.total_due as due,   
                                                                    GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                    GetBalAmt(l.id) as ending_balance,       
                                                                    IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,                       
                                                                    (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                FROM loans l 
                                                                INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                INNER JOIN clients c ON c.id = l.client_id
                                                                INNER JOIN branches b ON b.id = l.branch_id
                                                                INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                LEFT JOIN villages v ON v.village_id = c.village_id
                                                                WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                            
                                                                and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                and  (lr.principal - lr.principal_repaid_derived) - (lr.interest - lr.interest_repaid_derived) - (lr.penalties - lr.penalties_repaid_derived) - (lr.fees - lr.fees_repaid_derived)>0
                                                                group by c.id,l.id                                           
                                                                ORDER BY v.name_kh,c.id asc
                                                        
                                                            ");
                                                            ?>
                                                            @foreach($datas as $key)
                                                                <?php
                                                            
                                                                    $total_due = $total_due + $key->total_due;
                                                                    $total_expected_amount = $total_expected_amount + $key->expected_amount;
                                                                    $principal = $principal + $key->principal;
                                                                    $interest = $interest + $key->interest;
                                                                    $penalties = $penalties + $key->penalties;
                                                                    $fees = $fees + $key->fees;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $outstanding =$key->outstaingAmt;
                                                                ?>
                                                                <tr style="font-size:12px;font-family: 'Khmer OS Content';border:1px solid;padding:5px;ont-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:center">
                                                                        {{$i++}}
                                                                    </td>                            
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:left">
                                                                        {{$key->client_name}}
                                                                    </td>                                                                    
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:center">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                    <td style="border:1px solid;text-align:center;white-space: nowrap">0</td>
                                                                    <td style="border:1px solid;text-align:center;white-space: nowrap">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:center">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:right;padding:5px;">{{ number_format($outstanding,0) }}</td>
                                                                
                                                                    <td style="border:1px solid;white-space: nowrap;text-align:right;padding:5px;">
                                                                            @if($key->currency_id==2)
                                                                                @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                    {{number_format(round(($key->principal+$key->interest+$key->penalties+$key->fees),-2),0)}}
                                                                                @else
                                                                                    {{number_format(round(($key->principal+$key->interest+$key->penalties+$key->fees),-2),0)}}
                                                                                @endif
                                                                            @else
                                                                                {{ number_format( ($key->principal+$key->interest+$key->penalties+$key->fees),2) }}
                                                                            @endif
                                                                    
                                                                    </td>
                                                                    
                                                                    <td style="border:1px solid;white-space: nowrap;">
                                                                        <label class="container" style="margin-right:-20px;margin-top:-14px;">
                                                                            <input type="checkbox" :id="{{ $key->loan_id }}" :value="{{ $key->loan_id }}"  v-model="is_checked">
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </td>
                                                                    <td style="border:1px solid;">
                                                                            @if($key->currency_id==2)
                                                                                @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                
                                                                                    <input type="text" class="form-control" style="background-color: #f4ff5085;" value="{{ number_format(round($key->due,-2),0)}}" name="amount_paid[]" id="amount_paid">
                                                                                @else                                                                                        
                                                                                    <input type="text" class="form-control" style="background-color: #f4ff5085;" value="{{ number_format(round($key->due,-2),0)}}" name="amount_paid[]" id="amount_paid">
                                                                                @endif
                                                                            @else
                                                                                <input type="text" class="form-control" style="background-color: #f4ff5085;" value="{{ number_format($key->due,0)}}" name="amount_paid[]" id="amount_paid">
                                                                            @endif
                                                                            <input type="hidden" class="form-control" style="background-color: #f4ff5085;" value="{{ $key->loan_id }}" name="loan_id[]" id="loan_id">
                                                                    </td>
                                                                    <td style="border:1px solid;">
                                                                        <input type="text" class="form-control" name="penalty[]" id="penalty">
                                                                    </td>
                                                                    <td style="border:1px solid;">
                                                                        <input type="text" class="form-control" name="receiptno[]" id="receiptno"> 
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                    </tbody>
                                                    <tfoot >
                                                        <tr style="border:1px solid;padding:5px;background-color: #D1F9FF;font-size:12px;font-family: 'Khmer OS Content';">
                                                            <td  style="border:1px solid;padding:5px;white-space: nowrap;text-align:center;" colspan="6">សរុបទឹកប្រាក់</td>
                                                            <td  style="border:1px solid;padding:5px;white-space: nowrap;text-align:right;">{{number_format($totalOutstaing,2)}}</td>
                                                            <td  style="border:1px solid;padding:5px;white-space: nowrap;text-align:right;">{{number_format($totalAmountDue,2)}}</td>
                                                            <td  style="border:1px solid;padding:5px;"></td>
                                                            <td  style="border:1px solid;padding:5px;"></td>
                                                            <td  style="border:1px solid;padding:5px;"></td>
                                                            <td  style="border:1px solid;padding:5px;"></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                @endforeach
                                            </td>
                                        </tr> 
                                    </table>   
                                </div>
                            </div>
                            <br/>
                        @endif

                
                        <div class="card-footer border-top ">
                            <button type="button"
                                    class="btn btn-primary  float-right "  data-toggle="modal" data-target="#confrim_approve_loan_modal" data-backdrop="static" data-keyboard="false" id="savebtn">{{trans_choice('core::general.save',1)}}</button>
                        </div>
                        <div class="modal fade" id="confrim_approve_loan_modal">
                            <div role="document" class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 id="exampleModalLabel" class="modal-title">បញ្ជាក់ការបង់ប្រាក់</h5>
                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><i class="fa fa-close">Close</i></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row gy-4">
                                            <div class="col-md-4">
                                                <div style="margin-top:20px;">សរុបទឹកប្រាក់បានបង់​ <div id="runningTotal"></div></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div style="margin-top:20px;">សរុបទឹកប្រាក់ពិន័យបានបង់​ <div id="running"></div></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div style="margin-top:20px;">ចំនួនអតិថិជនបានបង់​ <div id="total_client"></div></div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card-footer border-top">
                                       

                                        <button type="submit" class="btn btn-primary  float-right" style="margin-top:30px;">{{trans_choice('core::general.save',1)}}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
            </form>
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-body">
                        <div class="load-wrapp">
                            <div class="load-2">
                                <p style="font-family: 'Battambang', 'Roboto', sans-serif !important;white-space: nowrap;font-size:14px">សូមមេត្តារងចាំប្រព័ន្ធកំពុងរក្សាទុកប្រតិបត្ដិការ</p>
                                <div class="line"></div>
                                <div class="line"></div>
                                <div class="line"></div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div><!-- .card-preview -->
    </section>
@endsection
<style>
/* The container */
.container {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default checkbox */
.container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}

/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #17a2b8;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
  background-color: #5a6a7d;
}

/* When the checkbox is checked, add a blue background */
.container input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the checkmark when checked */
.container input:checked ~ .checkmark:after {
  display: block;
}

/* Style the checkmark/indicator */
.container .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
/* Loanding */
.load-wrapp {
  float: left;
  width: 500px;
  height: 100px;
  margin: 0 10px 10px 0;
  padding: 20px 20px 20px;
  border-radius: 5px;
  text-align: center;
  background-color: #d8d8d8;
}

.load-wrapp p {
  padding: 0 0 10px;
}
.load-wrapp:last-child {
  margin-right: 0;
}

.line {
  display: inline-block;
  width: 15px;
  height: 15px;
  border-radius: 15px;
  background-color: #4b9cdb;
}
.ring-2 {
  position: relative;
  width: 45px;
  height: 45px;
  margin: 0 auto;
  border: 4px solid #4b9cdb;
  border-radius: 100%;
}

.load-2 .line:nth-last-child(1) {
  animation: loadingB 1.5s 1s infinite;
}
.load-2 .line:nth-last-child(2) {
  animation: loadingB 1.5s 0.5s infinite;
}
.load-2 .line:nth-last-child(3) {
  animation: loadingB 1.5s 0s infinite;
}
.l-2 {
  animation-delay: 0.6s;
}
@keyframes loadingA {
  0 {
    height: 15px;
  }
  50% {
    height: 35px;
  }
  100% {
    height: 15px;
  }
}

@keyframes loadingB {
  0 {
    width: 15px;
  }
  50% {
    width: 35px;
  }
  100% {
    width: 15px;
  }
}

@keyframes loadingC {
  0 {
    transform: translate(0, 0);
  }
  50% {
    transform: translate(0, 15px);
  }
  100% {
    transform: translate(0, 0);
  }
}

@keyframes loadingD {
  0 {
    transform: rotate(0deg);
  }
  50% {
    transform: rotate(180deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

@keyframes loadingE {
  0 {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

@keyframes loadingF {
  0% {
    opacity: 0;
  }
  100% {
    opacity: 1;
  }
}

@keyframes loadingG {
  0% {
    transform: translate(0, 0) rotate(0deg);
  }
  50% {
    transform: translate(70px, 0) rotate(360deg);
  }
  100% {
    transform: translate(0, 0) rotate(0deg);
  }
}

@keyframes loadingH {
  0% {
    width: 15px;
  }
  50% {
    width: 35px;
    padding: 4px;
  }
  100% {
    width: 15px;
  }
}

@keyframes loadingI {
  100% {
    transform: rotate(360deg);
  }
}

@keyframes bounce {
  0%,
  100% {
    transform: scale(0);
  }
  50% {
    transform: scale(1);
  }
}

@keyframes loadingJ {
  0%,
  100% {
    transform: translate(0, 0);
  }

  50% {
    transform: translate(80px, 0);
    background-color: #f5634a;
    width: 25px;
  }
}
</style>
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                branch_id: "{{old('branch_id',Auth::user()->branch_id)}}",
                currency_id: 2,
                debit: "{{old('debit')}}",
                credit: "{{old('credit')}}",
                amount: "{{old('amount')}}",
                reference: "{{old('reference')}}",
                date: "{{old('date',@$date)}}",
                payment_type_id: "{{old('payment_type_id',1)}}",
                routing_code: "{{old('routing_code')}}",
                account_number: "{{old('account_number')}}",
                receipt: "{{old('receipt')}}",
                users_id: parseInt("{{old('users_id',Auth::user()->id)}}"),
                bank_name: "{{old('bank_name')}}",
                notes: "{{old('notes')}}",
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: chart_of_accounts,
                users: users,
                data: {!! json_encode(@$datas) !!},
                url: '',                
                amount_paid: [],
                is_checked: [],
                penalty: [],
                loan_id: [],
            },
            methods: {  
            }
        });
    </script>
     <script>

        $(document).ready(function () {

            $('#repayment-data').DataTable(
                {
                    "pageLength": 1000000,
                    "aoColumnDefs": [
                    { "bSearchable": false, "aTargets": [ 0,2,3,4,5,6,7,8,9 ] }
                    ],
                }
            );
            $(function() {
                    var $form = $( "#repayment-data" );
                    var $input = $form.find( "input" );

                    $input.on( "keyup", function( event ) {
                    // When user select text in the document, also abort.
                        var selection = window.getSelection().toString();
                        if ( selection !== '' ) {
                            return;
                        }
                    // When the arrow keys are pressed, abort.
                        if ( $.inArray( event.keyCode, [38,40,37,39] ) !== -1 ) {
                            return;
                        }
                        var $this = $( this );
                    
                        // Get the value.
                        var input = $this.val();
                        
                        var input = input.replace(/[\D\s\._\-]+/g, "");
                            input = input ? parseInt( input, 10 ) : 0;

                            $this.val( function() {
                                return ( input === 0 ) ? "" : input.toLocaleString( "en-US" );
                            } );
                    } );
            });
            const formatter = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'KHM',
                });

                $("#savebtn").click(function(){
                
                        //Create an Array.
                    var selected = new Array();
                    var amount_paid = new Array();
                    var penalty = new Array();
                    //Reference the CheckBoxes and insert the checked CheckBox value in Array.
                    
                    $("#repayment-data input[type=checkbox]:checked").each(function () {
                        rowindex = $(this).closest('tr').index();
                        selected.push(this.value);
                        amount_paid.push(parseFloat($('#repayment-data tbody tr:nth-child(' +(rowindex + 1) +') #amount_paid').val().replaceAll(",", "")));
                        penalty.push(parseFloat($('#repayment-data tbody tr:nth-child(' +(rowindex + 1) +') #penalty').val().replaceAll(",", "")));
                    });

                    let sum = 0;
                    let total_client=1;
                    let sum1 = 0;
                    //Display the selected CheckBox values.
                    if (selected.length > 0) {
                        for (let i = 0; i < amount_paid.length; i++ ) {
                            sum += amount_paid[i];
                            if(isNaN(penalty[i])==true){
                                sum1 += 0;
                            }else{
                                sum1 += penalty[i];
                            }
                            
                        
                           
                            total_client +=i;
                        }
                        $("#runningTotal").text(formatter.format(sum));
                        
                        $("#running").text(formatter.format(sum1));
                        $("#total_client").text((selected.length));

                    }

                // $('#exampleModal').modal('show'); 
                // $('#savebtn').hide();
            });
        });



    </script>
@endsection
