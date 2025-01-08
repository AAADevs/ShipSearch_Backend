<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ContactUsController extends Controller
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
        try {
            $rules = [
                'name' => 'required|max:255',
                'email' => 'required|max:255',
                'phone' => 'max:255',
                'companyEmail' => 'max:255',
                'message' => 'required|max:1000',
            ];
            $validator = Validator::make($request->all() , $rules);

            if($validator->fails())
            {
                return Helper::apiResponse(false , $validator->getMessageBag()->first());
            }

            ContactUs::create([
                'name' => $request->get('name'),
                'email' => $request->get('email'),
                'phone' => $request->get('phone'),
                'company_email' => $request->get('companyEmail'),
                'message' => $request->get('message'),
            ]);

            return Helper::apiResponse(true , 'Thank you for contacting us. We will get in touch shortly!' , [] , 200);
        } catch (Throwable $th)
        {
            return Helper::apiResponse(false , $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ContactUs $contactUs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContactUs $contactUs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContactUs $contactUs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContactUs $contactUs)
    {
        //
    }
}
