<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Chat;
use App\Models\ChatMessages;
use App\Models\ChatTab;
use App\Models\SalesPurchase;
use App\Models\User;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Support\Str;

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
            $q = Chat::whereRaw('(NOT FIND_IN_SET("' . $request->user_id . '",deleted_for) OR deleted_for IS NULL)')
                ->withUser($request->user_id)
                ->with(['sender', 'receiver'])
                ->select();

            if (!empty($search)) {
                $q->where(function ($q) use ($search) {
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

    public function getItemDetails(Request $request)
    {
        try {
            $item_id = $request->get('item_id');
            if (empty($item_id)) return Helper::apiResponse(false, 'Item ID is required');

            $detect_type = null;

            if (strpos($item_id, 'CID') === 0) {
                $detect_type = 'cargo';
            } else if (strpos($item_id, 'VID') === 0) {
                $detect_type = 'vessel';
            } else if (strpos($item_id, 'SID') === 0) {
                $detect_type = 'sale';
            }
            if (empty($detect_type)) return Helper::apiResponse(false, 'Unable to detect item type');

            $item = null;
            if ($detect_type == 'cargo') {
                $item = Cargo::where('cargo_id', $item_id)->first();
            } else if ($detect_type == 'vessel') {
                $item = VesselCharter::where('vessel_id', $item_id)->first();
            } else if ($detect_type == 'sale') {
                $item = SalesPurchase::where('vessel_sale_id', $item_id)->first();
            }
            if (empty($item)) return Helper::apiResponse(false, 'Item not found');

            return Helper::apiResponse(true, 'Item details fetched', [
                'item' => $item
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function chats(Request $request)
    {
        try {
            $userId = $request->user()->id;
            $botEmail = 'bot@shipsearch.com'; // Unique identifier for the bot

            // Ensure the bot user exists
            $botUser = User::firstOrCreate(
                ['email' => $botEmail],
                [
                    'name' => 'ShipSearch Bot',
                    'password' => bcrypt(Str::random(16)), // Random password
                    'profile_image_url' => '/images/bot-avatar.png', // Default bot avatar
                    'is_active' => true,
                    'last_seen_at' => now(),
                ]
            );

            $botId = $botUser->id;

            // Ensure the bot chat exists
            $botChat = Chat::whereNotDeletedForUser($userId)
                ->where(function ($query) use ($userId, $botId) {
                    $query->where('sender_id', $userId)->where('receiver_id', $botId)
                        ->orWhere('sender_id', $botId)->where('receiver_id', $userId);
                })
                ->first();

            if (false) {
                // Create the bot chat
                $botChat = Chat::create([
                    'UUID' => (string) Str::uuid(),
                    'sender_id' => $userId,
                    'receiver_id' => $botId,
                    'last_message_id' => null,
                    'deleted_for' => null,
                    'created_at' => now(), // Ensure correct ordering
                    'updated_at' => now(),
                ]);

                // Create a default tab
                $botTab = ChatTab::create([
                    'UUID' => (string) Str::uuid(),
                    'chat_id' => $botChat->UUID,
                    'item_id' => 'system',
                    'deleted_for' => null,
                ]);

                // Send a greeting message
                ChatMessages::create([
                    'UUID' => (string) Str::uuid(),
                    'chat_id' => $botChat->UUID,
                    'tab_id' => $botTab->UUID,
                    'sender_id' => $botId,
                    'receiver_id' => $userId,
                    'message' => 'Hello! Welcome to ShipSearch. How can I assist you today?',
                    'sent_at' => now(),
                    'delivered_at' => now(),
                    'seen_at' => null,
                ]);
            }

            // Fetch all user chats
            $chats = Chat::whereNotDeletedForUser($userId)
                ->withUser($userId)
                ->with(['sender:id,name,last_name,profile_image_url,is_active,email,last_seen_at', 'receiver:id,name,last_name,profile_image_url,is_active,email,last_seen_at'])
                ->get();

            $chats = $chats->sortByDesc(function ($chat) use ($botId) {
                // Check if this chat is with the bot
                $isBotChat = $chat->receiver_id === $botId || $chat->sender_id === $botId;

                // Get the last message sent_at timestamp if available, otherwise use updated_at
                $lastMessageTimestamp = $chat->last_message?->sent_at?->timestamp ?? $chat->updated_at->timestamp;

                // Assign a very high value for bot chat to keep it on top, otherwise sort by last message timestamp
                return $isBotChat ? PHP_INT_MAX : $lastMessageTimestamp;
            })->values(); // Re-index array after sorting

            // Fetch associated tabs that are not deleted
            $tabs = ChatTab::whereNotDeletedForUser($userId)
                ->whereIn('chat_id', $chats->pluck('UUID')->toArray())
                ->get()
                ->sortByDesc(fn($tab) => optional($tab->last_message)->created_at)
                ->values(); // Reset array indexes after sorting

            // Fetch messages for the tabs
            $messages = ChatMessages::whereNotDeletedForUser($userId)
                ->whereIn('tab_id', $tabs->pluck('UUID')->toArray())
                ->with(['reply'])
                ->get();

            // Map tab_id to chat_id
            $tabToChatMap = $tabs->pluck('chat_id', 'UUID');

            // Group messages correctly by chat -> tab -> date
            $groupedMessages = $messages->groupBy(function ($message) use ($tabToChatMap) {
                return $tabToChatMap[$message->tab_id] ?? 'unknown'; // Group by chat_id
            })->map(function ($chatMessages) {
                return $chatMessages->groupBy(function ($message) {
                    return $message->tab_id; // Group by tab_id
                })->map(function ($tabMessages) {
                    return $tabMessages->groupBy(function ($message) {
                        return Carbon::parse($message->sent_at)->format('Y-m-d'); // Group by date
                    });
                });
            });


            return Helper::apiResponse(true, 'Chats fetched!', [
                'chats' => $chats,
                'tabs' => $tabs,
                'messages' => $groupedMessages, // Return grouped messages
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function getChat(Request $request, $UUID)
    {
        try {
            $userId = $request->user()->id; // Get current user's UUID

            // Fetch the chat
            $chat = Chat::where('UUID', $UUID)
                ->with(['sender:id,name,last_name,profile_image_url,is_active,email,last_seen_at', 'receiver:id,name,last_name,profile_image_url,is_active,email,last_seen_at'])
                ->first();

            if ($chat && $chat->deleted_for) {
                // Convert deleted_for to an array
                $deletedFor = explode(',', $chat->deleted_for);

                if (in_array($userId, $deletedFor)) {
                    // Remove user ID from deleted_for
                    $deletedFor = array_filter($deletedFor, fn($id) => $id !== $userId);

                    // Update the column: set to NULL if empty, otherwise rejoin the array
                    $chat->update(['deleted_for' => empty($deletedFor) ? null : implode(',', $deletedFor)]);
                }
            }

            return Helper::apiResponse(true, 'Chat Fetched!', [
                'chat' => $chat
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(true, $th->getMessage(), [
                'chat' => []
            ], 200);
        }
    }

    public function getTab(Request $request, $UUID)
    {
        try {
            $userId = $request->user()->id; // Get current user's UUID

            // Fetch the tab
            $tab = ChatTab::where('UUID', $UUID)->first();

            if ($tab && $tab->deleted_for) {
                // Convert deleted_for to an array
                $deletedFor = explode(',', $tab->deleted_for);

                if (in_array($userId, $deletedFor)) {
                    // Remove user ID from deleted_for
                    $deletedFor = array_filter($deletedFor, fn($id) => $id !== $userId);

                    // Update the column: set to NULL if empty, otherwise rejoin the array
                    $tab->update(['deleted_for' => empty($deletedFor) ? null : implode(',', $deletedFor)]);
                }
            }

            return Helper::apiResponse(true, 'Tab Fetched!', [
                'tab' => $tab
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(true, $th->getMessage(), [
                'tab' => []
            ], 200);
        }
    }

    public function getOrCreateChatByItem(Request $request)
    {
        try {
            $user = auth()->user();
            $item_id = $request->get('item_id');
            $type = $request->get('type');

            if (!isset($user, $item_id, $type)) {
                return Helper::apiResponse(false, 'Unable to find details for chat. Please try again later.');
            }

            // Fetch Item Based on Type
            $item = match ($type) {
                'cargo' => Cargo::where('cargo_id', $item_id)->first(),
                'vessel-charter' => VesselCharter::where('vessel_id', $item_id)->first(),
                'sales-purchase' => SalesPurchase::where('vessel_sale_id', $item_id)->first(),
                default => null
            };

            if (empty($item) || empty($item->posted_by_id)) {
                return Helper::apiResponse(false, 'Item no longer exists.');
            }

            if ($item->posted_by_id == $user->id) {
                return Helper::apiResponse(false, 'Failed to create chat. Self chats are not allowed.');
            }

            $posted_by = User::find($item->posted_by_id);
            if (empty($posted_by)) {
                return Helper::apiResponse(false, 'User no longer exists.');
            }

            $sender_id = $user->id;
            $receiver_id = $posted_by->id;

            // Find or Create Chat
            $chat = Chat::with([
                'sender:id,name,last_name,profile_image_url,is_active,email,last_seen_at',
                'receiver:id,name,last_name,profile_image_url,is_active,email,last_seen_at'
            ])
                ->where(function ($query) use ($sender_id, $receiver_id) {
                    $query->where('sender_id', $sender_id)
                        ->where('receiver_id', $receiver_id);
                })
                ->orWhere(function ($query) use ($sender_id, $receiver_id) {
                    $query->where('sender_id', $receiver_id)
                        ->where('receiver_id', $sender_id);
                })
                ->first();

            if (!$chat) {
                $chat = Chat::create([
                    'sender_id' => $sender_id,
                    'receiver_id' => $receiver_id,
                    'UUID' => (string) Str::uuid(),
                ]);

                // **Reload chat with relationships**
                $chat->load([
                    'sender:id,name,last_name,profile_image_url,is_active,email,last_seen_at',
                    'receiver:id,name,last_name,profile_image_url,is_active,email,last_seen_at'
                ]);
            } else {
                // **If chat exists, remove the user from 'deleted_for'**
                if (!empty($chat->deleted_for)) {
                    $deletedForArray = explode(',', $chat->deleted_for);
                    if (in_array($user->id, $deletedForArray)) {
                        $deletedForArray = array_diff($deletedForArray, [$user->id]);
                        $chat->deleted_for = implode(',', $deletedForArray);
                        $chat->save();
                    }
                }
            }

            // Find or Create Chat Tab
            $chatTab = ChatTab::firstOrCreate(
                ['chat_id' => $chat->UUID, 'item_id' => $item_id],
                ['UUID' => (string) Str::uuid()]
            );

            // **If the tab exists, remove the user from 'deleted_for'**
            if (!empty($chatTab->deleted_for)) {
                $tabDeletedForArray = explode(',', $chatTab->deleted_for);
                if (in_array($user->id, $tabDeletedForArray)) {
                    $tabDeletedForArray = array_diff($tabDeletedForArray, [$user->id]);
                    $chatTab->deleted_for = implode(',', $tabDeletedForArray);
                    $chatTab->save();
                }
            }

            $chatTab->refresh();

            return Helper::apiResponse(true, 'Chat fetched!', [
                'chat' => $chat,
                'tab' => $chatTab,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
