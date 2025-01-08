<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\User;
use Ichtrojan\Otp\Otp;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        if ($request->get('type') == 'OTP') {
            $request->validate([
                'email' => ['required', 'email'],
                'otp' => ['required', 'max:6', 'min:6'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user = User::where('email', $request->get('email'))->first();

            if (empty($user)) {
                return Helper::apiResponse(false, 'User not found', ['status' => ''], 422);
            }

            $validate_otp = (new Otp)->validate($request->get('email'), $request->get('otp'));
            if (!$validate_otp->status) {
                return Helper::apiResponse(false, 'Invalid OTP', ['status' => $validate_otp->message], 422);
            }
            $user->forceFill([
                'password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
                'is_reset_password_required' => 0
            ])->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            MailerShipSearchQueueJob::dispatch([
                'username' => $user->name,
                'useremail' => $user->email,
                'url' => env('FRONTEND_URL', 'https://next.shipsearch.com') . '/login'
            ], 'PasswordChanged');
            event(new PasswordReset($user));
            return Helper::apiResponse(true, 'Password reset successfull!', ['status' => ''], 200);
        } else {
            $request->validate([
                'token' => ['required'],
                'email' => ['required', 'email'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            // Here we will attempt to reset the user's password. If it is successful we
            // will update the password on an actual user model and persist it to the
            // database. Otherwise we will parse the error and return the response.
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user) use ($request) {
                    $user->forceFill([
                        'password' => Hash::make($request->password),
                        'remember_token' => Str::random(60),
                        'is_reset_password_required' => 0
                    ])->save();
                    DB::table('sessions')->where('user_id', $user->id)->delete();
                    MailerShipSearchQueueJob::dispatch([
                        'username' => $user->name,
                        'useremail' => $user->email,
                        'url' => env('FRONTEND_URL', 'https://next.shipsearch.com') . '/login'
                    ], 'PasswordChanged');
                    event(new PasswordReset($user));
                }
            );

            if ($status != Password::PASSWORD_RESET) {
                throw ValidationException::withMessages([
                    'email' => [__($status)],
                ]);
            }
            return Helper::apiResponse(true, 'OK', ['status' => __($status)], 200);
        }
    }
}
