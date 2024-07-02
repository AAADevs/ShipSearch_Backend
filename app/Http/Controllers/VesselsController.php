<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\VesselAISData;
use Illuminate\Http\Request;
use Throwable;

class VesselsController extends Controller
{
    public function index(Request $request)
    {
        try {
            $vessel_types = [
                'FISHING',
                'TUG',
                'DRY_BULK',
                'CONTAINER',
                'TANKER_CHEMICALS',
                'LNG_CARRIER',
                'GAS_CARRIER',
                'GENERAL_CARGO',
                'GENERAL_TANKER',
                'ROLL_ON_ROLL_OFF',
                'CAR_CARRIER',
                'LIVESTOCK',
                'TANKER_CRUDE',
                'DREDGER',
                'REEFER'
            ];
            $v_type = $request->get('v_type');
            $current_vt = 'LIVESTOCK';

            if (in_array($v_type, $vessel_types)) {
                $current_vt = $v_type;
            }

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', '0');
            $vesselsRaw = VesselAISData::where('staticData_shipType', $current_vt)->get();

            $position_data = [];

            foreach ($vesselsRaw as $v) {
                if ($v->lastPositionUpdate_longitude && $v->lastPositionUpdate_latitude) {
                    // $data_for_json[] = [
                    //     "type" => "Feature",
                    //     "properties" => [],
                    //     "geometry" => [
                    //         "coordinates" => [
                    //             $v->lastPositionUpdate_longitude,
                    //             $v->lastPositionUpdate_latitude
                    //         ],
                    //         "type" => "Point"
                    //     ],
                    // ];

                    $position_data[] = [
                        'lat' => $v->lastPositionUpdate_latitude,
                        'lng' => $v->lastPositionUpdate_longitude,
                        'heading' => $v->lastPositionUpdate_heading,
                        'mmsi' => $v->staticData_mmsi,
                        'name' => $v->staticData_name,
                    ];
                }
            }

            // $jsonEncData = json_encode([
            //     "type" => "FeatureCollection",
            //     "features" => $data_for_json
            // ]);

            return Helper::apiResponse(true, 'OK', [
                'positions' => $position_data
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
