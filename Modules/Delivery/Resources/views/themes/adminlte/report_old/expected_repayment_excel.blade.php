
    <?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
    <style>
        body {
            font-family: Battambang,'Roboto', sans-serif !important;            
            width: 34cm;           
            page-break-after: avoid;
            page-break-before: avoid;
            margin: auto;
            background: rgb(204,204,204); 
           
        }
        @media print {
        footer {page-break-after: always;}
        }
        page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        @page {
            size: A4 landscape;
            background: white;
            margin-bottom: 5;
            margin-left: 0;
            margin-right: 0;
            margin-top:5;            
            padding:5px;
            font-family: Battambang,'Roboto', sans-serif !important; 
            }
            @media print {
                html, body {
                    width: 29.7cm !important;
                    height: auto;                 
                    page-break-after: always;   
                    page-break-after: avoid;
                    page-break-before: avoid;   
                    display: block;               
                }
                table.body th,table.body td{
                    border: 1px solid #00000085 !important;
                }
                table.body{
                    padding:10px;
                }
                footer {page-break-after: always;}
                .pagebreak {page-break-after: always;}
                
            /* ... the rest of the rules ... */
            }                
    </style>

                <table style="width:100%;margin-top:-100px;padding:10px;">
                
                    <tr style="margin-top:-10px;">
                        <td style="text-align:center;">                       
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;">
                                {{$company_name}}
                            </span>
                        </td>                               
                    </tr>
                    <tr>                    
                        <td style="text-align:center;">
                            <span style="font-family: Khmer OS Muol Light,'Roboto', sans-serif !important;font-size:18px !important;margin-top:-15px;">
                                {{$company_name_eng}}
                            </span>
                        </td>                    
                    </tr>
                    <tr>
                        <td>
                        
                            <span style="margin-left:50px;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:10px;"></span> 
                                                
                        </td>
                    </tr>                
                    <tr>
                        <td>      
                            <p  style="margin-top:20px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                សាខា៖  <span style="font-style: italic;">ការិយាល័យកណ្ដាល</span>                
                            </p> 
                            <!-- <p  style="margin-top:-10px;text-align:left;font-weight:bold;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>       
                            </p>                 -->
                            <p  style="margin-top:-30px;text-align:right;font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                របាយការណ៍ទឹកប្រាក់រំពឹងទុកធៀប និងការសងពិតប្រាកដ               
                            </p>   
                            <hr style="border: 1px solid #19191b;margin-top:-10px;"/>                     
                        </td>
                    </tr>          
                    <tr>
                        <td>
                            @if(@$_GET['start_date']!=@$_GET['end_date'])
                            <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ចាប់ពីថ្ងៃទី {{ @$_GET['start_date'] }} ដល់ថ្ងៃទី {{ @$_GET['end_date'] }} </p>
                            @else
                            <p style="text-align:right;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}</p>
                            @endif
                            <p style="text-align:right;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;margin-top:-12px;"><span style="font-weight:bold"></span> </p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            
                        </td>
                    </tr>            
                    <tr>
                        <td>                            
                        <table class="table table-bordered table-condensed table-striped table-hover body">
                            <thead>
                            <!-- <tr>
                                <th colspan="3">
                                    @if(!empty($data->first()) && !empty($branch_id))
                                        {{trans_choice('core::general.branch',1)}}:

                                        {{$data->first()->branch}}
                                    @endif
                                </th>
                                <th colspan="2">
                                    @if(!empty($data->first()) && !empty($loan_product_id))
                                        {{trans_choice('loan::general.product',1)}}:

                                        {{$data->first()->loan_product}}
                                    @endif
                                </th>
                                <th colspan="2">
                                    @if(!empty($data->first()) && !empty($loan_officer_id))
                                        {{trans_choice('loan::general.officer',1)}}:

                                        {{$data->first()->loan_officer}}
                                    @endif
                                </th>
                                <th colspan="3">{{trans_choice('core::general.start_date',1)}}: {{$start_date}}</th>
                                <th colspan="3">{{trans_choice('core::general.end_date',1)}}: {{$end_date}}</th>
                            </tr> -->
                            <tr>
                                
                                <th colspan="5">{{trans_choice('loan::general.expected',1)}}</th>
                                <th colspan="7">{{trans_choice('loan::general.actual',1)}}</th>
                                <!-- <th></th>
                                <th></th> -->
                            </tr>
                            <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <th style="margin:0;padding:5px;">{{trans_choice('core::general.branch',1)}}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.principal',1)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.interest',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.fee',2)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.total',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.principal',1)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.interest',1) }}</th>
                                <th style="margin:0;padding:5px;">{{trans_choice('loan::general.fee',2)}}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.total',1) }}</th>
                                <th style="margin:0;padding:5px;">{{ trans_choice('loan::general.balance',1) }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $total_actual_principal = 0;
                            $total_actual_interest = 0;
                            $total_actual_fees = 0;
                            $total_actual_penalties = 0;
                            $total_actual_amount = 0;
                            $total_expected_principal = 0;
                            $total_expected_interest = 0;
                            $total_expected_fees = 0;
                            $total_expected_penalties = 0;
                            $total_expected_amount = 0;
                            ?>
                            @foreach($data as $key)
                                <?php
                                $total_actual_principal = $total_actual_principal + $key->principal_repaid_derived;
                                $total_actual_interest = $total_actual_interest + $key->interest_repaid_derived;
                                $total_actual_fees = $total_actual_fees + $key->fees_repaid_derived;
                                $total_actual_penalties = $total_actual_penalties + $key->penalties_repaid_derived;

                                $total_expected_principal = $total_expected_principal + $key->principal;
                                $total_expected_interest = $total_expected_interest + $key->interest;
                                $total_expected_fees = $total_expected_fees + $key->fees;
                                $total_expected_penalties = $total_expected_penalties + $key->penalties;
                                ?>
                                <tr  style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <td style="margin:0;padding:5px;white-space: nowrap;">{{ $key->branch }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->interest,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->fees,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->penalties,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal+$key->interest+$key->fees+$key->penalties,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->penalties_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( $key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived,2) }}</td>
                                    <td style="margin:0;padding:5px;">{{ number_format( ($key->principal+$key->interest+$key->fees+$key->penalties)-($key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$key->penalties_repaid_derived),2) }}</td>

                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                <th style="margin:0;padding:5px;"><b>{{trans_choice('core::general.total',1)}}</b></th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_principal,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_interest,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_fees,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_expected_principal+$total_expected_interest+$total_expected_fees+$total_expected_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_principal,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_interest,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_fees,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format($total_actual_principal+$total_actual_interest+$total_actual_fees+$total_actual_penalties,2)}}</th>
                                <th style="margin:0;padding:5px;">{{number_format(($total_expected_principal+$total_expected_interest+$total_expected_fees+$total_expected_penalties)-($total_actual_principal+$total_actual_interest+$total_actual_fees+$total_actual_penalties),2)}}</th>

                            </tr>
                            </tfoot>
                        </table>
                        </td>
                    </tr>               
                   
                </table>           
