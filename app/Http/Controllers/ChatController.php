<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Chat;
use Illuminate\Http\Request;
use Throwable;

class ChatController extends Controller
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request)
    {
        try {
            $search = strip_tags($request->term);
            $tagId = $request->get('tagId');
            $q = Chat::whereRaw('(NOT FIND_IN_SET(' . $request->user_id . ',deleted_for) OR deleted_for IS NULL)')
            ->withUser($request->user_id)
            ->with(['sender', 'receiver'])
            ->select();

            if (!empty($search)) {
                $q->where(function ($q) use ($search){
                    $q->whereHas('sender', function ($q) use ($search) {
                        $q->whereRaw('(
                            name LIKE "%' . $search . '%"
                            OR last_name LIKE "%' . $search . '%"
                            OR CONCAT_WS(" " , name , last_name) LIKE "%' . $search . '%"
                            OR email LIKE "%' . $search . '%"
                        )');
                    })->orWhereHas('receiver', function ($q) use ($search) {
                        $q->whereRaw('(
                            name LIKE "%' . $search . '%"
                            OR last_name LIKE "%' . $search . '%"
                            OR CONCAT_WS(" " , name , last_name) LIKE "%' . $search . '%"
                            OR email LIKE "%' . $search . '%"
                        )');
                    });
                });
            }

            $data = $q->limit(7)->get();

            $formatted_data = [];
            foreach ($data as $k => $v) {
                $client = $v->sender->id == $request->user_id ? $v->receiver : $v->sender;
                $formatted_data[] = [
                    'value' => $k,
                    'uuid' => $v->UUID,
                    'name' => $client->name . ' ' . $client->last_name,
                    'label' => ucwords($client->name . ' ' . $client->last_name),
                ];
            }

            return Helper::apiResponse(true, 'Fetched!', [
                'search' => $formatted_data
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
