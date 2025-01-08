<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Company;
use App\Models\Directory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        return Helper::apiResponse(false , 'Feature not available');
        // $request->validate([
        //     'firstName' => ['required', 'string', 'max:255'],
        //     'lastName' => ['required', 'string', 'max:255'],
        //     'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        //     'password' => ['required', 'confirmed', Rules\Password::defaults()],
        // ]);

        $rules = [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            // 'dob' => 'required|max:255',
            'job_title' => 'required|max:255',
            'business_type_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'description' => 'max:255',
            'membership_type_id' => 'required|max:255',
            'subscription_type_id' => 'required|max:255',
            'instagram_link' => 'max:255',
            'facebook_link' => 'max:255',
            'linkedin_link' => 'max:255',
            'twitter_link' => 'max:255',
            'company_name' => 'required|max:255',
            'company_contacts' => 'max:255',
            'company_address' => 'max:255',
            'company_email' => 'required|max:255',
            'company_website' => 'max:255',
            'company_additional_contact_number' => 'max:255',
            'fax_number' => 'max:255',
            'city' => 'max:255',
            'state_province' => 'max:255',
            'country_id' => 'required|max:255',
            'zip_postal_code' => 'max:255',
            'phone_number' => 'required|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Helper::apiResponse(false, $validator->getMessageBag()->first());
        }

        $user_details = [
            'name' => $request->get('first_name'),
            'last_name' => $request->get('last_name'),
            // 'dob' => $request->get('dob'),
            'job_title' => $request->get('job_title'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->get('password')),
            'description' => $request->get('description'),
            'membership_type_id' => $request->get('membership_type_id'),
            'subscription_type_id' => $request->get('subscription_type_id'),
            'instagram_link' => $request->get('instagram_link'),
            'facebook_link' => $request->get('facebook_link'),
            'linkedin_link' => $request->get('linkedin_link'),
            'twitter_link' => $request->get('twitter_link'),
            'phone_number' => $request->get('phone_number'),
        ];

        $company_details = [
            'company_name' => $request->get('company_name'),
            'company_contacts' => $request->get('company_contacts'),
            'company_address' => $request->get('company_address'),
            'company_email' => $request->get('company_email'),
            'company_website' => $request->get('company_website'),
            'company_additional_contact_number' => $request->get('company_additional_contact_number'),
            'fax_number' => $request->get('fax_number'),
            'city' => $request->get('city'),
            'state_province' => $request->get('state_province'),
            'country_id' => $request->get('country_id'),
            'zip_postal_code' => $request->get('zip_postal_code'),
            'verification_due_date' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'business_type_ids' => $request->get('business_type_ids'),
        ];

        $company_exist = Company::where('company_email', $company_details['company_email'])->first();

        // document validations
        if ($request->has('documents_id') && !empty($request->get('documents_id'))) {
            $files = $request->input('documents_id'); // image base64 encoded
            if (count($files)) {
                // extension validation
                $allowedExtensions = [
                    'vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    'vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
                    'pdf' => 'pdf',
                ];
                foreach ($files as $file) {
                    preg_match("/data:application\/(.*?);/", $file, $file_extension);
                    if (!array_key_exists(1, $file_extension) || !array_key_exists($file_extension[1], $allowedExtensions)) {
                        return Helper::apiResponse(false, 'Company document format is invalid. Allowed types are DOCX , XLSX or PDF.');
                    }
                }
                // file upload
                $files_names = [];
                foreach ($files as $file) {
                    preg_match("/data:application\/(.*?);/", $file, $file_extension);
                    $uuidFile = Str::uuid();
                    $file = preg_replace('/data:application\/(.*?);base64,/', '', $file);
                    $file = str_replace(' ', '+', $file);
                    $fileName = $uuidFile . '.' . $allowedExtensions[$file_extension[1]];
                    Storage::disk('public')->put("/company_docs/" . $fileName, base64_decode($file));
                    $files_names[] = url('/storage/company_docs/' . $fileName);
                }
                // doc name save
                if (!empty($files_names)) {
                    $company_details['doc_urls'] = implode(',', $files_names);
                    $company_details['verification_status'] = 2;
                }
            }
        }

        if (!empty($company_exist)) {
            $user_details['company_id'] = $company_exist->id;
        } else {
            $created_company = Company::create($company_details);

            $user_details['company_id'] = $created_company['id'];
        }


        $user = User::create($user_details);

        // if comapny status is pending then updating extra fields
        if (isset($user->company->verification) && !empty($user->company->verification)) {
            if ($user->company->verification->id == 1) {
                $explodedBusinessTypeIds = array_filter(array_map('intval', explode(',', $request->get('business_type_ids'))));
                $user->company->business()->detach();
                $user->company->business()->attach(array_unique($explodedBusinessTypeIds), [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Directory::create([
            'user_id' => $user->id
        ]);

        event(new Registered($user));

        Auth::login($user);

        return Helper::apiResponse(true, 'Registered and logged in successfully!', new UserResource($user), 200);
    }
}
