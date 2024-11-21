<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Junges\Kafka\Contracts\ConsumerMessage;
use Junges\Kafka\Contracts\MessageConsumer;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;

class KafkaConsumer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kafka:consume';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume messages from Kafka';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Kafka::consumer()->subscribe('shipsearch-app-main-channel')
            ->withHandler(function (ConsumerMessage $message, MessageConsumer $consumer) {
                logger('Processing message:', ['payload' => $message->getBody()]);
            })
            ->build()
            ->consume();
    }
}
