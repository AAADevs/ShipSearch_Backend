<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselAISData extends Model
{
    use HasFactory;
    protected $fillable = [
        'node_id',
        'node_updateTimestamp',
        'staticData_aisClass',
        'staticData_callsign',
        'staticData_dimensions_a',
        'staticData_dimensions_b',
        'staticData_dimensions_c',
        'staticData_dimensions_d',
        'staticData_dimensions_length',
        'staticData_dimensions_width',
        'staticData_flag',
        'staticData_imo',
        'staticData_mmsi',
        'staticData_name',
        'staticData_shipSubType',
        'staticData_shipType',
        'staticData_timestamp',
        'staticData_updateTimestamp',
        'characteristics_basic_capacity_deadweight',
        'characteristics_basic_capacity_grossTonnage',
        'characteristics_basic_history_builtYear',
        'characteristics_basic_vesselTypeAndTrading_vesselSubtype',
        'lastPositionUpdate_accuracy',
        'lastPositionUpdate_collectionType',
        'lastPositionUpdate_course',
        'lastPositionUpdate_heading',
        'lastPositionUpdate_latitude',
        'lastPositionUpdate_longitude',
        'lastPositionUpdate_maneuver',
        'lastPositionUpdate_navigationalStatus',
        'lastPositionUpdate_rot',
        'lastPositionUpdate_speed',
        'lastPositionUpdate_timestamp',
        'lastPositionUpdate_updateTimestamp',
        'currentVoyage_destination',
        'currentVoyage_draught',
        'currentVoyage_eta',
        'currentVoyage_matchedPort_matchScore',
        'currentVoyage_matchedPort_port_unlocode',
        'currentVoyage_matchedPort_port_name',
        'currentVoyage_matchedPort_port_centerPoint_latitude',
        'currentVoyage_matchedPort_port_centerPoint_longitude',
        'currentVoyage_timestamp',
        'currentVoyage_updateTimestamp',
    ];
}
