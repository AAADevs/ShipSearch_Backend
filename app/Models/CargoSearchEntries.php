<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CargoSearchEntries extends Model
{
    use HasFactory, HasUuids;
    protected $appends = [
        'cargo_types',
        'loading_regions',
        'discharge_regions',
        'loading_countries',
        'discharge_countries',
        'loading_ports',
        'discharge_ports',
    ];
    protected $fillable = [
        'cargo_type_id',
        'laycan_date_from',
        'laycan_date_to',
        'loading_region_ids',
        'loading_country_ids',
        'loading_ports_ids',
        'discharge_region_ids',
        'discharge_country_ids',
        'discharge_ports_ids',
        'user_identifier',
    ];

    public function getCargoTypesAttribute()
    {
        if (!empty($this->cargo_type_id)) {
            return CargoType::whereIn('id', explode(',', $this->cargo_type_id))->get();
        }
        return [];
    }

    public function getLoadingRegionsAttribute()
    {
        if (!empty($this->loading_region_ids)) {
            return Region::whereIn('id', explode(',', $this->loading_region_ids))->get();
        }
        return [];
    }

    public function getDischargeRegionsAttribute()
    {
        if (!empty($this->discharge_region_ids)) {
            return Region::whereIn('id', explode(',', $this->discharge_region_ids))->get();
        }
        return [];
    }

    public function getLoadingCountriesAttribute()
    {
        if (!empty($this->loading_country_ids)) {
            return Country::whereIn('id', explode(',', $this->loading_country_ids))->get();
        }
        return [];
    }

    public function getDischargeCountriesAttribute()
    {
        if (!empty($this->discharge_country_ids)) {
            return Country::whereIn('id', explode(',', $this->discharge_country_ids))->get();
        }
        return [];
    }

    public function getLoadingPortsAttribute()
    {
        if (!empty($this->loading_ports_ids)) {
            return Port::whereIn('id', explode(',', $this->loading_ports_ids))->get();
        }
        return [];
    }

    public function getDischargePortsAttribute()
    {
        if (!empty($this->discharge_ports_ids)) {
            return Port::whereIn('id', explode(',', $this->discharge_ports_ids))->get();
        }
        return [];
    }

    public function LDRegions()
    {
        return $this->belongsToMany(Region::class, SearchHasRegion::class, 'search_id', 'region_id')->where([['type', 1], ['data_type', 'LD']]);
    }

    public function LDCountries()
    {
        return $this->belongsToMany(Country::class, SearchHasCountry::class, 'search_id', 'country_id')->where([['type', 1], ['data_type', 'LD']]);
    }

    public function LDPorts()
    {
        return $this->belongsToMany(Port::class, SearchHasPort::class, 'search_id', 'port_id')->where([['type', 1], ['data_type', 'LD']]);
    }

    public function DCRegions()
    {
        return $this->belongsToMany(Region::class, SearchHasRegion::class, 'search_id', 'region_id')->where([['type', 1], ['data_type', 'DC']]);
    }

    public function DCCountries()
    {
        return $this->belongsToMany(Country::class, SearchHasCountry::class, 'search_id', 'country_id')->where([['type', 1], ['data_type', 'DC']]);
    }

    public function DCPorts()
    {
        return $this->belongsToMany(Port::class, SearchHasPort::class, 'search_id', 'port_id')->where([['type', 1], ['data_type', 'DC']]);
    }
}
