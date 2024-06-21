<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Company;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Throwable;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $term = strip_tags(request()->get('term'));
            $q = Company::select();

            if (!empty($term)) {
                $q->whereRaw('(
                    company_name LIKE "%' . $term . '%"
                    OR company_email LIKE "%' . $term . '%"
                    OR company_website LIKE "%' . $term . '%"
                    OR company_address LIKE "%' . $term . '%"
                    OR company_contacts LIKE "%' . $term . '%"
                    OR fax_number LIKE "%' . $term . '%"
                    OR state_province LIKE "%' . $term . '%"
                    OR zip_postal_code LIKE "%' . $term . '%"
                )');
            }

            $data = $q->limit(10)->get();

            $formatted_data = [];
            foreach ($data as $k => $v) {
                $formatted_data[] = [
                    'value' => $v->id,
                    'name' => $v->company_name,
                    'label' => $v->company_name . '<br><small>' . $v->company_email . '</small>',
                    'address' => $v->company_address,
                    'email' => $v->company_email,
                    'contact' => $v->company_contacts,
                    'website' => $v->company_website,
                    'fax_number' => $v->fax_number,
                    'city' => $v->city,
                    'state_province' => $v->state_province,
                    'zip_postal_code' => $v->zip_postal_code,
                    'country_id' => $v->country_id,
                    'v_status' => $v->verification_status,
                    'business_type_ids' => $v->business_type_ids,
                ];
            }

            if (!count($formatted_data)) {
                $formatted_data[] = [
                    'value' => -1,
                    'name' => ucwords($term),
                    'label' => ucwords($term . '<br><small>Create new</small>'),
                    'address' => null,
                    'email' => null,
                    'contact' => null,
                    'website' => null,
                    'fax_number' => null,
                    'city' => null,
                    'state_province' => null,
                    'zip_postal_code' => null,
                    'country_id' => null,
                    'v_status' => null,
                ];
            }


            return Helper::apiResponse(true, 'Fetched!', [
                'search' => $formatted_data
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        try {

            return Helper::apiResponse(true, 'OK', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }

    public function request_verification(Request $request)
    {
        try {
            $request->user()->company->update([
                'verification_status' => 2
            ]);
            $request->user()->load('company');
            return Helper::apiResponse(true, 'Verification request submitted!', new UserResource($request->user()), 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
