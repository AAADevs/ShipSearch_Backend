<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (empty($user->company())) return Helper::apiResponse(false, 'You must log in to continue.');
        else if (!$user->company()->exists()) return Helper::apiResponse(false, 'You must be a company admin to do this.');
        else if ($user->company->admin_id != $user->id) return Helper::apiResponse(false, 'There is a conflict with your company admin profile. Please contact Ship Search.');
        else if (!$user->company->verification()->exists()) return Helper::apiResponse(false, 'There is an issue with your company verfication. Please contact Ship Search.');
        else if ($user->company->verification->id != 3) return Helper::apiResponse(false, 'Your company verification status is not confirmed yet. Please contact Ship Search.');
        $request->merge(['admin_company' => $user->company]);
        return $next($request);
    }
}
