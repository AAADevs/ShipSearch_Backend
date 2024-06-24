<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\UserConnections;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $request->user()->update([
            'is_online' => 1,
            // 'x_token' => session()->getId(),
        ]);

        // UserConnections::create([
        //     'user_id' => $request->user()->id,
        //     'x_token' => session()->getId(),
        // ]);

        return Helper::apiResponse(true, 'Logged in', new UserResource(auth()->user()), 200);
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

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return Helper::apiResponse(true, 'Logged out', [], 200);
    }
}
