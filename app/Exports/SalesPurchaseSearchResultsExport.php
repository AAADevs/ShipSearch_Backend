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
            $grain_capacity_unit_id = [
                '1' => 'CBM'
            ];
            $bale_capacity_unit_id = [
                '1' => 'CBM'
            ];
            $ifo_consumption_empty_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $ifo_consumption_laden_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $ifo_consumption_port_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $mgo_consumption_empty_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $mgo_consumption_laden_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $mgo_consumption_port_unit_id = [
                '1' => 'MT/day',
                '2' => 'MT/hour',
            ];
            $dwt_unit_id = [
                '1' => 'MT',
            ];
            $speed_ballast_unit_id = [
                '1' => 'Nm/H',
                '2' => 'mph',
                '3' => 'Km/h',
            ];
            $speed_laden_unit_id = [
                '1' => 'Nm/H',
                '2' => 'mph',
                '3' => 'Km/h',
            ];
            $gross_tonnage_unit_id = [
                '1' => 'MT',
            ];
            $net_tonnage_unit_id = [
                '1' => 'MT',
            ];
            $loa_max_unit_id = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $beam_max_unit_id = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $summer_draft_unit_id = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $fresh_water_draft_unit_id = [
                '1' => 'Meters',
                '2' => 'Feets',
            ];
            $cargo_capacity_unit_id = [
                '1' => 'MT',
                '2' => 'CBM',
                '3' => 'Lbs',
                '4' => 'Kgs',
                '6' => 'Litres',
                '7' => 'Meter',
            ];
            $bunker_capacity_unit_id = [
                '1' => 'Gal/Litres',
            ];
            $price_unit_id = [
                '1' => 'USD',
                '2' => 'EUR',
                '3' => 'GBP',
            ];
            $light_weight_unit_id = [
                '1' => 'MT',
            ];

            $results = [];
            foreach ($data as $e) {
                $results[] = [
                    'Sid' => $e->vessel_sale_id,
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Vessel Type' => !empty($e->vessel_type) ? collect($e->vessel_type)->pluck('name')->implode(',') : 'N/A',
                    'Cargo Capacity Unit' => (array_key_exists($e->cargo_capacity_unit_id, $cargo_capacity_unit_id) ? $cargo_capacity_unit_id[$e->cargo_capacity_unit_id] : 'N/A'),
                    'Light Weight Unit' => (array_key_exists($e->light_weight_unit_id, $light_weight_unit_id) ? $light_weight_unit_id[$e->light_weight_unit_id] : 'N/A'),
                    'Regions' => !empty($e->regions) ? collect($e->regions)->pluck('name')->implode(',') : 'Any',
                    'Countries' => !empty($e->countries) ? collect($e->countries)->pluck('name')->implode(',') : 'Any',
                    'Ports' => !empty($e->ports) ? collect($e->ports)->pluck('name')->implode(',') : 'Any',
                    'Date Available' => $e->date_available,
                    'Last Operation Date' => $e->last_operation_date,
                    'Built Year' => $e->built_year,
                    'Last Dd' => $e->last_dd,
                    'Last Ss' => $e->last_ss,
                    'Classification' => $e->classification,
                    'DWT' => $e->dwt,
                    'Dwt Unit' => (array_key_exists($e->dwt_unit_id, $dwt_unit_id) ? $dwt_unit_id[$e->dwt_unit_id] : 'N/A'),
                    'Light Weight' => $e->light_weight,
                    'Main Engine' => $e->main_engine,
                    'Aux Engines' => $e->aux_engines,
                    'Ifo Consumption Empty' => $e->ifo_consumption_empty,
                    'Ifo Consumption Empty Unit' => (array_key_exists($e->ifo_consumption_empty_unit_id, $ifo_consumption_empty_unit_id) ? $ifo_consumption_empty_unit_id[$e->ifo_consumption_empty_unit_id] : 'N/A'),
                    'Ifo Consumption Laden' => $e->ifo_consumption_laden,
                    'Ifo Consumption Laden Unit' => (array_key_exists($e->ifo_consumption_laden_unit_id, $ifo_consumption_laden_unit_id) ? $ifo_consumption_laden_unit_id[$e->ifo_consumption_laden_unit_id] : 'N/A'),
                    'Ifo Consumption Port' => $e->ifo_consumption_port,
                    'Ifo Consumption Port Unit' => (array_key_exists($e->ifo_consumption_port_unit_id, $ifo_consumption_port_unit_id) ? $ifo_consumption_port_unit_id[$e->ifo_consumption_port_unit_id] : 'N/A'),
                    'Mgo Consumption Empty' => $e->mgo_consumption_empty,
                    'Mgo Consumption Empty Unit' => (array_key_exists($e->mgo_consumption_empty_unit_id, $mgo_consumption_empty_unit_id) ? $mgo_consumption_empty_unit_id[$e->mgo_consumption_empty_unit_id] : 'N/A'),
                    'Mgo Consumption Laden' => $e->mgo_consumption_laden,
                    'Mgo Consumption Laden Unit' => (array_key_exists($e->mgo_consumption_laden_unit_id, $mgo_consumption_laden_unit_id) ? $mgo_consumption_laden_unit_id[$e->mgo_consumption_laden_unit_id] : 'N/A'),
                    'Mgo Consumption Port' => $e->mgo_consumption_port,
                    'Mgo Consumption Port Unit' => (array_key_exists($e->mgo_consumption_port_unit_id, $mgo_consumption_port_unit_id) ? $mgo_consumption_port_unit_id[$e->mgo_consumption_port_unit_id] : 'N/A'),
                    'Bow Thruster' => $e->bow_thruster,
                    'Gears' => $e->gears,
                    'Propellers' => $e->propellers,
                    'Cargo Capacity' => $e->cargo_capacity,
                    'Grain Capacity' => $e->grain_capacity,
                    'Grain Capacity Unit' => (array_key_exists($e->grain_capacity_unit_id, $grain_capacity_unit_id) ? $grain_capacity_unit_id[$e->grain_capacity_unit_id] : 'N/A'),
                    'Bale Capacity' => $e->bale_capacity,
                    'Bale Capacity Unit' => (array_key_exists($e->bale_capacity_unit_id, $bale_capacity_unit_id) ? $bale_capacity_unit_id[$e->bale_capacity_unit_id] : 'N/A'),
                    'Bunker Capacity' => $e->bunker_capacity,
                    'Bunker Capacity Unit' => (array_key_exists($e->bunker_capacity_unit_id, $bunker_capacity_unit_id) ? $bunker_capacity_unit_id[$e->bunker_capacity_unit_id] : 'N/A'),
                    'Speed Ballast' => $e->speed_ballast,
                    'Speed Ballast Unit' => (array_key_exists($e->speed_ballast_unit_id, $speed_ballast_unit_id) ? $speed_ballast_unit_id[$e->speed_ballast_unit_id] : 'N/A'),
                    'Speed Laden' => $e->speed_laden,
                    'Speed Laden Unit' => (array_key_exists($e->speed_laden_unit_id, $speed_laden_unit_id) ? $speed_laden_unit_id[$e->speed_laden_unit_id] : 'N/A'),
                    'Gross Tonnage' => $e->gross_tonnage,
                    'Gross Tonnage Unit' => (array_key_exists($e->gross_tonnage_unit_id, $gross_tonnage_unit_id) ? $gross_tonnage_unit_id[$e->gross_tonnage_unit_id] : 'N/A'),
                    'Net Tonnage' => $e->net_tonnage,
                    'Net Tonnage Unit' => (array_key_exists($e->net_tonnage_unit_id, $net_tonnage_unit_id) ? $net_tonnage_unit_id[$e->net_tonnage_unit_id] : 'N/A'),
                    'Loa Max' => $e->loa_max,
                    'Loa Max Unit' => (array_key_exists($e->loa_max_unit_id, $loa_max_unit_id) ? $loa_max_unit_id[$e->loa_max_unit_id] : 'N/A'),
                    'Beam Max' => $e->beam_max,
                    'Beam Max Unit' => (array_key_exists($e->beam_max_unit_id, $beam_max_unit_id) ? $beam_max_unit_id[$e->beam_max_unit_id] : 'N/A'),
                    'Summer Draft' => $e->summer_draft,
                    'Summer Draft Unit' => (array_key_exists($e->summer_draft_unit_id, $summer_draft_unit_id) ? $summer_draft_unit_id[$e->summer_draft_unit_id] : 'N/A'),
                    'Fresh Water Draft' => $e->fresh_water_draft,
                    'Fresh Water Draft Unit' => (array_key_exists($e->fresh_water_draft_unit_id, $fresh_water_draft_unit_id) ? $fresh_water_draft_unit_id[$e->fresh_water_draft_unit_id] : 'N/A'),
                    'Holds' => $e->holds,
                    'Hatch' => $e->hatch,
                    'Cover Type' => $e->cover_type,
                    'Price' => $e->price,
                    'Price Unit' => (array_key_exists($e->price_unit_id, $price_unit_id) ? $price_unit_id[$e->price_unit_id] : 'N/A'),
                    'In Service' => $e->in_service ? 'Yes' : 'No',
                    'Additional Notes' => $e->additional_notes,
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
            'DWT From',
            'DWT To',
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
                'DWT From' => $this->results->search->dwt_from ?: 'N/A',
                'DWT To' => $this->results->search->dwt_to ?: 'N/A',
                'Region' => !empty($this->results->search->regions) ? collect($this->results->search->regions)->pluck('name')->implode(',') : 'Any',
                'Country' => !empty($this->results->search->countries) ? collect($this->results->search->countries)->pluck('name')->implode(',') : 'Any',
                'Port' => !empty($this->results->search->ports) ? collect($this->results->search->ports)->pluck('name')->implode(',') : 'Any',
                'Light Weight' => $this->results->search->light_weight ?: 'N/A',
            ];
        }

        $header = [
            'SID',
            'Age',
            'Vessel Type',
            'Cargo Capacity Unit',
            'Light Weight Unit',
            'Regions',
            'Countries',
            'Ports',
            'Date Available',
            'Last Operation Date',
            'Built Year',
            'Last Dd',
            'Last Ss',
            'Classification',
            'DWT',
            'Dwt Unit',
            'Light Weight',
            'Main Engine',
            'Aux Engines',
            'Ifo Consumption Empty',
            'Ifo Consumption Empty Unit',
            'Ifo Consumption Laden',
            'Ifo Consumption Laden Unit',
            'Ifo Consumption Port',
            'Ifo Consumption Port Unit',
            'Mgo Consumption Empty',
            'Mgo Consumption Empty Unit',
            'Mgo Consumption Laden',
            'Mgo Consumption Laden Unit',
            'Mgo Consumption Port',
            'Mgo Consumption Port Unit',
            'Bow Thruster',
            'Gears',
            'Propellers',
            'Cargo Capacity',
            'Grain Capacity',
            'Grain Capacity Unit',
            'Bale Capacity',
            'Bale Capacity Unit',
            'Bunker Capacity',
            'Bunker Capacity Unit',
            'Speed Ballast',
            'Speed Ballast Unit',
            'Speed Laden',
            'Speed Laden Unit',
            'Gross Tonnage',
            'Gross Tonnage Unit',
            'Net Tonnage',
            'Net Tonnage Unit',
            'Loa Max',
            'Loa Max Unit',
            'Beam Max',
            'Beam Max Unit',
            'Summer Draft',
            'Summer Draft Unit',
            'Fresh Water Draft',
            'Fresh Water Draft Unit',
            'Holds',
            'Hatch',
            'Cover Type',
            'Price',
            'Price Unit',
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
                    if (in_array(strtok($cellValue, " "), ['ID', 'SID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
