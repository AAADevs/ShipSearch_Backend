<?php

namespace App\Jobs;

use App\Models\UserFcmToken;
use App\Services\FcmService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendFcmPushJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $timeout = 60;

    /**
     * @param  array<string, string>  $data
     */
    public function __construct(
        public string $userId,
        public string $title,
        public string $body,
        public array $data = [],
    ) {
        // Keep FCM off the shared mailer queue (REDIS_QUEUE=shipsearch_mailer_queue).
        $this->onQueue(config('services.fcm.queue', 'shipsearch_push_queue'));
    }

    public function handle(FcmService $fcm): void
    {
        try {
            if (!$fcm->isConfigured()) {
                Log::info('SendFcmPushJob skipped: FCM not configured', [
                    'user_id' => $this->userId,
                ]);

                return;
            }

            $tokens = UserFcmToken::where('user_id', $this->userId)->get();
            if ($tokens->isEmpty()) {
                return;
            }

            foreach ($tokens as $tokenRow) {
                $result = $fcm->sendToToken(
                    $tokenRow->token,
                    $this->title,
                    $this->body,
                    $this->data
                );

                if (!empty($result['invalid_token'])) {
                    $tokenRow->delete();
                    Log::info('Removed invalid FCM token', [
                        'user_id' => $this->userId,
                        'token_id' => $tokenRow->id,
                    ]);
                }
            }
        } catch (Throwable $th) {
            Log::error('SendFcmPushJob failed: ' . $th->getMessage(), [
                'user_id' => $this->userId,
            ]);
            throw $th;
        }
    }
}
