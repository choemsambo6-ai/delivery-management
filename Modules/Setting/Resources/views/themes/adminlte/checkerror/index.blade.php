@extends('core::layouts.master')
@section('title')
{{ trans_choice('loan::general.loan',2) }}
@endsection
@section('styles')
<style>
.isDisabled {
    color: currentColor;
    cursor: not-allowed;
    opacity: 0.5;
    text-decoration: none;
    pointer-events: none;
}
</style>
@stop
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-left">
                    <li class="breadcrumb-item"><a href="{{url('dashboard')}}"><i class="fas fa-home"></i>
                            {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                    </li>
                    <li class="breadcrumb-item active"><i class="fas fa-eye"></i> ព័ត៌មានឥណទាន</li>
                </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <div class="card">
        <div class="card" style="padding:10px;">
            <div class="row gy-4">
                <div class="col-md-3 col-sm-3">
                    <a href="{{ route('loan.exportListOffLoan') }}" class="btn btn-success btn-sm d-none">
                        <i class="fas fa-download"></i> {{ trans_choice('core::general.download',1) }} (Excel)
                    </a>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="card-tools">
                        <form method="get" action="{{Request::url()}}" >
                            <div class="row">
                                <div class="col-md-3 col-sm-3">
                                    <div class="form-group">
                                       
                                        <flat-pickr value=""
                                                    class="form-control  @error('start_date') is-invalid @enderror"
                                                    name="start_date" id="start_date" required>
                                        </flat-pickr>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-3">
                                    <button name="check_value" class="btn btn-primary" type="submit" value="repayment">
                                        Check Repayment Error
                                    </button>
                                </div>
                                <div class="col-md-3 col-sm-3">
                                    <button name="check_value" class="btn btn-primary" type="submit" value="account">
                                         Check Accounting Error
                                    </button>
                                </div>
                                <div class="col-md-3 col-sm-3">
                                    <button name="check_value" class="btn btn-primary" type="submit" value="teller">
                                         Teller Different Repayment
                                    </button>
                                </div>

                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
            @if(!empty($date))
      
            @if($typeErrod=='teller')
            <div class="card-body p-0 table-responsive">
                <table id="data-table" class="table ">
                    <thead>
                    <tr>
                        <th>
                            <span>{{ trans_choice('core::general.id',1) }}</span>
                          
                        </th>
                        <th style="white-space: nowrap;">
                            <span>Loan ID</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ឈ្មោះ</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ប្រាក់ដើម</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ការប្រាក់</span>
                        </th>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>សេវា</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>កាលបរិច្ឆេទ</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                        
                        @if(!empty($teller))
                         
                            @foreach($teller as $item)
                            <?php 
                            $i=1;
                             $repayment =DB::select("
                                SELECT 
                                    l.id AS loan_id,
                                    CONCAT(c.first_name, ' ', c.last_name) AS client_name,
                                    SUM(lt.interest_repaid_derived) AS IntTran,
                                    SUM(lt.fees_repaid_derived) AS FeeTran,
                                    SUM(lt.principal_repaid_derived) AS PrincipalTran
                                FROM loan_transactions lt 
                                INNER JOIN loans l ON l.id = lt.loan_id
                                INNER JOIN clients c ON c.id = l.client_id
                                WHERE lt.submitted_on ='".$date."'
                                AND l.id='".$item->loan_id."'
                                AND lt.branch_id=".Auth::user()->branch_id."
                                AND lt.reversed='0'
                                GROUP BY lt.id");
                            
                            ?>
                            @foreach($repayment  as $repay)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$item->loan_id}}</td>
                                    <td>{{$item->client_name}}</td>
                                    <td>{{ number_format($item->PrincipalTran - $repay->PrincipalTran,0) }}</td>
                                    <td>{{ number_format($item->IntTran - $repay->IntTran,0) }}</td>
                                    <td>{{ number_format($item->FeeTran - $repay->FeeTran,0) }}</td>
                                    <td>{{$date}}</td>
                                </tr>
                            @endforeach
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body p-0 table-responsive">
                <table id="data-table" class="table ">
                    <thead>
                    <tr>
                        <th>
                            <span>{{ trans_choice('core::general.id',1) }}</span>
                          
                        </th>
                        <th>
                            <span>Loan Id </span>
                          
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ឈ្មោះ</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>ទឹកប្រាក់</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>បរិយាយ</span>
                        </th>
                        <th style="white-space: nowrap;">
                            <span>កាលបរិច្ឆេទ</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                        @if(!empty($date))
                        <?php $i=1; ?>
                        @foreach($data as $item)
                        <tr>
                            <td>{{$i++}}</td>
                            <td>{{$item->AccountNumber}}</td>
                            <td>{{$item->client_name}}</td>
                            <td>@if(!empty($item->total)){{$item->total}}@else N/A @endif</td>
                            <td>{{$item->descriptions}}</td>
                            <td>{{$date}}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            @endif
            @endif

        </div>

    </div>

</section>
@endsection
@section('scripts')
<script>
        var app = new Vue({
            el: "#app",
            data: {
               
            },           
            methods: {   
                
            },
        });
        window.addEventListener( "pageshow", function ( event ) {
            var historyTraversal = event.persisted || 
                    ( typeof window.performance != "undefined" && 
                        window.performance.navigation.type === 2 );
            if ( historyTraversal ) {
                // Handle page restore.
                window.location.reload();
            }
        });
    </script>

@endsection