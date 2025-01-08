<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\UserConnections;
use App\Models\UserDevices;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        try {
            $request->authenticate();
            $request->session()->regenerate();
            $request->user()->update([
                'is_online' => 1,
                // 'x_token' => session()->getId(),
            ]);
            $currentSessionId = $request->session()->getId();

            $isOtherLoggedOut = false;
            // device management
            $device_type = request()->get('device_type');
            $userDevices = UserDevices::where([['user_id', $request->user()->id], ['device_type', $device_type]])->first();
            if (!empty($userDevices)) {
                $count = DB::table('sessions')
                    ->where([['id', $userDevices->device_session_id], ['id', '!=', $currentSessionId]])
                    ->whereNotNull('user_id')
                    ->delete();
                $userDevices->delete();
                if ($count) $isOtherLoggedOut = true;
            }

            UserDevices::create([
                'user_id' => $request->user()->id,
                'device_ip' => request()->ip(),
                'device_type' => request()->get('device_type'),
                'device_session_id' => $currentSessionId,
            ]);

            $userResource = new UserResource(auth()->user());
            MailerShipSearchQueueJob::dispatch([
                'username' => auth()->user()->name,
                'useremail' => auth()->user()->email,
            ], 'AccountLoginFromNewDevice');
            return Helper::apiResponse(true, 'Logged in', [
                'user' => $userResource,
                'isOtherLoggedOut' => $isOtherLoggedOut
            ], 200);
        } catch (Throwable $th) {
            if (auth()->check()) {
                Auth::guard('web')->logout();
                request()->session()->invalidate();
                request()->session()->regenerateToken();
            }
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        if (!auth()->check()) {
            return Helper::apiResponse(false, 'Already logged out');
        }

        if (!empty($request->user())) {
            // $connection_count = UserConnections::where('user_id', $request->user()->id)->count();
            $request->user()->update([
                // 'is_online' => $connection_count == 1 ? 0 : 1,
                'x_token' => null,
                'connection_id' => null
            ]);
            // UserConnections::where([['user_id', $request->user()->id], ['x_token', session()->getId()]])->delete();
        }

        $old_guest_id = $request->session()->get('guest_user_id');

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($old_guest_id) {
            $request->session()->put('guest_user_id', $old_guest_id);
        }

        return Helper::apiResponse(true, 'Logged out', [], 200);
    }
}
