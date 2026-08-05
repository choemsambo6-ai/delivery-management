<?php 
        use KhmerDateTime\KhmerDateTime;
            $dateTime = KhmerDateTime::parse(Now());
        use Modules\Loan\Entities\Loan;
           
    ?>
<table class="table table-bordered table-condensed table-hover body">               
    <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('core::general.id',1)}}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាតការងារ</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('loan::general.officer',1)}}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{trans_choice('client::general.client',1)}}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កូដអតិថិជន</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃលុបចេញពីបញ្ចី</th>
        <!-- <th>{{trans_choice('loan::general.loan',1)}}#</th> -->                           
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ប្រាក់បានបង់</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ trans_choice('loan::general.penalty',2) }}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ trans_choice('loan::general.total',1) }}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ trans_choice('core::general.date',1) }}</th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ trans_choice('core::general.type',1) }}បង់ប្រាក់</th>
    </tr>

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
            $total_principal = $total_principal + $key->amount;
            $total_penalties = $total_penalties +$gl_penalties;

            ?>
            <tr style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $i++ }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->staff_code }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->loan_officer }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                    {{$key->client}}
                </td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->client_code }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->written_off_on_date }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->amount,2) }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $gl_penalties,2) }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format( $key->amount+$gl_penalties,2) }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->submitted_on }}</td>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->payment_type }}</td>
            </tr>
        @endforeach

        
        <tr style="font-size:14px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
            <td colspan="6" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_principal,2)}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_penalties,2)}}</td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($total_principal+$total_penalties,2)}}</td>
            <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"></td>
        </tr>       
        
    </table>   