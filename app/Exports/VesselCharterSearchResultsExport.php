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

class VesselCharterSearchResultsExport implements FromArray, WithEvents, ShouldAutoSize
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
            $dwcc_unit_id = [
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
            $container_capacity_20_ft_unit_id = [
                '1' => 'Lbs',
                '2' => 'Ltr',
                '3' => 'KGs',
            ];
            $container_capacity_40_ft_unit_id = [
                '1' => 'Lbs',
                '2' => 'Ltr',
                '3' => 'KGs',
            ];
            $container_capacity_40_hc_unit_id = [
                '1' => 'Lbs',
                '2' => 'Ltr',
                '3' => 'KGs',
            ];
            $container_capacity_reefer_unit_id = [
                '1' => 'Lbs',
                '2' => 'Ltr',
                '3' => 'KGs',
            ];
            $cargo_capacity_unit_id = [
                '1' => 'MT',
                '2' => 'CBM',
                '3' => 'Lbs',
                '4' => 'Kgs',
                '6' => 'Litres',
                '7' => 'Meter',
            ];

            $results = [];
            foreach ($data as $e) {
                // dd(Helper::calculateAgeForHumans(Carbon::now() ,Carbon::parse($e->created_at)));
                $results[] = [
                    'VID' => $e->vessel_id,
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Vessel Name' => $e->vessel_name,
                    'Vessel Type' => !empty($e->vessel_type) ? collect($e->vessel_type)->pluck('name')->implode(',') : 'N/A',
                    'Charter Type' => !empty($e->charter_type) ? collect($e->charter_type)->pluck('name')->implode(',') : 'N/A',
                    'Laycan Date From' => $e->laycan_date_from,
                    'Laycan Date To' => $e->laycan_date_to,
                    'Loading Regions' => !empty($e->loading_regions) ? collect($e->loading_regions)->pluck('name')->implode(',') : 'Any',
                    'Loading Countries' => !empty($e->loading_countries) ? collect($e->loading_countries)->pluck('name')->implode(',') : 'Any',
                    'Loading Ports' => !empty($e->loading_ports) ? collect($e->loading_ports)->pluck('name')->implode(',') : 'Any',
                    'Discharge Regions' => !empty($e->discharge_regions) ? collect($e->discharge_regions)->pluck('name')->implode(',') : 'Any',
                    'Discharge Countries' => !empty($e->discharge_countries) ? collect($e->discharge_countries)->pluck('name')->implode(',') : 'Any',
                    'Discharge Ports' => !empty($e->discharge_ports) ? collect($e->discharge_ports)->pluck('name')->implode(',') : 'Any',
                    'Built Year' => $e->built_year,
                    'Imo Number' => $e->imo_number,
                    'Call Sign' => $e->call_sign,
                    'Cargo Capacity' => $e->cargo_capacity,
                    'Cargo Capacity Unit' => (array_key_exists($e->cargo_capacity_unit_id, $cargo_capacity_unit_id) ? $cargo_capacity_unit_id[$e->cargo_capacity_unit_id] : 'N/A'),
                    'Gears' => $e->gears,
                    'Last Cargo' => $e->last_cargo,
                    'Grain Capacity' => $e->grain_capacity,
                    'Grain Capacity  ' => (array_key_exists($e->grain_capacity_unit_id, $grain_capacity_unit_id) ? $grain_capacity_unit_id[$e->grain_capacity_unit_id] : 'N/A'),
                    'Bale Capacity' => $e->bale_capacity,
                    'Bale Capacity Unit' => (array_key_exists($e->bale_capacity_unit_id, $bale_capacity_unit_id) ? $bale_capacity_unit_id[$e->bale_capacity_unit_id] : 'N/A'),
                    'Lane Meters' => $e->lane_meters,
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
                    'Classed By' => $e->classed_by,
                    'P And I Club' => $e->p_and_i_club,
                    'DWT' => $e->dwt,
                    'DWT Unit' => (array_key_exists($e->dwt_unit_id, $dwt_unit_id) ? $dwt_unit_id[$e->dwt_unit_id] : 'N/A'),
                    'DWCC' => $e->dwcc,
                    'DWCC Unit' => (array_key_exists($e->dwcc_unit_id, $dwcc_unit_id) ? $dwcc_unit_id[$e->dwcc_unit_id] : 'N/A'),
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
                    'Container Capacity 20 Ft' => $e->container_capacity_20_ft,
                    'Container Capacity 20 Ft Unit' => (array_key_exists($e->container_capacity_20_ft_unit_id, $container_capacity_20_ft_unit_id) ? $container_capacity_20_ft_unit_id[$e->container_capacity_20_ft_unit_id] : 'N/A'),
                    'Container Capacity 40 Ft' => $e->container_capacity_40_ft,
                    'Container Capacity 40 Ft Unit' => (array_key_exists($e->container_capacity_40_ft_unit_id, $container_capacity_40_ft_unit_id) ? $container_capacity_40_ft_unit_id[$e->container_capacity_40_ft_unit_id] : 'N/A'),
                    'Container Capacity 40 Hc' => $e->container_capacity_40_hc,
                    'Container Capacity 40 Hc Unit' => (array_key_exists($e->container_capacity_40_hc_unit_id, $container_capacity_40_hc_unit_id) ? $container_capacity_40_hc_unit_id[$e->container_capacity_40_hc_unit_id] : 'N/A'),
                    'Container Capacity Reefer' => $e->container_capacity_reefer,
                    'Container Capacity Reefer Unit' => (array_key_exists($e->container_capacity_reefer_unit_id, $container_capacity_reefer_unit_id) ? $container_capacity_reefer_unit_id[$e->container_capacity_reefer_unit_id] : 'N/A'),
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
            'Charter Types',
            'Vessel Types',
            'Laycan Date From',
            'Laycan Date To',
            'DWT From',
            'DWT To',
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
                'Charter Types' => !empty($this->results->search->charter_type) ? collect($this->results->search->charter_type)->pluck('name')->implode(',') : 'N/A',
                'Vessel Types' => !empty($this->results->search->vessel_type) ? collect($this->results->search->vessel_type)->pluck('name')->implode(',') : 'N/A',
                'Laycan Date From' => $this->results->search->laycan_date_from,
                'Laycan Date To' => $this->results->search->laycan_date_to ?: 'N/A',
                'DWT From' => $this->results->search->dwt_from ?: 'N/A',
                'DWT To' => $this->results->search->dwt_to ?: 'N/A',
                'Loading Region' => !empty($this->results->search->loading_regions) ? collect($this->results->search->loading_regions)->pluck('name')->implode(',') : 'Any',
                'Loading Country' => !empty($this->results->search->loading_countries) ? collect($this->results->search->loading_countries)->pluck('name')->implode(',') : 'Any',
                'Loading Port' => !empty($this->results->search->loading_ports) ? collect($this->results->search->loading_ports)->pluck('name')->implode(',') : 'Any',
                'Discharge Region' => !empty($this->results->search->discharge_regions) ? collect($this->results->search->discharge_regions)->pluck('name')->implode(',') : 'Any',
                'Discharge Country' => !empty($this->results->search->discharge_countries) ? collect($this->results->search->discharge_countries)->pluck('name')->implode(',') : 'Any',
                'Discharge Port' => !empty($this->results->search->discharge_ports) ? collect($this->results->search->discharge_ports)->pluck('name')->implode(',') : 'Any',
            ];
        }

        $header = [
            'VID',
            'Age',
            'Vessel Name',
            'Vessel Type',
            'Charter Type',
            'Laycan Date From',
            'Laycan Date To',
            'Loading Regions',
            'Loading Countries',
            'Loading Ports',
            'Discharge Regions',
            'Discharge Countries',
            'Discharge Ports',
            'Built Year',
            'Imo Number',
            'Call Sign',
            'Cargo Capacity',
            'Cargo Capacity Unit',
            'Gears',
            'Last Cargo',
            'Grain Capacity',
            'Grain Capacity  ',
            'Bale Capacity',
            'Bale Capacity Unit',
            'Lane Meters',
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
            'Classed By',
            'P And I Club',
            'Dwt',
            'Dwt Unit',
            'Dwcc',
            'Dwcc Unit',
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
            'Container Capacity 20 Ft',
            'Container Capacity 20 Ft Unit',
            'Container Capacity 40 Ft',
            'Container Capacity 40 Ft Unit',
            'Container Capacity 40 Hc',
            'Container Capacity 40 Hc Unit',
            'Container Capacity Reefer',
            'Container Capacity Reefer Unit',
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
                    if (in_array(strtok($cellValue, " "), ['ID', 'VID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
