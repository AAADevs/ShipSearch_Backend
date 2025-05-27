<?php

namespace App\Http\Controllers;

use App\Events\UserEmailVerified;
use App\Helpers\Helper;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\Company;
use ElliotJReed\DisposableEmail\Email;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Throwable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Helper::apiResponse(true, 'Fetched!', new UserResource(request()->user()), 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            // CHECKING DISPOSABLES
            if (!empty($request->get('email')) && app()->environment() != 'local' && (new Email())->isDisposable($request->get('email'))) {
                return Helper::apiResponse(false, 'This email address is not supported');
            }
            // validation rules
            $rules = [
                'first_name' => 'required|max:255',
                'last_name' => 'required|max:255',
                'job_title' => 'required|max:255',
                'description' => 'max:255',
                'instagram_link' => 'max:255',
                'facebook_link' => 'max:255',
                'linkedin_link' => 'max:255',
                'twitter_link' => 'max:255',
                'phone_number' => 'required|max:255',
                'country_code' => 'required|max:255',
                'dial_code' => 'required|max:255',
                'phone_format' => 'required|max:255',
                'phone_country_name' => 'required|max:255',
                'company_name' => 'max:255'
            ];

            if (!$request->user()->email_verified_at) {
                $rules['email'] =  [
                    'required',
                    'string',
                    'email:rfc,dns',
                    'max:255',
                    Rule::unique('users')->ignore($request->user()->id),
                ];
            }

            // if request has password
            if ($request->has('password') && !empty($request->get('password'))) {
                $rules['password'] = ['required', 'confirmed', Password::defaults()];
            }

            // checking validations
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            // creating user details array
            $user_details = [
                'name' => $request->get('first_name'),
                'last_name' => $request->get('last_name'),
                'job_title' => $request->get('job_title'),
                'description' => $request->get('description'),
                'instagram_link' => $request->get('instagram_link'),
                'facebook_link' => $request->get('facebook_link'),
                'linkedin_link' => $request->get('linkedin_link'),
                'twitter_link' => $request->get('twitter_link'),
                'phone_number' => $request->get('phone_number'),
                'country_code' => $request->get('country_code'),
                'dial_code' => $request->get('dial_code'),
                'phone_format' => $request->get('phone_format'),
                'phone_country_name' => $request->get('phone_country_name'),
                'company_name' => $request->get('company_name'),
            ];

            if (!$request->user()->email_verified_at) {
                $user_details['email'] =  $request->get('email');
            }

            // adding password to user details
            if ($request->has('password') && !empty($request->get('password'))) {
                $newPassword = $request->get('password');
                if (Hash::check($newPassword, $request->user()->password)) {
                    return Helper::apiResponse(false,  "The new password cannot be the same as the old password.");
                }
                $user_details['password'] = Hash::make($newPassword);

                $currentSessionId = $request->session()->getId();
                DB::table('sessions')
                    ->where('user_id', $request->user()->id)
                    ->where('id', '!=', $currentSessionId)
                    ->delete();
            }

            // profile picture
            if ($request->has('profile_picture') && !empty($request->get('profile_picture'))) {
                $image = $request->input('profile_picture'); // image base64 encoded
                $allowedExtensions = ['png', 'jpg', 'jpeg'];
                preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                    $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                    $image = str_replace(' ', '+', $image);
                    $uuid = md5(auth()->user()->id);
                    $imageName = $uuid . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put("/user_profile_pictures/" . $imageName, base64_decode($image));
                    $user_details['profile_image_url'] = url('/storage/user_profile_pictures/' . $imageName);
                } else {
                    return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                }
            }

            // updating user
            $request->user()->update($user_details);
            DB::commit();
            Helper::dispatchMailingJob([
                'username' => $request->user()->name,
                'useremail' => $request->user()->email,
            ], 'UserProfileUpdated');
            return Helper::apiResponse(true, 'Profile updated successfully!', new UserResource(request()->user()), 200);
        } catch (Throwable $th) {
            DB::rollBack();
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update_contact_details(Request $request)
    {
        if ($request->user()->email_verified_at) {
            return Helper::apiResponse(false, 'Your email is already verified.');
        }

        // CHECKING DISPOSABLES
        if (!empty($request->get('email')) && app()->environment() != 'local' && (new Email())->isDisposable($request->get('email'))) {
            return Helper::apiResponse(false, 'This email address is not supported');
        }

        DB::beginTransaction();
        try {
            // validation rules
            $rules = [
                'email' => [
                    'required',
                    'string',
                    'email:rfc,dns',
                    'max:255',
                    Rule::unique('users')->ignore($request->user()->id),
                ],
                // 'password' => ['required', 'confirmed', Password::defaults()]
            ];

            // checking validations
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if ($request->user()->email == $request->get('email')) {
                return Helper::apiResponse(false, 'The new email cannot be the same as the old email.');
            }

            // creating user details array
            $user_details = [
                'email' => $request->get('email')
            ];

            // updating user
            $request->user()->update($user_details);
            DB::commit();
            Helper::dispatchMailingJob([
                'username' => $request->user()->name,
                'useremail' => $request->user()->email,
            ], 'UserEmailUpdated');
            return Helper::apiResponse(true, 'Email updated successfully!', new UserResource(request()->user()), 200);
        } catch (Throwable $th) {
            DB::rollBack();
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function search(Request $request)
    {
        try {
            $search = strip_tags($request->term);
            $q = User::select()->where('id', '!=', auth()->user()->id);

            if (!empty($search)) {
                $q->whereRaw('(
                        name LIKE "%' . $search . '%"
                        OR email LIKE "%' . $search . '%"
                        OR last_name LIKE "%' . $search . '%"
                    )');
            }

            $data = $q->limit(7)->get();

            $formatted_data = [];
            foreach ($data as $k => $v) {
                $formatted_data[] = [
                    'value' => $k,
                    'id' => $v->id,
                    'name' => $v->name,
                    'last_name' => $v->last_name,
                    'label' => ucwords($v->name . ' ' . $v->last_name),
                ];
            }

            return Helper::apiResponse(true, 'Fetched!', [
                'search' => $formatted_data
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function verifyEmailOtp(Request $request)
    {
        try {
            $rules = [
                'email' => 'required|max:255',
                'otp' => 'required|max:6|min:6',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $user = User::where('email', $request->email)->first();

            if (empty($user)) {
                return Helper::apiResponse(false, 'Unable to verify email. User not found!');
            }

            $validate_otp = (new Otp)->validate($request->email, $request->otp);
            if (!$validate_otp->status) {
                return Helper::apiResponse(false, 'Invalid or expired OTP. Please request a new one.', ['status' => $validate_otp->message], 422);
            }

            $user->update([
                'email_verified_at' => now()
            ]);

            try {
                Helper::dispatchMailingJob([
                    'username' => $user->name,
                    'useremail' => $user->email,
                ], 'EmailVerified');
                event(new UserEmailVerified($user->id));
            } catch (Throwable $th) {
            }

            return Helper::apiResponse(true, 'OTP email verification successfull!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }


    public function updateCurrentProfileImage(Request $request)
    {
        try {
            $rules = [
                'profile_picture' => 'required'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            // profile picture
            if ($request->has('profile_picture') && !empty($request->get('profile_picture'))) {
                $image = $request->input('profile_picture'); // image base64 encoded
                $allowedExtensions = ['png', 'jpg', 'jpeg'];
                preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                    $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                    $image = str_replace(' ', '+', $image);
                    $uuid = md5(auth()->user()->id);
                    $imageName = $uuid . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put("/user_profile_pictures/" . $imageName, base64_decode($image));
                    $user_details['profile_image_url'] = url('/storage/user_profile_pictures/' . $imageName);
                    auth()->user()->update([
                        'profile_image_url' => $user_details['profile_image_url']
                    ]);
                } else {
                    return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                }
            }
            Helper::dispatchMailingJob([
                'username' => $request->user()->name,
                'useremail' => $request->user()->email,
            ], 'UserProfilePictureUpdated');
            return Helper::apiResponse(true, 'Profile Image Updated Successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updateCredentials(Request $request)
    {
        try {
            $rules = [
                'old_password' => ['required', 'max:255'],
                'password' => ['required', 'confirmed', Password::defaults()]
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $oldPass = $request->get('old_password');
            $newPassword = $request->get('password');
            if (!Hash::check($oldPass, $request->user()->password)) {
                return Helper::apiResponse(false,  "Current password do not match our records.");
            } else if (Hash::check($newPassword, $request->user()->password)) {
                return Helper::apiResponse(false,  "The new password cannot be the same as the old password.");
            }

            $request->user()->update([
                'password' => Hash::make($newPassword)
            ]);

            $currentSessionId = $request->session()->getId();
            DB::table('sessions')
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();


            Helper::dispatchMailingJob([
                'username' => $request->user()->name,
                'useremail' => $request->user()->email,
                'url' => env('FRONTEND_URL', 'https://next.shipsearch.com') . '/login'
            ], 'UserPasswordUpdated');
            return Helper::apiResponse(true, 'Password Updated Successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function getUserEmailsBasedOnSubscriptions(Request $request)
    {
        try {

            // Validate API secret
            $secretKey = env('SHIP_SEARCH_SECRET');
            $providedKey = $request->header('Authorization');

            if (!$providedKey || $providedKey !== "Bearer {$secretKey}") {
                return Helper::apiResponse(false, 'Unauthorized', [], 403);
            }

            $freePriceIds = Helper::getFreePriceIds();

            if (empty($freePriceIds)) return Helper::apiResponse(false, 'Unable to get users. Free prices are empty.');

            // Free Users (currently on a free plan)
            $freeUsers = User::whereHas('subscriptions', function ($query) use ($freePriceIds) {
                $query->whereIn('stripe_price', $freePriceIds)
                    ->where('stripe_status', 'active');
            })->get();

            // Paid Users (currently on a paid plan)
            $paidUsers = User::whereHas('subscriptions', function ($query) use ($freePriceIds) {
                $query->whereNotIn('stripe_price', $freePriceIds)
                    ->where('stripe_status', 'active');
            })->get();

            // X Paid Users: Currently on a free plan, but previously had a paid one
            $xPaidUsers = User::whereHas('subscriptions', function ($query) use ($freePriceIds) {
                // current sub is free
                $query->whereIn('stripe_price', $freePriceIds)
                    ->where('stripe_status', 'active');
            })->whereHas('subscriptions', function ($query) use ($freePriceIds) {
                // any past sub was paid
                $query->whereNotIn('stripe_price', $freePriceIds)
                    ->whereIn('stripe_status', ['canceled', 'incomplete_expired', 'past_due', 'incomplete', 'unpaid']);
            })->get();

            return Helper::apiResponse(true, 'Users based on subscription fetched!', [
                'free_users_count' => $freeUsers->count(),
                'paid_users_count' => $paidUsers->count(),
                'x_paid_users_count' => $xPaidUsers->count(),
                'free_users' => $freeUsers->pluck('email'),
                'paid_users' => $paidUsers->pluck('email'),
                'x_paid_users' => $xPaidUsers->pluck('email'),
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function getUsersByCountries(Request $request)
    {
        try {
            // Validate API secret
            $secretKey = env('SHIP_SEARCH_SECRET');
            $providedKey = $request->header('Authorization');

            if (!$providedKey || $providedKey !== "Bearer {$secretKey}") {
                return Helper::apiResponse(false, 'Unauthorized', [], 403);
            }

            $countryIds = $request->input('country_ids');

            if (!is_array($countryIds) || empty($countryIds)) {
                return Helper::apiResponse(false, 'country_ids must be a non-empty array.', [
                    'given' => $request->all()
                ], 400);
            }

            $emails = User::whereHas('company', function ($query) use ($countryIds) {
                $query->whereIn('country_id', $countryIds);
            })->pluck('email');

            return Helper::apiResponse(true, 'Emails fetched by country IDs.', [
                'country_ids' => $countryIds,
                'emails_count' => $emails->count(),
                'emails' => $emails,
            ]);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function getUsersByBusinessTypes(Request $request)
    {
        try {
            // Validate API secret
            $secretKey = env('SHIP_SEARCH_SECRET');
            $providedKey = $request->header('Authorization');

            if (!$providedKey || $providedKey !== "Bearer {$secretKey}") {
                return Helper::apiResponse(false, 'Unauthorized', [], 403);
            }

            $businessTypeIds = $request->input('business_type_ids');

            if (!is_array($businessTypeIds) || empty($businessTypeIds)) {
                return Helper::apiResponse(false, 'business_type_ids must be a non-empty array.', [
                    'given' => $request->all()
                ], 400);
            }

            $emails = User::whereHas('company.business', function ($query) use ($businessTypeIds) {
                $query->whereIn('business_types.id', $businessTypeIds);
            })->pluck('email');

            return Helper::apiResponse(true, 'Emails fetched by business type IDs.', [
                'business_type_ids' => $businessTypeIds,
                'emails_count' => $emails->count(),
                'emails' => $emails,
            ]);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
