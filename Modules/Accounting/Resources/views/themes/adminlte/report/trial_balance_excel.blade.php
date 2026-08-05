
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
                    របាយការណ៍តុល្យភាព   
                </td> 
            </tr>
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">                    
                    <span style="font-weight:bold">កាលបរិច្ឆេទ៖</span> ថ្ងៃទី {{ $dateTime->day() }} ខែ {{ $dateTime->fullMonth() }} ឆ្នាំ {{ $dateTime->year() }}
                </td>
            </tr>
            <tr>
                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;font-weight: bold;width:100px;">                    
                    <span style="font-weight:bold">ធ្វើប្រតិបត្ដិការដោយ៖</span> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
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
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">{{trans_choice('accounting::general.gl_code',1)}}</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:300px;">{{trans_choice('core::general.account',1)}}</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">{{trans_choice('accounting::general.debit',1)}}</th>
                                <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;font-weight: bold;width:100px;">{{trans_choice('accounting::general.credit',1)}}</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $credit_total = 0;
                        $debit_total = 0;

                        ?>
                        @foreach($data as $key)
                            <?php
                            $dr = 0;
                            $cr = 0;
                            if ($key->account_type == 'asset' || $key->account_type == 'expense') {
                                $dr = $key->debit - $key->credit;
                            
                            } else {
                                $cr = $key->credit - $key->debit;
                            }
                            if($key->ccy_type==2){

                                $credit_total = $credit_total + $cr;
                                $debit_total = $debit_total + $dr;

                            }else{

                                $cr_d = $cr;                                
                                $credit_total = $credit_total + $cr_d;
                                $dr_d = $dr;
                                $debit_total = $debit_total + $dr_d;
                                
                            }
                            // $credit_total = $credit_total + $cr;
                            
                            ?>
                            <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{ $key->gl_code }}</td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:500px;">
                                    {{$key->name }}
                                </td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                    <!-- @if(!empty($dr))
                                        @if($dr<0)
                                            ({{ number_format(-round($dr,-2),2) }})
                                        @else
                                        {{ number_format(round($dr,-2),2) }}
                                        @endif
                                    @endif -->
                                    {{ number_format($dr,2) }}
                                </td>
                                <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                                    <!-- @if(!empty($cr))
                                        @if($cr<0)
                                        ({{ number_format(-round($cr,-2),2) }})
                                        @else
                                        {{ number_format(round($cr,-2),2) }}  
                                        @endif                                                          
                                    @endif -->
                                    {{ number_format($cr,2) }} 
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr style="font-family: Battambang,'Roboto', sans-serif !important, sans-serif !important;font-size:16px;">
                            <td colspan="2" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;"><b>{{trans_choice('core::general.total',1)}}</b></td>
                            <!-- <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{round($debit_total,-2)}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{round($credit_total,-2)}}</td> -->
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($debit_total,2)}}</td>
                            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">{{number_format($credit_total,2)}}</td>
                        </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>               
           
        </table>           

