<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Port;
use Illuminate\Http\Request;
use Throwable;

class PortController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $requestedLimit = request()->get('limit');
            $search = strip_tags(request()->get('search'));
            $ports = Port::orderBy('name', 'ASC');

            if(!empty($search))
            {
                $ports->where('name' , 'LIKE' , "".$search."%");
            }

            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $ports->limit($requestedLimit);
                }
            }
            $ports = $ports->get();
            return Helper::apiResponse(true, 'Fetched!', $ports, 200);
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
}
