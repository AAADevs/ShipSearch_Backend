<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class NotificationsController extends Controller
{
    public function index()
    {
        try {
            $notifications = auth()->user()->notifications;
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
            $notification = Notification::where([['user_id', $user->id], ['is_read', 0]])->get();
            if (empty($notification)) return Helper::apiResponse(false, 'Already marked as read.');

            $notification->update([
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
            $notifications = Notification::where('user_id', $user->id)->whereIn('id', $notification_ids)->get();
            if (empty($notifications)) return Helper::apiResponse(false, 'Unable to detect notification.');

            $notifications->delete();

            return Helper::apiResponse(true, 'Notification deleted successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
