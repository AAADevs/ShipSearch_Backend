<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class StripeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->check() ? auth()->user() : null;

        if ($user) {

            try {
                request()->user()->subscription('default')->syncStripeStatus();
            } catch (Throwable $th) {
            }

            $bypassRoutes = [
                'name.PERMISSION.test_sync_current_role',
                'name.PERMISSION.verify_otp',
                'name.PERMISSION.view_profile',
                'name.PERMISSION.update_profile',
                'name.PERMISSION.update_profile_image',
                'name.PERMISSION.update_password',

                // company
                'name.PERMISSION.view_company',
                'name.PERMISSION.search_company',
                'name.PERMISSION.request_company_verification',
                'name.PERMISSION.create_company',
                'name.PERMISSION.attach_company',
                'name.PERMISSION.update_documents',
                'name.PERMISSION.view_all_requests',
                'name.PERMISSION.approve_join_request',
                'name.PERMISSION.reject_join_request',
                'name.PERMISSION.cancel_join_request',
                'name.PERMISSION.create_company_ratings',
                'name.PERMISSION.update_company_ratings',
                'name.PERMISSION.delete_company_ratings',

                // company admin
                'name.PERMISSION.view_company_portal',
                'name.PERMISSION.view_company_members',
                'name.PERMISSION.view_company_cargos',
                'name.PERMISSION.view_company_charters',
                'name.PERMISSION.view_company_sales',
                'name.PERMISSION.view_company_ratings',
                'name.PERMISSION.update_company_profile_image',
            ];

            $routeName = $request->route()->getName();
            $generalMessage = 'Sorry! we are unable to authenticate your request. Please check your subscription.';
            $routeNoNameMessage = 'Route does not contain any name.';
            $noSubscriptionError = 'Unable to verify user subscriptoin.';
            $permissionIdentifier = 'PERMISSION.';
            $permissionIdentifierLength = strlen($permissionIdentifier);

            // no route name
            if (empty($routeName)) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoNameMessage
                ]);
            }

            foreach ($bypassRoutes as $bypassRoute) {
                if ($routeName === $bypassRoute || str_starts_with($routeName, $bypassRoute . '.')) {
                    return $next($request);
                }
            }

            $userSubscription = request()->user()->subscription('default') ?? null;

            if (empty($userSubscription)) return Helper::apiResponse(false, $generalMessage, [
                'block_reason' => $noSubscriptionError
            ]);

            $allowed_subscription_statuses = [
                'active',
                'trialing'
            ];

            if (!in_array($userSubscription->stripe_status, $allowed_subscription_statuses)) return Helper::apiResponse(false, $generalMessage, [
                'block_reason' => $noSubscriptionError
            ]);
        }
        return $next($request);
    }
}
