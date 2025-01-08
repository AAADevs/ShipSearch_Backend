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
            $results = [];
            foreach ($data as $e) {
                // dd(Helper::calculateAgeForHumans(Carbon::now() ,Carbon::parse($e->created_at)));
                $results[] = [
                    'C-ID' => $e->cargo_id,
                    'Cargo Type' => !empty($e->cargo_types) ? collect($e->cargo_types)->pluck('name')->implode(',') : 'N/A',
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Laycan Date From' => isset($e->laycan_date_from) ? $e->laycan_date_from : 'N/A',
                    'Laycan Date To' => isset($e->laycan_date_to) ? $e->laycan_date_to : 'N/A',
                    'Loading Region' => !empty($e->loading_regions) ? collect($e->loading_regions)->pluck('name')->implode(',') : 'Any',
                    'Loading Country' => !empty($e->loading_countries) ? collect($e->loading_countries)->pluck('name')->implode(',') : 'Any',
                    'Loading Port' => !empty($e->loading_ports) ? collect($e->loading_ports)->pluck('name')->implode(',') : 'Any',
                    'Discharge Region' => !empty($e->discharge_regions) ? collect($e->discharge_regions)->pluck('name')->implode(',') : 'Any',
                    'Discharge Country' => !empty($e->discharge_countries) ? collect($e->discharge_countries)->pluck('name')->implode(',') : 'Any',
                    'Discharge Port' => !empty($e->discharge_ports) ? collect($e->discharge_ports)->pluck('name')->implode(',') : 'Any',
                    'Quantity' => isset($e->quantity) ? ($e->quantity . ' ' . (array_key_exists($e->quantity_unit_id, config('units.quantity_units')) ? config('units.quantity_units')[$e->quantity_unit_id] : 'N/A')) : 'N/A',
                    'Max Height' => isset($e->max_height) ? ($e->max_height . ' ' . (array_key_exists($e->max_height_unit_id, config('units.max_units')) ? config('units.max_units')[$e->max_height_unit_id] : 'N/A')) : 'N/A',
                    'Max LOA' => isset($e->max_loa) ? ($e->max_loa . ' ' . (array_key_exists($e->max_loa_unit_id, config('units.max_units')) ? config('units.max_units')[$e->max_loa_unit_id] : 'N/A')) : 'N/A',
                    'Stowage Factor (m3/MT)' => isset($e->stowage_factor) ? $e->stowage_factor : 'N/A',
                    'Commission %' => isset($e->commission) ? $e->commission : 'N/A',
                    'Gear Lifting Capacity' => isset($e->gear_lifting_capacity) ? ($e->gear_lifting_capacity . ' ' . (array_key_exists($e->gear_lifting_capacity_unit_id, config('units.cargo_capacity_units')) ? config('units.cargo_capacity_units')[$e->gear_lifting_capacity_unit_id] : 'N/A')) : 'N/A',
                    'Loading Rate' => isset($e->loading_rate) ? ($e->loading_rate . ' ' . (array_key_exists($e->loading_rate_unit_id, config('units.rate_units')) ? config('units.rate_units')[$e->loading_rate_unit_id] : 'N/A') . ' ' . (array_key_exists($e->loading_rate_unit_id_time, config('units.time_units')) ? config('units.time_units')[$e->loading_rate_unit_id_time] : 'N/A')) : 'N/A',
                    'Discharge Rate' => isset($e->dispatch_rate) ? ($e->dispatch_rate . ' ' . (array_key_exists($e->dispatch_rate_unit_id, config('units.rate_units')) ? config('units.rate_units')[$e->dispatch_rate_unit_id] : 'N/A') . ' ' . (array_key_exists($e->dispatch_rate_unit_id_time, config('units.time_units')) ? config('units.time_units')[$e->dispatch_rate_unit_id_time] : 'N/A')) : 'N/A',
                    'Over Age OK' => isset($e->over_age) ? 'Yes' : 'No',
                    'Loading Equipment Required' => isset($e->loading_equipment_required) ? 'Yes' : 'No',
                    'Discharge Equipment Required' => isset($e->discharge_equipment_required) ? 'Yes' : 'No',
                    'Combinable Cargo' => isset($e->combinable_cargo) ? 'Yes' : 'No',
                    'Hazmat' => isset($e->hazmat) ? 'Yes' : 'No',
                    'Loading Equipment Notes' => isset($e->loading_equipment_notes) ? $e->loading_equipment_notes : 'N/A',
                    'Discharge Equipment Notes' => isset($e->discharge_equipment_notes) ? $e->discharge_equipment_notes : 'N/A',
                    'Notes' => isset($e->notes) ? $e->notes : 'N/A',
                    'Created At' => Carbon::parse($e->created_at)->format('Y-m-d H:i'),
                    'Posted By' => !empty($e->posted_by) ? ucfirst($e->posted_by->name . ' ' . $e->posted_by->last_name) : 'N/A',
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
            'C-ID',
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
            'Max Height',
            'Max Loa',
            'Stowage Factor (m3/MT)',
            'Commission %',
            'Gear Lifting Capacity',
            'Loading Rate',
            'Dispatch Rate',
            'Over Age OK',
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
            ['Exact (' . count($exact) . ')'],
            $exact,
            [' '],
            [' '],
            ['Similar (' . count($similar) . ')'],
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
                    if (in_array(strtok($cellValue, " "), ['Search', 'Exact', 'Similar', 'Results'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                        $event->sheet->getStyle($row)->getFill()->applyFromArray(['fillType' => 'solid', 'rotation' => 0, 'color' => ['rgb' => 'D9D9D9'],]);
                    }
                    if (in_array(strtok($cellValue, " "), ['ID', 'C-ID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
