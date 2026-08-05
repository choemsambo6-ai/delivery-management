<?php

namespace Modules\Loan\Exports;

use DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class LoanWrittenOffExcelExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithEvents, WithHeadings
{
    public function __construct() {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {

        $query = DB::table('v_list_off_loan_written_off_detail')->get();

        return $query;

    }

    public function headings(): array
    {
        return [
            'ACC',
            'idCO',
            'CoName',
            'id_Client',
            'Client_Name',
            'Gender',
            'MaritalStatus',
            'IDTypeNumber',
            'DateofBirth',
            'Mobile',
            'LocationCode',
            'Village',
            'Commune',
            'District',
            'Province',
            'CoBorrowerName',
            'CoBorrowerGender',
            'CoBorrowerDoB',
            'CoBorrowerRelativeType',
            'GrantedAmt',
            'DisbDate',
            'IntRate',
            'MatDate',
            'Written_off_BalAmt',
            'BalAmt',
            'IntBalAmt',
            'PenBalAmt',
            'ChangBalAmt',
            'OduePriAmt',
            'OdueIntAmt',
            'InstNo',
            'FreqType',
            'PaymentFrequency',
            'PrName',
            'LastPaidDate',
            'LastPaidAmt',
            'NextPaidDate',
            'NextPaidAmt',
            'AgeofLoan',
            'principal_paided',
            'interest_paided',
            'penalties_paided',
            'fees_paided',
            'TrnIntAmt_PaidOff',
            'TrnPriAmt_PaidOff',
            'TrnPenAmt_PaidOff',
            'TrnChangAmt_PaidOff',
            'PaidOffDate',
            'PaidOffAmt',
            'BusType',
            'LoanCycle',
            'GuarenterName',
            'GuarenterGender',
            'GuarenterDateofBirth',
            'GuarenterMobile',
            'CoGuarenerRelativeType',
            'AdminFee',
            '%MonthlyFee',
            'REPORTDATE',

        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // $cellRange = 'A1'; // All headers
                // $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(13);
            },
        ];
    }

    public function columnFormats(): array
    {
        return [

        ];
    }
}
