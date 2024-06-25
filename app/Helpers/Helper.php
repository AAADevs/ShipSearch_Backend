<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Models\CargoSearchEntries;
use App\Models\Chat;
use App\Models\ChatMessages;
use App\Models\ChatTab;
use App\Models\SalesPurchase;
use App\Models\SalesPurchaseSearchEntries;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\User;
use App\Models\UserHasBusiness;
use App\Models\UserHasChat;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Models\VesselCharterSearchEntries;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Str;

class Helper
{
    public static function apiResponse($success = false, $message = 'OK', $data = [], $status_code = 422)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'status_code' => $status_code
        ], $status_code);
    }

    public static function paddedStrGenerator($type = 'cargo', $count = 0)
    {
        try {
            $prefix = 'CID-';
            if ($type == 'cargo') {
                $prefix = 'CID-';
            } else if ($type == 'vessel') {
                $prefix = 'VID-';
            } else if ($type == 'sale') {
                $prefix = 'SID-';
            }

            if ($count == 0) {
                $count = 1;
            } else {
                $count = $count + 1;
            }

            // minimum for padded left 0s
            $padded = sprintf("%'.04d", $count);
            $uid = $prefix . $padded;
            return $uid;
        } catch (Throwable $th) {
            dd($th->getMessage());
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
            dd($th->getMessage());
        }
    }

    public static function syncUserBusinessTypes()
    {
        try {

            return 'OK';
        } catch (Throwable $th) {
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

            $chat = Chat::where([
                ['chats.sender_id', $request->user()->id],
                ['chats.receiver_id', $item->posted_by->id],
            ])->orWhere([
                ['chats.sender_id', $item->posted_by->id],
                ['chats.receiver_id', $request->user()->id],
            ])->first();

            $postedByIdForMessage = $item->posted_by->id;
            $chatUUIDForMessage = null;
            $tabUUIDForMessage = null;
            DB::beginTransaction();
            // if user already has chat
            if (!empty($chat)) {
                $chatUUIDForMessage = $chat->UUID;
                Chat::where('UUID', $chatUUIDForMessage)->update([
                    'deleted_for' => null
                ]);
                $chat_tab = Chat::leftjoin('chat_tabs', 'chats.UUID', 'chat_tabs.chat_id')
                    ->where([
                        ['chats.sender_id', $request->user()->id],
                        ['chats.receiver_id', $item->posted_by->id],
                        ['chat_tabs.tag_id', $type],
                        ['chat_tabs.item_id', $itemUUID]
                    ])
                    ->OrWhere([
                        ['chats.sender_id', $item->posted_by->id],
                        ['chats.receiver_id', $request->user()->id],
                        ['chat_tabs.tag_id', $type],
                        ['chat_tabs.item_id', $itemUUID]
                    ])->first();

                // if user already have tab
                if (!empty($chat_tab)) {
                    $tabUUIDForMessage = $chat_tab->UUID;
                    ChatTab::where('UUID', $tabUUIDForMessage)->update([
                        'deleted_for' => null
                    ]);
                    ChatMessages::create([
                        'UUID' => Str::uuid(),
                        'tab_id' => $chat_tab->UUID,
                        'sender_id' => $request->user()->id,
                        'receiver_id' => $item->posted_by->id,
                        'message' => $formatted_msg
                    ]);
                } else { // if user doesnot have chat
                    $newChatTab = ChatTab::create([
                        'UUID' => Str::uuid(),
                        'chat_id' => $chat->UUID,
                        'tag_id' => $type,
                        'item_id' => $itemUUID
                    ]);
                    $tabUUIDForMessage = $newChatTab->UUID;

                    ChatMessages::create([
                        'UUID' => Str::uuid(),
                        'tab_id' => $newChatTab->UUID,
                        'sender_id' => $request->user()->id,
                        'receiver_id' => $item->posted_by->id,
                        'message' => $formatted_msg
                    ]);
                }
            } else { // if user does not have chat
                $chat = Chat::create([
                    'UUID' => Str::uuid(),
                    'sender_id' => $request->user()->id,
                    'receiver_id' => $item->posted_by->id,
                ]);
                $chatUUIDForMessage = $chat->UUID;
                $newChatTab = ChatTab::create([
                    'UUID' => Str::uuid(),
                    'chat_id' => $chat->UUID,
                    'tag_id' => $type,
                    'item_id' => $itemUUID
                ]);
                $tabUUIDForMessage = $newChatTab->UUID;
                ChatMessages::create([
                    'UUID' => Str::uuid(),
                    'tab_id' => $newChatTab->UUID,
                    'sender_id' => $request->user()->id,
                    'receiver_id' => $item->posted_by->id,
                    'message' => $formatted_msg
                ]);
            }
            DB::commit();

            return self::apiResponse(true, 'Message sent successfully!', [
                'posted_by' => $postedByIdForMessage,
                'chatUUID' => $chatUUIDForMessage,
                'tabUUID' => $tabUUIDForMessage
            ], 200);
        } catch (Throwable $th) {
            return self::apiResponse(false, $th->getMessage());
        }
    }

    public static function calculateAgeForHumans($start, $end)
    {
        try {
            $diff = $start->diff($end);
            $age = '';
            if ($diff->d) {
                $age = $diff->d . ($diff->d == 1 ? ' day' : ' days');
            } else {
                $age = sprintf("%'.02d", $diff->h) . ':' . sprintf("%'.02d", $diff->i);
            }

            if (empty($age)) {
                $age = '00';
            }

            return $age;
        } catch (Throwable $th) {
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
            return [];
        }
    }
}
