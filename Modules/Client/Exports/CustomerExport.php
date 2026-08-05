<?php

namespace Modules\Client\Exports;

use Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use Modules\Client\Entities\Client;

class CustomerExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithEvents, WithHeadings
{
    public function __construct() {}

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Client::leftJoin('branches', 'branches.id', 'clients.branch_id')
            ->leftJoin('users', 'users.id', 'clients.loan_officer_id')
            ->leftJoin('client_types', 'client_types.id', 'clients.client_type_id')
            ->join('provinces', 'provinces.province_id', 'clients.province_id')
            ->join('communes', 'communes.commune_id', 'clients.commune_id')
            ->join('districts', 'districts.district_id', 'clients.district_id')
            ->join('villages', 'villages.village_id', 'clients.village_id')
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->selectRaw("
        branches.name branch,
        clients.id,        
        concat(clients.first_name,' ',clients.last_name) client,
        case when clients.gender='female' then 'ស្រី' else 'ប្រុស' end as gender,
        clients.mobile,
        clients.external_id,        
        concat(users.first_name,' ',users.last_name) staff,        
        client_types.name as client_types_name,
        clients.dob,       
        concat(villages.name_kh,';',communes.name_kh,';',districts.name_kh,';',provinces.name_kh) as address,
        clients.status
        "
            )
            ->orderBy('clients.id', 'desc')
            ->get();

        return $query;
    }

    public function headings(): array
    {
        return [
            'សាខា',
            'លេខកូដ',
            'ឈ្មោះអតិថិជន',
            'ភេទ',
            'លេខទូរស័ព្ទ',
            'លេខអត្តសញ្ញាណប័ណ្ណ',
            'បុគ្គលិក',
            'ថ្ងៃខែឆ្នាំកំណើត',
            'ប្រភេទកម្ចី',
            'អាសយដ្ឋាន',
            'ស្ថានភាព',
        ];
    }

    //  public function registerEvents(): array
    //     {
    //         return [
    //             AfterSheet::class    => function(AfterSheet $event) {
    //                 $cellRange = 'A1'; // All headers
    //                 $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(13);
    //             },
    //         ];
    //     }

    public function registerEvents(): array
    {

        // border style
        $styleArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    // 'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        // font style
        $styleArray1 = [
            'font' => [
                'bold' => true,
            ],
        ];

        // column  text alignment
        $styleArray2 = [
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];

        // $styleArray3 used for vertical alignment
        $styleArray3 = [
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];

        $styleArray4 = [
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR,
                'startColor' => [
                    'argb' => 'FFA0A0A0',
                ],
                'endColor' => [
                    'argb' => 'FFFFFFFF',
                ]],
        ];

        $styleArray5 = [
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,

                'startColor' => [
                    'argb' => 'E0E0E0',
                ]]];

        return [
            AfterSheet::class => function (AfterSheet $event) use ($styleArray, $styleArray1,
                $styleArray3) {
                $cellRange = 'A1:K1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(10);
                $event->sheet->getStyle($cellRange)->ApplyFromArray($styleArray);

                // Heading formatting...
                $event->getSheet()->getDelegate()->getStyle('A1:K1')->applyFromArray($styleArray);
                $event->getSheet()->getDelegate()->getStyle('A1:K1')->applyFromArray($styleArray1);

                // column width set
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(65);
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(64);
                $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(13);
                $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(12);
                $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(11);
                $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(65);
                $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(65);
                $event->sheet->getDelegate()->getColumnDimension('J')->setWidth(65);
                $event->sheet->getDelegate()->getColumnDimension('K')->setWidth(65);

                // D & E column width set to 17

                // D1 & E1 text wrapping...
                $event->sheet->getStyle('D1')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('E1')->getAlignment()->setWrapText(true);

                $event->sheet->getStyle('A1:K1')->applyFromArray($styleArray3);  // headings vertical alignment

            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            'K' => '"$ "#,##0.00_-',
        ];
    }
}
