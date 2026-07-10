<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Notification;
use App\Models\UserFcmToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class NotificationsController extends Controller
{
    public function index()
    {
        try {
            $notifications = auth()->user()->notifications()->orderBy('created_at', 'DESC')->get();
            return Helper::apiResponse(true, 'Notifications fetched!', [
                'notifications' => $notifications
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $rules = [
                'notification_id' => 'required|max:255'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());


            $user = auth()->user();
            $notification_id = $request->get('notification_id');
            $notification = Notification::where([['id', $notification_id], ['user_id', $user->id], ['is_read', 0]])->first();
            if (empty($notification)) return Helper::apiResponse(false, 'Unable to detect notification.');

            $notification->update([
                'is_read' => 1
            ]);

            return Helper::apiResponse(true, 'Notification updated successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function update_all(Request $request)
    {
        try {
            $user = auth()->user();
            $notification = Notification::where([['user_id', $user->id], ['is_read', 0]])->update([
                'is_read' => 1
            ]);

            return Helper::apiResponse(true, 'Notification updated successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            $rules = [
                'notification_ids' => 'required|max:1000'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());


            $user = auth()->user();
            $notification_ids = !empty($request->get('notification_ids')) ? explode(',', $request->get('notification_ids')) : [];
            if (empty($notification_ids)) return Helper::apiResponse(false, 'Unable to detect notification.');
            $notifications = Notification::where('user_id', $user->id)->whereIn('id', $notification_ids)->delete();

            return Helper::apiResponse(true, 'Notification deleted successfully!', [
                'deleted' => $notifications
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Register or update an FCM device token for the authenticated user.
     */
    public function registerFcmToken(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'token' => 'required|string|max:512',
                'platform' => 'required|string|in:android,ios',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $user = auth()->user();
            $token = $request->get('token');
            $platform = $request->get('platform');

            $existing = UserFcmToken::where('token', $token)->first();
            if ($existing) {
                $existing->update([
                    'user_id' => $user->id,
                    'platform' => $platform,
                ]);
                $record = $existing->fresh();
            } else {
                $record = UserFcmToken::create([
                    'user_id' => $user->id,
                    'token' => $token,
                    'platform' => $platform,
                ]);
            }

            return Helper::apiResponse(true, 'FCM token registered!', [
                'fcm_token' => $record,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Unregister an FCM device token for the authenticated user.
     */
    public function unregisterFcmToken(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'token' => 'required|string|max:512',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $deleted = UserFcmToken::where([
                ['user_id', auth()->id()],
                ['token', $request->get('token')],
            ])->delete();

            if (!$deleted) {
                return Helper::apiResponse(false, 'FCM token not found.');
            }

            return Helper::apiResponse(true, 'FCM token unregistered!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
