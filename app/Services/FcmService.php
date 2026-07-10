<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FcmService
{
    private const OAUTH_TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const FCM_SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';
    private const ACCESS_TOKEN_CACHE_KEY = 'fcm_access_token';

    /**
     * Whether Firebase credentials are configured.
     */
    public function isConfigured(): bool
    {
        $projectId = config('services.fcm.project_id');
        $credentialsPath = config('services.fcm.credentials');

        if (empty($projectId) || empty($credentialsPath)) {
            return false;
        }

        $resolved = $this->resolveCredentialsPath($credentialsPath);

        return $resolved && is_readable($resolved);
    }

    /**
     * Send a push notification to a single FCM token.
     *
     * @return array{success: bool, invalid_token: bool, error: string|null}
     */
    public function sendToToken(string $token, string $title, string $body, array $data = []): array
    {
        if (!$this->isConfigured()) {
            Log::warning('FCM skipped: Firebase credentials not configured.');

            return ['success' => false, 'invalid_token' => false, 'error' => 'FCM not configured'];
        }

        try {
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return ['success' => false, 'invalid_token' => false, 'error' => 'Unable to obtain FCM access token'];
            }

            $projectId = config('services.fcm.project_id');
            $stringData = [];
            foreach ($data as $key => $value) {
                $stringData[(string) $key] = (string) $value;
            }

            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                        ],
                        'data' => $stringData,
                        'android' => [
                            'priority' => 'high',
                        ],
                        'apns' => [
                            'headers' => [
                                'apns-priority' => '10',
                            ],
                            'payload' => [
                                'aps' => [
                                    'sound' => 'default',
                                ],
                            ],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                return ['success' => true, 'invalid_token' => false, 'error' => null];
            }

            $errorCode = data_get($response->json(), 'error.details.0.errorCode')
                ?? data_get($response->json(), 'error.status');
            $errorMessage = data_get($response->json(), 'error.message', $response->body());
            $invalid = $this->isInvalidTokenError($errorCode, $errorMessage);

            Log::warning('FCM send failed', [
                'status' => $response->status(),
                'error_code' => $errorCode,
                'message' => $errorMessage,
                'invalid_token' => $invalid,
            ]);

            return [
                'success' => false,
                'invalid_token' => $invalid,
                'error' => is_string($errorMessage) ? $errorMessage : 'FCM send failed',
            ];
        } catch (Throwable $th) {
            Log::error('FCM send exception: ' . $th->getMessage());

            return ['success' => false, 'invalid_token' => false, 'error' => $th->getMessage()];
        }
    }

    private function isInvalidTokenError(?string $errorCode, mixed $errorMessage): bool
    {
        $invalidCodes = [
            'UNREGISTERED',
            'INVALID_ARGUMENT',
            'NOT_FOUND',
        ];

        if ($errorCode && in_array(strtoupper($errorCode), $invalidCodes, true)) {
            // INVALID_ARGUMENT can be payload issues; only treat as bad token when message mentions token
            if (strtoupper($errorCode) === 'INVALID_ARGUMENT') {
                $msg = is_string($errorMessage) ? strtolower($errorMessage) : '';

                return str_contains($msg, 'token') || str_contains($msg, 'registration');
            }

            return true;
        }

        $msg = is_string($errorMessage) ? strtolower($errorMessage) : '';

        return str_contains($msg, 'unregistered')
            || str_contains($msg, 'not a valid fcm registration token')
            || str_contains($msg, 'requested entity was not found');
    }

    private function getAccessToken(): ?string
    {
        $cached = Cache::get(self::ACCESS_TOKEN_CACHE_KEY);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $credentials = $this->loadCredentials();
        if (!$credentials) {
            return null;
        }

        $jwt = $this->createServiceAccountJwt($credentials);
        if (!$jwt) {
            return null;
        }

        $response = Http::asForm()->post(self::OAUTH_TOKEN_URL, [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if (!$response->successful()) {
            Log::error('FCM OAuth token request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $accessToken = $response->json('access_token');
        $expiresIn = (int) ($response->json('expires_in') ?? 3600);

        if (!is_string($accessToken) || $accessToken === '') {
            return null;
        }

        // Refresh slightly before expiry
        Cache::put(self::ACCESS_TOKEN_CACHE_KEY, $accessToken, max(60, $expiresIn - 60));

        return $accessToken;
    }

    private function loadCredentials(): ?array
    {
        $path = $this->resolveCredentialsPath(config('services.fcm.credentials'));
        if (!$path || !is_readable($path)) {
            Log::warning('FCM credentials file not readable.', ['path' => config('services.fcm.credentials')]);

            return null;
        }

        $json = json_decode(file_get_contents($path), true);
        if (!is_array($json) || empty($json['client_email']) || empty($json['private_key'])) {
            Log::error('FCM credentials JSON is invalid or missing required fields.');

            return null;
        }

        return $json;
    }

    private function resolveCredentialsPath(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (is_file($path)) {
            return $path;
        }

        $fromBase = base_path($path);
        if (is_file($fromBase)) {
            return $fromBase;
        }

        $fromStorage = storage_path($path);
        if (is_file($fromStorage)) {
            return $fromStorage;
        }

        return null;
    }

    private function createServiceAccountJwt(array $credentials): ?string
    {
        try {
            $now = time();
            $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $payload = $this->base64UrlEncode(json_encode([
                'iss' => $credentials['client_email'],
                'scope' => self::FCM_SCOPE,
                'aud' => self::OAUTH_TOKEN_URL,
                'iat' => $now,
                'exp' => $now + 3600,
            ]));

            $unsigned = $header . '.' . $payload;
            $privateKey = openssl_pkey_get_private($credentials['private_key']);
            if ($privateKey === false) {
                Log::error('FCM: unable to parse service account private key.');

                return null;
            }

            $signature = '';
            $ok = openssl_sign($unsigned, $signature, $privateKey, OPENSSL_ALGO_SHA256);
            if (!$ok) {
                Log::error('FCM: openssl_sign failed.');

                return null;
            }

            return $unsigned . '.' . $this->base64UrlEncode($signature);
        } catch (Throwable $th) {
            Log::error('FCM JWT creation failed: ' . $th->getMessage());

            return null;
        }
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
