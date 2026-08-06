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
                'name.PERMISSION.view_notifications',
                'name.PERMISSION.export_cargo',
                'name.PERMISSION.export_charter',
                'name.PERMISSION.export_vessel_for_sale',
            ];

            $user = auth()->check() ? auth()->user() : null;

            $routeName = $request->route()->getName();
            $generalMessage = 'Sorry! we are unable to authenticate your request.';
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

            foreach ($bypassRoutes as $bypassRoute) {
                if ($routeName === $bypassRoute || str_starts_with($routeName, $bypassRoute . '.')) {
                    return $next($request);
                }
            }


            $permissionIndex = strpos($routeName, $permissionIdentifier);

            // no route permission index
            if ($permissionIndex === false) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoPermissionMessage
                ]);
            }

            // First segment after PERMISSION. is the permission key (allows unique route name suffixes for route:cache)
            if (!preg_match('/PERMISSION\.([a-z0-9_]+)/i', $routeName, $permissionMatch)) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoPermissionMessage
                ]);
            }
            $currentPermission = $permissionMatch[1] ?? null;
            // no route permission
            if (empty($currentPermission)) {
                return Helper::apiResponse(false, $generalMessage, [
                    'block_reason' => $routeNoPermissionMessage
                ]);
            }

            if ($currentPermission === 'ignore') {
                return $next($request);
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
