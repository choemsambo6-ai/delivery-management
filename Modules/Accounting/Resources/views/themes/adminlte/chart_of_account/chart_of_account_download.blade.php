
<table id="data-table" class="table table-striped table-condensed table-hover">
    <thead>
    <tr>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:40px;">
            ល.រ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:300px;">
            ភាសាអង់គ្លេស
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:300px;">
            ភាសាខ្មែរ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:40px;">
            {{ trans_choice('accounting::general.gl_code',2) }}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:40px;">
            {{ trans_choice('core::general.type',1)}}
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:40px;">
            {{ trans_choice('core::general.active',1) }}
        </th>
    </tr>
    </thead>
    <tbody>
    <?php $i=1;?>
    @foreach($data as $key)
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                {{ $i++}}
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:300px !important;">
                <span>{{$key->name}}</span>
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:300px !important;">
                <span>{{$key->name_khr}}</span>
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                <span>{{$key->gl_code}}</span>
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                @if($key->account_type=='asset')
                    <span>{{trans_choice('accounting::general.asset', 1)}}</span>
                @endif
                @if($key->account_type=='expense')
                    <span>{{trans_choice('accounting::general.expense', 1)}}</span>
                @endif
                @if($key->account_type=='equity')
                    <span>{{trans_choice('accounting::general.equity', 1)}}</span>
                @endif
                @if($key->account_type=='liability')
                    <span>{{trans_choice('accounting::general.liability', 1)}}</span>
                @endif
                @if($key->account_type=='income')
                    <span>{{trans_choice('accounting::general.income', 1)}}</span>
                @endif
            </td>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
                @if($key->active==1)
                    <span class="badge badge-success">{{trans_choice('core::general.yes', 1)}}</span>
                @else
                    <span class="badge badge-danger">{{trans_choice('core::general.no', 1)}}</span>
                @endif
            </td>
           
        </tr>
    @endforeach
    </tbody>
</table>
