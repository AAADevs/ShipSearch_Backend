<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Event;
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

            $events = $q->orderBy('start_datetime', 'DESC')->get();
            return Helper::apiResponse(true, 'All events fetched!', [
                'events' => $events
            ], 200);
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
                // 'event_images' => 'required',
                // 'logo_url' => 'required',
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
            ];



            if ($request->has('event_images') && !empty($request->get('event_images'))) {
                $images = $request->input('event_images'); // image base64 encoded
                if (count($images)) {
                    $images_names = [];
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    foreach ($images as $image) {
                        $uuid = Str::uuid();
                        preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                        if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                            $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                            $image = str_replace(' ', '+', $image);
                            $imageName = 'event_image_' . $uuid . '.' . $image_extension[1]; //generating unique file name;
                            Storage::disk('public')->put("/events/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/events/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $event_data['event_images'] = implode(',', $images_names);
                    }
                }
            }

            if ($request->has('logo_url') && !empty($request->get('logo_url'))) {
                $image = $request->input('logo_url'); // image base64 encoded
                if (!empty($image)) {
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                    if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                        $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                        $image = str_replace(' ', '+', $image);
                        $imageName = 'event_logo_image_' . time() . '.' . $image_extension[1]; //generating unique file name;
                        Storage::disk('public')->put("/events/" . $imageName, base64_decode($image));
                        $event_data['logo_url'] = url('/storage/events/' . $imageName);
                    } else {
                        return Helper::apiResponse(false, 'Invalid Logo image. Allowed types only PNG, JPEG or JPG.');
                    }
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
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        try {
            $rules = [
                'id' => 'max:255',
                'name' => 'max:255',
                'start_datetime' => 'max:255',
                'end_datetime' => 'max:255',
                'location' => 'max:255',
                'description' => 'max:6000',
                'company_name' => 'max:255',
                'company_email' => 'max:255',
                'company_phone' => 'max:255',
                'company_website' => 'max:255',
                // 'event_images' => 'required',
                // 'logo_url' => 'required',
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
            ];

            if (empty(Event::where('id', $request->get('id'))->first())) {
                return Helper::apiResponse(false, 'Event not found!');
            }

            if ($request->has('event_images') && !empty($request->get('event_images'))) {
                $images = $request->input('event_images'); // image base64 encoded
                if (count($images)) {
                    $images_names = [];
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    foreach ($images as $image) {
                        $uuid = Str::uuid();
                        preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                        if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                            $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                            $image = str_replace(' ', '+', $image);
                            $imageName = 'event_image_' . $uuid . '.' . $image_extension[1]; //generating unique file name;
                            Storage::disk('public')->put("/events/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/events/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $event_data['event_images'] = implode(',', $images_names);
                    }
                }
            }

            if ($request->has('logo_url') && !empty($request->get('logo_url'))) {
                $image = $request->input('logo_url'); // image base64 encoded
                if (!empty($image)) {
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                    if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                        $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                        $image = str_replace(' ', '+', $image);
                        $imageName = 'event_logo_image_' . time() . '.' . $image_extension[1]; //generating unique file name;
                        Storage::disk('public')->put("/events/" . $imageName, base64_decode($image));
                        $event_data['logo_url'] = url('/storage/events/' . $imageName);
                    } else {
                        return Helper::apiResponse(false, 'Invalid Logo image. Allowed types only PNG, JPEG or JPG.');
                    }
                }
            }

            Event::where('id', $request->get('id'))->update($event_data);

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
            $rules = [
                'id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if (empty(Event::where('id', $request->get('id'))->first())) {
                return Helper::apiResponse(false, 'Event not found!');
            }

            Event::where('id', $request->get('id'))->delete();

            return Helper::apiResponse(true, 'Event deleted!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function upcoming(Request $request)
    {
        try {
            $limit = 5;
            $requestedLimit = $request->get('limit');
            $events = Event::whereRaw('(DATE_FORMAT(start_datetime , "%Y-%m-%d %H:%i") > "' . now()->format('Y-m-d H:i') . '")')->orderBy('start_datetime', 'ASC');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $events->limit($requestedLimit);
                }
            } else {
                $events->limit($limit);
            }
            $events = $events->get();

            return Helper::apiResponse(true, 'Upcoming events fetched!', [
                'events' => $events,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function past(Request $request)
    {
        try {
            $limit = 5;
            $requestedLimit = $request->get('limit');
            $events = Event::whereRaw('(DATE_FORMAT(start_datetime , "%Y-%m-%d %H:%i") <= "' . now()->format('Y-m-d H:i') . '")')->orderBy('start_datetime', 'DESC');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $events->limit($requestedLimit);
                }
            } else {
                $events->limit($limit);
            }
            $events = $events->get();
            return Helper::apiResponse(true, 'Past events fetched!', [
                'events' => $events,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}
