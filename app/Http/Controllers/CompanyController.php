<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Company;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            $term = strip_tags(request()->get('term'));
            $q = Company::select();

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
                    'value' => $v->id,
                    'name' => $v->company_name,
                    'label' => $v->company_name . '<br><small>' . $v->company_email . '</small>',
                    'address' => $v->company_address,
                    'email' => $v->company_email,
                    'contact' => $v->company_contacts,
                    'website' => $v->company_website,
                    'fax_number' => $v->fax_number,
                    'city' => $v->city,
                    'state_province' => $v->state_province,
                    'zip_postal_code' => $v->zip_postal_code,
                    'country_id' => $v->country_id,
                    'v_status' => $v->verification_status,
                    'business_type_ids' => $v->business_type_ids,
                ];
            }

            if (!count($formatted_data) && !empty($term)) {
                $formatted_data[] = [
                    'value' => -1,
                    'name' => ucwords($term),
                    'label' => ucwords($term . '<br><small>Create new</small>'),
                    'address' => null,
                    'email' => null,
                    'contact' => null,
                    'website' => null,
                    'fax_number' => null,
                    'city' => null,
                    'state_province' => null,
                    'zip_postal_code' => null,
                    'country_id' => null,
                    'v_status' => null,
                ];
            }


            return Helper::apiResponse(true, 'Fetched!', [
                'search' => $formatted_data
            ], 200);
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
    public function show(Company $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        try {

            return Helper::apiResponse(true, 'OK', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }

    public function request_verification(Request $request)
    {
        try {
            if(!$request->has('documents_id')){
                return Helper::apiResponse(false, 'Company document format is invalid. Allowed types are DOCX , XLSX or PDF.');
            }

            if (isset($request->user()->company->verification) && !empty($request->user()->company->verification)) {
                if ($request->user()->company->verification->id == 1) {
                    $company_details = [
                        'verification_status' => 2
                    ];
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
}
