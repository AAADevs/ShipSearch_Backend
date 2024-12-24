<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Event;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            if (auth()->check()) {
                return Helper::apiResponse(true, 'All events fetched!', [
                    'events' => auth()->user()->events
                ], 200);
            }
            $q = Event::select();
            $search = strip_tags(request()->get('search'));

            if (!empty($search)) {
                $q->whereRaw('(
                    name LIKE "%' . $search . '%"
                    OR start_datetime LIKE "%' . $search . '%"
                    OR end_datetime LIKE "%' . $search . '%"
                    OR location LIKE "%' . $search . '%"
                    OR description LIKE "%' . $search . '%"
                    OR company_name LIKE "%' . $search . '%"
                    OR company_email LIKE "%' . $search . '%"
                    OR company_phone LIKE "%' . $search . '%"
                    OR company_website LIKE "%' . $search . '%"
                )');
            }

            $events = $q->orderBy('id', 'DESC')->get();
            return Helper::apiResponse(true, 'All events fetched!', [
                'events' => $events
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
                'name' => 'max:255',
                'start_datetime' => 'max:255',
                'end_datetime' => 'max:255',
                'location' => 'max:255',
                'description' => 'max:6000',
                'company_name' => 'max:255',
                'company_email' => 'max:255',
                'company_phone' => 'max:255',
                'company_website' => 'max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $event_data = [
                'name' => $request->get('name'),
                'start_datetime' => $request->get('start_datetime'),
                'end_datetime' => $request->get('end_datetime'),
                'location' => $request->get('location'),
                'description' => $request->get('description'),
                'company_name' => $request->get('company_name'),
                'company_email' => $request->get('company_email'),
                'company_phone' => $request->get('company_phone'),
                'company_website' => $request->get('company_website'),
                'user_id' => auth()->user()->id,
            ];



            $allowedExtensions = ['png', 'jpg', 'jpeg'];

            // Handle Event Images
            if ($request->has('event_images')) {
                $event_data['event_images'] = self::handleBase64Images($request->input('event_images'), 'event_image_', 'events', $allowedExtensions);
            }

            // Handle Logo URL
            if ($request->has('logo_url')) {
                $event_data['logo_url'] = self::handleBase64Image($request->input('logo_url'), 'event_logo_image_', 'events', $allowedExtensions);
            }

            $created = Event::create($event_data);

            return Helper::apiResponse(true, 'Event created!', [
                'created' => $created
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        try {
            // Validation Rules
            $rules = [
                'id' => 'required|exists:events,id|max:255',
                'name' => 'max:255',
                'start_datetime' => 'max:255',
                'end_datetime' => 'max:255',
                'location' => 'max:255',
                'description' => 'max:6000',
                'company_name' => 'max:255',
                'company_email' => 'max:255',
                'company_phone' => 'max:255',
                'company_website' => 'max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $user = auth()->user();

            // Find the Event
            $event = Event::where([['user_id', $user->id], ['id', $request->get('id')]])->first();
            if (empty($event)) {
                return Helper::apiResponse(false, "Event not found.");
            }

            // Data preparation
            $event_data = [
                'name' => $request->get('name'),
                'start_datetime' => $request->get('start_datetime'),
                'end_datetime' => $request->get('end_datetime'),
                'location' => $request->get('location'),
                'description' => $request->get('description'),
                'company_name' => $request->get('company_name'),
                'company_email' => $request->get('company_email'),
                'company_phone' => $request->get('company_phone'),
                'company_website' => $request->get('company_website'),
            ];

            $allowedExtensions = ['png', 'jpg', 'jpeg'];

            // Handle Event Images
            if ($request->has('event_images')) {
                $event_data['event_images'] = self::handleBase64Images($request->input('event_images'), 'event_image_', 'events', $allowedExtensions);
            }

            // Handle Logo URL
            if ($request->has('logo_url')) {
                $event_data['logo_url'] = self::handleBase64Image($request->input('logo_url'), 'event_logo_image_', 'events', $allowedExtensions);
            }

            // Update Event
            $event = Event::findOrFail($request->get('id'));
            $event->update($event_data);

            return Helper::apiResponse(true, 'Event Updated!', [], 200);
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
            // Validation Rules
            $rules = [
                'id' => 'required|exists:events,id|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }
            $user = auth()->user();

            // Find the Event
            $event = Event::where([['user_id', $user->id], ['id', $request->get('id')]])->first();
            if (empty($event)) {
                return Helper::apiResponse(false, "Event not found.");
            }

            // Delete Event Images
            if (!empty($event->event_images)) {
                $eventImages = explode(',', $event->event_images);
                foreach ($eventImages as $image) {
                    $imagePath = parse_url($image, PHP_URL_PATH); // Extract the file path from the URL
                    Storage::disk('public')->delete(ltrim($imagePath, '/'));
                }
            }

            // Delete Logo Image
            if (!empty($event->logo_url)) {
                $logoPath = parse_url($event->logo_url, PHP_URL_PATH); // Extract the file path from the URL
                Storage::disk('public')->delete(ltrim($logoPath, '/'));
            }

            // Delete the Event
            $event->delete();

            return Helper::apiResponse(true, 'Event deleted, including images!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }


    public function upcoming(Request $request)
    {
        try {
            // Default limit
            $defaultLimit = 5;

            // Validate request parameters
            $validated = $request->validate([
                'limit' => 'nullable|integer|min:-1',
            ]);

            // Get limit from request or set default
            $limit = $validated['limit'] ?? $defaultLimit;

            // Build the query for upcoming events
            $eventsQuery = Event::where('start_datetime', '>', now()->format('Y-m-d H:i:s'))
                ->orderBy('start_datetime', 'ASC');

            // Apply limit, -1 means no limit
            if ($limit != -1) {
                $eventsQuery->limit($limit);
            }

            // Execute the query
            $events = $eventsQuery->get();

            return Helper::apiResponse(true, 'Upcoming events fetched!', [
                'events' => $events,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Helper function to handle multiple base64 images
     */
    public function handleBase64Images($images, $prefix, $path, $allowedExtensions)
    {
        $imageUrls = [];
        foreach ($images as $image) {
            $imageUrl = self::handleBase64Image($image, $prefix, $path, $allowedExtensions);
            if ($imageUrl) {
                $imageUrls[] = $imageUrl;
            }
        }
        return implode(',', $imageUrls);
    }

    /**
     * Helper function to handle single base64 image
     */
    public function handleBase64Image($base64Image, $prefix, $path, $allowedExtensions)
    {
        if (empty($base64Image)) {
            return null;
        }

        preg_match("/data:image\/(.*?);/", $base64Image, $imageExtension); // Extract extension

        if (!array_key_exists(1, $imageExtension) || !in_array($imageExtension[1], $allowedExtensions)) {
            throw new Exception('Invalid image type. Allowed types: ' . implode(', ', $allowedExtensions));
        }

        // Decode and Save
        $imageData = preg_replace('/data:image\/(.*?);base64,/', '', $base64Image);
        $imageData = str_replace(' ', '+', $imageData);

        if (!$imageData) {
            throw new Exception('Invalid base64 image data.');
        }

        $uuid = Str::uuid();
        $imageName = $prefix . $uuid . '.' . $imageExtension[1];
        Storage::disk('public')->put("$path/$imageName", base64_decode($imageData));

        return url("/storage/$path/$imageName");
    }
}
