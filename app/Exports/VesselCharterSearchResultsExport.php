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

            $results = [];
            foreach ($data as $e) {
                // dd(Helper::calculateAgeForHumans(Carbon::now() ,Carbon::parse($e->created_at)));
                $results[] = [
                    'V-ID' => $e->vessel_id,
                    'Age' => !empty($e->created_at) ? Helper::calculateAgeForHumans(Carbon::now(), Carbon::parse($e->created_at)) : 'N/A',
                    'Vessel Name' => isset($e->vessel_name) ? $e->vessel_name : 'N/A',
                    'Vessel Type' => !empty($e->vessel_type) ? collect($e->vessel_type)->pluck('name')->implode(',') : 'N/A',
                    'Charter Type' => !empty($e->charter_type) ? collect($e->charter_type)->pluck('name')->implode(',') : 'N/A',
                    'Laycan Date From' => isset($e->laycan_date_from) ? $e->laycan_date_from : 'N/A',
                    'Laycan Date To' => isset($e->laycan_date_to) ? $e->laycan_date_to : 'N/A',
                    'Loading Regions' => !empty($e->loading_regions) ? collect($e->loading_regions)->pluck('name')->implode(',') : 'Any',
                    'Loading Countries' => !empty($e->loading_countries) ? collect($e->loading_countries)->pluck('name')->implode(',') : 'Any',
                    'Loading Ports' => !empty($e->loading_ports) ? collect($e->loading_ports)->pluck('name')->implode(',') : 'Any',
                    'Discharge Regions' => !empty($e->discharge_regions) ? collect($e->discharge_regions)->pluck('name')->implode(',') : 'Any',
                    'Discharge Countries' => !empty($e->discharge_countries) ? collect($e->discharge_countries)->pluck('name')->implode(',') : 'Any',
                    'Discharge Ports' => !empty($e->discharge_ports) ? collect($e->discharge_ports)->pluck('name')->implode(',') : 'Any',
                    'Built Year' => isset($e->built_year) ? $e->built_year : 'N/A',
                    'IMO Number' => isset($e->imo_number) ? $e->imo_number : 'N/A',
                    'Call Sign' => isset($e->call_sign) ? $e->call_sign : 'N/A',
                    'Cargo Capacity' => isset($e->cargo_capacity) ? $e->cargo_capacity : 'N/A',
                    'Gears' => isset($e->gears) ? $e->gears : 'N/A',
                    'Last Cargo' => isset($e->last_cargo) ? $e->last_cargo : 'N/A',
                    'Grain Capacity (CBM)' => isset($e->grain_capacity) ? $e->grain_capacity : 'N/A',
                    'Bale Capacity (CBM)' => isset($e->bale_capacity) ? $e->bale_capacity : 'N/A',
                    'Lane Meters' => isset($e->lane_meters) ? $e->lane_meters : 'N/A',
                    'IFO Consumption Empty' => isset($e->ifo_consumption_empty) ? ($e->ifo_consumption_empty . ' ' . (array_key_exists($e->ifo_consumption_empty_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_empty_unit_id] : 'N/A')) : 'N/A',
                    'IFO Consumption Laden' =>  isset($e->ifo_consumption_laden) ? ($e->ifo_consumption_laden . ' ' . (array_key_exists($e->ifo_consumption_laden_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_laden_unit_id] : 'N/A')) : 'N/A',
                    'IFO Consumption Port' =>  isset($e->ifo_consumption_port) ? ($e->ifo_consumption_port . ' ' . (array_key_exists($e->ifo_consumption_port_unit_id, config('units.days_units')) ? config('units.days_units')[$e->ifo_consumption_port_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Empty' => isset($e->mgo_consumption_empty) ? ($e->mgo_consumption_empty . ' ' . (array_key_exists($e->mgo_consumption_empty_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_empty_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Laden' => isset($e->mgo_consumption_laden) ? ($e->mgo_consumption_laden . ' ' . (array_key_exists($e->mgo_consumption_laden_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_laden_unit_id] : 'N/A')) : 'N/A',
                    'MGO Consumption Port' => isset($e->mgo_consumption_port) ? ($e->mgo_consumption_port . ' ' . (array_key_exists($e->mgo_consumption_port_unit_id, config('units.days_units')) ? config('units.days_units')[$e->mgo_consumption_port_unit_id] : 'N/A')) : 'N/A',
                    'Classed By' => isset($e->classed_by) ? $e->classed_by : 'N/A',
                    'P&I Club' => isset($e->p_and_i_club) ? $e->p_and_i_club : 'N/A',
                    'DWT (MT)' => isset($e->dwt) ? $e->dwt : 'N/A',
                    'DWCC (MT)' => isset($e->dwcc) ? $e->dwcc : 'N/A',
                    'Speed Ballast' => isset($e->speed_ballast) ? ($e->speed_ballast . ' ' . (array_key_exists($e->speed_ballast_unit_id, config('units.speed_units')) ? config('units.speed_units')[$e->speed_ballast_unit_id] : 'N/A')) : 'N/A',
                    'Speed Laden' => isset($e->speed_laden) ? ($e->speed_laden . ' ' . (array_key_exists($e->speed_laden_unit_id, config('units.speed_units')) ? config('units.speed_units')[$e->speed_laden_unit_id] : 'N/A')) : 'N/A',
                    'Gross Tonnage (MT)' => isset($e->gross_tonnage) ? $e->gross_tonnage : 'N/A',
                    'Net Tonnage (MT)' => isset($e->net_tonnage) ? $e->net_tonnage : 'N/A',
                    'LOA Max' => isset($e->loa_max) ? ($e->loa_max . ' ' . (array_key_exists($e->loa_max_unit_id, config('units.max_units')) ? config('units.max_units')[$e->loa_max_unit_id] : 'N/A')) : 'N/A',
                    'Beam Max' =>  isset($e->beam_max) ? ($e->beam_max . ' ' . (array_key_exists($e->beam_max_unit_id, config('units.max_units')) ? config('units.max_units')[$e->beam_max_unit_id] : 'N/A')) : 'N/A',
                    'Summer Draft' => isset($e->summer_draft) ? ($e->summer_draft . ' ' . (array_key_exists($e->summer_draft_unit_id, config('units.max_units')) ? config('units.max_units')[$e->summer_draft_unit_id] : 'N/A')) : 'N/A',
                    'Fresh Water Draft' => isset($e->fresh_water_draft) ? ($e->fresh_water_draft . ' ' . (array_key_exists($e->fresh_water_draft_unit_id, config('units.max_units')) ? config('units.max_units')[$e->fresh_water_draft_unit_id] : 'N/A')) : 'N/A',
                    'Container Capacity 20 Ft' => isset($e->container_capacity_20_ft) ? ($e->container_capacity_20_ft . ' ' . (array_key_exists($e->container_capacity_20_ft_unit_id, config('units.container_units')) ? config('units.container_units')[$e->container_capacity_20_ft_unit_id] : 'N/A')) : 'N/A',
                    'Container Capacity 40 Ft' => isset($e->container_capacity_40_ft) ? ($e->container_capacity_40_ft . ' ' . (array_key_exists($e->container_capacity_40_ft_unit_id, config('units.container_units')) ? config('units.container_units')[$e->container_capacity_40_ft_unit_id] : 'N/A')) : 'N/A',
                    'Container Capacity 40 Hc' => isset($e->container_capacity_40_hc) ? ($e->container_capacity_40_hc . ' ' . (array_key_exists($e->container_capacity_40_hc_unit_id, config('units.container_units')) ? config('units.container_units')[$e->container_capacity_40_hc_unit_id] : 'N/A')) : 'N/A',
                    'Container Capacity Reefer' => isset($e->container_capacity_reefer) ? ($e->container_capacity_reefer . ' ' . (array_key_exists($e->container_capacity_reefer_unit_id, config('units.container_units')) ? config('units.container_units')[$e->container_capacity_reefer_unit_id] : 'N/A')) : 'N/A',
                    'Additional Notes' => isset($e->additional_notes) ? $e->additional_notes : 'N/A',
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
            'V-ID',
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
            'IMO Number',
            'Call Sign',
            'Cargo Capacity',
            'Gears',
            'Last Cargo',
            'Grain Capacity (CBM)',
            'Bale Capacity (CBM)',
            'Lane Meters',
            'IFO Consumption Empty',
            'IFO Consumption Laden',
            'IFO Consumption Port',
            'MGO Consumption Empty',
            'MGO Consumption Laden',
            'MGO Consumption Port',
            'Classed By',
            'P&I Club',
            'DWT (MT)',
            'DWCC (MT)',
            'Speed Ballast',
            'Speed Laden',
            'Gross Tonnage (MT)',
            'Net Tonnage (MT)',
            'LOA Max',
            'Beam Max',
            'Summer Draft',
            'Fresh Water Draft',
            'Container Capacity 20 Ft',
            'Container Capacity 40 Ft',
            'Container Capacity 40 Hc',
            'Container Capacity Reefer',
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
                    if (in_array(strtok($cellValue, " "), ['ID', 'V-ID'])) {
                        $event->sheet->getStyle($row)->getFont()->setBold(true);
                    }
                }
            },
        ];
    }
}
