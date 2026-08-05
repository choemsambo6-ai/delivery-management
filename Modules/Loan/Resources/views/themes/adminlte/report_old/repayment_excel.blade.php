
        
<table class="table table-bordered table-condensed table-hover body">
                                
                            
                                <tr style="background-color: #D1F9FF;font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                    <th style="text-align:center;">{{trans_choice('core::general.id',1)}}</th>
                                    <th style="text-align:center;">{{trans_choice('loan::general.officer',1)}}</th>
                                    <th style="text-align:center;">{{trans_choice('client::general.client',1)}}</th>
                                    <th>Client ID</th>                           
                                    <th style="text-align:center;">{{trans_choice('loan::general.principal',1)}}</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.interest',1) }}</th>
                                    <th style="text-align:center;">សេវាប្រតិបត្ដិការ</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.penalty',2) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('loan::general.total',1) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('core::general.date',1) }}</th>
                                    <th style="text-align:center;">{{ trans_choice('core::general.type',1) }}បង់ប្រាក់</th>
                                </tr>
                               
                                <tbody>
                                <?php
                                $total_principal = 0;
                                $total_interest = 0;
                                $total_fees = 0;
                                $total_penalties = 0;
                                $total_amount = 0;
                                $i=1;
                                ?>
                                @foreach($data as $key)
                                    <?php
                                     $gl_penalties = get_repayment_penalty($key->loan_id, $key->client_id, $key->submitted_on,$_GET['branch_id']);
                                    $total_principal = $total_principal + $key->principal_repaid_derived;
                                    $total_interest = $total_interest + $key->interest_repaid_derived;
                                    $total_fees = $total_fees + $key->fees_repaid_derived;
                                    $total_penalties = $total_penalties + $gl_penalties;
                                    ?>
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $i++ }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->loan_officer }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                            {{$key->client}}
                                        </td>
                                        <td>{{ $key->client_id }}</td>
                                        
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->principal_repaid_derived,2) }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->interest_repaid_derived,2) }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->fees_repaid_derived,2) }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $gl_penalties,2) }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->principal_repaid_derived+$key->interest_repaid_derived+$key->fees_repaid_derived+$gl_penalties,2) }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->submitted_on }}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->payment_type }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                               
                                    <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
                                        <td colspan="3" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_principal,2)}}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_interest,2)}}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_fees,2)}}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_penalties,2)}}</td>
                                        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_principal+$total_interest+$total_fees+$total_penalties,2)}}</td>
                                        <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"></td>
                                    </tr>
                               
                            </table> 