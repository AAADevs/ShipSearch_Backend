<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebSocketClient
{
    // Function to encode a message according to the WebSocket protocol with masking
    public static function encodeWebSocketMessage($message)
    {
        $length = strlen($message);
        $header = chr(0x81); // Text frame (FIN + Opcode)

        // Masking key (4 random bytes)
        $maskingKey = random_bytes(4);

        // Payload length
        if ($length <= 125) {
            $header .= chr($length | 0x80); // Set the mask bit
        } elseif ($length <= 65535) {
            $header .= chr(126 | 0x80) . pack('n', $length);
        } else {
            $header .= chr(127 | 0x80) . pack('J', $length);
        }

        // Add the masking key to the header
        $header .= $maskingKey;

        // Mask the payload
        $maskedMessage = '';
        for ($i = 0; $i < $length; $i++) {
            $maskedMessage .= $message[$i] ^ $maskingKey[$i % 4];
        }

        return $header . $maskedMessage;
    }

    public static function sendRatchetMessage($payload = [])
    {
        try {
            // Validate environment variables
            if (!env('RATCHET_HOST') || !env('RATCHET_PORT') || !env('RATCHET_SECRET') || !env('RATCHET_PROTOCOL') || !env('RATCHET_SCHEME')) {
                throw new Exception("WebSocket server configuration is missing.");
            }

            $host = env('RATCHET_HOST');
            $port = env('RATCHET_PORT');
            $secret = env('RATCHET_SECRET');
            $protocol = env('RATCHET_PROTOCOL');
            $scheme = env('RATCHET_SCHEME');

            // Connect to the WebSocket server with timeouts
            $context = stream_context_create([
                'socket' => [
                    'so_sndtimeo' => 30, // Send timeout (5 seconds)
                    'so_rcvtimeo' => 30, // Receive timeout (5 seconds)
                ],
                'ssl' => [
                    'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT,
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $socket = stream_socket_client("{$protocol}://{$host}:{$port}", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $context);
            if (!$socket) {
                throw new Exception("Failed to connect: $errstr ($errno)");
            }

            // Perform the WebSocket handshake
            $headers = "GET /{$scheme}/?secret={$secret} HTTP/1.1\r\n"
                . "Host: {$host}:{$port}\r\n"
                . "Upgrade: websocket\r\n"
                . "Connection: Upgrade\r\n"
                . "Sec-WebSocket-Key: " . base64_encode(random_bytes(16)) . "\r\n"
                . "Sec-WebSocket-Version: 13\r\n"
                . "\r\n";

            fwrite($socket, $headers);
            $response = fread($socket, 1500);

            if (strpos($response, '101 Switching Protocols') === false) {
                throw new Exception("WebSocket handshake failed: $response");
            }

            // Encode the payload as JSON (or any other format)
            $message = json_encode($payload);

            // Send a WebSocket message
            $encodedMessage = self::encodeWebSocketMessage($message);
            fwrite($socket, $encodedMessage);
            fflush($socket);

            // Read the response from the server (if any)
            // $response = fread($socket, 1500);
            // echo "Received: $response\n";

            // Close the connection
            fclose($socket);

            return true;
        } catch (Throwable $th) {
            // Log the error or handle it as needed
            Log::error("WebSocket error: " . $th->getMessage());
            return false;
        }
    }
}
