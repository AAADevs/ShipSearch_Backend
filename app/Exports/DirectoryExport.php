<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class DirectoryExport implements FromArray, ShouldAutoSize, WithEvents
{
    public $payload;
    public function __construct($payload)
    {
        $this->payload = $payload;
    }

    public function extractColumnData($data) {}

    public function array(): array
    {
        $header = [
            'Company',
            'Country',
            'Website',
            'Email',
            'Business Type',
            'Company Contact',
            'Company Address',
            'Fax#',
            'State / Province',
            'Zip / Postal code',
            'Description'
        ];

        $row = [];
        foreach ($this->payload as $e) {
            $row[] = [
                'Company' => $e->company_name,
                'Country' => isset($e->country->name) ? $e->country->name : "N/A",
                'Website' => $e->company_website,
                'Email' => $e->company_email,
                'Business' => !empty($e->business) ? collect($e->business)->pluck('name')->implode(',') : 'N/A',
                'Company Contact' => "\t" . $e->company_contacts,
                'Company Address' => $e->company_address,
                'Fax#' => "\t" . $e->fax_number,
                'State / Province' => $e->state_province,
                'Zip / Postal code' => $e->zip_postal_code,
                'Description' => $e->description
            ];
        }

        $sheetData = [
            $header,
            [' '],
            $row
        ];

        return $sheetData;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // freeze row one
                $event->sheet->freezePane('A2');
                $event->sheet->getStyle(1)->getFont()->setBold(true);
            },
        ];
    }
}
