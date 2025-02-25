<?php

namespace App\Http\Controllers;

use App\Exports\CargoExport;
use App\Exports\CharterExport;
use App\Exports\VesselForSaleExport;
use App\Helpers\Helper;
use App\Jobs\ShareMailingJob;
use App\Models\MailingList;
use App\Models\SalesPurchase;
use App\Models\SystemEvents;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class MailingListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $group_id = $request->get('group_id');
            $q = MailingList::select();

            if (!empty($group_id)) $q->where('group_id', $group_id);

            $mailingList = $q->where('user_id', $user->id)->orderBy('created_at', 'ASC')->get();

            return Helper::apiResponse(true, 'Fetched!', [
                'mailingList' => $mailingList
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
                'group_name' => 'required|max:255',
                'group_list' => 'required|array|min:1|max:10',
            ];

            $limitExceedMessage = [
                'group_list.max' => 'Limit exceeded! You are limited to 10 members on this list.',
            ];

            $validator = Validator::make($request->all(), $rules, $limitExceedMessage);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();

            $mailingList = MailingList::where('user_id', $user->id)->get();

            if (!empty($mailingList) && count($mailingList) >= 5) return Helper::apiResponse(false, 'Sorry! You can only create upto 5 groups.');

            $group_name = $request->get('group_name');
            $group_list = (!empty($request->get('group_list')) && is_array($request->get('group_list'))) ? implode(',', $request->get('group_list')) : null;

            $created = MailingList::create([
                'user_id' => $user->id,
                'group_id' => Str::uuid(),
                'group_name' => $group_name,
                'group_list' => $group_list,
            ]);

            return Helper::apiResponse(true, 'Mailing list created successfully.', [
                'created' => $created
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $rules = [
                'group_name' => 'required|max:255',
                'group_id' => 'required|max:255',
                'group_list' => 'required|array|min:1|max:10',
            ];

            $limitExceedMessage = [
                'group_list.max' => 'Limit exceeded! You are limited to 10 members on this list.',
            ];

            $validator = Validator::make($request->all(), $rules, $limitExceedMessage);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $group_id = $request->get('group_id');

            $mailingList = MailingList::where([['user_id', $user->id], ['group_id', $group_id]])->first();

            if (empty($mailingList)) return Helper::apiResponse(false, 'Unable to update mailing list. List not found.');

            $group_name = $request->get('group_name');
            $group_list = (!empty($request->get('group_list')) && is_array($request->get('group_list'))) ? implode(',', $request->get('group_list')) : null;

            $mailingList->update([
                'group_name' => $group_name,
                'group_list' => $group_list,
            ]);

            $updated = MailingList::where([['user_id', $user->id], ['group_id', $group_id]])->first();

            return Helper::apiResponse(true, 'Mailing list updated successfully.', [
                'updated' => $updated
            ], 200);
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
                'group_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $user = auth()->user();
            $group_id = $request->get('group_id');

            MailingList::where([['group_id', $group_id], ['user_id', $user->id]])->delete();

            return Helper::apiResponse(true, 'Mailing list deleted successfully.', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function share(Request $request)
    {
        try {
            $event = SystemEvents::whereTag('ShareMailingEvent')->first();
            if (empty($event) || $event->status == 0) {
                return Helper::apiResponse(false, 'Mailing system is disabled. Please try again later.');
            } elseif (empty($event->email_ids)) {
                return Helper::apiResponse(false, 'Mailing system is unable to detect email layout.');
            }

            $rules = [
                'groups' => 'required|array|min:1|max:5',
                'record_id' => 'required|max:255',
                'record_type' => 'required|max:255',
                'redirect_url' => 'required|max:255',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) return Helper::apiResponse(false, $validator->getMessageBag()->first());

            $groups = MailingList::whereIn('id', $request->groups)->get();
            if (!count($groups)) return Helper::apiResponse(false, 'Unable to detect groups');

            $record = null;
            $toExport = null;
            $fileName = null;

            switch ($request->record_type) {
                case 'cargo':
                    $record = Cargo::where('cargo_id', $request->record_id)->first();
                    $toExport = new CargoExport([$record]);
                    $fileName = $request->record_id . '_cargo_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
                    break;
                case 'charter':
                    $record = VesselCharter::where('vessel_id', $request->record_id)->first();
                    $toExport = new CharterExport([$record]);
                    $fileName = $request->record_id . '_charter_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
                    break;
                case 'sales':
                    $record = SalesPurchase::where('vessel_sale_id', $request->record_id)->first();
                    $toExport = new VesselForSaleExport([$record]);
                    $fileName = $request->record_id . '_vessel_for_sale_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
                    break;
                default:
                    return Helper::apiResponse(false, 'Invalid record type.');
            }

            if (!$record || !$toExport || !$fileName) {
                return Helper::apiResponse(false, 'Unable to generate file. Invalid format.');
            }

            // Generate the file in memory
            $fileContent = Excel::raw($toExport, \Maatwebsite\Excel\Excel::CSV);

            // Convert to Base64
            $base64File = base64_encode($fileContent);

            $emails = collect($groups)->flatMap(fn($g) => explode(',', $g->group_list))
                ->unique()
                ->filter(fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
                ->values()
                ->all();

            if (empty($emails)) return Helper::apiResponse(false, 'Please try again later.');

            $payload = [
                'email_ids' => explode(',', $event->email_ids),
                'mailing_list' => $emails,
                'attachment' => $base64File, // Send Base64 instead of file path
                'attachment_name' => $fileName,
                'replace' => [
                    '[SENDERNAME]' => ucfirst(auth()->user()->name) . ' ' . ucfirst(auth()->user()->last_name),
                    '[SENDEREMAIL]' => auth()->user()->email,
                    '[RECORDTYPE]' => ucfirst($request->record_type),
                    '[RECORDID]' => $request->record_id,
                    '[REDIRECTURL]' => $request->redirect_url,
                    '[ITEMMESSAGEURL]' => rtrim(env('FRONTEND_URL', 'https://portal.shipsearch.com'), '/')
                        . '/messenger?itemId=' . urlencode($request->record_id)
                ]
            ];

            ShareMailingJob::dispatch($payload);
            $payload['attachment'] = 'SECURE';
            Log::info('Dispatched mailer job tag: ShareMailingEvent | payload: ' . json_encode($payload) . ' at ' . now());

            return Helper::apiResponse(true, 'Share to mailing group was successfull.', [
                'sent_to' => $emails,
                'attachment_size' => strlen($base64File),
            ], 200);
        } catch (Throwable $th) {
            Log::error('Mailing error: ' . $th->getMessage(), ['exception' => $th]);
            return Helper::apiResponse(false, 'An error occurred. Please try again later.');
        }
    }
}
