<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class CompanyAdminController extends Controller
{
    public function index()
    {
        return Helper::apiResponse(true, 'Portal status is ok.', [], 200);
    }

    public function members(Request $request)
    {
        try {
            $admin_company = $request->admin_company;
            $listings = $admin_company->members;
            return Helper::apiResponse(true, 'Company members fetched!', [
                'members' => $listings
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function cargos(Request $request)
    {
        try {
            $admin_company = $request->admin_company;

            // Get all column names of the cargos table
            $columns = Schema::getColumnListing('cargos');

            // Accept sorting params
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate sorting inputs
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Query cargos with computed column
            $listings = $admin_company->cargos()
                ->selectRaw('
                *,
                IF(laycan_date_to < NOW(), 1, 0) AS is_present_and_passed
            ')
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Company cargos fetched!', [
                'cargos' => $listings,
                'available_columns' => $columns, // optional: for frontend dropdowns
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage(), [], 500);
        }
    }

    public function charters(Request $request)
    {
        try {
            $admin_company = $request->admin_company;

            // Get all column names of the vessel_charters table
            $columns = Schema::getColumnListing('vessel_charters');

            // Get query parameters for sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate sorting fields
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Query with computed fields
            $listings = $admin_company->charters()
                ->selectRaw('
                *,
                IF(laycan_date_to < NOW(), 1, 0) AS is_present_and_passed,
                IF(DATE_ADD(laycan_date_from, INTERVAL 30 DAY) < NOW(), 1, 0) AS is_not_present_and_passed
            ')
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Company charters fetched!', [
                'charters' => $listings,
                'available_columns' => $columns, // optional: for frontend use
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage(), [], 500);
        }
    }

    public function sales(Request $request)
    {
        try {
            $admin_company = $request->admin_company;

            // Get all column names of the sales table
            $columns = Schema::getColumnListing('sales_purchases');

            // Get sorting parameters with defaults
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate sorting inputs
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Retrieve sorted sales
            $listings = $admin_company->sales()
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Company sales fetched!', [
                'sales' => $listings,
                'available_columns' => $columns, // Optional for frontend use
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage(), [], 500);
        }
    }

    public function ratings(Request $request)
    {
        try {
            $admin_company = $request->admin_company;
            $listings = $admin_company->ratings;
            return Helper::apiResponse(true, 'Company ratings fetched!', [
                'ratings' => $listings
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updateCompanyProfileImage(Request $request)
    {
        try {
            $rules = [
                'profile_picture' => 'required'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            if (!auth()->user()->company()->exists()) return Helper::apiResponse(false, 'You must have a company to do this.');

            // profile picture
            if ($request->has('profile_picture') && !empty($request->get('profile_picture'))) {
                $image = $request->input('profile_picture'); // image base64 encoded
                $allowedExtensions = ['png', 'jpg', 'jpeg'];
                preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                    $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                    $image = str_replace(' ', '+', $image);
                    $uuid = auth()->user()->company->id;
                    $imageName = $uuid . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put("/company_profile_pictures/" . $imageName, base64_decode($image));
                    $company_details['company_profile_image_url'] = url('/storage/company_profile_pictures/' . $imageName);
                    auth()->user()->company()->update([
                        'company_profile_image_url' => $company_details['company_profile_image_url']
                    ]);
                } else {
                    return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                }
            }
            return Helper::apiResponse(true, 'Profile Image Updated Successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
