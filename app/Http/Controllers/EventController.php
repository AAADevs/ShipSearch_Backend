<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Event;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $q = Event::select();
            if (auth()->check() && $request->get("user_only") == 1) {
                $q->where("user_id", auth()->user()->id);
            }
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

    public function paginate(Request $request)
    {
        try {
            $perPage = intval($request->get('perPage', 10));
            $sortColumn = $request->get('sortColumn', 'created_at');
            $sortDir = strtolower($request->get('sortDir', 'desc'));
            $search = $request->get('search', null);

            // Get all column names dynamically
            $table = (new Event)->getTable();
            $columns = Schema::getColumnListing($table);

            // Ensure sorting is valid
            if (!in_array($sortColumn, $columns)) {
                $sortColumn = 'created_at';
            }

            if (!in_array($sortDir, ['asc', 'desc'])) {
                $sortDir = 'desc';
            }

            // Build query
            $q = Event::select();

            // Apply search filter across all columns
            if (!empty($search)) {
                $q->where(function ($query) use ($search, $columns) {
                    foreach ($columns as $column) {
                        $query->orWhere($column, 'LIKE', "%{$search}%");
                    }
                });
            }

            // Apply pagination
            $events = $q->paginate($perPage > 0 ? $perPage : 10)
                ->onEachSide(1);

            return Helper::apiResponse(true, 'Events fetched!', [
                'events' => $events,
            ], 200);
        } catch (QueryException $e) {
            return Helper::apiResponse(false, 'Database Error: ' . $e->getMessage());
        } catch (Throwable $th) {
            return Helper::apiResponse(false, 'Unexpected Error: ' . $th->getMessage());
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'name' => 'required|max:255',
                'start_datetime' => 'required|max:255',
                'end_datetime' => 'max:255',
                'location' => 'max:255',
                'description' => 'max:6000',
                'company_name' => 'required|max:255',
                'company_email' => 'required|max:255',
                'company_phone' => 'required|max:255',
                'company_website' => 'required|max:255',
                'country_code' => 'required|max:255',
                'dial_code' => 'required|max:255',
                'phone_format' => 'required|max:255',
                'phone_country_name' => 'required|max:255',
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
                'country_code' => $request->get('country_code'),
                'dial_code' => $request->get('dial_code'),
                'phone_format' => $request->get('phone_format'),
                'phone_country_name' => $request->get('phone_country_name'),
            ];



            $allowedExtensions = ['png', 'jpg', 'jpeg'];

            // Handle Event Images
            if ($request->has('event_images')) {
                $event_data['event_images'] = self::handleBase64Images($request->input('event_images'), 'event_image_', 'events', $allowedExtensions);
            }

            // Handle Logo URL
            if ($request->has('logo_url')) {
                $logoUrl = $request->input('logo_url');

                // Ensure it's a string before passing to the function
                if (is_array($logoUrl)) {
                    $logoUrl = reset($logoUrl);
                }

                if (is_string($logoUrl)) {
                    $event_data['logo_url'] = self::handleBase64Image($logoUrl, 'event_logo_image_', 'events', $allowedExtensions);
                } else {
                    $event_data['logo_url'] = null;
                }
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
            // return Helper::apiResponse(false, 'Event Added', [
            //     'inputs' => $request->all()
            // ]);
            // Validation Rules
            $rules = [
                'id' => 'required|exists:events,id|max:255',
                'name' => 'required|max:255',
                'start_datetime' => 'required|max:255',
                'end_datetime' => 'max:255',
                'location' => 'max:255',
                'description' => 'max:6000',
                'company_name' => 'required|max:255',
                'company_email' => 'required|max:255',
                'company_phone' => 'required|max:255',
                'company_website' => 'required|max:255',
                'country_code' => 'required|max:255',
                'dial_code' => 'required|max:255',
                'phone_format' => 'required|max:255',
                'phone_country_name' => 'required|max:255',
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
                'country_code' => $request->get('country_code'),
                'dial_code' => $request->get('dial_code'),
                'phone_format' => $request->get('phone_format'),
                'phone_country_name' => $request->get('phone_country_name'),
            ];

            $allowedExtensions = ['png', 'jpg', 'jpeg'];

            // Handle Event Images
            if ($request->has('event_images') && !empty($request->get('event_images'))) {
                // Check if there are existing images
                $existingImages = $event->event_images ? explode(',', $event->event_images) : [];

                // Handle new images from the request (e.g., Base64 images)
                $newImages = self::handleBase64Images($request->input('event_images'), 'event_image_', 'events', $allowedExtensions);

                // Ensure $newImages is a string, or initialize it as an empty string
                $newImages = is_string($newImages) ? $newImages : '';

                // Split $newImages into an array, and merge it with $existingImages
                $mergedImages = array_merge($existingImages, explode(",", $newImages));

                // Remove any empty values that may have been introduced by the split (optional)
                $mergedImages = array_filter($mergedImages, function ($value) {
                    return !empty($value);
                });

                // Convert the array back into a string
                $event_data['event_images'] = implode(",", $mergedImages);
            }

            // Handle Logo URL
            if ($request->has('logo_url') && !empty($request->get('logo_url'))) {
                $logoUrl = $request->input('logo_url');

                // Ensure it's a string before passing to the function
                if (is_array($logoUrl)) {
                    $logoUrl = reset($logoUrl);
                }

                if (is_string($logoUrl)) {
                    $event_data['logo_url'] = self::handleBase64Image($logoUrl, 'event_logo_image_', 'events', $allowedExtensions);
                } else {
                    $event_data['logo_url'] = null;
                }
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

            return Helper::apiResponse(true, 'Event deleted successfully', [], 200);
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

    public function delete_image(Request $request)
    {
        try {
            $image_name = $request->get('image_name');
            $event_id = $request->get('event_id');
            $user = auth()->user();

            if (empty($image_name) || !is_array($image_name)) {
                return Helper::apiResponse(false, 'Please provide images to delete!');
            } else if (empty($event_id)) {
                return Helper::apiResponse(false, 'Please provide event ID');
            }
            $event = Event::where([['user_id', $user->id], ['id', $request->get('event_id')]])->first();
            if (empty($event)) {
                return Helper::apiResponse(false, "Event not found.");
            }

            $default_path =  public_path() . '/storage/events/';

            foreach ($image_name as $name) {
                $full_path = $default_path . $name;
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }

            $event_existing_images = $event->event_images ? explode(',', $event->event_images) : [];
            $updated_images = [];

            foreach ($event_existing_images as $image) {
                $image_ex_name = substr($image, strrpos($image, '/') + 1);
                if (!in_array($image_ex_name, $image_name)) {
                    $updated_images[] = url('/storage/events/' . $image_ex_name);
                }
            }

            $event->update([
                'event_images' => !empty($updated_images) ? implode(',', $updated_images) : null
            ]);

            return Helper::apiResponse(true, 'Image deleted successfully!', [
                'image' => $image_name
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function webhookImageHandler(Request $request)
    {
        try {
            // Validate API secret
            $secretKey = env('SHIP_SEARCH_SECRET');
            $providedKey = $request->header('Authorization');

            if (!$providedKey || $providedKey !== "Bearer {$secretKey}") {
                return Helper::apiResponse(false, 'Unauthorized', [], 403);
            }

            // Validate request
            $validatedData = $request->validate([
                'file' => 'required|file|mimes:jpeg,png,jpg|max:5120',
                'folder' => 'required|string',
            ]);

            $file = $validatedData['file'];
            $folder = $validatedData['folder'];

            // Store file
            $filePath = $file->store($folder, 'public');

            return Helper::apiResponse(true, 'Image stored successfully', [
                'url' => url(Storage::url($filePath))
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            return Helper::apiResponse(false, $e->validator->errors()->first(), [], 422);
        } catch (\Throwable $th) {
            // Log the error
            Log::error('Webhook Image Handler Error: ' . $th->getMessage());
            return Helper::apiResponse(false, 'Something went wrong! Please try again.', [], 500);
        }
    }

    public function webhookDeleteImage(Request $request)
    {
        try {
            $secretKey = env('SHIP_SEARCH_SECRET');
            $providedKey = $request->header('Authorization');

            if (!$providedKey || $providedKey !== "Bearer {$secretKey}") {
                return Helper::apiResponse(false, 'Unauthorized', [], 403);
            }

            $validatedData = $request->validate([
                'url' => 'required|string',
            ]);

            $fileUrl = $validatedData['url'];

            // Extract correct file path
            $filePath = str_replace('storage/', '', parse_url($fileUrl, PHP_URL_PATH));

            // Check if file exists before attempting deletion
            if (!Storage::disk('public')->exists($filePath)) {
                Log::error("File not found: " . $filePath);
                return Helper::apiResponse(false, 'File not found.', [], 404);
            }

            // Delete file
            Storage::disk('public')->delete($filePath);
            return Helper::apiResponse(true, 'Image deleted successfully.', [], 200);
        } catch (\Throwable $th) {
            Log::error('Delete Image Error: ' . $th->getMessage());
            return Helper::apiResponse(false, 'Something went wrong!', [], 500);
        }
    }
}
