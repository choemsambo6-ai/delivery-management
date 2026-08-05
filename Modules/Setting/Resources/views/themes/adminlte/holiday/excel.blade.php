
<?php 
    use KhmerDateTime\KhmerDateTime;
        $dateTime = KhmerDateTime::parse(Now());
    use Modules\Loan\Entities\Loan;
        
?>
<table style="width:100%;">  
    
<tr>
    <td colspan="18" style="text-align:left;font-size:14px;font-family: 'Khmer OS Content';">
        កាលបរិច្ឆេទថ្ងៃឈប់សម្រាក                
    </td>
</tr>    
                                          
    <tr style="background-color: #D1F9FF;margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ល.រ</th>
        <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ឈ្មោះ</th>                            
        <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">ថ្ងៃ</th>
        <th class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">កាលបរិច្ឆេទ</th>
    </tr>
    <?php $i=1; ?>
@foreach($data as $key)    
    <?php 
        $dateTime =\KhmerDateTime\KhmerDateTime::parse($key->Workdate);
    ?>              
    <tr style="margin:0;padding:5px;border:2px solid;font-size:12px;font-family: 'Battambang', 'Roboto', sans-serif !important;">
        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{ $i++ }} </td>
        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{  $key->name }}</td>
        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{  $dateTime->fullDay() }}</td>
        <td class="border" style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">{{  $key->Workdate }}</td>
    </tr>   
@endforeach
                    
</table>
                        