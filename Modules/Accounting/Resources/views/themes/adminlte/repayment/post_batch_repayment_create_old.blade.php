@extends('core::layouts.master')
@section('title')
    បង្កើតប្រតិបត្ដិការ
@endsection

@section('content')

    <section class="content" id="app">
        <a href="#" onclick="window.history.back()"
            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
        </a>
       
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
                                        required>
                                </flat-pickr>
                                @error('date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>  
                        <div class="col-md-3">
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
                        <div class="col-md-3">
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
                        <div class="col-md-3">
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
                        <div class="col-md-6">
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
                        <div class="col-md-1">
                            <button type="submit"
                                    class="btn btn-primary  float-left">Fitter</button>
                        </div>
                    </div>

                    </form>
                    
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
                                    $officer_list = DB::table('users')->join('loans','loans.loan_officer_id','users.id')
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
                                                    <?php $auto =1;?>
                                                    @foreach($officer_list as $offi)   
                                                    
                                                    <table class="table table-bordered table-condensed table-hover" id="repayment-data">
                                                        <thead>
                                                            <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <!-- <th style="text-align:center">ល.រ</th> -->
                                                                <th style="white-space: nowrap">{{trans_choice('client::general.client',1)}}</th>                           
                                                                <th style="white-space: nowrap;text-align:center;">កូដអតិថិជន</th>
                                                                <th style="text-align:center;width:30px;">យឺត</th>
                                                                <th style="text-align:center;white-space: nowrap;">ថ្ងៃប្រមូលប្រាក់</th>
                                                                <th style="white-space: nowrap;text-align:center;">រូបិយប័ណ្ណ</th>
                                                                <th style="white-space: nowrap;text-align:center;">ទឹកប្រាក់ជំពាក់នៅសល់</th>
                                                                <!-- <th style="white-space: nowrap">ប្រាក់ដើម</th>
                                                                <th style="white-space: nowrap">ការប្រាក់</th>
                                                                <th style="white-space: nowrap">ប្រាក់ពិន័យ</th>
                                                                <th style="white-space: nowrap">សេវារដ្ឋបាល</th> -->
                                                                <th style="white-space: nowrap;">ទឹកប្រាក់ត្រូវបង់</th>
                                                                <!-- <th style="white-space: nowrap">ប្រាក់នៅសល់</th> -->
                                                                <th style="white-space: nowrap;">ជ្រើសរើសការបង់ប្រាក់</th>
                                                                <th style="white-space: nowrap;">ទឹកប្រាក់ជាក់ស្ដែង</th>
                                                                <th style="white-space: nowrap;">ពិន័យ</th>
                                                            </tr>
                                                        </thead>     
                                                        <tbody>

                                                            <?php 
                                                            if($frequency_types_id!='All'){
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
                                                                        sum(lr.principal - lr.principal_repaid_derived) as principal,
                                                                        sum(lr.interest - lr.interest_repaid_derived) AS interest,
                                                                        sum(lr.penalties - lr.penalties_repaid_derived) AS penalties,
                                                                        sum(lr.fees - lr.fees_repaid_derived) as fees,
                                                                        l.currency_id,
                                                                        lr.total_due, 
                                                                        lr.total_due as due,   
                                                                        GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                        GetBalAmt(l.id) as ending_balance,                              
                                                                        (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                    FROM loans l 
                                                                    INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN branches b ON b.id = l.branch_id
                                                                    INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                    LEFT JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    and lr.total_due>0
                                                                    and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                    group by c.id,l.id                                           
                                                                    ORDER BY lr.due_date asc
                                                               
                                                                ");
                                                                
                                                            }else{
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
                                                                        sum(lr.principal - lr.principal_repaid_derived) as principal,
                                                                        sum(lr.interest - lr.interest_repaid_derived) AS interest,
                                                                        sum(lr.penalties - lr.penalties_repaid_derived) AS penalties,
                                                                        sum(lr.fees - lr.fees_repaid_derived) as fees,
                                                                        l.currency_id,
                                                                        lr.total_due, 
                                                                        lr.total_due as due,   
                                                                        GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstaingAmt,
                                                                        GetBalAmt(l.id) as ending_balance,                              
                                                                        (lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived) expected_amount
                                                                    FROM loans l 
                                                                    INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                                                                    INNER JOIN clients c ON c.id = l.client_id
                                                                    INNER JOIN branches b ON b.id = l.branch_id
                                                                    INNER JOIN loan_products p ON p.id = l.loan_product_id
                                                                    LEFT JOIN villages v ON v.village_id = c.village_id
                                                                    WHERE l.`status`='active' AND l.loan_officer_id='$offi->id' and lr.due_date between '".$_GET['date']."' and '".$_GET['date']."'
                                                                    and lr.total_due>0
                                                                    
                                                                    and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime($_GET['date']))."',l.id,0),0)<=1
                                                                    group by c.id,l.id                                           
                                                                    ORDER BY lr.due_date asc
                                                               
                                                                ");
                                                            }
                                                            ?>
                                                            <?php
                                                                $total_due = 0;
                                                                $principal = 0;
                                                                $interest = 0;
                                                                $penalties = 0;
                                                                $fees = 0;
                                                                $total_expected_amount = 0;
                                                                $outstanding = 0;
                                                                $i = 1;
                                                                $ending_balance = 0;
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
                                                                        <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                                                          
                                                                            <td style="white-space: nowrap">
                                                                                {{$key->client_name}}
                                                                            </td>                                                                    
                                                                            <td style="white-space: nowrap">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                            <td style="text-align:center;white-space: nowrap">0</td>
                                                                            <td style="text-align:center;white-space: nowrap">{{ date('d-m-Y', strtotime($key->due_date)) }}</td>
                                                                            <td style="white-space: nowrap">@if($key->currency_id==1) USD @else KHR @endif</td>
                                                                            <td style="white-space: nowrap">{{ number_format($outstanding,2) }}</td>
                                                                        
                                                                            <td>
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
                                                                            
                                                                            <td style="white-space: nowrap;">
                                                                                <label class="container" style="margin-right:-25px;">
                                                                                    <input type="checkbox" :id="{{ $key->loan_id }}" :value="{{ $key->loan_id }}"  v-model="is_checked" @change="check($event)">
                                                                                    <span class="checkmark"></span>
                                                                                </label>
                                                                            </td>
                                                                            <td>
                                                                                    @if($key->currency_id==2)
                                                                                        @if(substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)<=49 && substr($key->principal+$key->interest+$key->penalties+$key->fees,-2)>=01)                                                           
                                                                                        
                                                                                            <input type="text" class="form-control" value="{{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}" name="amount_paid[]" id="amount_paid">
                                                                                        @else                                                                                        
                                                                                            <input type="text" class="form-control" value="{{ round($key->principal+$key->interest+$key->penalties+$key->fees,-2)}}" name="amount_paid[]" id="amount_paid">
                                                                                        @endif
                                                                                    @else
                                                                                    
                                                                                        <input type="text" class="form-control" value="{{ $key->principal+$key->interest+$key->penalties+$key->fees}}" name="amount_paid[]" id="amount_paid">
                                                                                    @endif
                                                                                    <input type="hidden" class="form-control" value="{{ $key->loan_id }}" name="loan_id[]" id="loan_id">
                                                                            </td>
                                                                            <td>
                                                                                <input type="text" class="form-control" name="penalty[]" v-model="penalty">
                                                                            </td>
                                                                        </tr>

                                                                    @endforeach
                                                                    <?php
                                                            $branch_id = $_GET['branch_id'];
                                                            $end_date = $_GET['date'];
                                                            if($frequency_types_id!='All'){
                                                            $data = DB::select(
                                                                "SELECT 
                                                                l.id,
                                                                CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                c.mobile,
                                                                c.id AS client_id,
                                                                v.name_kh AS villages_name,
                                                                l.currency_id,
                                                                l.repayment_frequency_type,
                                                                c.id as acc,
                                                                l.id as loan_id,
                                                                l.account_number,
                                                                GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                GetBalAmt(l.id) as ending_balance,
                                                                GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                FROM loans l
                                                                INNER JOIN clients c ON c.id = l.client_id
                                                                INNER JOIN villages v ON v.village_id = c.village_id
                                                                WHERE l.loan_officer_id ='".$offi->id."'
                                                                and l.repayment_frequency_type = '".$frequency_types_id."'
                                                                and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                            );
                                                        }else{
                                                            $data = DB::select(
                                                                "SELECT 
                                                                l.id,
                                                                CONCAT(c.first_name,' ',c.last_name) AS client,
                                                                c.mobile,
                                                                c.id AS client_id,
                                                                v.name_kh AS villages_name,
                                                                l.currency_id,
                                                                l.repayment_frequency_type,
                                                                c.id as acc,
                                                                l.id as loan_id,
                                                                l.account_number,
                                                                GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
                                                                IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
                                                                IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                                                                IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                                                                IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                                                                IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                                                                IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                                                                GetBalAmt(l.id) as ending_balance,
                                                                GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) AS outstandingAmt
                                                                FROM loans l
                                                                INNER JOIN clients c ON c.id = l.client_id
                                                                INNER JOIN villages v ON v.village_id = c.village_id
                                                                WHERE l.loan_officer_id ='".$offi->id."'
                                                                
                                                                and IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>1                                                                
                                                                ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
                                                            );
                                                        }
                                                        ?>
                                                        <?php
                                                                
                                                                $total_principal_overdue = 0;
                                                                $total_interest_overdue = 0;
                                                                $total_fees_overdue = 0;
                                                                $total_penalties_overdue = 0;
                                                                $total_arrears_amount = 0;
                                                                $outstanding = 0;
                                                                $totalOutstaing = 0;
                                                                $totalAmountDue = 0;

                                                                $i=1;
                                                                $ending_balance = 0;
                                                                ?>
                                                                @foreach($data as $key)
                                                                <?php 
                                                                    $total_principal_overdue = $total_principal_overdue+$key->principal_overdue;
                                                                    $total_interest_overdue = $total_interest_overdue+$key->interest_overdue;
                                                                    $total_penalties_overdue = $total_penalties_overdue+$key->penalties_overdue;
                                                                    $total_fees_overdue = $total_fees_overdue + $key->fees_overdue;
                                                                    $total_arrears_amount = $total_arrears_amount + $key->total_overdue;
                                                                    $ending_balance = $ending_balance + $key->ending_balance;
                                                                    $outstanding = $key->outstandingAmt;
                                                                    
                                                                ?>
                                                                    <tr>
                                                                       
                                                                        <td style="white-space: nowrap;text-align:center;">
                                                                            {{$key->client}}
                                                                        </td>
                                                                                                                                                        
                                                                        <td style="white-space: nowrap;text-align:center;">{{trim(sprintf("%'.06d\n",$key->acc))}}</td>
                                                                        <td style="white-space: nowrap;text-align:center;">{{ $key->ageofloan }}</td>
                                                                        <td style="white-space: nowrap;text-align:center;">{{ date('d-m-Y', strtotime($key->DateArrea)) }}</td>
                                                                        <td style="text-align:center;">@if($key->currency_id==1) USD @else KHR @endif</td> 
                                                                        <td style="white-space: nowrap">{{ number_format($outstanding,2) }}</td>

                                                                        <td style="white-space: nowrap">
                                                                        
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)
                                                                                        {{number_format(round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100,-2),0)}}
                                                                                    @else
                                                                                        {{number_format(round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2),0)}}

                                                                                    @endif
                                                                                @else
                                                                                    {{number_format($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,2)}}

                                                                                @endif
                                                                                                                            
                                                                        </td>
                                                                        <td style="white-space: nowrap;">
                                                                                <label class="container" style="margin-right:-25px;">
                                                                                    <input type="checkbox" :id="{{ $key->loan_id }}" :value="{{ $key->loan_id }}"  v-model="is_checked"  @change="check($event)">
                                                                                    <span class="checkmark"></span>
                                                                                </label>
                                                                            </td>
                                                                        <td style="white-space: nowrap;text-align:center;">
                                                                                @if($key->currency_id==2)
                                                                                    @if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01)                                                           
                                                                                    
                                                                                        <input type="text" class="form-control" value="{{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}" name="amount_paid[]" id="amount_paid">
                                                                                    @else                                                                                        
                                                                                        <input type="text" class="form-control" value="{{ round($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)}}" name="amount_paid[]" id="amount_paid">
                                                                                    @endif
                                                                                @else
                                                                                
                                                                                    <input type="text" class="form-control" value="{{ $key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue}}" name="amount_paid[]" id="amount_paid">
                                                                                @endif
                                                                                <input type="hidden" class="form-control" value="{{ $key->loan_id }}" name="loan_id[]" id="loan_id">
                                                                        </td>
                                                                        <td style="white-space: nowrap;text-align:center;">
                                                                            <input type="text" class="form-control" name="penalty[]" v-model="penalty">
                                                                        </td>
                                                                    </tr>
                                                                    <?php 
                                                                        $totalOutstaing = $totalOutstaing+$outstanding;
                                                                        if($key->currency_id==2){
                                                                            
                                                                            if(substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)<=49 && substr($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue,-2)>=01){
                                                                                $totalAmountDue =$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue + 100);
                                                                           
                                                                            }else{
                                                                                $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                            }
                                                                        }else{

                                                                            $totalAmountDue=$totalAmountDue+ ($key->principal_overdue+$key->interest_overdue+$key->penalties_overdue+$key->fees_overdue);
                                                                        }
                            
                                                                    ?>
                                                                @endforeach
                                                        </tbody>
                                                        <tfoot >
                                                            <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                                                <td  style="white-space: nowrap;text-align:center;" colspan="5">សរុបទឹកប្រាក់</td>
                                                                <td  style="white-space: nowrap;text-align:center;">{{number_format($totalOutstaing,2)}}</td>
                                                                <td  style="white-space: nowrap;text-align:left;" colspan="4">{{number_format($totalAmountDue,2)}}</td>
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
                    <button type="submit"
                            class="btn btn-primary  float-right" >{{trans_choice('core::general.save',1)}}</button>
                </div>
            </form>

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
  background-color: #5a6a7d;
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
                users_id: parseInt("{{old('users_id',@$loan_officer)}}"),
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

            $('#repayment-data').DataTable();
            "pageLength": 10000,
        })
        
    </script>
@endsection
