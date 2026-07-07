<?php

namespace App\Http\Controllers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Services\Matching\MatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class MatchController extends Controller
{
  public function __construct(private readonly MatchingService $matchingService)
  {
  }

  public function vesselsForCargo(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'cargo_id' => 'required|string|max:64',
        'refresh' => 'nullable|boolean',
      ]);

      if ($validator->fails()) {
        return Helper::apiResponse(false, $validator->getMessageBag()->first());
      }

      $cargo = Cargo::where('cargo_id', $request->get('cargo_id'))->first();
      if (!$cargo) {
        return Helper::apiResponse(false, 'Cargo not found!');
      }

      $useCache = !$request->boolean('refresh');
      $matches = $this->matchingService->matchVesselsForCargo($cargo, $useCache);

      return Helper::apiResponse(true, 'Matches fetched!', [
        'cargo_id' => $cargo->cargo_id,
        'direction' => MatchingService::DIRECTION_CARGO_TO_VESSEL,
        'matches' => $matches,
        'count' => count($matches),
      ], 200);
    } catch (Throwable $th) {
      return Helper::apiResponse(false, $th->getMessage());
    }
  }

  public function cargosForVessel(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'vessel_id' => 'required|string|max:64',
        'refresh' => 'nullable|boolean',
      ]);

      if ($validator->fails()) {
        return Helper::apiResponse(false, $validator->getMessageBag()->first());
      }

      $vessel = VesselCharter::where('vessel_id', $request->get('vessel_id'))->first();
      if (!$vessel) {
        return Helper::apiResponse(false, 'Vessel not found!');
      }

      $useCache = !$request->boolean('refresh');
      $matches = $this->matchingService->matchCargosForVessel($vessel, $useCache);

      return Helper::apiResponse(true, 'Matches fetched!', [
        'vessel_id' => $vessel->vessel_id,
        'direction' => MatchingService::DIRECTION_VESSEL_TO_CARGO,
        'matches' => $matches,
        'count' => count($matches),
      ], 200);
    } catch (Throwable $th) {
      return Helper::apiResponse(false, $th->getMessage());
    }
  }
}
