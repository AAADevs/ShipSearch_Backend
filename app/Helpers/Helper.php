<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Models\Chat;
use App\Models\ChatMessages;
use App\Models\ChatTab;
use App\Models\SalesPurchase;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\User;
use App\Models\UserHasBusiness;
use App\Models\UserHasChat;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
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
                Chat::where('UUID' , $chatUUIDForMessage)->update([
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
                    ChatTab::where('UUID' , $tabUUIDForMessage)->update([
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
}
