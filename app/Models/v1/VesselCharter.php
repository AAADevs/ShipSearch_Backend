<?php

namespace App\Models\v1;

use App\Http\Resources\UserFilteredResource;
use App\Http\Resources\UserResource;
use App\Models\CharterType;
use App\Models\Company;
use App\Models\Country;
use App\Models\Port;
use App\Models\Region;
use App\Models\User;
use App\Models\VesselType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselCharter extends Model
{
    use HasFactory, HasUuids;
    protected $appends = [
        'vessel_type',
        'charter_type',
        'loading_regions',
        'discharge_regions',
        'loading_countries',
        'discharge_countries',
        'loading_ports',
        'discharge_ports',
        'posted_by',
    ];

    protected $fillable = [
        'vessel_id',
        'vessel_name',
        'laycan_date_from',
        'laycan_date_to',
        'loading_region_ids',
        'loading_country_ids',
        'loading_ports_ids',
        'vessel_type_id',
        'charter_type_id',
        'built_year',
        'imo_number',
        'call_sign',
        'cargo_capacity',
        'gears',
        'last_cargo',
        'grain_capacity',
        'grain_capacity_unit_id',
        'bale_capacity',
        'bale_capacity_unit_id',
        'lane_meters',
        'ifo_consumption_empty',
        'ifo_consumption_empty_unit_id',
        'ifo_consumption_laden',
        'ifo_consumption_laden_unit_id',
        'ifo_consumption_port',
        'ifo_consumption_port_unit_id',
        'mgo_consumption_empty',
        'mgo_consumption_empty_unit_id',
        'mgo_consumption_laden',
        'mgo_consumption_laden_unit_id',
        'mgo_consumption_port',
        'mgo_consumption_port_unit_id',
        'classed_by',
        'p_and_i_club',
        'dwt',
        'dwt_unit_id',
        'dwcc',
        'dwcc_unit_id',
        'speed_ballast',
        'speed_ballast_unit_id',
        'speed_laden',
        'speed_laden_unit_id',
        'gross_tonnage',
        'gross_tonnage_unit_id',
        'net_tonnage',
        'net_tonnage_unit_id',
        'loa_max',
        'loa_max_unit_id',
        'beam_max',
        'beam_max_unit_id',
        'summer_draft',
        'summer_draft_unit_id',
        'fresh_water_draft',
        'fresh_water_draft_unit_id',
        'container_capacity_20_ft',
        'container_capacity_20_ft_unit_id',
        'container_capacity_40_ft',
        'container_capacity_40_ft_unit_id',
        'container_capacity_40_hc',
        'container_capacity_40_hc_unit_id',
        'container_capacity_reefer',
        'container_capacity_reefer_unit_id',
        'additional_notes',
        'posted_by_id',
        'discharge_region_ids',
        'discharge_country_ids',
        'discharge_ports_ids',
        'cargo_capacity_unit_id',
        'image_urls',
        'commission',
        'company_id',
    ];

    public function getVesselTypeAttribute()
    {
        if (!empty($this->vessel_type_id)) {
            return VesselType::whereIn('id', explode(',', $this->vessel_type_id))->get();
        }
        return [];
    }

    public function getCharterTypeAttribute()
    {
        if (!empty($this->charter_type_id)) {
            return CharterType::whereIn('id', explode(',', $this->charter_type_id))->get();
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

    public function getPostedByAttribute()
    {
        if (!empty($this->posted_by_id)) {
            $posted_by_user = User::where('id', $this->posted_by_id)->first();
            return  !empty($posted_by_user) ? new UserFilteredResource($posted_by_user) : [];
        }
        return [];
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id')->selectRaw('
            id,
            company_name,
            company_email,
            company_website,
            company_contacts,
            company_address,
            company_additional_contact_number,
            fax_number,
            city,
            state_province,
            country_id,
            zip_postal_code,
            verification_status,
            business_type_ids,
            description
        ')->with(['ratings']);
    }

    /**
     * Scope to search cargos by region name.
     */
    public function scopeSearchByRegionName($query, $search)
    {
        $regionIds = Region::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($regionIds) > 0) {
            return $query->orWhere(function ($query) use ($regionIds) {
                foreach ($regionIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, loading_region_ids)", [$id]);
                    $query->orWhereRaw("FIND_IN_SET(?, discharge_region_ids)", [$id]);
                }
            });
        }
        return $query;
    }

    public function scopeSearchByCountryName($query, $search)
    {
        $countryIds = Country::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($countryIds) > 0) {
            return $query->orWhere(function ($query) use ($countryIds) {
                foreach ($countryIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, loading_country_ids)", [$id]);
                    $query->orWhereRaw("FIND_IN_SET(?, discharge_country_ids)", [$id]);
                }
            });
        }
        return $query;
    }

    public function scopeSearchByPortName($query, $search)
    {
        $portIds = Port::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($portIds) > 0) {
            return $query->orWhere(function ($query) use ($portIds) {
                foreach ($portIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, loading_port_ids)", [$id]);
                    $query->orWhereRaw("FIND_IN_SET(?, discharge_port_ids)", [$id]);
                }
            });
        }
        return $query;
    }

    public function scopeSearchByCharterTypeName($query, $search)
    {
        $charterTypeIds = CharterType::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($charterTypeIds) > 0) {
            return $query->orWhere(function ($query) use ($charterTypeIds) {
                foreach ($charterTypeIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, charter_type_id)", [$id]);
                }
            });
        }
        return $query;
    }

    public function scopeSearchByVesselTypeName($query, $search)
    {
        $vesselTypeIds = VesselType::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($vesselTypeIds) > 0) {
            return $query->orWhere(function ($query) use ($vesselTypeIds) {
                foreach ($vesselTypeIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, vessel_type_id)", [$id]);
                }
            });
        }
        return $query;
    }
}
