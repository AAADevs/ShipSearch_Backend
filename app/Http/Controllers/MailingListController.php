<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\MailingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class MailingListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $group_id = $request->get('group_id');
            $q = MailingList::select();

            if (!empty($group_id)) $q->where('group_id', $group_id);

            $mailingList = $q->where('user_id', $user->id)->orderBy('created_at', 'ASC')->get();

            return Helper::apiResponse(true, 'Fetched!', [
                'mailingList' => $mailingList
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
            $rules = [
                'group_name' => 'required|max:255',
                'group_list' => 'required|array|min:1|max:10',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();

            $mailingList = MailingList::where('user_id', $user->id)->get();

            if (!empty($mailingList) && count($mailingList) >= 5) return Helper::apiResponse(false, 'Sorry! You can only create upto 5 groups.');

            $group_name = $request->get('group_name');
            $group_list = (!empty($request->get('group_list')) && is_array($request->get('group_list'))) ? implode(',', $request->get('group_list')) : null;

            $created = MailingList::create([
                'user_id' => $user->id,
                'group_id' => Str::uuid(),
                'group_name' => $group_name,
                'group_list' => $group_list,
            ]);

            return Helper::apiResponse(true, 'Mailing list created successfully.', [
                'created' => $created
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $rules = [
                'group_name' => 'required|max:255',
                'group_id' => 'required|max:255',
                'group_list' => 'required|array|min:1|max:10',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $group_id = $request->get('group_id');

            $mailingList = MailingList::where([['user_id', $user->id], ['group_id', $group_id]])->first();

            if (empty($mailingList)) return Helper::apiResponse(false, 'Unable to update mailing list. List not found.');

            $group_name = $request->get('group_name');
            $group_list = (!empty($request->get('group_list')) && is_array($request->get('group_list'))) ? implode(',', $request->get('group_list')) : null;

            $mailingList->update([
                'group_name' => $group_name,
                'group_list' => $group_list,
            ]);

            $updated = MailingList::where([['user_id', $user->id], ['group_id', $group_id]])->first();

            return Helper::apiResponse(true, 'Mailing list updated successfully.', [
                'updated' => $updated
            ], 200);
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
            $rules = [
                'group_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $group_id = $request->get('group_id');

            MailingList::where([['group_id', $group_id], ['user_id', $user->id]])->delete();

            return Helper::apiResponse(true, 'Mailing list deleted successfully.', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
