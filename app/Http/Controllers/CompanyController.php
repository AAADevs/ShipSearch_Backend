<?php

namespace App\Http\Controllers;

use App\Events\ApprovedCompanyRequestEvent;
use App\Events\CanceledCompanyRequestEvent;
use App\Events\NewCompanyRequestEvent;
use App\Events\RejectCompanyRequestEvent;
use App\Helpers\Helper;
use App\Models\Company;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\AdminCompanyRequest;
use App\Models\CompanyHasBusiness;
use App\Models\CompanyRating;
use App\Models\User;
use App\Models\UserCompanyRequest;
use Carbon\Carbon;
use ElliotJReed\DisposableEmail\Email;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $companyObject = [
                'company' => [],
            ];
            $user = auth()->user();
            if ($user->company_id) {
                $company = Company::select(
                    'id',
                    'company_name',
                    'company_email',
                    'company_website',
                    'company_contacts',
                    'company_address',
                    'company_additional_contact_number',
                    'created_at',
                    'fax_number',
                    'city',
                    'state_province',
                    'country_id',
                    'zip_postal_code',
                    'pending_verification',
                    'verification_due_date',
                    'verification_status',
                    'business_type_ids',
                    'admin_id',
                    'status',
                    'facebook_link',
                    'instagram_link',
                    'linkedin_link',
                    'twitter_link',
                    'description',
                    'company_profile_image_url',
                    'country_code',
                    'dial_code',
                    'phone_format',
                    'phone_country_name',
                )->with(['verification:id,name', 'business:id,name', 'country:id,name'])->whereId($user->company_id)->first();
                if ($company) {
                    $company->status = $company->status ? 'active' : 'inactive';
                    $companyObject['company'] = $company;
                    $company_request = AdminCompanyRequest::where([['company_id', $company->id], ['requestee_id', $user->id]])->with(['request_type', 'request_status'])->first();
                    if ($company_request) {
                        $companyObject['company']['company_request'] = $company_request;
                    }
                }
            }
            if (empty($companyObject['company'])) {
                $company_join_request = AdminCompanyRequest::where([['requestee_id', $user->id]])->with(['request_type', 'request_status'])->first();
                if (!empty($company_join_request)) {
                    $company = Company::select(
                        'id',
                        'company_name',
                        'company_email',
                        'company_website',
                        'company_contacts',
                        'company_address',
                        'company_additional_contact_number',
                        'created_at',
                        'fax_number',
                        'city',
                        'state_province',
                        'country_id',
                        'zip_postal_code',
                        'pending_verification',
                        'verification_due_date',
                        'verification_status',
                        'business_type_ids',
                        'admin_id',
                        'status',
                        'facebook_link',
                        'instagram_link',
                        'linkedin_link',
                        'twitter_link',
                        'description',
                        'company_profile_image_url',
                        'country_code',
                        'dial_code',
                        'phone_format',
                        'phone_country_name',
                    )->with(['verification:id,name', 'business:id,name', 'country:id,name'])->where('id', $company_join_request->company_id)->first();
                    if (!empty($company)) {
                        $companyObject['company'] = $company;
                    }
                    $companyObject['company']['company_request'] = $company_join_request;
                }
            }
            return $companyObject;
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function search()
    {
        try {
            $term = strip_tags(request()->get('term'));
            $q = Company::where([['is_active', 1], ['status', 1]])->with(['business:id,name', 'country'])->select();

            if (!empty($term)) {
                $q->whereRaw('(
                    company_name LIKE "%' . $term . '%"
                    OR company_email LIKE "%' . $term . '%"
                    OR company_website LIKE "%' . $term . '%"
                    OR company_address LIKE "%' . $term . '%"
                    OR company_contacts LIKE "%' . $term . '%"
                    OR fax_number LIKE "%' . $term . '%"
                    OR state_province LIKE "%' . $term . '%"
                    OR zip_postal_code LIKE "%' . $term . '%"
                )');
            }

            $data = $q->limit(10)->get();

            $formatted_data = [];
            foreach ($data as $k => $v) {
                $formatted_data[] = [
                    'id' => $v->id,
                    'name' => $v->company_name,
                    'email' => $v->company_email,
                    'website' => $v->company_website,
                    'business' => $v->business,
                    'country' => $v->country,
                ];
            }

            // if (!count($formatted_data) && !empty($term) && strlen($term)) {
            //     $formatted_data[] = [
            //         'value' => -1,
            //         'name' => ucwords($term),
            //         'label' => ucwords($term . '<br><small>Create new</small>'),
            //         'address' => null,
            //         'email' => null,
            //         'contact' => null,
            //         'website' => null,
            //         'fax_number' => null,
            //         'city' => null,
            //         'state_province' => null,
            //         'zip_postal_code' => null,
            //         'country_id' => null,
            //         'v_status' => null,
            //     ];
            // }


            return Helper::apiResponse(true, 'Fetched!', [
                'search' => $formatted_data
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $user = auth()->user();

            // CHECKING DISPOSABLES
            if (!empty($request->get('company_email')) && app()->environment() != 'local' && (new Email())->isDisposable($request->get('company_email'))) {
                return Helper::apiResponse(false, 'This email address is not supported');
            }

            $rules = [
                'company_name' => 'required|max:255',
                'company_email' => [
                    'required',
                    'max:255',
                    'email:rfc,dns',
                    function ($attribute, $value, $fail) use ($request) {
                        $exists = Company::where('company_email', $value)
                            ->where('country_id', $request->input('country_id'))
                            ->where('verification_status', '!=', 4)
                            ->exists();

                        if ($exists) {
                            $fail('The company email has already been taken for this country.');
                        }
                    },
                ],
                'company_website' => [
                    'required',
                    'max:255',
                    function ($attribute, $value, $fail) use ($request) {
                        $exists = Company::where('company_website', $value)
                            ->where('country_id', $request->input('country_id'))
                            ->where('verification_status', '!=', 4)
                            ->exists();

                        if ($exists) {
                            $fail('The company website has already been taken for this country.');
                        }
                    },
                ],
                'country_id' => 'required|max:255',
                'company_contacts' => 'required|max:255',
                'company_address' => 'required|max:255',
                'company_additional_contact_number' => 'required|max:255',
                'fax_number' => 'required|max:255',
                'city' => 'required|max:255',
                'state_province' => 'required|max:255',
                'zip_postal_code' => 'required|max:255',
                'business_type_ids' => 'required|max:255',
                'documents' => 'required|array|min:1|max:5',
                'facebook_link' => 'max:255',
                'instagram_link' => 'max:255',
                'linkedin_link' => 'max:255',
                'twitter_link' => 'max:255',
                'description' => 'max:1000',
                'country_code' => 'required|max:255',
                'dial_code' => 'required|max:255',
                'phone_format' => 'required|max:255',
                'phone_country_name' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $user_company = Company::where([['admin_id', $user->id], ['verification_status', '!=', 4]])->first();
            if (!empty($user_company)) {
                return Helper::apiResponse(false, 'Sorry, we currently allow only one company per user. For further details, please contact Ship Search.');
            }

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
                'admin_id' => $user->id,
                'status' => 0,
                'is_active' => 0,
                'facebook_link' => $request->get('facebook_link'),
                'instagram_link' => $request->get('instagram_link'),
                'linkedin_link' => $request->get('linkedin_link'),
                'twitter_link' => $request->get('twitter_link'),
                'description' => $request->get('description'),
                'country_code' => $request->get('country_code'),
                'dial_code' => $request->get('dial_code'),
                'phone_format' => $request->get('phone_format'),
                'phone_country_name' => $request->get('phone_country_name'),
            ];

            $files_names = [];
            DB::beginTransaction();
            try {
                // company creation
                $created = Company::create($company_details);
                foreach (explode(',', $request->get('business_type_ids')) as $bId) {
                    CompanyHasBusiness::firstOrCreate([
                        'company_id' => $created->id,
                        'business_type_id' => $bId,
                    ]);
                }

                // doc submittion
                if ($request->has('documents') && !empty($request->get('documents'))) {
                    $files = $request->input('documents');
                    if (is_array($files) && count($files)) {
                        $allowedExtensions = [
                            'vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                            'vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
                            'pdf' => 'pdf',
                        ];

                        $maxFileSize = 5 * 1024 * 1024; // 5 MB

                        foreach ($files as $type => $file) {


                            if (preg_match("/data:application\/(.*?);base64,/", $file, $file_extension)) {
                                $extension = $file_extension[1];
                                if (array_key_exists($extension, $allowedExtensions)) {
                                    $fileContent = base64_decode(preg_replace('/data:application\/(.*?);base64,/', '', $file));
                                    if ($fileContent === false) {
                                        throw new Exception('Failed to decode the file.');
                                    }

                                    if (strlen($fileContent) > $maxFileSize) {
                                        throw new Exception('File size exceeds the maximum limit of 5 MB.');
                                    }

                                    $uuidFile = Str::uuid();
                                    $fileName = $type . '.' . $allowedExtensions[$extension];

                                    $filePath = "/company_docs/" . $created->id . '/' . $fileName;
                                    $stored = Storage::disk('public')->put($filePath, $fileContent);
                                    if (!$stored) {
                                        throw new Exception('Failed to store the file.');
                                    }
                                } else {
                                    throw new Exception('Invalid file format. Allowed types are DOCX, XLSX, or PDF.');
                                }
                            } else {
                                throw new Exception('Invalid file format. Allowed types are DOCX, XLSX, or PDF.');
                            }
                        }

                        $companyId = $created->id;
                        $directoryPath = "/company_docs/" . $companyId;
                        // Get all files from the directory
                        $files = Storage::disk('public')->files($directoryPath);
                        foreach ($files as $file) {
                            // Generate the file URL
                            $fileUrl = url(Storage::disk('public')->url($file));  // Ensure you have a symlink from public/storage to storage/app/public
                            $files_names[] = $fileUrl;
                        }

                        if (!empty($files_names)) {
                            $company_details['document_links'] = implode(',', $files_names);
                            $company_details['verification_status'] = 2;
                        }
                    }
                }

                if (empty($company_details['document_links'])) {
                    throw new Exception('Verification documents are required');
                }

                // user attach
                $user->update([
                    'company_id' => $created->id
                ]);

                AdminCompanyRequest::UpdateOrCreate([
                    'requestee_id' => $user->id
                ], [
                    'company_id' => $created->id,
                    'requestee_id' => $user->id,
                    'request_type_id' => 1,
                    'request_status_id' => 1,
                    'request_data' => json_encode($company_details),
                    'rejection_reason' => null,
                ]);

                $created->update($company_details);

                DB::commit();

                try {
                    $usersIDSForEvent = [
                        ['user_id' => $user->id]
                    ];
                    Helper::createNotifications($usersIDSForEvent, 'Request Submitted', 'Your company registration request has been submitted.', 1, $user->id);
                    event(new NewCompanyRequestEvent([
                        'name' => ucfirst($user->name) . ' ' . $user->last_name,
                        'email' => $user->email,
                    ], $usersIDSForEvent));
                } catch (Throwable $th) {
                }

                Helper::dispatchMailingJob([
                    'username' => $user->name,
                    'useremail' => $user->email,
                ], 'CompanyCreationRequestCompanyAdmin');

                $companyEmail = $request->get('company_email');
                if (!empty($companyEmail) && strcasecmp($companyEmail, $user->email) !== 0) {
                    Helper::dispatchMailingJob([
                        'username' => $user->name,
                        'useremail' => $companyEmail,
                        'url' => env('FRONTEND_URL', 'https://www.shipsearch.com') . '/profile/company-admin-portal',
                    ], 'UserRegistrationVerificationThroughCompanyEmail');
                }

                return Helper::apiResponse(true, 'Your company registration request has been submitted. Our team will review it and get back to you soon.', [], 200);
            } catch (Exception $e) {
                DB::rollBack();

                // if (!empty($files_names)) {
                //     foreach ($files_names as $file) {
                //         Storage::disk('private')->delete($file);
                //     }
                // }

                return Helper::apiResponse(false, $e->getMessage());
            }
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updateDocs(Request $request)
    {

        try {
            $user = auth()->user();

            DB::beginTransaction();

            $rules = [
                'documents' => 'required',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $company_request_details = [
                'document_links' => null
            ];

            $company_request = AdminCompanyRequest::where([
                ['requestee_id', $user->id],
                ['company_id', $user->company_id],
                ['request_status_id', 2],
            ])->first();

            if (empty($company_request)) {
                return Helper::apiResponse(false, 'Your request could not be completed. Request not found.');
            }

            $company = Company::whereId($user->company_id)->first();
            if (empty($company)) return Helper::apiResponse(false, 'Your request could not be completed. Company not found.');

            $files_names = [];
            $files_types = [
                'Company_Formation_Document',
                'Company_Tax_Register',
                'IMO_Registration',
                'Trade_License',
                'Others',
            ];
            try {
                if ($request->has('documents') && !empty($request->get('documents'))) {
                    $files = $request->input('documents');
                    if (is_array($files) && count($files)) {
                        $allowedExtensions = [
                            'vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                            'vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
                            'pdf' => 'pdf',
                        ];

                        $maxFileSize = 5 * 1024 * 1024; // 5 MB

                        foreach ($files as $type => $file) {
                            if (preg_match("/data:application\/(.*?);base64,/", $file, $file_extension)) {
                                $extension = $file_extension[1];
                                if (array_key_exists($extension, $allowedExtensions)) {
                                    $fileContent = base64_decode(preg_replace('/data:application\/(.*?);base64,/', '', $file));
                                    if ($fileContent === false) {
                                        throw new Exception('Failed to decode the file.');
                                    }

                                    if (strlen($fileContent) > $maxFileSize) {
                                        throw new Exception('File size exceeds the maximum limit of 5 MB.');
                                    }

                                    $uuidFile = Str::uuid();
                                    $fileName = $type . '.' . $allowedExtensions[$extension];
                                    $filePath = "/company_docs/" . $company->id . '/' . $fileName;
                                    $stored = Storage::disk('public')->put($filePath, $fileContent);
                                    if (!$stored) {
                                        throw new Exception('Failed to store the file.');
                                    }
                                } else {
                                    throw new Exception('Invalid file format. Allowed types are DOCX, XLSX, or PDF.');
                                }
                            } else {
                                throw new Exception('Invalid file format.');
                            }
                        }

                        $companyId = $company->id;
                        $directoryPath = "/company_docs/" . $companyId;
                        // Get all files from the directory
                        $files = Storage::disk('public')->files($directoryPath);
                        foreach ($files as $file) {
                            // Generate the file URL
                            $fileUrl = url(Storage::disk('public')->url($file));  // Ensure you have a symlink from public/storage to storage/app/public
                            $files_names[] = $fileUrl;
                        }
                        $company_request_details['document_links'] = implode(',', $files_names);


                        // if (!empty($files_names)) {
                        //     $document_links_exploded = explode(',', $company->document_links);
                        //     if (!empty($document_links_exploded) && is_array($document_links_exploded)) {
                        //         foreach ($document_links_exploded as $dlink) {
                        //             $hasOldDocuments = Storage::disk('public')->exists($dlink);

                        //             if ($hasOldDocuments) {
                        //                 Storage::disk('public')->delete($dlink);
                        //             }
                        //         }
                        //     }
                        //     $company_request_details['document_links'] = implode(',', $files_names);
                        // }
                    }
                }

                if (empty($company_request_details['document_links'])) {
                    return Helper::apiResponse(false, 'Verification documents are required');
                }

                $company_request->update([
                    'request_data' => json_encode($company_request_details),
                    'request_status_id' => 1
                ]);
                DB::commit();

                return Helper::apiResponse(true, 'Your documents request has been submitted. Our team will review it within 24 hours and get back to you soon.', [], 200);
            } catch (Exception $e) {
                DB::rollBack();

                // if (!empty($files_names)) {
                //     foreach ($files_names as $file) {
                //         Storage::disk('private')->delete($file);
                //     }
                // }

                return Helper::apiResponse(false, $e->getMessage());
            }
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function attach(Request $request)
    {
        try {
            $user = auth()->user();

            $companyExist = Company::whereRaw('( admin_id = "' . $user->id . '" OR id = "' . $user->company_id . '" )')
                ->where('verification_status', '!=', 4)
                ->first();

            if (!empty($companyExist)) {
                return Helper::apiResponse(false, 'You are already the admin of a company. Please remove your existing company association before proceeding.');
            }

            $user_company_request = AdminCompanyRequest::where([
                ['requestee_id', $user->id],
                ['request_status_id', 1],
            ])->first();

            if (!empty($user_company_request)) {
                return Helper::apiResponse(false, 'Sorry, your request to join company is already in progress. Please cancel before trying. For further details, please contact Ship Search.');
            }

            DB::beginTransaction();

            $rules = [
                'company_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $company_id = $request->get('company_id');
            $company = Company::whereId($company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Sorry, the requested company doesn\'t exist.');
            else if ($company->is_active == 0 || $company->status == 0)  return Helper::apiResponse(false, 'Sorry, the requested company status is inactive.');

            // IF THE EMAIL CONTAINS VALID COMPANY DOMAIN THAN NO REQUEST IS CREATED
            $companyDomain = Helper::extractRootDomainFromURL($company->company_website);
            $emailDomain = Helper::extractRootDomainFromEmail($user->email);
            if (stripos($emailDomain, $companyDomain) !== false) {
                $user->update([
                    'company_id' => $company->id
                ]);
                AdminCompanyRequest::where('requestee_id', $user->id)->delete();
                DB::commit();
                // event trigger
                try {
                    $usersIDSForEvent = [
                        ['user_id' => $user->id],
                        ['user_id' => $company->admin_id]
                    ];
                    Helper::createNotifications($usersIDSForEvent, 'Request Approved', '<strong>' . (ucfirst($user->name) . ' ' . $user->last_name) . '</strong> company join request has been approved.', 1, $user->id);
                    event(new ApprovedCompanyRequestEvent([
                        'name' => ucfirst($user->name) . ' ' . $user->last_name,
                        'email' => $user->email,
                    ], $usersIDSForEvent));
                } catch (Throwable $th) {
                }
                return Helper::apiResponse(true, 'Your company join request has been approved.', [], 200);
            }

            $user->update([
                'company_id' => null
            ]);

            // CREATE JOING REQUEST
            AdminCompanyRequest::UpdateOrCreate([
                'requestee_id' => $user->id,
            ], [
                'company_id' => $company->id,
                'request_type_id' => 5, // JOIN
                'request_status_id' => 1, // PENDING
                'approved_by_id' => null,
                'approved_at' => null,
                'rejection_reason' => null,
            ]);

            // event trigger
            try {
                $usersIDSForEvent = [
                    ['user_id' => $company->admin_id]
                ];
                Helper::createNotifications($usersIDSForEvent, 'Request Created', '<strong>' . (ucfirst($user->name) . ' ' . $user->last_name) . '</strong> company join request has been submitted.', 1, $user->id);
                event(new NewCompanyRequestEvent([
                    'name' => ucfirst($user->name) . ' ' . $user->last_name,
                    'email' => $user->email,
                ], $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            DB::commit();

            Helper::dispatchMailingJob([
                'username' => ucfirst($user->name),
                'useremail' => $user->email,
                'companyname' => $company->company_name
            ], 'CompanyJoiningRequestToExistingCompanyRequestee');

            $company_admin = User::find($company->admin_id);
            if ($company_admin) {
                Helper::dispatchMailingJob([
                    'username' => ucfirst($company_admin->name),
                    'useremail' => $company_admin->email,
                    'requesteename' => $user->name . ' ' . $user->last_name
                ], 'UserJoiningRequestToExistingCompanyAdmin');
            }


            return Helper::apiResponse(true, 'Your company join request has been submitted.', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function approve_join_request(Request $request)
    {
        try {
            $user = auth()->user();

            $rules = [
                'request_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $company = Company::whereId($user->company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Company not found');
            else if ($company->status == 0 || $company->is_active == 0) return Helper::apiResponse(false, 'Unable to approve request. Company status is inactive.');

            $request_id = $request->get('request_id');

            $join_request = AdminCompanyRequest::where([
                ['id', $request_id],
                ['company_id', $user->company_id],
                ['request_type_id', 5],
                ['request_status_id', 1],
            ])->first();
            if (empty($join_request)) return Helper::apiResponse(false, 'Unable to approve request. Request not found');

            $requestee = User::whereId($join_request->requestee_id)->first();
            if (empty($requestee)) return Helper::apiResponse(false, 'User not found');
            else if ($requestee->is_active == 0) return Helper::apiResponse(false, 'Unable to approve request. User status is inactive.');

            $requestee->update([
                'company_id' => $company->id,
            ]);
            $join_request->update([
                'request_status_id' => 3,
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            // event trigger
            try {
                $usersIDSForEvent = [
                    ['user_id' => $join_request->requestee_id]
                ];
                Helper::createNotifications($usersIDSForEvent, 'Request Approved', 'Your company join request has been approved.', 1, $user->id);
                event(new ApprovedCompanyRequestEvent([
                    'name' => ucfirst($user->name) . ' ' . $user->last_name,
                    'email' => $user->email,
                ], $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            $company_admin = User::find($company->admin_id);
            if ($company_admin) {
                Helper::dispatchMailingJob([
                    'username' => ucfirst($company_admin->name),
                    'useremail' => $company_admin->email,
                    'requesteename' => $requestee->name . ' ' . $requestee->last_name
                ], 'UserAddedToExistingCompanyAdmin');
            }

            return Helper::apiResponse(true, 'Company join request approved');
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function reject_join_request(Request $request)
    {
        try {
            $user = auth()->user();

            $rules = [
                'request_id' => 'required|max:255',
                'rejection_reason' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $company = Company::whereId($user->company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Company not found');
            else if ($company->status == 0 || $company->is_active == 0) return Helper::apiResponse(false, 'Unable to approve request. Company status is inactive.');

            $request_id = $request->get('request_id');
            $request_rejection_reason = $request->get('rejection_reason');

            $join_request = AdminCompanyRequest::where([
                ['id', $request_id],
                ['company_id', $user->company_id],
                ['request_type_id', 5],
                ['request_status_id', 1],
            ])->first();
            if (empty($join_request)) return Helper::apiResponse(false, 'Unable to reject request. Request not found');

            $requestee = User::whereId($join_request->requestee_id)->first();
            if (empty($requestee)) return Helper::apiResponse(false, 'User not found');
            else if ($requestee->is_active == 0) return Helper::apiResponse(false, 'Unable to reject request. User status is inactive.');

            $requestee->update([
                'company_id' => null,
            ]);
            $join_request->update([
                'request_status_id' => 4,
                'approved_by' => $user->id,
                'approved_at' => now(),
                'rejection_reason' => $request_rejection_reason
            ]);

            // event trigger
            try {
                $usersIDSForEvent = [
                    ['user_id' => $join_request->requestee_id]
                ];
                Helper::createNotifications($usersIDSForEvent, 'Request Rejected', 'Your company join request has been rejected.', 1, $user->id);
                event(new RejectCompanyRequestEvent([
                    'name' => ucfirst($user->name) . ' ' . $user->last_name,
                    'email' => $user->email,
                ], $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            Helper::dispatchMailingJob([
                'username' => ucfirst($requestee->name),
                'useremail' => $requestee->email,
                'companyname' => $company->company_name
            ], 'UserJoinRequestDeclinedToExistingCompanyRequestee');

            return Helper::apiResponse(true, 'Company join request rejected');
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function cancel_join_request(Request $request)
    {
        try {
            $user = auth()->user();

            $join_request = AdminCompanyRequest::where([
                ['requestee_id', $user->id],
                ['request_type_id', 5],
                ['request_status_id', '!=', 3],
                ['request_status_id', '!=', 4],
            ])->first();
            if (empty($join_request)) return Helper::apiResponse(false, 'Unable to cancel request. Request not found');


            $company = Company::whereId($join_request->company_id)->first();

            $join_request->update([
                'request_status_id' => 4,
                'rejection_reason' => 'User cancelled.'
            ]);

            try {
                $usersIDSForEvent = [
                    ['user_id' => $company->admin_id]
                ];
                Helper::createNotifications($usersIDSForEvent, 'Request Cancelled', '<strong>' . (ucfirst($user->name) . ' ' . $user->last_name) . '</strong> company join request has been cancelled.', 1, $user->id);
                event(new CanceledCompanyRequestEvent([
                    'name' => ucfirst($user->name) . ' ' . $user->last_name,
                    'email' => $user->email,
                ], $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            return Helper::apiResponse(true, 'Company join request cancelled');
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function cancelCreateRequest(Request $request)
    {
        try {
            $user = auth()->user();
            $user_request = AdminCompanyRequest::where([
                ['requestee_id', $user->id],
                ['request_type_id', 1],
            ])->whereIn('request_status_id', [1, 2])->first();
            if (empty($user_request)) return Helper::apiResponse(false, 'Unable to cancel request. Request not found.');
            if ($user_request->company_id == $user->company_id) {
                $company = Company::where([['id', $user_request->company_id], ['admin_id', $user_request->requestee_id]])->update([
                    'admin_id' => null,
                    'pending_verification' => 0,
                    'verification_due_date' => null,
                    'verification_status' => 4,
                ]);
                $user->update([
                    'company_id' => null
                ]);
            }
            $user_request->update([
                'rejection_reason' => 'User cancelled.',
                'request_status_id' => 4, // REJECTED
                'approved_by_id' => null,
                'approved_at' => null,
            ]);

            try {
                $usersIDSForEvent = [
                    ['user_id' => $user->id]
                ];
                Helper::createNotifications($usersIDSForEvent, 'Request Cancelled', 'Your company registration request has been cancelled.', 1, $user->id);
                event(new CanceledCompanyRequestEvent([
                    'name' => ucfirst($user->name) . ' ' . $user->last_name,
                    'email' => $user->email,
                ], $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            return Helper::apiResponse(true, 'Company registration request has been cancelled.', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function get_all_requests(Request $request)
    {
        try {
            $user = auth()->user();
            $requests = [
                'user' => null,
            ];

            $user_requests = AdminCompanyRequest::with(['request_type:id,name', 'company:id,company_name,company_email,company_website,admin_id', 'request_status:id,name', 'requestee:id,name,last_name,email,phone_number,country_code,dial_code,phone_format,phone_country_name'])
                ->where([['company_id', $user->company_id], ['request_type_id', 5]])
                ->whereHas('company', function ($q) use ($user) {
                    $q->where('admin_id', $user->id);
                })
                ->select(
                    'id',
                    'company_id',
                    'requestee_id',
                    'request_type_id',
                    'request_status_id',
                    'request_data',
                    'created_at',
                    'rejection_reason',
                )->get();

            $requests = [
                'user' => $user_requests,
            ];

            return Helper::apiResponse(true, 'Request fetched!', [
                'requests' => $requests
            ]);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function request_verification(Request $request)
    {
        try {
            if (!$request->has('documents')) {
                return Helper::apiResponse(false, 'Company document format is invalid. Allowed types are DOCX , XLSX or PDF.');
            }

            if (isset($request->user()->company->verification) && !empty($request->user()->company->verification)) {
                if ($request->user()->company->verification->id == 1) {
                    $company_details = [
                        'verification_status' => 2
                    ];
                    // document validations
                    if ($request->has('documents') && !empty($request->get('documents'))) {
                        $files = $request->input('documents'); // image base64 encoded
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
                            }
                        }
                    }
                    $request->user()->company->update($company_details);
                    $request->user()->load('company');
                }
            }
            return Helper::apiResponse(true, 'Verification request submitted!', new UserResource($request->user()), 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function create_company_ratings(Request $request)
    {
        try {
            if (empty($request->user()->company_id)) return Helper::apiResponse(false, 'You must have a company to do this.');
            $rules = [
                'company_id' => 'required|max:255',
                'rating' => 'required|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $company_id = $request->get('company_id');
            $rating = $request->get('rating');
            $company = Company::where('id', $company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Sorry! We are unable to detect company.');

            $rated = CompanyRating::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id
                ],
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'rate' => $rating

                ]
            );


            return Helper::apiResponse(true, 'Rating created successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function update_company_ratings(Request $request)
    {
        try {
            if (empty($request->user()->company_id)) return Helper::apiResponse(false, 'You must have a company to do this.');
            $rules = [
                'company_id' => 'required|max:255',
                'rating' => 'required|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $company_id = $request->get('company_id');
            $rating = $request->get('rating');
            $company = Company::where('id', $company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Sorry! We are unable to detect company.');

            $rated = CompanyRating::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id
                ],
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'rate' => $rating

                ]
            );

            return Helper::apiResponse(true, 'Rating updated successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function delete_company_ratings(Request $request)
    {
        try {
            if (empty($request->user()->company_id)) return Helper::apiResponse(false, 'You must have a company to do this.');
            $rules = [
                'company_id' => 'required|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $company_id = $request->get('company_id');
            $company = Company::where('id', $company_id)->first();

            if (empty($company)) return Helper::apiResponse(false, 'Sorry! We are unable to detect company.');

            CompanyRating::where([['user_id', $user->id], ['company_id', $company->id]])->delete();

            return Helper::apiResponse(true, 'Rating deleted successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
