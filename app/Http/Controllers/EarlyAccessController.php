<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\EarlyAccess;
use App\Http\Controllers\Controller;
use App\Mail\EarlyAccess as MailEarlyAccess;
use App\Mail\EarlyAccessBackOffice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EarlyAccessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all() , [
                'first_name' => 'required|max:255',
                'last_name' => 'required|max:255',
                'personal_email' => 'required|email|max:255',
                'company_name' => 'required|max:255',
                'phone_number' => 'required|max:255',
            ] , [
                'first_name.required' => 'First name is required',
                'last_name.required' => 'Last name is required',
                'personal_email.required' => 'Personal email is required',
                'company_name.required' => 'Company name is required',
                'phone_number.required' => 'Phone number is required',

                'personal_email.email' => 'Please provide a valid email address',
            ]);

            if($validator->fails())
            {
                return Helper::apiResponse(false , $validator->getMessageBag()->first());
            }

            if(EarlyAccess::where('personal_email' , $request->get('personal_email'))->first())
            {
                return Helper::apiResponse(false , 'Your request has already been submitted.');
            }

            Mail::to($request->get('personal_email'))->send(new MailEarlyAccess([
                'first_name' => ucfirst($request->get('first_name')),
                'last_name' => ucfirst($request->get('last_name')),
                'personal_email' => $request->get('personal_email'),
            ]));

            if(app()->environment('production') && env('BACK_OFFICE_EMAIL'))
            {
                Mail::to(env('BACK_OFFICE_EMAIL'))->send(new EarlyAccessBackOffice([
                    'first_name' => ucfirst($request->get('first_name')),
                    'last_name' => ucfirst($request->get('last_name')),
                    'personal_email' => $request->get('personal_email'),
                    'company_name' => $request->get('company_name'),
                    'phone_number' => $request->get('phone_number'),
                ]));
            }


            EarlyAccess::create([
                'first_name' => $request->get('first_name'),
                'last_name' => $request->get('last_name'),
                'personal_email' => $request->get('personal_email'),
                'company_email' => $request->get('company_name'),
                'phone_number' => $request->get('phone_number'),
            ]);

            DB::commit();
            return Helper::apiResponse(true , 'Your request has been submitted successfully!' , [] , 200);

        } catch (Throwable $th)
        {
            DB::rollBack();
            return Helper::apiResponse(false , 'Unable to register. Please try again later.' , [
                'server_response' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EarlyAccess $earlyAccess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EarlyAccess $earlyAccess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EarlyAccess $earlyAccess)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EarlyAccess $earlyAccess)
    {
        //
    }
}
