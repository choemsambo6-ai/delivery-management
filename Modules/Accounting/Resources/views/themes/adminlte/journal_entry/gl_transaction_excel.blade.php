
<table id="data-table" class="table table-striped table-hover">
    <thead>
    <tr>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ល.រ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('core::general.branch',1) }}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('core::general.date',1) }}
        </th>
        <th>
            <a href="{{table_order_link('transaction_number')}}">
                {{ trans_choice('core::general.transaction',1) }}#
            </a>
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('core::general.type',1) }}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
         បង្កើតដោយ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('core::general.account',1) }}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            រូបិយប័ណ្ណ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('accounting::general.debit',1) }}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            {{ trans_choice('accounting::general.credit',1) }}
        </th>
       
    </tr>
    </thead>
    <tbody>
    @foreach($data as $k=>$key)
        <tr>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$k+1}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->branch}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                @if(!empty(@$key->date))
                <span>{{ date('d-m-Y', strtotime(@$key->date))}}</span>
                @endif
            </td>
            <td class="">
                <span>{{$key->transaction_number}}</span>
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                @if($key->account_type == 'asset')
                    <span>{{trans_choice('accounting::general.asset', 1)}}</span>
                @endif
                @if($key->account_type == 'expense')
                    <span>{{trans_choice('accounting::general.expense', 1)}}</span>
                @endif
                @if($key->account_type == 'equity')
                    <span>{{trans_choice('accounting::general.equity', 1)}}</span>
                @endif
                @if($key->account_type == 'liability')
                    <span>{{trans_choice('accounting::general.liability', 1)}}</span>
                @endif
                @if($key->account_type == 'income')
                    <span>{{trans_choice('accounting::general.income', 1)}}</span>
                @endif
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
             <span>{{$key->created_by}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:300px;">
                <span>{{$key->glcode}} - {{$key->account_name}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:80px;">
                @if($key->currency_id==1)
                    USD
                @else
                    KHR
                @endif
            </td> 
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{number_format($key->debit,2)}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:right;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{number_format($key->credit,2)}}</span>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
        