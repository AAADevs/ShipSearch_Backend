<?php

namespace App\Console\Commands;

use App\Http\Controllers\CronController;
use Illuminate\Console\Command;

class VerifyCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:verify-companies';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This is a test task for verify companies.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        CronController::verify_companies();
    }
}
