<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $bypassRoutes = [
                'name.PERMISSION.test_sync_current_role',
                'name.PERMISSION.view_profile',
                'name.PERMISSION.verify_otp',
                'name.PERMISSION.update_profile_image',
                'name.PERMISSION.update_password',
                'name.PERMISSION.create_company_ratings',
                'name.PERMISSION.update_company_ratings',
                'name.PERMISSION.delete_company_ratings',
                'name.PERMISSION.view_company_members',
                'name.PERMISSION.view_company_cargos',
                'name.PERMISSION.view_company_charters',
                'name.PERMISSION.view_company_sales',
                'name.PERMISSION.view_company_ratings',
                'name.PERMISSION.view_notifications',
                'name.PERMISSION.read_notifications',
                'name.PERMISSION.delete_notifications',
                'name.PERMISSION.view_company_portal',
                'name.PERMISSION.update_company_profile_image',
            ];

            $user = auth()->check() ? auth()->user() : null;

            $routeName = $request->route()->getName();
            $generalMessage = 'Sorry! we are unable to authenticate your request. For more details please see block reason.';
            $routeNoNameMessage = 'Route does not contain any name.';
            $routeNoPermissionMessage = 'Route does not contain any permission.';
            $noRolesMessage = 'Unable to detect user role.';
            $noPermissionsMessage = 'User does not have any permissions.';
            $notAllowedMessage = 'Forbidden';
            $permissionIdentifier = 'PERMISSION.';
            $permissionIdentifierLength = strlen($permissionIdentifier);

            // no route name
            if (empty($routeName)) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoNameMessage
                ]);
            }

            if (in_array($routeName, $bypassRoutes)) return $next($request);


            $permissionIndex = strpos($routeName, $permissionIdentifier);

            // no route permission index
            if ($permissionIndex == false) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoPermissionMessage
                ]);
            }

            $currentPermission = substr($routeName, $permissionIndex + $permissionIdentifierLength) ?? null;
            // no route permission
            if (empty($currentPermission)) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoPermissionMessage
                ]);
            }

            // authenticated
            if (!empty($user)) {
                $userRoles = $user->roles()->get()->toArray();
                $userPermissions = $user->permissions()->pluck('name')->toArray();

                if (empty($userRoles)) {
                    return Helper::apiResponse(false, $generalMessage, [
                        'block_reason' => $noRolesMessage
                    ]);
                } else if (empty($userPermissions)) {
                    return Helper::apiResponse(false, $generalMessage, [
                        'block_reason' => $noPermissionsMessage
                    ]);
                }

                if (!in_array($currentPermission, $userPermissions)) {
                    return Helper::apiResponse(false, $generalMessage, [
                        'block_reason' => $notAllowedMessage
                    ]);
                }
            }
            // guest
            else {
                $guestPermissions = [];
            }
            return $next($request);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, 'Server error. Unable to handle request. Please try again later.', [
                'block_reason' => $th->getMessage()
            ]);
        }
    }
}
