<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use Illuminate\Http\Request;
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
            $listings = $admin_company->cargos;
            return Helper::apiResponse(true, 'Company cargos fetched!', [
                'cargos' => $listings
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function charters(Request $request)
    {
        try {
            $admin_company = $request->admin_company;
            $listings = $admin_company->charters;
            return Helper::apiResponse(true, 'Company charters fetched!', [
                'charters' => $listings
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function sales(Request $request)
    {
        try {
            $admin_company = $request->admin_company;
            $listings = $admin_company->sales;
            return Helper::apiResponse(true, 'Company sales fetched!', [
                'sales' => $listings
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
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
}
