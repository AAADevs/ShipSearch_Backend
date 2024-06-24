<?php

namespace App\Exports;

use App\Helpers\Helper;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use Throwable;

class CargoSearchResultsExport implements FromArray, WithEvents, ShouldAutoSize
{

    protected $results;

    public function __construct($results)
    {
        $this->results = $results;
    }


    public function extractColumnData($data)
    {
        try {
            $max_height_units = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $max_loa_units = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $stowage_factor_units = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $quantity_units = [
                '1' => 'MT',
                '2' => 'Gallons',
                '3' => 'CBM',
                '4' => 'Lanes',
            ];
            $gear_lifting_capacit_units = [
                '1' => 'MT',
                '2' => 'LBs',
                '3' => 'KGs',
            ];
            $loading_rate_units = [
                '1' => 'MT',
                '2' => 'Gallons',
                '3' => 'CBM',
                '4' => 'Lanes',
                '5' => 'Units',
            ];
            $dispatch_rate_units = [
                '1' => 'MT',
                '2' => 'Gallons',
                '3' => 'CBM',
                '4' => 'Lanes',
                '5' => 'Units',
            ];
            $results = [];
            foreach ($data as $e) {
                // dd(Helper::calculateAgeForHumans(Carbon::now() ,Carbon::parse($e->created_at)));
                $results[] = [
                    'CID' => $e->cargo_id,
                    'Cargo Type' => !empty($e->cargo_types) ? collect($e->cargo_types)->pluck('name')->implode(',') : 'N/A',
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Laycan Date From' => $e->laycan_date_from,
                    'Laycan Date To' => $e->laycan_date_to,
                    'Loading Region' => !empty($e->loading_regions) ? collect($e->loading_regions)->pluck('name')->implode(',') : 'Any',
                    'Loading Country' => !empty($e->loading_countries) ? collect($e->loading_countries)->pluck('name')->implode(',') : 'Any',
                    'Loading Port' => !empty($e->loading_ports) ? collect($e->loading_ports)->pluck('name')->implode(',') : 'Any',
                    'Discharge Region' => !empty($e->discharge_regions) ? collect($e->discharge_regions)->pluck('name')->implode(',') : 'Any',
                    'Discharge Country' => !empty($e->discharge_countries) ? collect($e->discharge_countries)->pluck('name')->implode(',') : 'Any',
                    'Discharge Port' => !empty($e->discharge_ports) ? collect($e->discharge_ports)->pluck('name')->implode(',') : 'Any',
                    'Quantity' => $e->quantity,
                    'Quantity Unit' => (array_key_exists($e->quantity_unit_id, $quantity_units) ? $quantity_units[$e->quantity_unit_id] : 'N/A'),
                    'Max Height' => $e->max_height,
                    'Max Height Unit' => (array_key_exists($e->max_height_unit_id, $max_height_units) ? $max_height_units[$e->max_height_unit_id] : 'N/A'),
                    'Max Loa' => $e->max_loa,
                    'Max Loa Unit' => (array_key_exists($e->max_loa_unit_id, $max_loa_units) ? $max_loa_units[$e->max_loa_unit_id] : 'N/A'),
                    'Stowage Factor' => $e->stowage_factor,
                    'Stowage Factor Unit' => (array_key_exists($e->stowage_factor_unit_id, $stowage_factor_units) ? $stowage_factor_units[$e->stowage_factor_unit_id] : 'N/A'),
                    'Commission' => $e->commission,
                    'Gear Lifting Capacity' => $e->gear_lifting_capacity,
                    'Gear Lifting Capacity Unit' => (array_key_exists($e->gear_lifting_capacity_unit_id, $gear_lifting_capacit_units) ? $gear_lifting_capacit_units[$e->gear_lifting_capacity_unit_id] : 'N/A'),
                    'Loading Rate' => $e->loading_rate,
                    'Loading Rate Unit' => (array_key_exists($e->loading_rate_unit_id, $loading_rate_units) ? $loading_rate_units[$e->loading_rate_unit_id] : 'N/A'),
                    'Dispatch Rate' => $e->dispatch_rate,
                    'Dispatch Rate Unit' => (array_key_exists($e->dispatch_rate_unit_id, $dispatch_rate_units) ? $dispatch_rate_units[$e->dispatch_rate_unit_id] : 'N/A'),
                    'Over Age' => $e->over_age ? 'Yes' : 'No',
                    'Loading Equipment Required' => $e->loading_equipment_required ? 'Yes' : 'No',
                    'Discharge Equipment Required' => $e->discharge_equipment_required ? 'Yes' : 'No',
                    'Combinable Cargo' => $e->combinable_cargo ? 'Yes' : 'No',
                    'Hazmat' => $e->hazmat ? 'Yes' : 'No',
                    'Loading Equipment Notes' => $e->loading_equipment_notes,
                    'Discharge Equipment Notes' => $e->discharge_equipment_notes,
                    'Notes' => $e->notes,
                    'Created At' => Carbon::parse($e->created_at)->format('Y-m-d H:i'),
                    'Posted By' => !empty($e->posted_by) ? ucfirst($e->posted_by->first_name . ' ' . $e->posted_by->last_name) : 'N/A',
                ];
            }
            return $results;
        } catch (Throwable $th) {
            return [];
        }
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function array(): array
    {
        $exact = self::extractColumnData($this->results->exact);
        $similar = self::extractColumnData($this->results->similar);

        $search_header = [
            'ID',
            'Cargo Types',
            'Laycan Date From',
            'Laycan Date To',
            'Loading Region',
            'Loading Country',
            'Loading Port',
            'Discharge Region',
            'Discharge Country',
            'Discharge Port',
        ];

        $search_data = [];

        if (!empty($this->results->search)) {
            $search_data = [
                'ID' => $this->results->search->id,
                'Cargo Types' => !empty($this->results->search->cargo_types) ? collect($this->results->search->cargo_types)->pluck('name')->implode(',') : 'N/A',
                'Laycan Date From' => $this->results->search->laycan_date_from,
                'Laycan Date To' => $this->results->search->laycan_date_to ?: 'N/A',
                'Loading Region' => !empty($this->results->search->loading_regions) ? collect($this->results->search->loading_regions)->pluck('name')->implode(',') : 'Any',
                'Loading Country' => !empty($this->results->search->loading_countries) ? collect($this->results->search->loading_countries)->pluck('name')->implode(',') : 'Any',
                'Loading Port' => !empty($this->results->search->loading_ports) ? collect($this->results->search->loading_ports)->pluck('name')->implode(',') : 'Any',
                'Discharge Region' => !empty($this->results->search->discharge_regions) ? collect($this->results->search->discharge_regions)->pluck('name')->implode(',') : 'Any',
                'Discharge Country' => !empty($this->results->search->discharge_countries) ? collect($this->results->search->discharge_countries)->pluck('name')->implode(',') : 'Any',
                'Discharge Port' => !empty($this->results->search->discharge_ports) ? collect($this->results->search->discharge_ports)->pluck('name')->implode(',') : 'Any',
            ];
        }

        $header = [
            'CID',
            'Cargo Types',
            'Age',
            'Laycan Date From',
            'Laycan Date To',
            'Loading Region',
            'Loading Country',
            'Loading Port',
            'Discharge Region',
            'Discharge Country',
            'Discharge Port',
            'Quantity',
            'Quantity Unit',
            'Max Height',
            'Max Height Unit',
            'Max Loa',
            'Max Loa Unit',
            'Stowage Factor',
            'Stowage Factor Unit',
            'Commission',
            'Gear Lifting Capacity',
            'Gear Lifting Capacity Unit',
            'Loading Rate',
            'Loading Rate Unit',
            'Dispatch Rate',
            'Dispatch Rate Unit',
            'Over Age',
            'Loading Equipment Required',
            'Discharge Equipment Required',
            'Combinable Cargo',
            'Hazmat',
            'Loading Equipment Notes',
            'Discharge Equipment Notes',
            'Notes',
            'Created At',
            'Posted By',
        ];


        $sheetData = [
            ['Search Criteria'],
            $search_header,
            $search_data,
            [' '],
            ['Results'],
            $header,
            ['Exact ('.count($exact).')'],
            $exact,
            [' '],
            [' '],
            ['Similar ('.count($similar).')'],
            $similar
        ];

        return $sheetData;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // freeze row one
                $event->sheet->freezePane('A7');
                $totalRows = 10 + count($this->results->exact) + count($this->results->similar);

                for ($row = 1; $row <= $totalRows; $row++) {
                    $cellValue = $event->sheet->getCell('A' . $row)->getValue();
                    if (in_array(strtok($cellValue , " "), ['Search' , 'Exact', 'Similar' , 'Results'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                        $event->sheet->getStyle($row)->getFill()->applyFromArray(['fillType' => 'solid', 'rotation' => 0, 'color' => ['rgb' => 'D9D9D9'],]);
                    }
                    if (in_array(strtok($cellValue , " "), ['ID' , 'CID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
