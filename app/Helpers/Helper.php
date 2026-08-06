<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Jobs\MailerShipSearchQueueJob;
use App\Jobs\SendFcmPushJob;
use App\Models\CargoSearchEntries;
use App\Models\Chat;
use App\Models\ChatMessages;
use App\Models\ChatTab;
use App\Models\MemberShip;
use App\Models\Notification;
use App\Models\NotificationTypes;
use App\Models\SalesPurchase;
use App\Models\SalesPurchaseSearchEntries;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\SpireVesselDetails;
use App\Models\Subscription;
use App\Models\SystemEvents;
use App\Models\User;
use App\Models\UserHasBusiness;
use App\Models\UserHasChat;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Models\VesselAISData;
use App\Models\VesselCharterSearchEntries;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Stripe\Price;
use Stripe\Stripe;

class Helper
{
    public static function apiResponse($success = false, $message = 'OK', $data = [], $status_code = 422)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'status_code' => $status_code,
            'ss_gu_' => session()->isStarted() ? request()->session()->get('guest_user_id') : null
        ], $success == true ? 200 : $status_code);
    }

    public static function paddedStrGenerator($type = 'cargo', $length = 8)
    {
        try {
            // Define prefixes
            $prefixes = [
                'cargo'  => 'CID-',
                'vessel' => 'VID-',
                'sale'   => 'SID-'
            ];

            // Validate type
            if (!isset($prefixes[$type])) {
                throw new InvalidArgumentException("Invalid type: $type");
            }

            $prefix = $prefixes[$type];

            // Define alphanumeric characters
            $alphanumericChars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $maxIndex = strlen($alphanumericChars) - 1;

            // Generate a random alphanumeric string
            $uniqueID = '';
            for ($i = 0; $i < $length; $i++) {
                $uniqueID .= $alphanumericChars[random_int(0, $maxIndex)];
            }

            return $prefix . $uniqueID;
        } catch (Throwable $th) {
            Log::error('Error generating unique ID: ' . $th->getMessage());
            return null;
        }
    }

    public static function attachOrSyncSearchRegion($type, $dataType, $ids, $model, $bind)
    {
        try {
            // Regions
            if ($bind == 'sync') {
                SearchHasRegion::where([['type', $type], ['search_id', $model->id], ['data_type', $dataType]])->delete();
            }
            if (is_array($ids) && count($ids) && $dataType == 'LD') {
                $model->LDRegions()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if (is_array($ids) && count($ids) && $dataType == 'DC') {
                $model->DCRegions()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            dd($th->getMessage());
        }
    }

    public static function attachOrSyncSearchCountry($type, $dataType, $ids, $model, $bind)
    {
        try {
            // countries
            if ($bind == 'sync') {
                SearchHasCountry::where([['type', $type], ['search_id', $model->id], ['data_type', $dataType]])->delete();
            }

            if (is_array($ids) && count($ids) && $dataType == 'LD') {
                $model->LDCountries()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if (is_array($ids) && count($ids) && $dataType == 'DC') {
                $model->DCCountries()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            dd($th->getMessage());
        }
    }

    public static function attachOrSyncSearchPort($type, $dataType, $ids, $model, $bind)
    {
        try {
            // ports
            if ($bind == 'sync') {
                SearchHasPort::where([['type', $type], ['search_id', $model->id], ['data_type', $dataType]])->delete();
            }

            if (is_array($ids) && count($ids) && $dataType == 'LD') {
                $model->LDPorts()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if (is_array($ids) && count($ids) && $dataType == 'DC') {
                $model->DCPorts()->attach(array_unique($ids), [
                    'type' => $type,
                    'data_type' => $dataType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            dd($th->getMessage());
        }
    }

    public static function syncUserBusinessTypes()
    {
        try {

            return 'OK';
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            dd($th->getMessage());
        }
    }

    public static function sendOrCreateChatForSearch($request, $type)
    {
        try {
            $itemUUID = $request->get('uuid');
            $userMessage = strip_tags($request->get('msg'));

            // if uuid not found
            if (empty($itemUUID)) {
                return self::apiResponse(false, 'Unable to detect uuid.');
            }
            if (empty($userMessage)) {
                return self::apiResponse(false, 'Cannot send empty message!');
            }

            $item = null;
            if ($type == 1) {
                $item = Cargo::where('cargo_id', $itemUUID)->first();
            } else if ($type == 2) {
                $item = VesselCharter::where('vessel_id', $itemUUID)->first();
            } else if ($type == 3) {
                $item = SalesPurchase::where('vessel_sale_id', $itemUUID)->first();
            }

            // if item not found
            if (empty($item) || !isset($item->posted_by->id)) {
                return self::apiResponse(false, 'No record found. Please try again with another search.');
            }
            if (empty($request->user())) {
                return self::apiResponse(false, 'Something went wrong!');
            }

            $formatted_msg = "{$userMessage}";

            $payload = [
                'event' => 'microservice_event',
                'payload' => [
                    'handler' => 'new_message',
                    'data' => [
                        'item_id' => $itemUUID,
                        'sender_id' => auth()->user()->id,
                        'receiver_id' => $item->posted_by->id,
                        'message' => $formatted_msg,
                    ]
                ]
            ];

            WebSocketClient::sendRatchetMessage($payload);

            return self::apiResponse(true, 'Message sent successfully!', [], 200);

            $chat = Chat::where(function ($query) use ($request, $item) {
                $query->where([
                    ['sender_id', $request->user()->id],
                    ['receiver_id', $item->posted_by->id],
                ])->orWhere([
                    ['sender_id', $item->posted_by->id],
                    ['receiver_id', $request->user()->id],
                ]);
            })->first();

            $postedByIdForMessage = $item->posted_by->id;
            $chatUUIDForMessage = null;
            $tabUUIDForMessage = null;

            DB::beginTransaction();

            if (!empty($chat)) {
                $chatUUIDForMessage = $chat->UUID;
                Chat::where('UUID', $chatUUIDForMessage)->update(['deleted_for' => null]);

                $chat_tab = ChatTab::where('chat_id', $chat->UUID)
                    ->where('tag_id', $type)
                    ->where('item_id', $itemUUID)
                    ->first();

                if (!empty($chat_tab)) {
                    $tabUUIDForMessage = $chat_tab->UUID;
                    ChatTab::where('UUID', $tabUUIDForMessage)->update(['deleted_for' => null]);
                } else {
                    // Ensure correct UUID assignment
                    $tabUUIDForMessage = Str::uuid();
                }
            } else {
                // Creating new chat if not exists
                $chat = Chat::create([
                    'UUID' => Str::uuid(),
                    'sender_id' => $request->user()->id,
                    'receiver_id' => $item->posted_by->id,
                ]);
                $chatUUIDForMessage = $chat->UUID;

                $tabUUIDForMessage = Str::uuid();

                ChatTab::create([
                    'UUID' => $tabUUIDForMessage,
                    'chat_id' => $chat->UUID,
                    'tag_id' => $type,
                    'item_id' => $itemUUID
                ]);
            }

            ChatMessages::create([
                'UUID' => Str::uuid(),
                'tab_id' => $tabUUIDForMessage,
                'sender_id' => $request->user()->id,
                'receiver_id' => $item->posted_by->id,
                'message' => $formatted_msg
            ]);

            DB::commit();

            return self::apiResponse(true, 'Message sent successfully!', [
                'posted_by' => $postedByIdForMessage,
                'chatUUID' => $chatUUIDForMessage,
                'tabUUID' => $tabUUIDForMessage
            ], 200);
        } catch (Throwable $th) {
            DB::rollBack();
            return self::apiResponse(false, $th->getMessage());
        }
    }


    public static function calculateAgeForHumans($start, $end)
    {
        try {
            $diff = $start->diff($end);
            $totalDays = (int)$start->diff($end)->format('%a');
            if ($totalDays > 0) {
                return $totalDays . ($totalDays == 1 ? ' day' : ' days');
            } elseif ($diff->h || $diff->i) {
                return sprintf("%'.02d:%'.02d", $diff->h, $diff->i);
            } else {
                return '00';
            }
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return self::apiResponse(false, $th->getMessage());
        }
    }

    public static function getMatchedUsersForCargoSearch($cargo)
    {
        try {
            $matchedUsers = [];

            // cargo type
            $cargo_type_id_query = '';
            $explodedIds = explode(',', $cargo->cargo_type_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($cargo_type_id_query)) $cargo_type_id_query .= ' OR ';
                    $cargo_type_id_query .= ' FIND_IN_SET("' . $id . '" , cargo_type_id) ';
                }
            }

            // loading region
            $loading_region_id_query = '';
            $explodedIds = explode(',', $cargo->loading_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_region_id_query)) $loading_region_id_query .= ' OR ';
                    $loading_region_id_query .= ' FIND_IN_SET("' . $id . '" , loading_region_ids) ';
                }
            }

            // loading country
            $loading_country_id_query = '';
            $explodedIds = $cargo->loading_country_ids ? explode(',', $cargo->loading_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_country_id_query)) $loading_country_id_query .= ' OR ';
                    $loading_country_id_query .= ' FIND_IN_SET("' . $id . '" , loading_country_ids) ';
                }
            }

            // loading port
            $loading_port_id_query = '';
            $explodedIds = $cargo->loading_port_ids ? explode(',', $cargo->loading_port_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_port_id_query)) $loading_port_id_query .= ' OR ';
                    $loading_port_id_query .= ' FIND_IN_SET("' . $id . '" , loading_ports_ids) ';
                }
            }

            // discharge region
            $discharge_region_id_query = '';
            $explodedIds = explode(',', $cargo->discharge_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_region_id_query)) $discharge_region_id_query .= ' OR ';
                    $discharge_region_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_region_ids) ';
                }
            }

            // discharge country
            $discharge_country_id_query = '';
            $explodedIds = $cargo->discharge_country_ids ? explode(',', $cargo->discharge_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_country_id_query)) $discharge_country_id_query .= ' OR ';
                    $discharge_country_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_country_ids) ';
                }
            }

            // discharge port
            $discharge_port_id_query = '';
            $explodedIds = $cargo->discharge_port_ids ? explode(',', $cargo->discharge_port_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_port_id_query)) $discharge_port_id_query .= ' OR ';
                    $discharge_port_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_ports_ids) ';
                }
            }

            // final query
            $search_q = '';
            if (!empty($cargo_type_id_query)) {
                $search_q = '(' . $cargo_type_id_query . ')';
            }
            if (!empty($loading_region_id_query)) {
                $search_q .= ' AND ' . '(' . $loading_region_id_query . ')';
            }
            if (!empty($loading_country_id_query)) {
                $search_q .= ' OR ' . '(' . $loading_country_id_query . ')';
            }
            if (!empty($loading_port_id_query)) {
                $search_q .= ' OR ' . '(' . $loading_port_id_query . ')';
            }
            if (!empty($discharge_region_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_region_id_query . ')';
            }
            if (!empty($discharge_country_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_country_id_query . ')';
            }
            if (!empty($discharge_port_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_port_id_query . ')';
            }
            if (!empty($cargo->laycan_date_from)) {
                $search_q .= ' OR ' . '( laycan_date_from = "' . $cargo->laycan_date_from . '" )';
            }
            if (!empty($cargo->laycan_date_to)) {
                $search_q .= ' OR ' . '( laycan_date_to = "' . $cargo->laycan_date_to . '" )';
            }

            $matchedQuery = CargoSearchEntries::whereRaw($search_q)->distinct()->get();
            foreach ($matchedQuery as $r) {
                $matchedUsers[] = [
                    'user_id' => $r->user_identifier,
                    'search_id' => $r->id,
                ];
            }
            return $matchedUsers;
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return [];
        }
    }

    public static function getMatchedUsersForVesselSearch($vessel)
    {
        try {
            $matchedUsers = [];

            // charter type
            $charter_type_id_query = '';
            $explodedIds = explode(',', $vessel->charter_type_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($charter_type_id_query)) $charter_type_id_query .= ' OR ';
                    $charter_type_id_query .= ' FIND_IN_SET("' . $id . '" , charter_type_id) ';
                }
            }

            // vessel type
            $vessel_type_id_query = '';
            $explodedIds = explode(',', $vessel->vessel_type_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($vessel_type_id_query)) $vessel_type_id_query .= ' OR ';
                    $vessel_type_id_query .= ' FIND_IN_SET("' . $id . '" , vessel_type_id) ';
                }
            }

            // loading region
            $loading_region_id_query = '';
            $explodedIds = explode(',', $vessel->loading_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_region_id_query)) $loading_region_id_query .= ' OR ';
                    $loading_region_id_query .= ' FIND_IN_SET("' . $id . '" , loading_region_ids) ';
                }
            }

            // loading country
            $loading_country_id_query = '';
            $explodedIds = $vessel->loading_country_ids ? explode(',', $vessel->loading_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_country_id_query)) $loading_country_id_query .= ' OR ';
                    $loading_country_id_query .= ' FIND_IN_SET("' . $id . '" , loading_country_ids) ';
                }
            }

            // loading port
            $loading_port_id_query = '';
            $explodedIds = $vessel->loading_ports_ids ? explode(',', $vessel->loading_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_port_id_query)) $loading_port_id_query .= ' OR ';
                    $loading_port_id_query .= ' FIND_IN_SET("' . $id . '" , loading_ports_ids) ';
                }
            }

            // discharge region
            $discharge_region_id_query = '';
            $explodedIds = $vessel->discharge_region_ids ? explode(',', $vessel->discharge_region_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_region_id_query)) $discharge_region_id_query .= ' OR ';
                    $discharge_region_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_region_ids) ';
                }
            }

            // discharge country
            $discharge_country_id_query = '';
            $explodedIds = $vessel->discharge_country_ids ? explode(',', $vessel->discharge_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_country_id_query)) $discharge_country_id_query .= ' OR ';
                    $discharge_country_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_country_ids) ';
                }
            }

            // discharge port
            $discharge_port_id_query = '';
            $explodedIds = $vessel->discharge_ports_ids ? explode(',', $vessel->discharge_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_port_id_query)) $discharge_port_id_query .= ' OR ';
                    $discharge_port_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_ports_ids) ';
                }
            }

            // DWT range
            $dwt_range_query = '';
            if ($vessel->dwt_from && $vessel->dwt_to) {
                $dwt_range_query = '( dwt BETWEEN "' . $vessel->dwt_from . '" AND "' . $vessel->dwt_to . '" )';
            }

            // final query
            $search_q = '';
            if (!empty($charter_type_id_query)) {
                $search_q = '(' . $charter_type_id_query . ')';
            }
            if (!empty($vessel_type_id_query)) {
                $search_q .= ' OR ' . '(' . $vessel_type_id_query . ')';
            }
            if (!empty($loading_region_id_query)) {
                $search_q .= ' OR ' . '(' . $loading_region_id_query . ')';
            }
            if (!empty($loading_country_id_query)) {
                $search_q .= ' OR ' . '(' . $loading_country_id_query . ')';
            }
            if (!empty($loading_port_id_query)) {
                $search_q .= ' OR ' . '(' . $loading_port_id_query . ')';
            }
            if (!empty($discharge_region_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_region_id_query . ')';
            }
            if (!empty($discharge_country_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_country_id_query . ')';
            }
            if (!empty($discharge_port_id_query)) {
                $search_q .= ' OR ' . '(' . $discharge_port_id_query . ')';
            }
            if (!empty($vessel->laycan_date_from)) {
                $search_q .= ' OR ' . '( laycan_date_from = "' . $vessel->laycan_date_from . '" )';
            }
            if (!empty($vessel->laycan_date_to)) {
                $search_q .= ' OR ' . '( laycan_date_to = "' . $vessel->laycan_date_to . '" )';
            }
            if (!empty($dwt_range_query)) {
                $search_q .= ' OR ' . $dwt_range_query;
            }

            $matchedQuery = VesselCharterSearchEntries::whereRaw($search_q)->distinct()->get();
            foreach ($matchedQuery as $r) {
                $matchedUsers[] = [
                    'user_id' => $r->user_identifier,
                    'search_id' => $r->id,
                ];
            }
            return $matchedUsers;
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return [];
        }
    }

    public static function getMatchedUsersForSalesSearch($sales)
    {
        try {
            $matchedUsers = [];

            $vessel_type_id_query = '';
            $explodedIds = explode(',', $sales->vessel_type_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($vessel_type_id_query)) $vessel_type_id_query .= ' OR ';
                    $vessel_type_id_query .= ' FIND_IN_SET("' . $id . '" , vessel_type_id) ';
                }
            }

            // loading region
            $region_id_query = '';
            $explodedIds = explode(',', $sales->region_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($region_id_query)) $region_id_query .= ' OR ';
                    $region_id_query .= ' FIND_IN_SET("' . $id . '" , region_ids) ';
                }
            }

            // loading country
            $country_id_query = '';
            $explodedIds = $sales->country_id ? explode(',', $sales->country_id) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($country_id_query)) $country_id_query .= ' OR ';
                    $country_id_query .= ' FIND_IN_SET("' . $id . '" , country_ids) ';
                }
            }

            // loading port
            $port_id_query = '';
            $explodedIds = $sales->port_id ? explode(',', $sales->port_id) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($port_id_query)) $port_id_query .= ' OR ';
                    $port_id_query .= ' FIND_IN_SET("' . $id . '" , ports_ids) ';
                }
            }

            // DWT range
            $dwt_range_query = '';
            if ($sales->dwt) {
                $dwt_range_query = '( "' . $sales->dwt . '" BETWEEN dwt_from AND dwt_to )';
            }


            // final query
            $search_q = '';
            if (!empty($vessel_type_id_query)) {
                $search_q = '(' . $vessel_type_id_query . ')';
            }
            if (!empty($region_id_query)) {
                $search_q .= ' OR ' . '(' . $region_id_query . ')';
            }
            if (!empty($country_id_query)) {
                $search_q .= ' OR ' . '(' . $country_id_query . ')';
            }
            if (!empty($port_id_query)) {
                $search_q .= ' OR ' . '(' . $port_id_query . ')';
            }
            if (!empty($dwt_range_query)) {
                $search_q .= ' OR ' . $dwt_range_query;
            }
            if (!empty($sales->date_available)) {
                $search_q .= ' OR ' . '( date_available = "' . $sales->date_available . '" )';
            }
            if (!empty($sales->last_date_of_operation)) {
                $search_q .= ' OR ' . '( last_operation_date = "' . $sales->last_date_of_operation . '" )';
            }
            if (!empty($sales->light_weight)) {
                $search_q .= ' OR ' . '( light_weight = "' . $sales->light_weight . '" )';
            }

            $matchedQuery = SalesPurchaseSearchEntries::whereRaw($search_q)->distinct()->get();
            foreach ($matchedQuery as $r) {
                $matchedUsers[] = [
                    'user_id' => $r->user_identifier,
                    'search_id' => $r->id,
                ];
            }
            return $matchedUsers;
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return [];
        }
    }

    public static function callSpireVesselApi($first, $after)
    {
        try {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.spire.com/graphql',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{"query":"{\\r\\n  vessels(\\r\\n    shipType: [FISHING, TUG, DRY_BULK, CONTAINER, TANKER_CHEMICALS, LNG_CARRIER, GAS_CARRIER, GENERAL_CARGO, GENERAL_TANKER, ROLL_ON_ROLL_OFF, CAR_CARRIER, LIVESTOCK, TANKER_CRUDE, DREDGER, REEFER], first: ' . $first . ' , after: ' . ($after ? '\\"' . $after . '\\"' : 'null') . '  ) {\\r\\n    pageInfo {\\r\\n      hasNextPage\\r\\n      endCursor\\r\\n    }\\r\\n    totalCount {\\r\\n      relation\\r\\n      value\\r\\n    }\\r\\n    nodes {\\r\\n      id\\r\\n      updateTimestamp\\r\\n      staticData {\\r\\n        aisClass\\r\\n        callsign\\r\\n        dimensions {\\r\\n          a\\r\\n          b\\r\\n          c\\r\\n          d\\r\\n          length\\r\\n          width\\r\\n        }\\r\\n        flag\\r\\n        imo\\r\\n        mmsi\\r\\n        name\\r\\n        shipSubType\\r\\n        shipType\\r\\n        timestamp\\r\\n        updateTimestamp\\r\\n      }\\r\\n      characteristics {\\r\\n        basic {\\r\\n          capacity {\\r\\n            deadweight\\r\\n            grossTonnage\\r\\n          }\\r\\n          history {\\r\\n            builtYear\\r\\n          }\\r\\n          vesselTypeAndTrading {\\r\\n            vesselSubtype\\r\\n          }\\r\\n        }\\r\\n      }\\r\\n      lastPositionUpdate {\\r\\n        accuracy\\r\\n        collectionType\\r\\n        course\\r\\n        heading\\r\\n        latitude\\r\\n        longitude\\r\\n        maneuver\\r\\n        navigationalStatus\\r\\n        rot\\r\\n        speed\\r\\n        timestamp\\r\\n        updateTimestamp\\r\\n      }\\r\\n    #   currentVoyage {\\r\\n    #     destination\\r\\n    #     draught\\r\\n    #     eta\\r\\n    #     matchedPort {\\r\\n    #       matchScore\\r\\n    #       port {\\r\\n    #         unlocode\\r\\n    #         name\\r\\n    #         centerPoint {\\r\\n    #           latitude\\r\\n    #           longitude\\r\\n    #         }\\r\\n    #       }\\r\\n    #     }\\r\\n    #     timestamp\\r\\n    #     updateTimestamp\\r\\n    #   }\\r\\n    }\\r\\n  }\\r\\n}","variables":{}}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ecCQvfEYFUS2Qgdcf5ZMVTgGNAxnAksB'
                ),
            ));
            $response = curl_exec($curl);
            curl_close($curl);
            return json_decode($response, true);
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return [];
        }
    }

    public static function dumpSpireRawVesselData()
    {
        try {
            ini_set('max_execution_time', '0');
            $remainingRequest = 60;
            $first = 1000;
            $after = null;
            while ($remainingRequest >= 59) {
                $jsonToArray = self::callSpireVesselApi($first, $after);
                $hasNextPage = isset($jsonToArray['data']['vessels']['pageInfo']['hasNextPage']) ? $jsonToArray['data']['vessels']['pageInfo']['hasNextPage'] : false;
                $endCursor = isset($jsonToArray['data']['vessels']['pageInfo']['endCursor']) ? $jsonToArray['data']['vessels']['pageInfo']['endCursor'] : null;
                $remainingRequest = isset($jsonToArray['extensions']['requestQuota']['remaining']) ? $jsonToArray['extensions']['requestQuota']['remaining'] : 0;
                $nodes = isset($jsonToArray['data']['vessels']['nodes']) ? $jsonToArray['data']['vessels']['nodes'] : [];

                if ($hasNextPage == false | $remainingRequest == 0 || empty($jsonToArray) || empty($nodes)) {
                    break;
                }


                if (isset($nodes) && is_array($nodes)) {
                    foreach ($nodes as $n) {
                        $vesselDetailsArray = [
                            'node_id' => $n['id'],
                            'updateTimestamp' => $n['updateTimestamp'],
                            'staticData' => json_encode($n['staticData']),
                            'characteristics' => json_encode($n['characteristics']),
                            'lastPositionUpdate' => json_encode($n['lastPositionUpdate']),
                        ];

                        SpireVesselDetails::create($vesselDetailsArray);
                    }
                }

                if ($hasNextPage && $endCursor) {
                    $first += 1000;
                    $after = $endCursor;
                }

                echo 'remaining => ' . $remainingRequest . '<br>';
                echo 'first => ' . $first . ' <br>';
                echo 'after => ' . $after . ' <br>';
                echo '====================================================== <br>';
            }
            dd('Done', $first, $after, $remainingRequest);
            return Helper::apiResponse(true, 'OK', [], 200);
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public static function convertRawSpireVesselDataToUseable()
    {
        try {
            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', '0');
            $raw_data = SpireVesselDetails::all();

            foreach ($raw_data as $r) {
                $decoded_staticData = json_decode($r->staticData, true);
                $decoded_characteristics = json_decode($r->characteristics, true);
                $decoded_lastPositionUpdate = json_decode($r->lastPositionUpdate, true);

                $formatted_data = [
                    'node_id' => $r->node_id,
                    'node_updateTimestamp' => $r->updateTimestamp,

                    'staticData_aisClass' => isset($decoded_staticData['aisClass']) ? $decoded_staticData['aisClass'] : null,
                    'staticData_callsign' => isset($decoded_staticData['callsign']) ? $decoded_staticData['callsign'] : null,

                    'staticData_dimensions_a' => isset($decoded_staticData['dimensions']['a']) ? $decoded_staticData['dimensions']['a'] : 0,
                    'staticData_dimensions_b' => isset($decoded_staticData['dimensions']['b']) ? $decoded_staticData['dimensions']['b'] : 0,
                    'staticData_dimensions_c' => isset($decoded_staticData['dimensions']['c']) ? $decoded_staticData['dimensions']['c'] : 0,
                    'staticData_dimensions_d' => isset($decoded_staticData['dimensions']['d']) ? $decoded_staticData['dimensions']['d'] : 0,
                    'staticData_dimensions_length' => isset($decoded_staticData['dimensions']['length']) ? $decoded_staticData['dimensions']['length'] : 0,
                    'staticData_dimensions_width' => isset($decoded_staticData['dimensions']['width']) ? $decoded_staticData['dimensions']['width'] : 0,

                    'staticData_flag' => isset($decoded_staticData['flag']) ? $decoded_staticData['flag'] : null,
                    'staticData_imo' => isset($decoded_staticData['imo']) ? $decoded_staticData['imo'] : 0,
                    'staticData_mmsi' => isset($decoded_staticData['mmsi']) ? $decoded_staticData['mmsi'] : 0,
                    'staticData_name' => isset($decoded_staticData['name']) ? $decoded_staticData['name'] : null,
                    'staticData_shipSubType' => isset($decoded_staticData['shipSubType']) ? $decoded_staticData['shipSubType'] : null,
                    'staticData_shipType' => isset($decoded_staticData['shipType']) ? $decoded_staticData['shipType'] : null,
                    'staticData_timestamp' => isset($decoded_staticData['timestamp']) ? $decoded_staticData['timestamp'] : null,
                    'staticData_updateTimestamp' => isset($decoded_staticData['updateTimestamp']) ? $decoded_staticData['updateTimestamp'] : null,

                    'characteristics_basic_capacity_deadweight' => isset($decoded_characteristics['basic']['capacity']['deadweight']) ? $decoded_characteristics['basic']['capacity']['deadweight'] : 0,
                    'characteristics_basic_capacity_grossTonnage' => isset($decoded_characteristics['basic']['capacity']['grossTonnage']) ? $decoded_characteristics['basic']['capacity']['grossTonnage'] : 0,
                    'characteristics_basic_history_builtYear' => isset($decoded_characteristics['basic']['history']['builtYear']) ? $decoded_characteristics['basic']['history']['builtYear'] : 0,
                    'characteristics_basic_vesselTypeAndTrading_vesselSubtype' => isset($decoded_characteristics['basic']['vesselTypeAndTrading']['vesselSubtype']) ? $decoded_characteristics['basic']['vesselTypeAndTrading']['vesselSubtype'] : null,

                    'lastPositionUpdate_accuracy' => isset($decoded_lastPositionUpdate['accuracy']) ? $decoded_lastPositionUpdate['accuracy'] : null,
                    'lastPositionUpdate_collectionType' => isset($decoded_lastPositionUpdate['collectionType']) ? $decoded_lastPositionUpdate['collectionType'] : null,
                    'lastPositionUpdate_course' => isset($decoded_lastPositionUpdate['course']) ? $decoded_lastPositionUpdate['course'] : 0,
                    'lastPositionUpdate_heading' => isset($decoded_lastPositionUpdate['heading']) ? $decoded_lastPositionUpdate['heading'] : 0,
                    'lastPositionUpdate_latitude' => isset($decoded_lastPositionUpdate['latitude']) ? $decoded_lastPositionUpdate['latitude'] : 0,
                    'lastPositionUpdate_longitude' => isset($decoded_lastPositionUpdate['longitude']) ? $decoded_lastPositionUpdate['longitude'] : 0,
                    'lastPositionUpdate_maneuver' => isset($decoded_lastPositionUpdate['maneuver']) ? $decoded_lastPositionUpdate['maneuver'] : null,
                    'lastPositionUpdate_navigationalStatus' => isset($decoded_lastPositionUpdate['navigationalStatus']) ? $decoded_lastPositionUpdate['navigationalStatus'] : null,
                    'lastPositionUpdate_rot' => isset($decoded_lastPositionUpdate['rot']) ? $decoded_lastPositionUpdate['rot'] : 0,
                    'lastPositionUpdate_speed' => isset($decoded_lastPositionUpdate['speed']) ? $decoded_lastPositionUpdate['speed'] : 0,
                    'lastPositionUpdate_timestamp' => isset($decoded_lastPositionUpdate['timestamp']) ? $decoded_lastPositionUpdate['timestamp'] : null,
                    'lastPositionUpdate_updateTimestamp' => isset($decoded_lastPositionUpdate['updateTimestamp']) ? $decoded_lastPositionUpdate['updateTimestamp'] : null,

                    // 'currentVoyage_destination' => '',
                    // 'currentVoyage_draught' => '',
                    // 'currentVoyage_eta' => '',
                    // 'currentVoyage_matchedPort_matchScore' => '',
                    // 'currentVoyage_matchedPort_port_unlocode' => '',
                    // 'currentVoyage_matchedPort_port_name' => '',
                    // 'currentVoyage_matchedPort_port_centerPoint_latitude' => '',
                    // 'currentVoyage_matchedPort_port_centerPoint_longitude' => '',
                    // 'currentVoyage_timestamp' => '',
                    // 'currentVoyage_updateTimestamp' => '',
                ];

                VesselAISData::create($formatted_data);
            }
            return self::apiResponse(true, 'Converted and dumpped', [], 200);
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return self::apiResponse(false, $th->getMessage());
        }
    }

    public static function mailer($template = '', $details = [], $to = '')
    {
        try {
            $templates = [
                'account-verification-email' => [
                    'subject' => 'Verify Your ShipSearch Account',
                ],
                'cancellation-of-membership' => [
                    'subject' => 'Test Email Subject',
                ],
                'company-verification-failed' => [
                    'subject' => 'Test Email Subject',
                ],
                'company-verification-reminder' => [
                    'subject' => 'Test Email Subject',
                ],
                'company-verification-successful' => [
                    'subject' => 'Test Email Subject',
                ],
                'exported-search-results-csv-received' => [
                    'subject' => 'Test Email Subject',
                ],
                'forgot-password' => [
                    'subject' => 'Test Email Subject',
                ],
                'forgot-password-otp' => [
                    'subject' => 'ShipSearch Password Reset Request',
                ],
                'initial-registration-invitation' => [
                    'subject' => 'Test Email Subject',
                ],
                'kindly-complete-your-profile-and-verify-your-company' => [
                    'subject' => 'Test Email Subject',
                ],
                'membership-initial-email-with-contract' => [
                    'subject' => 'Test Email Subject',
                ],
                'membership-renewal-reminder' => [
                    'subject' => 'Test Email Subject',
                ],
                'monthly-membership-payment-due-notification' => [
                    'subject' => 'Test Email Subject',
                ],
                'monthly-membership-payment-received-notification' => [
                    'subject' => 'Test Email Subject',
                ],
                'post-registration-greetings' => [
                    'subject' => 'Test Email Subject',
                ],
                'record-has-been-added-successfully' => [
                    'subject' => 'Test Email Subject',
                ],
                'record-has-been-deleted-successfully' => [
                    'subject' => 'Test Email Subject',
                ],
                'record-has-been-updated-successfully' => [
                    'subject' => 'Test Email Subject',
                ],
                'request-to-downgrade-your-current-plan-has-been-received' => [
                    'subject' => 'Test Email Subject',
                ],
                'request-to-upgrade-your-current-plan-has-been-received' => [
                    'subject' => 'Test Email Subject',
                ],
                'software-updates' => [
                    'subject' => 'Test Email Subject',
                ],
                'user-registration-verification-through-company-email' => [
                    'subject' => 'Test Email Subject',
                ],
                'your-password-has-been-successfully-changed' => [
                    'subject' => 'Test Email Subject',
                ],
                'your-plan-has-been-downgraded-successfully' => [
                    'subject' => 'Test Email Subject',
                ],
                'your-plan-has-been-upgraded-successfully' => [
                    'subject' => 'Test Email Subject',
                ],
            ];

            if (empty($template) || empty($details) || empty($to)) {
                return false;
            } else if (!array_key_exists($template, $templates)) {
                return false;
            } else {
                $sended = Mail::send(('mails.workflow.' . $template), ['details' => $details], function ($message) use ($to, $templates, $template) {
                    $message->subject($templates[$template]['subject']);
                    $message->to($to);
                });
            }


            return true;
        } catch (Throwable $th) {
            Log::error('Error in mailer:' . $th->getMessage());
            return false;
        }
    }

    public static function verificationUrl($user)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->email),
            ]
        );
    }

    public static function getActiveSubscriptionDetails($sub = null)
    {
        $subscriptionDetails = [
            'subscription' => [
                'name' => '',
                'created_at' => '',
                'updated_at' => '',
                'trial_ends_at' => '',
                'ends_at' => '',
                'next_renew' => '',
                'status' => ''
            ],
            'membership' => [
                'name' => '',
                'interval' => '',
            ],
        ];

        try {
            $expired_stripe_status = [
                'incomplete_expired'
            ];
            if (isset($sub->stripe_price) && !in_array($sub->stripe_status, $expired_stripe_status)) {
                $price = MemberShip::where('stripe_id', $sub->stripe_price)->first();
                if (!empty($price)) {
                    $product = Subscription::where('stripe_id', $price->stripe_product_id)->first();
                    if (!empty($product)) {
                        $renew_date = Carbon::parse($sub->created_at);
                        $next_renew = $price->interval_count == 1 ? $renew_date->addMonth() : $renew_date->addYear();
                        $subscriptionDetails = [
                            'subscription' => [
                                'name' => $product->name,
                                'created_at' => $sub->created_at,
                                'updated_at' => $sub->updated_at,
                                'trial_ends_at' => $sub->trial_ends_at,
                                'ends_at' => $sub->ends_at,
                                'next_renew' => $next_renew,
                                'status' => $sub->stripe_status
                            ],
                            'membership' => [
                                'name' => $price->name,
                                'interval' => $price->interval_count,
                            ],
                        ];
                    }
                }
            }
            return $subscriptionDetails;
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return $subscriptionDetails;
        }
    }

    public static function getUserSubscriptionStatus()
    {
        $sub_object = [
            'name' => '',
            'amount' => 0,
            'currency' => 'USD',
            'interval' => 0,
            'status' => '',
            'invoice_status' => '',
            'paymentIntent' => '',
        ];
        try {
            if (auth()->check()) {
                $user = auth()->user();
                $isSubscribed = $user->subscribed() ? true : false;
                $subscription = [];
                $latestInvoice = [];

                if (!empty($user->subscription('default'))) {
                    $subscription = $user->subscription('default');
                    $sub_object['status'] = $subscription->status;
                }

                if (!empty($user->subscription('default')->latestPayment())) {
                    $latestInvoice = $user->subscription('default')->latestPayment();
                    $sub_object['invoice_status'] = $latestInvoice->status;
                    $sub_object['paymentIntent'] = [
                        'client_secret' => $latestInvoice->client_secret,
                        'payment_method' => $latestInvoice->payment_method
                    ];
                }

                if (isset($subscription->stripe_price)) {
                    $price = MemberShip::where('stripe_id', $subscription->stripe_price)->first();
                    if (!empty($price)) {
                        $product = Subscription::where('stripe_id', $price->stripe_product_id)->first();
                        if (!empty($product)) {
                            $sub_object['name'] = $product->name;
                            $sub_object['amount'] = $price->amount ? ($price->amount / 100) : 0;
                            $sub_object['currency'] = $price->currency;
                            $sub_object['interval'] = $price->interval_count;
                        }
                    }
                }
            }
            return $sub_object;
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return $sub_object;
        }
    }

    public static function getUserRole($user = null)
    {
        $role = 'guest';
        if (auth()->check()) {
            $user = auth()->user();
            $roles = $user->roles->pluck('name')->toArray();
            if (!empty($roles)) {
                if (isset($roles[0])) {
                    $role = $roles[0];
                }
            }
        }
        return $role;
    }

    public static function createNotifications($userIdPayload = [], $title = '', $description = [], $type_id = 1, $aUserId = null)
    {
        try {
            $NType = NotificationTypes::where('id', $type_id)->first();
            if (empty($NType)) return false;
            $format_for = [
                2 => 'Cargo',
                3 => 'Charter',
                4 => 'Vessel For Sale',
            ];
            $desc = $description;

            if (array_key_exists($type_id, $format_for)) {
                $desc = "A {$NType->type} <clickable>({$description['item_id']})</clickable> has been {$description['action']} by {$description['broker']} from {$description['company']}";
            }

            if (empty($userIdPayload)) return false;
            $unique_user_ids = array_unique(array_column($userIdPayload, 'user_id'));
            if (!$aUserId && auth()->check()) {
                $aUser = auth()->user();
                $aUserId = $aUser->id;
            }
            $pushBody = trim(strip_tags(preg_replace('/<\/?clickable>/', '', (string) $desc)));

            foreach ($unique_user_ids as $uID) {
                if ($aUserId != $uID) {
                    $notification = Notification::create([
                        'notification_type_id' => $type_id,
                        'user_id' => $uID,
                        'title' => $title,
                        'description' => $desc,
                        'link' => null,
                        'is_read' => 0,
                    ]);

                    SendFcmPushJob::dispatch(
                        (string) $uID,
                        (string) $title,
                        $pushBody !== '' ? $pushBody : (string) $title,
                        [
                            'notification_id' => (string) $notification->id,
                            'notification_type_id' => (string) $type_id,
                            'type' => (string) $NType->type,
                        ]
                    );
                }
            }
        } catch (Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return $th->getMessage();
        }
    }

    public static function handleRedisMessages($message)
    {
        try {
            $payload = json_decode($message);
            if (!empty($payload)) {
                $type = $payload->type ?? null;
                $body = $payload->body ?? null;
                if ($type && $body) {
                    if ($type == 'new_message') {
                        $message = $body->message;
                        // self::mailer('forgot-password-otp', ['user' => 'hassan'], 'hassan@crosswayconsulting.com');
                    }
                }
            }
        } catch (Throwable $th) {
            Log::error('Error in handleRedisMessages:' . $th->getMessage());
        }
    }

    public static function getReverbOnlineUsers()
    {
        try {
            $appId = env('REVERB_APP_ID');
            $channelName = 'presence-record_update_notifications';
            $reverbHost = env('REVERB_HOST', 'localhost') . ':' . env('REVERB_PORT', '8080');

            $response = Http::get("http://{$reverbHost}/apps/{$appId}/channels/{$channelName}/users");
            $data = $response->json();
            if (isset($data['users'])) {
                $formatted = array_column($data['users'], 'id');
                return [
                    'online_user_ids' => $formatted,
                    'total' => count($formatted),
                    'success' => true
                ];
            }
            return [
                'online_user_ids' => [],
                'total' => 0,
                'success' => true,
            ];
        } catch (Throwable $th) {
            return [
                'online_user_ids' => [],
                'total' => 0,
                'success' => false,
                'error' => $th->getMessage()
            ];
        }
    }

    /**
     * Extract the root domain from a website URL (e.g., 'https://www.example.com').
     */
    public static function extractRootDomainFromURL($url)
    {
        // Ensure the URL always has a protocol for consistent parsing
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'http://' . $url; // Add a default protocol if missing
        }

        // Remove protocol (http or https) and 'www.'
        $url = preg_replace('/https?:\/\/(www\.)?/i', '', $url);

        // Extract the main domain using regex
        preg_match('/([a-z0-9-]+\.[a-z]{2,}(\.[a-z]{2,})?)$/i', $url, $matches);

        return $matches[1] ?? $url;
    }

    /**
     * Extract the domain from an email address (e.g., 'user@example.com').
     */
    public static function extractRootDomainFromEmail($email)
    {
        // Get the part after '@' in the email
        $emailDomain = substr(strrchr($email, '@'), 1);

        // Use the same logic as for URL to extract root domain
        return self::extractRootDomainFromURL($emailDomain);
    }

    public static function dispatchMailingJob($payload = [], $tag, array $options = [])
    {
        try {
            if (!$tag) {
                Log::error('Failed to send mail:  | Payload: ' . (json_encode($payload) ?? 'N/A') .
                    " | Error: Invalid Tag " . $tag .
                    " @ " . now());
                return false;
            }

            // Fetch the event based on the provided tag.
            $event = SystemEvents::whereTag($tag)->first();
            if (empty($event) || $event->status != 1) {
                Log::error('Failed to send mail:  | Payload: ' . (json_encode($payload) ?? 'N/A') .
                    " | Error: No event or status inactive" .
                    " @ " . now());
                return false;
            }

            // Initialize the newPayload array.
            $newPayload = [
                'replace' => [],
                'email_ids' => [],
            ];

            // Dynamically add all payload keys to the 'replace' array with uppercase and square brackets.
            foreach ($payload as $key => $value) {
                $formattedKey = strtoupper("[$key]"); // Convert to uppercase and add square brackets.
                $newPayload['replace'][$formattedKey] = $value; // Add the corresponding value.
            }

            // If there are "provides" defined, break them into an array.
            $provides = [];
            if ($event->provides) {
                $provides = explode(',', $event->provides);
            }

            // Check if the payload contains all the necessary keys.
            if (!empty($newPayload['replace'])) {
                $missingKeys = array_diff($provides, array_keys($newPayload['replace']));
                if (!empty($missingKeys)) {
                    Log::error('Failed to send mail:  | Payload: ' . (json_encode($payload) ?? 'N/A') .
                        " | Error: provides did not match for tag " . $tag .
                        " @ " . now());
                    return false;
                }
            }

            // Get the email IDs from the event and add them to the new payload.
            $emailIDS = [];
            if ($event->email_ids) {
                $emailIDS = explode(',', $event->email_ids);
            }
            $newPayload['email_ids'] = $emailIDS;

            if (!empty($options['attachment'])) {
                $newPayload['attachment'] = $options['attachment'];
                $newPayload['attachment_name'] = $options['attachment_name'] ?? 'attachment';
                $newPayload['attachment_mime'] = $options['attachment_mime'] ?? 'application/octet-stream';
            }

            // Finally, dispatch the job with the modified payload.
            MailerShipSearchQueueJob::dispatch($newPayload);
            Log::info('Dispatched mailer job tag: ' . $tag . ' | payload: ' . json_encode([
                'replace' => $newPayload['replace'],
                'email_ids' => $newPayload['email_ids'],
                'has_attachment' => !empty($newPayload['attachment']),
            ]) . ' at ' . now());
            return true;
        } catch (Throwable $th) {
            Log::error('Failed to send mail:  | Payload: ' . (json_encode($payload) ?? 'N/A') .
                " | Error: " . ($th?->getMessage() ?? 'N/A') .
                " @ " . now());
            return $th->getMessage();
        }
    }

    public static function emailSearchExport($user, $excelGen, string $fileName): bool
    {
        try {
            if (empty($user?->email)) {
                return false;
            }

            $file = $excelGen->getFile();
            $path = method_exists($file, 'getPathname') ? $file->getPathname() : (string) $file;
            $content = file_get_contents($path);
            if ($content === false) {
                return false;
            }

            $mime = str_ends_with(strtolower($fileName), '.csv')
                ? 'text/csv'
                : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

            return (bool) self::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'url' => env('FRONTEND_URL', 'https://www.shipsearch.com'),
            ], 'ExportedSearchResultsCsvReceived', [
                'attachment' => base64_encode($content),
                'attachment_name' => $fileName,
                'attachment_mime' => $mime,
            ]);
        } catch (Throwable $th) {
            Log::error('Failed to email search export: ' . $th->getMessage());
            return false;
        }
    }

    public static function markChatTabIsDeleted($item_id)
    {
        try {
            ChatTab::where('item_id', $item_id)->update([
                'is_deleted' => 1
            ]);
            Log::info("Chat tab marked as deleted for item ({$item_id})");
            return true;
        } catch (Throwable $th) {
            Log::error("Unable to mark chat tab is deleted due to {$th->getMessage()}");
            return false;
        }
    }

    public static function getFreePriceIds()
    {
        try {
            if (!env('STRIPE_SECRET')) return [];

            return Cache::remember('stripe_free_price_ids', 3600, function () {
                Stripe::setApiKey(env('STRIPE_SECRET'));

                $freePriceIds = [];
                $prices = Price::all(['limit' => 100]);

                foreach ($prices->data as $price) {
                    if ($price->unit_amount === 0 && $price->active) {
                        $freePriceIds[] = $price->id;
                    }
                }

                return $freePriceIds;
            });
        } catch (Throwable $th) {
            return [];
        }
    }
}
