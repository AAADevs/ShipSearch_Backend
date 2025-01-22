<?php

namespace App\Http\Requests\Auth;

use App\Helpers\Helper;
use App\Models\User;
use App\Models\UserDevices;
use Carbon\Carbon;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Cashier\Cashier;
use Throwable;
use Laravel\Cashier\Payment;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_type' => ['required', 'string', 'in:WEB,APP,POSTMAN'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        try {
            $invalidCredsMessage = "Invalid username or password.";
            $InactiveCompanyMessageUser = "Your company status is inactive. Please contact your company admin.";
            $InactiveCompanyMessageAdmin = "Your company status is inactive. Please contact ShipSearch support at support@shipsearch.com.";
            $InactiveAccountMessage = "Your account is disabled. Please contact ShipSearch support at support@shipsearch.com.";
            // $this->ensureIsNotRateLimited();

            $ua_user = User::where('email', request()->get('email'))->with(['company'])->first();

            // RATE LIMITING
            if (empty($ua_user)) {
                throw ValidationException::withMessages([
                    'email' => $invalidCredsMessage,
                ]);
            }

            // disabled account
            if ($ua_user->is_active == 0) {
                throw ValidationException::withMessages([
                    'email' => $InactiveAccountMessage,
                ]);
            }

            // company 
            if (!empty($ua_user->company)) {
                if ($ua_user->company->is_active == 0) {
                    throw ValidationException::withMessages([
                        'email' => $ua_user->company->admin_id == $ua_user->id ? $InactiveCompanyMessageAdmin : $InactiveCompanyMessageUser,
                    ]);
                }
            }

            // login attempts
            $is_reset_password_required = $ua_user->is_reset_password_required;
            $rate_limited = $ua_user->rate_limited;
            $retry_login_count = $ua_user->retry_login_count;
            $last_retry_login_date_time = $ua_user->last_retry_login_date_time;

            if ($is_reset_password_required == 1) {
                throw ValidationException::withMessages([
                    'email' => 'reset_password_required',
                ]);
            } else if ($rate_limited != 0 && $last_retry_login_date_time) {
                $dt = Carbon::parse($last_retry_login_date_time)->addSeconds($rate_limited);
                if (!$dt->isPast()) {
                    throw ValidationException::withMessages([
                        'email' => 'Too many attempts. Please retry after ' . $dt->diff(Carbon::now())->format('%s') . 's',
                    ]);
                }
            }

            // invalid login
            if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
                RateLimiter::hit($this->throttleKey());

                $latestCount = 1;
                if (!empty($ua_user->last_retry_login_date_time)) {
                    $retry_one_hour_passed = Carbon::parse($ua_user->last_retry_login_date_time)->addHour()->isPast();
                    if (!$retry_one_hour_passed) {
                        $latestCount = !empty($ua_user->retry_login_count) ? $retry_login_count + 1 : 1;
                    }
                }
                $failedDataUpdate = [
                    'retry_login_count' => $latestCount,
                    'rate_limited' => 0,
                    'last_retry_login_date_time' => now()
                ];

                if ($latestCount == 3) {
                    $failedDataUpdate['rate_limited'] = 30;
                } else if ($latestCount >= 5) {
                    $failedDataUpdate['is_reset_password_required'] = 1;
                    $failedDataUpdate['retry_login_count'] = 0;
                    $failedDataUpdate['rate_limited'] = 0;
                }

                $ua_user->update($failedDataUpdate);

                throw ValidationException::withMessages([
                    'email' => $invalidCredsMessage,
                ]);
            }

            // subscription
            try {
                if (!empty($ua_user->subscription('default'))) {
                    $ua_user->subscription('default')->syncStripeStatus();
                }
            } catch (Throwable $th) {
            }

            // login success
            RateLimiter::clear($this->throttleKey());
        } catch (Throwable $th) {
            if (auth()->check()) {
                Auth::guard('web')->logout();
                request()->session()->invalidate();
                request()->session()->regenerateToken();
            }

            throw ValidationException::withMessages([
                'email' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')) . '|' . $this->ip());
    }
}
