<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Directory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DirectoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // DB::enableQueryLog();
            $q = Directory::has('user')->with(['user'])->select();

            $search = strip_tags(request()->get('q'));
            if (!empty($search)) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->whereRaw('(
                        users.name LIKE "%' . $search . '%"
                        OR users.last_name LIKE "%' . $search . '%"
                        OR CONCAT_WS(" " , users.name , users.last_name) LIKE "%' . $search . '%"
                        OR users.email LIKE "%' . $search . '%"
                        OR users.job_title LIKE "%' . $search . '%"
                    )')->OrWhereHas('company.business', function ($q) use ($search) {
                        $q->whereRaw('(
                            business_types.name LIKE "%' . $search . '%"
                        )');
                    })->OrWhereHas('company', function ($q) use ($search) {
                        $q->whereRaw('(
                            companies.company_name LIKE "%' . $search . '%"
                            OR companies.company_email LIKE "%' . $search . '%"
                            OR companies.company_website LIKE "%' . $search . '%"
                            OR companies.company_address LIKE "%' . $search . '%"
                            OR companies.company_contacts LIKE "%' . $search . '%"
                            OR companies.fax_number LIKE "%' . $search . '%"
                            OR companies.state_province LIKE "%' . $search . '%"
                            OR companies.zip_postal_code LIKE "%' . $search . '%"
                        )');
                    });
                });
            }

            // filters
            $country_ids = (request()->has('countries') && !empty(request()->get('countries'))) ? explode(',', request()->get('countries')) : [];
            $business_type_ids = (request()->has('business_types') && !empty(request()->get('business_types'))) ? explode(',', request()->get('business_types')) : [];
            if (count($country_ids)) {
                $q->whereHas('user.company', function ($q) use ($country_ids) {
                    $q->whereIn('companies.country_id', $country_ids);
                });
            }
            if (count($business_type_ids)) {
                $q->whereHas('user.company.business', function ($q) use ($business_type_ids) {
                    $q->whereIn('business_types.id', $business_type_ids);
                });
            }
            $directory = $q->paginate(intval(request()->get('per_page')) != 0 ? intval(request()->get('per_page')) : 10)->onEachSide(1);

            return Helper::apiResponse(true, 'Directory fetched!', [
                'directory' => $directory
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
    public function show(Directory $directory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Directory $directory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Directory $directory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Directory $directory)
    {
        //
    }
}
