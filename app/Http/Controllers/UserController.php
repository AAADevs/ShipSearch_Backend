<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Company;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Throwable;
use Illuminate\Support\Str;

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
        try {
            // validation rules
            $rules = [
                'first_name' => 'required|max:255',
                'last_name' => 'required|max:255',
                // 'dob' => 'required|max:255',
                'job_title' => 'required|max:255',
                'business_type_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                // 'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'description' => 'max:255',
                'instagram_link' => 'max:255',
                'facebook_link' => 'max:255',
                'linkedin_link' => 'max:255',
                'twitter_link' => 'max:255',
                'company_contacts' => 'max:255',
                'company_website' => 'max:255',
                'company_additional_contact_number' => 'max:255',
                'fax_number' => 'max:255',
                'zip_postal_code' => 'max:255',
                'phone_number' => 'required|max:255'
            ];

            // if comapny status is pending then required extra fields
            if (isset($request->user()->company->verification) && !empty($request->user()->company->verification)) {
                if ($request->user()->company->verification->id == 1) {
                    $rules['company_name'] = 'required|max:255';
                    $rules['company_address'] = 'max:255';
                    $rules['company_email'] = 'required|max:255';
                    $rules['city'] = 'max:255';
                    $rules['state_province'] = 'max:255';
                    $rules['country_id'] = 'required|max:255';
                }
            }

            // if request has password
            if ($request->has('password') && !empty($request->get('password'))) {
                $rules['password'] = ['required', 'confirmed', Password::defaults()];
            }

            // if membership upgrade is required
            if ($request->has('reqsUpgrade') && $request->get('reqsUpgrade') == 'true') {
                $rules['membership_type_id'] = 'required|max:255';
                $rules['subscription_type_id'] = 'required|max:255';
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
                // 'dob' => $request->get('dob'),
                'job_title' => $request->get('job_title'),
                'description' => $request->get('description'),
                'instagram_link' => $request->get('instagram_link'),
                'facebook_link' => $request->get('facebook_link'),
                'linkedin_link' => $request->get('linkedin_link'),
                'twitter_link' => $request->get('twitter_link'),
                'phone_number' => $request->get('phone_number'),
            ];

            // adding password to user details
            if ($request->has('password') && !empty($request->get('password'))) {
                $user_details['password'] = $request->get('password');
            }

            // updating user membership details
            if ($request->has('reqsUpgrade') && $request->get('reqsUpgrade') == 'true') {
                $user_details['membership_type_id'] = $request->get('membership_type_id');
                $user_details['subscription_type_id'] = $request->get('subscription_type_id');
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

            // creating company details array
            $company_details = [
                'company_contacts' => $request->get('company_contacts'),
                'company_website' => $request->get('company_website'),
                'company_additional_contact_number' => $request->get('company_additional_contact_number'),
                'fax_number' => $request->get('fax_number'),
                'zip_postal_code' => $request->get('zip_postal_code'),
            ];

            // if comapny status is pending then updating extra fields
            if (isset($request->user()->company->verification) && !empty($request->user()->company->verification)) {
                if ($request->user()->company->verification->id == 1) {
                    $company_details['company_name'] = $request->get('company_name');
                    $company_details['company_address'] = $request->get('company_address');
                    $company_details['company_email'] = $request->get('company_email');
                    $company_details['city'] = $request->get('city');
                    $company_details['state_province'] = $request->get('state_province');
                    $company_details['country_id'] = $request->get('country_id');
                    $company_details['business_type_ids'] = $request->get('business_type_ids');

                    $company_exist = Company::where('company_email', $company_details['company_email'])->first();

                    if (!empty($company_exist)) {
                        $user_details['company_id'] = $company_exist->id;
                        $request->user()->company()->update($company_details);
                        $explodedBusinessTypeIds = array_filter(array_map('intval', explode(',', $request->get('business_type_ids'))));
                        $request->user()->company->business()->detach();
                        $request->user()->company->business()->attach(array_unique($explodedBusinessTypeIds), [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $created_company = Company::create($company_details);

                        $user_details['company_id'] = $created_company['id'];
                    }
                }
            }

            // updating user
            $request->user()->update($user_details);

            return Helper::apiResponse(true, 'Profile updated successfully!', new UserResource(request()->user()), 200);
        } catch (Throwable $th) {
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

    public function verifyEmailOtp(Request $request){
        try {
            $rules = [
                'email' => 'required|max:255',
                'otp' => 'required|max:6|min:6',
            ];
            $validator = Validator::make($request->all() , $rules);

            if($validator->fails()) {
                return Helper::apiResponse(false , $validator->getMessageBag()->first());
            }

            $user = User::where('email' , $request->email)->first();

            if(empty($user)) {
                return Helper::apiResponse(false , 'Unable to verify email. User not found!');
            }

            $validate_otp = (new Otp)->validate($request->email, $request->otp);
            if (!$validate_otp->status) {
                return Helper::apiResponse(false, 'Invalid OTP', ['status' => $validate_otp->message], 422);
            }

            $user->update([
                'email_verified_at' => now()
            ]);


            return Helper::apiResponse(true , 'OTP email varification successfull!' , [] , 200);
        } catch (Throwable $th)
        {
            return Helper::apiResponse(false , $th->getMessage());
        }
    }
}
