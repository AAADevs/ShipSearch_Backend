<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\FavouriteEntry;
use Illuminate\Http\Request;
use Throwable;

class FavouriteEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $type = $request->get('type');
            if (empty($type)) return Helper::apiResponse(false, 'Favourite type is required.');
            $favourite = FavouriteEntry::where([['user_id', auth()->user()->id], ['type', $type]])->orderBy('created_at', 'DESC')->get();
            return Helper::apiResponse(true, 'Favourite fetched!', [
                'favourite' => $favourite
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

            return Helper::apiResponse(true, 'OK', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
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
    public function destroy(Request $request)
    {
        try {
            $favID = $request->get('fav_id');
            if (empty($favID)) return Helper::apiResponse(false, 'Favourite ID is required.');
            $favourite = FavouriteEntry::where('id', $favID)->first();
            if (empty($favourite)) return Helper::apiResponse(false, 'Favourite not found.');
            $favourite->delete();
            return Helper::apiResponse(true, 'Favourite deleted!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
