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

class SalesPurchaseSearchResultsExport implements FromArray, WithEvents, ShouldAutoSize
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
                $results[] = [
                    'S-ID' => $e->vessel_sale_id,
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Vessel Type' => !empty($e->vessel_type) ? collect($e->vessel_type)->pluck('name')->implode(',') : 'N/A',
                    'Cargo Capacity' => isset($e->cargo_capacity) ? $e->cargo_capacity : 'N/A',
                    'Light Weight' => isset($e->light_weight) ? $e->cargo_capacity : 'N/A',
                    'Regions' => !empty($e->regions) ? collect($e->regions)->pluck('name')->implode(',') : 'Any',
                    'Countries' => !empty($e->countries) ? collect($e->countries)->pluck('name')->implode(',') : 'Any',
                    'Ports' => !empty($e->ports) ? collect($e->ports)->pluck('name')->implode(',') : 'Any',
                    'Date Available' => isset($e->date_available) ? $e->date_available : 'N/A',
                    'Last Operation Date' => isset($e->last_operation_date) ? $e->last_operation_date : 'N/A',
                    'Built Year' => isset($e->built_year) ? $e->built_year : 'N/A',
                    'Last DD' => isset($e->last_dd) ? $e->last_dd : 'N/A',
                    'Last SS' => isset($e->last_ss) ? $e->last_ss : 'N/A',
                    'Classification' => isset($e->classification) ? $e->classification : 'N/A',
                    'DWT (MT)' => isset($e->dwt) ? $e->dwt : 'N/A',
                    'Main Engine' => isset($e->main_engine) ? $e->main_engine : 'N/A',
                    'Aux Engines' => isset($e->aux_engines) ? $e->aux_engines : 'N/A',
                    'IFO Consumption Empty' => isset($e->ifo_consumption_empty) ? ($e->ifo_consumption_empty . ' ' . (array_key_exists($e->ifo_consumption_empty_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_empty_unit_id] : 'N/A')) : 'N/A',
                    'IFO Consumption Laden' =>  isset($e->ifo_consumption_laden) ? ($e->ifo_consumption_laden . ' ' . (array_key_exists($e->ifo_consumption_laden_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_laden_unit_id] : 'N/A')) : 'N/A',
                    'IFO Consumption Port' =>  isset($e->ifo_consumption_port) ? ($e->ifo_consumption_port . ' ' . (array_key_exists($e->ifo_consumption_port_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_port_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Empty' => isset($e->mgo_consumption_empty) ? ($e->mgo_consumption_empty . ' ' . (array_key_exists($e->mgo_consumption_empty_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_empty_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Laden' => isset($e->mgo_consumption_laden) ? ($e->mgo_consumption_laden . ' ' . (array_key_exists($e->mgo_consumption_laden_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_laden_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Port' => isset($e->mgo_consumption_port) ? ($e->mgo_consumption_port . ' ' . (array_key_exists($e->mgo_consumption_port_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_port_unit_id] : 'N/A')) : 'N/A',
                    'Bow Thruster' => isset($e->bow_thruster) ? 'Yes' : 'No',
                    'BWTS Fitted' => isset($e->bwts) ? 'Yes' : 'No',
                    'Bunker Capacity One' => isset($e->bunker_capacity) ? ($e->bunker_capacity . ' ' . (array_key_exists($e->bunker_capacity_unit_id, config('units.bunker_units')) ? config('units.bunker_units')[$e->bunker_capacity_unit_id] : 'N/A') . ' / ' . (array_key_exists($e->bunker_capacity_unit_gal_id, config('units.bunker_unit_two')) ? config('units.bunker_unit_two')[$e->bunker_capacity_unit_gal_id] : 'N/A')) : 'N/A',
                    'Bunker Capacity Two' => isset($e->bunker_capacity_two) ? ($e->bunker_capacity_two . ' ' . (array_key_exists($e->bunker_capacity_two_unit_id, config('units.bunker_units')) ? config('units.bunker_units')[$e->bunker_capacity_two_unit_id] : 'N/A') . ' / ' . (array_key_exists($e->bunker_capacity_two_unit_gal_id, config('units.bunker_unit_two')) ? config('units.bunker_unit_two')[$e->bunker_capacity_two_unit_gal_id] : 'N/A')) : 'N/A',
                    'Bunker Capacity Three' => isset($e->bunker_capacity_three) ? ($e->bunker_capacity_three . ' ' . (array_key_exists($e->bunker_capacity_three_unit_id, config('units.bunker_units')) ? config('units.bunker_units')[$e->bunker_capacity_three_unit_id] : 'N/A') . ' / ' . (array_key_exists($e->bunker_capacity_three_unit_gal_id, config('units.bunker_unit_two')) ? config('units.bunker_unit_two')[$e->bunker_capacity_three_unit_gal_id] : 'N/A')) : 'N/A',
                    'Gears' => isset($e->gears) ? $e->gears : 'N/A',
                    'Propellers' => isset($e->propellers) ? $e->propellers : 'N/A',
                    'Grain Capacity (CBM)' => isset($e->grain_capacity) ? $e->grain_capacity : 'N/A',
                    'Bale Capacity (CBM)' => isset($e->bale_capacity) ? $e->bale_capacity : 'N/A',
                    'Speed Ballast' => isset($e->speed_ballast) ? $e->speed_ballast : 'N/A',
                    'Speed Laden' => isset($e->speed_laden) ? $e->speed_laden : 'N/A',
                    'Gross Tonnage (MT)' => isset($e->gross_tonnage) ? $e->gross_tonnage : 'N/A',
                    'Net Tonnage (MT)' => isset($e->net_tonnage) ? $e->net_tonnage : 'N/A',
                    'LOA Max' => isset($e->loa_max) ? ($e->loa_max . ' ' . (array_key_exists($e->loa_max_unit_id, config('units.max_units')) ? config('units.max_units')[$e->loa_max_unit_id] : 'N/A')) : 'N/A',
                    'Beam Max' =>  isset($e->beam_max) ? ($e->beam_max . ' ' . (array_key_exists($e->beam_max_unit_id, config('units.max_units')) ? config('units.max_units')[$e->beam_max_unit_id] : 'N/A')) : 'N/A',
                    'Summer Draft' => isset($e->summer_draft) ? ($e->summer_draft . ' ' . (array_key_exists($e->summer_draft_unit_id, config('units.max_units')) ? config('units.max_units')[$e->summer_draft_unit_id] : 'N/A')) : 'N/A',
                    'Fresh Water Draft' => isset($e->fresh_water_draft) ? ($e->fresh_water_draft . ' ' . (array_key_exists($e->fresh_water_draft_unit_id, config('units.max_units')) ? config('units.max_units')[$e->fresh_water_draft_unit_id] : 'N/A')) : 'N/A',
                    'Holds / Hatch' => (isset($e->holds) ? $e->holds : 'N/A') . ' / ' . (isset($e->hatch) ? $e->hatch : 'N/A'),
                    'Cover Type' => isset($e->cover_type) ? $e->cover_type : 'N/A',
                    'Price' => isset($e->price) ? $e->price : 'N/A',
                    'In Service' => isset($e->in_service) ? 'Yes' : 'No',
                    'Additional Notes' => isset($e->additional_notes) ? $e->additional_notes : 'N/A',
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
            'Vessel Types',
            'Date Available',
            'Last Date of Operation',
            'DWT From (MT)',
            'DWT To (MT)',
            'Region',
            'Country',
            'Port',
            'Light Weight',
        ];

        $search_data = [];

        if (!empty($this->results->search)) {
            $search_data = [
                'ID' => $this->results->search->id,
                'Vessel Types' => !empty($this->results->search->vessel_type) ? collect($this->results->search->vessel_type)->pluck('name')->implode(',') : 'N/A',
                'Date Available' => $this->results->search->date_available,
                'Last Date of Operation' => $this->results->search->last_date_of_operation ?: 'N/A',
                'DWT From (MT)' => $this->results->search->dwt_from ?: 'N/A',
                'DWT To (MT)' => $this->results->search->dwt_to ?: 'N/A',
                'Region' => !empty($this->results->search->regions) ? collect($this->results->search->regions)->pluck('name')->implode(',') : 'Any',
                'Country' => !empty($this->results->search->countries) ? collect($this->results->search->countries)->pluck('name')->implode(',') : 'Any',
                'Port' => !empty($this->results->search->ports) ? collect($this->results->search->ports)->pluck('name')->implode(',') : 'Any',
                'Light Weight' => $this->results->search->light_weight ?: 'N/A',
            ];
        }

        $header = [
            'S-ID',
            'Age',
            'Vessel Type',
            'Cargo Capacity',
            'Light Weight',
            'Regions',
            'Countries',
            'Ports',
            'Date Available',
            'Last Operation Date',
            'Built Year',
            'Last DD',
            'Last SS',
            'Classification',
            'DWT (MT)',
            'Main Engine',
            'Aux Engines',
            'IFO Consumption Empty',
            'IFO Consumption Laden',
            'IFO Consumption Port',
            'MGO Consumption Empty',
            'MGO Consumption Laden',
            'MGO Consumption Port',
            'Bow Thruster',
            'BWTS Fitted',
            'Bunker Capacity One',
            'Bunker Capacity Two',
            'Bunker Capacity Three',
            'Gears',
            'Propellers',
            'Grain Capacity (CBM)',
            'Bale Capacity (CBM)',
            'Speed Ballast',
            'Speed Laden',
            'Gross Tonnage (MT)',
            'Net Tonnage (MT)',
            'LOA Max',
            'Beam Max',
            'Summer Draft',
            'Fresh Water Draft',
            'Holds / Hatch',
            'Cover Type',
            'Price',
            'In Service',
            'Additional Notes',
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
                    if (in_array(strtok($cellValue, " "), ['ID', 'S-ID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
