<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Throwable;

class CustomValidationController extends Controller
{
    public function passwordResetTokenValidation(Request $request)
    {
        try {
            $email = $request->get('email');
            $token = $request->get('token');
            if (empty($email) || empty($token)) {
                return Helper::apiResponse(false, 'Email or token is invalid');
            }

            $found_token = DB::table('password_reset_tokens')->where('email', $email)->first();
            if (empty($found_token) || !Hash::check($token, $found_token->token)) {
                return Helper::apiResponse(false, 'Invalid token');
            }
            return Helper::apiResponse(true, 'OK', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
