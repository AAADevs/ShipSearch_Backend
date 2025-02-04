<?php

namespace App\Models\v1;

use App\Http\Resources\UserFilteredResource;
use App\Http\Resources\UserResource;
use App\Models\CargoType;
use App\Models\Company;
use App\Models\Country;
use App\Models\Port;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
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
        'posted_by',
    ];
    protected $fillable = [
        'cargo_id',
        'cargo_type_id',
        'laycan_date_from',
        'laycan_date_to',
        'loading_region_ids',
        'loading_country_ids',
        'loading_port_ids',
        'discharge_region_ids',
        'discharge_country_ids',
        'discharge_port_ids',
        'max_height',
        'max_height_unit_id',
        'max_loa',
        'max_loa_unit_id',
        'stowage_factor',
        'stowage_factor_unit_id',
        'commission',
        'quantity',
        'quantity_unit_id',
        'gear_lifting_capacity',
        'gear_lifting_capacity_unit_id',
        'loading_rate',
        'loading_rate_unit_id',
        'loading_rate_unit_id_time',
        'dispatch_rate',
        'dispatch_rate_unit_id',
        'dispatch_rate_unit_id_time',
        'over_age',
        'loading_equipment_required',
        'discharge_equipment_required',
        'combinable_cargo',
        'hazmat',
        'loading_equipment_notes',
        'discharge_equipment_notes',
        'notes',
        'posted_by_id',
        'company_id',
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
        if (!empty($this->loading_port_ids)) {
            return Port::whereIn('id', explode(',', $this->loading_port_ids))->get();
        }
        return [];
    }

    public function getDischargePortsAttribute()
    {
        if (!empty($this->discharge_port_ids)) {
            return Port::whereIn('id', explode(',', $this->discharge_port_ids))->get();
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

    public function scopeSearchByCargoTypes($query, $search)
    {
        $cargoTypeIds = CargoType::where('name', 'like', "%{$search}%")->pluck('id')->toArray();
        if (count($cargoTypeIds) > 0) {
            return $query->orWhere(function ($query) use ($cargoTypeIds) {
                foreach ($cargoTypeIds as $id) {
                    $query->orWhereRaw("FIND_IN_SET(?, cargo_type_id)", [$id]);
                }
            });
        }
        return $query;
    }
}
