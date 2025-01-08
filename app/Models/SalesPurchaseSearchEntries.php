<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPurchaseSearchEntries extends Model
{
    use HasFactory, HasUuids;
    protected $appends = [
        'vessel_type',
        'regions',
        'countries',
        'ports'
    ];

    protected $fillable = [
        'vessel_type_id',
        'region_ids',
        'ports_ids',
        'country_ids',
        'date_available',
        'last_date_of_operation',
        'light_weight',
        'dwt_from',
        'dwt_to',
        'status',
        'user_identifier',
    ];

    public function getVesselTypeAttribute()
    {
        if (!empty($this->vessel_type_id)) {
            return VesselType::whereIn('id', explode(',', $this->vessel_type_id))->get();
        }
        return [];
    }

    public function getRegionsAttribute()
    {
        if (!empty($this->region_ids)) {
            return Region::whereIn('id', explode(',', $this->region_ids))->get();
        }
        return [];
    }

    public function getCountriesAttribute()
    {
        if (!empty($this->country_ids)) {
            return Country::whereIn('id', explode(',', $this->country_ids))->get();
        }
        return [];
    }

    public function getPortsAttribute()
    {
        if (!empty($this->ports_ids)) {
            return Port::whereIn('id', explode(',', $this->ports_ids))->get();
        }
        return [];
    }

    public function LDRegions()
    {
        return $this->belongsToMany(Region::class, SearchHasRegion::class, 'search_id', 'region_id')->where([['type', 3], ['data_type', 'LD']]);
    }

    public function LDCountries()
    {
        return $this->belongsToMany(Country::class, SearchHasCountry::class, 'search_id', 'country_id')->where([['type', 3], ['data_type', 'LD']]);
    }

    public function LDPorts()
    {
        return $this->belongsToMany(Port::class, SearchHasPort::class, 'search_id', 'port_id')->where([['type', 3], ['data_type', 'LD']]);
    }
}
