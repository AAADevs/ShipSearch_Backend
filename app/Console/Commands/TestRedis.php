<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class TestRedis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'redis:subscribe {channel}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Subscribe to a Redis channel';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $channel = $this->argument('channel');
        // ini_set("default_socket_timeout", -1);
        Redis::subscribe(['shipsearch:test-channel1'], function ($message) use ($channel) {
            echo "Channel: shipsearch:test-channel1, Message\n";
            // Helper::handleRedisMessages($message);
        });
    }
}
