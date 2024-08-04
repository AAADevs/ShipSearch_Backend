<?php

namespace App\Http\Requests\Auth;

use App\Helpers\Helper;
use Carbon\Carbon;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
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
            $this->ensureIsNotRateLimited();

            if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'email' => __('auth.failed'),
                ]);
            }

            if (!empty(request()->user()->subscription('default'))) {
                request()->user()->subscription('default')->syncStripeStatus();
            }

            $error_login = null;

            // if (!request()->user()?->subscribed()) {
            //     $error_login = 'Your subscription is expired. Please contact ship search administrator.';
            // } else 
            
            if (request()->user()->is_active == 0) {
                $error_login = 'Your account is disabled. Please contact ship search administrator.';
            } else if (!empty(request()->user()->company)) {
                if (isset(request()->user()->company->verification_due_date) && Carbon::parse(request()->user()->company->verification_due_date)->isPast() && request()->user()->company->verification_status == 1) {
                    $error_login = 'Your account is disabled due to company verification failed. Please contact ship search administrator.';
                }
            }

            if ($error_login) {
                Auth::guard('web')->logout();

                request()->session()->invalidate();

                request()->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'email' => $error_login,
                ]);
            }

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
