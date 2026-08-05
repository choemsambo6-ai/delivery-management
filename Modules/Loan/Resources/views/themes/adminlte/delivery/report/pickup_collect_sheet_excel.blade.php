
<table>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;" colspan="4">{{trans_choice('loan::general.pickup_collect_sheet', 1)}}</td>
    </tr>
    <tr>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            លរ
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            អ្នកដឹក(pickup)
        </td>

        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
           កាលបរិច្ឆេទ
        </td>
        <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
           ចំនួនកញ្ចប់ឥវ៉ាន់
        </td>   
    </tr>
        <?php 
        $i =1;
        $total;
        ?>
        @foreach($data as $key )
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;">{{$i++}}</td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->delivery_name}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->submitted_on_date}}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{$key->total_package}} កញ្ចប់</span>
            </td>
        </tr>
        @endforeach
   
</table>
        
