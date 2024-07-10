<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class PasswordResetLinkController extends Controller
{
    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'email', 'exists:users'],
            ], [
                'email.exists' => "Couldn't find your Ship Search Account."
            ]);

            if ($request->get('type') == 'OTP') {
                $otp = (new Otp)->generate($request->get('email'), 'numeric', 6, 5);
                if ($otp->status) {
                    Helper::mailer('forgot-password-otp', ['otp' => $otp->token], $request->get('email'));
                    return Helper::apiResponse(true, 'OK', ['status' => 'Sent!'], 200);
                }
                return Helper::apiResponse(false, 'Unable to generate OTP', ['status' => ''], 422);
            } else {
                $status = Password::sendResetLink(
                    $request->only('email')
                );
                if ($status != Password::RESET_LINK_SENT) {
                    throw ValidationException::withMessages([
                        'email' => [__($status)],
                    ]);
                }
                return Helper::apiResponse(true, 'OK', ['status' => __($status)], 200);
            }
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
