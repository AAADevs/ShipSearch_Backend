<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Helpers\Helper;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Notifications\CustomResetPasswordNotification;
use App\Notifications\CustomVerifyEmailNotification;
use App\Notifications\UserVerifyNotification;
use GhanuZ\FindInSet\FindInSetRelationTrait;
use Ichtrojan\Otp\Otp;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, FindInSetRelationTrait, HasUuids, Billable;

    protected $keyType = 'string';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'dob',
        'job_title',
        'email',
        'password',
        'description',
        'company_id',
        'membership_type_id',
        'subscription_type_id',
        'is_online',
        'is_active',
        'instagram_link',
        'facebook_link',
        'linkedin_link',
        'twitter_link',
        'phone_number',
        'x_token',
        'connection_id',
        'profile_image_url',
        'email_verified_at',
        'last_seen_at',
        'name_on_card',
        'billing_email_address',
        'country_code',
        'dial_code',
        'phone_format',
        'phone_country_name',
        'is_reset_password_required',
        'rate_limited',
        'retry_login_count',
        'last_retry_login_date_time',
        'company_name'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        // $this->notify(new CustomResetPasswordNotification($token, $this->name));
        $frontendURL = 'https://portal.shipsearch.com';
        $domains = [
            'http://192.168.100.41:3000',
            'http://10.94.0.37:3000',
            'http://localhost:3000',
            'http://localhost:8000',
            'http://www.next.shipsearch.com',
            'https://www.next.shipsearch.com',
            'http://next.shipsearch.com',
            'https://next.shipsearch.com',
            'http://shipsearch.com',
            'https://shipsearch.com',
            'http://www.shipsearch.com',
            'https://www.shipsearch.com',
            'http://www.staging.shipsearch.com',
            'https://www.staging.shipsearch.com',
            'http://staging.shipsearch.com',
            'https://staging.shipsearch.com',
            'http://portal.shipsearch.com',
            'https://portal.shipsearch.com',
            'http://dev-web.shipsearch.com',
            'https://dev-web.shipsearch.com',
        ];

        $url = request()->headers->get('origin');
        foreach ($domains as $d) {
            if (strpos($url, $d) !== false) {
                $frontendURL = $d;
            }
        }

        // $mailData = [
        //     'brand_name' => 'Ship Search',
        //     'reset_link' => $frontendURL . "/password-reset?email={$notifiable->getEmailForPasswordReset()}&rc={$this->token}",
        //     'first_name' => $this->name
        // ];
        // return (new MailMessage)
        //     ->markdown('mails.password-reset', $mailData)
        //     ->subject('Ship Search Password Reset Request');

        MailerShipSearchQueueJob::dispatch([
            'username' => $this->name,
            'useremail' => $this->email,
            'reset_link' => $frontendURL . "/password-reset?" . http_build_query([
                'email' => $this->email,
                'rc' => $token
            ])
        ], 'ForgotPassword');
        return true;
    }

    /**
     * Send the password reset notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        // $this->notify(new CustomVerifyEmailNotification($this->name));  //pass the currently logged in user to the notification class
        // $frontendURL = 'https://staging.shipsearch.com';
        // $domains = [
        //     'http://192.168.100.41:3000',
        //     'http://10.94.0.37:3000',
        //     'http://localhost:3000',
        //     'http://localhost:8000',
        //     'http://www.next.shipsearch.com',
        //     'https://www.next.shipsearch.com',
        //     'http://next.shipsearch.com',
        //     'https://next.shipsearch.com',
        //     'http://shipsearch.com',
        //     'https://shipsearch.com',
        //     'http://www.shipsearch.com',
        //     'https://www.shipsearch.com',
        //     'http://www.staging.shipsearch.com',
        //     'https://www.staging.shipsearch.com',
        //     'http://staging.shipsearch.com',
        //     'https://staging.shipsearch.com',
        // ];

        // $url = request()->headers->get('origin');
        // foreach ($domains as $d) {
        //     if (strpos($url, $d) !== false) {
        //         $frontendURL = $d;
        //     }
        // }
        // $url = $frontendURL . "/verify-email?endpoint=" . urlencode(Helper::verificationUrl($this));
        $otp = (new Otp)->generate($this->email, 'numeric', 6, 5);
        if (!$otp->status) {
            return false;
        }
        // $mailData = [
        //     'link' => $url,
        //     'otp' => $otp->token,
        //     'first_name' => $this->name
        // ];
        // return Helper::mailer('account-verification-email', $mailData, $this->email);
        MailerShipSearchQueueJob::dispatch([
            'username' => $this->name,
            'useremail' => $this->email,
            'otp' => $otp->token
        ], 'VerifyEmail');
        return true;
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id')->with(['verification', 'business']);
    }

    // public function membership()
    // {
    //     return $this->belongsTo(MemberShip::class, 'membership_type_id', 'id');
    // }

    // public function subscription()
    // {
    //     return $this->belongsTo(Subscription::class, 'subscription_type_id', 'id');
    // }

    public function connections()
    {
        return $this->hasMany(UserConnections::class, 'user_id');
    }

    public function received_messages()
    {
        return $this->hasMany(ChatMessages::class, 'receiver_id', 'id');
    }

    public function new_messages()
    {
        return $this->received_messages()->where('seen_at', null);
    }

    public function cargos()
    {
        return $this->hasMany(Cargo::class, 'posted_by_id', 'id')->with(['company']);
    }

    public function vesselcharters()
    {
        return $this->hasMany(VesselCharter::class, 'posted_by_id', 'id')->with(['company']);
    }

    public function salespurchases()
    {
        return $this->hasMany(SalesPurchase::class, 'posted_by_id', 'id')->with(['company']);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($role)
    {
        return $this->roles->contains('name', $role);
    }

    public function hasPermission($permission)
    {
        return $this->roles->flatMap(function ($role) {
            return $role->permissions;
        })->contains('name', $permission);
    }

    public function permissions()
    {
        return $this->roles()->with('permissions')->get()->pluck('permissions')->flatten()->unique('id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id', 'id')->with(['type']);
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'user_id', 'id');
    }
}
