<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Throwable;

class CronController extends Controller
{
    public static function verify_companies()
    {
        try {
            $pending_verifications = Company::where([['pending_verification' , 1] , ['verification_status' , 2]])->get();
            foreach ($pending_verifications as $company) {
                $company->pending_verification = 0;
                $company->is_active = 1;
                $company->verified_by = 1;
                $company->verified_at = now();
                $company->verification_status = 3;
                $company->save();
            }
            return false;
        } catch (Throwable $th)
        {
            return false;
        }
    }
}
