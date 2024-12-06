<?php

namespace App\Models;

use App\Http\Resources\UserFilteredResource;
use App\Http\Resources\UserResource;
use App\Models\Country;
use App\Models\Port;
use App\Models\Region;
use App\Models\User;
use App\Models\VesselType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPurchase extends Model
{
    use HasFactory, HasUuids;
    protected $appends = [
        'vessel_type',
        'regions',
        'countries',
        'ports',
        'posted_by',
    ];

    protected $fillable = [
        'vessel_sale_id',
        'region_id',
        'country_id',
        'port_id',
        'vessel_type_id',
        'date_available',
        'last_operation_date',
        'built_year',
        'last_dd',
        'last_ss',
        'classification',
        'dwt',
        'light_weight',
        'main_engine',
        'aux_engines',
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
        'bow_thruster',
        'gears',
        'propellers',
        'cargo_capacity',
        'grain_capacity',
        'grain_capacity_unit_id',
        'bale_capacity',
        'bale_capacity_unit_id',
        'bunker_capacity',
        'bunker_capacity_unit_id',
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
        'holds',
        'hatch',
        'cover_type',
        'price',
        'price_unit_id',
        'in_service',
        'additional_notes',
        'posted_by_id',
        'dwt_unit_id',
        'cargo_capacity_unit_id',
        'light_weight_unit_id',
        'image_urls',
        'bunker_capacity_unit_gal_id',
        'bunker_capacity_two',
        'bunker_capacity_two_unit_id',
        'bunker_capacity_two_unit_gal_id',
        'bunker_capacity_three',
        'bunker_capacity_three_unit_id',
        'bunker_capacity_three_unit_gal_id',
        'company_id',
        'bwts',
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
        if (!empty($this->region_id)) {
            return Region::whereIn('id', explode(',', $this->region_id))->get();
        }
        return [];
    }

    public function getCountriesAttribute()
    {
        if (!empty($this->country_id)) {
            return Country::whereIn('id', explode(',', $this->country_id))->get();
        }
        return [];
    }

    public function getPortsAttribute()
    {
        if (!empty($this->port_id)) {
            return Port::whereIn('id', explode(',', $this->port_id))->get();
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
}
