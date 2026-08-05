
<?php 
        use KhmerDateTime\KhmerDateTime;
            if($_GET['start_date'] == $_GET['end_date']){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else if($_GET['start_date'] != $_GET['end_date']){
                $dateTime = KhmerDateTime::parse($_GET['end_date']);
            }else{
                $dateTime = KhmerDateTime::parse(NOW());
            }
        use Modules\Loan\Entities\Loan;
            $i=1;
    ?>
                    
        <table style="width:100%;margin-top:-60px;">
                          
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">      
                សាខា៖  <span style="font-style: italic;">{{ get_branchName($_GET['branch_id'])->name_kh }}</span>                            
                </td>
            </tr>         
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">
                    រូបិយប័ណ្ណ៖  <span >@if($_GET['currency_id']==1) ប្រាក់ដុល្លារ @else ប្រាក់រៀល @endif</span>              
                </td>
            </tr> 
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">
                    របាយការណ៍ចំណូល
                </td> 
            </tr>
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">                    
                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                </td>
            </tr>
            
            <tr>
                <td>
                    
                </td>
            </tr>            
            <tr>
                <td>
                    <table class="table table-bordered table-condensed table-hover body">
                        <thead>                                        
                            <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">ល.រ</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:300px;">កាលបរិច្ឆេទ</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">បរិយាយ</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">ទឹកប្រាក់ USD</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">ទឹកប្រាក់ KHR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1;
                                $total_usd = 0 ;
                                $total_khr = 0 ;
                            ?>
                            @foreach($data as $row)
                            <?php 
                                if( $row->currency_id ==1){
                                    $total_usd =$total_usd + $row->amount;
                                }else{
                                    $total_khr = $total_khr + $row->amount;
                                }
                            ?>
                            <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $i++ }}</td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:500px;">
                                {{ $row->date }}
                                </td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                {{ $row->type_name }}
                                </td>
                                @if( $row->currency_id ==1)
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                {{ number_format($row->amount,2) }}
                                </td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                {{ number_format(0,2) }}
                                </td>
                                @else
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                {{ number_format(0,2) }}
                                </td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                {{ number_format($row->amount,2) }}
                                </td>
                                @endif
                                
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                        <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                            <td colspan="3" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                           
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format($total_usd,2) }}</td>
                            <td  style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ number_format($total_khr,2) }}</td>
                        </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>               
           
        </table>           

