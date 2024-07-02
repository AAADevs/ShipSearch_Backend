<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpireVesselDetails extends Model
{
    use HasFactory;
    protected $fillable = [
        'node_id',
        'updateTimestamp',
        'staticData',
        'characteristics',
        'lastPositionUpdate'
    ];
}
