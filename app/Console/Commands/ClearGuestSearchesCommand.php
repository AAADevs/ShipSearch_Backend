<?php

namespace App\Console\Commands;

use App\Models\CargoSearchEntries;
use App\Models\SalesPurchaseSearchEntries;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\VesselCharterSearchEntries;
use Illuminate\Console\Command;
use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class ClearGuestSearchesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-guest-searches-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear the guest searches after session expire.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $sessions = DB::table('sessions')
                ->where('last_activity', '<', time() - (config('session.lifetime') * 60)) // Filter expired sessions directly in the query
                ->get();

            $sessionLifetime = config('session.lifetime') * 60; // Session lifetime in seconds
            $currentTime = time();

            foreach ($sessions as $session) {
                $payload = $session->payload;
                $lastActivity = $session->last_activity;

                // Check if the payload is base64 encoded and decode it if necessary
                if (base64_encode(base64_decode($payload, true)) === $payload) {
                    $payload = base64_decode($payload);
                }

                try {
                    $data = @unserialize(Crypt::decrypt($payload)); // Handle decryption
                } catch (\Exception $e) {
                    continue; // Skip this session if there's an error
                }

                // Check if the session data contains a guest user ID and if the session is expired
                if ($data !== false && isset($data['guest_user_id'])) {
                    $guest_user_id = $data['guest_user_id'];

                    // Expiry check
                    $expiryTime = $lastActivity + $sessionLifetime;
                    $isExpired = $currentTime > $expiryTime;

                    if ($guest_user_id && $isExpired) {
                        // Fetch all related search entries for the guest user
                        $cargo_searches = CargoSearchEntries::where('user_identifier', $guest_user_id)->get();
                        $charter_searches = VesselCharterSearchEntries::where('user_identifier', $guest_user_id)->get();
                        $vessel_searches = SalesPurchaseSearchEntries::where('user_identifier', $guest_user_id)->get();

                        // Collect all search IDs for batch deletion
                        $cargoSearchIds = $cargo_searches->pluck('id')->toArray();
                        $charterSearchIds = $charter_searches->pluck('id')->toArray();
                        $vesselSearchIds = $vessel_searches->pluck('id')->toArray();

                        // Delete related records in bulk
                        SearchHasRegion::whereIn('search_id', array_merge($cargoSearchIds, $charterSearchIds, $vesselSearchIds))->delete();
                        SearchHasCountry::whereIn('search_id', array_merge($cargoSearchIds, $charterSearchIds, $vesselSearchIds))->delete();
                        SearchHasPort::whereIn('search_id', array_merge($cargoSearchIds, $charterSearchIds, $vesselSearchIds))->delete();

                        // Delete the searches themselves
                        $cargo_searches->each->delete();
                        $charter_searches->each->delete();
                        $vessel_searches->each->delete();

                        Log::info("Expired session cleaned up for guest user {$guest_user_id}");
                    }
                }
            }
        } catch (Throwable $th) {
        }
    }
}
