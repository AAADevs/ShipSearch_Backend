<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendEmailRemindersCommand extends Command
{
    protected $signature = 'emails:send-reminders';

    protected $description = 'Send complete-profile and company-verification reminder emails';

    public function handle(): int
    {
        $frontend = rtrim(env('FRONTEND_URL', 'https://www.shipsearch.com'), '/');
        $sent = 0;

        try {
            // Send on day 3, 7, and 14 after signup only (avoid daily spam)
            $profileUsers = User::query()
                ->where('is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('company_id')
                        ->orWhere('is_company_verified', 0);
                })
                ->where(function ($q) {
                    foreach ([3, 7, 14] as $day) {
                        $q->orWhereDate('created_at', now()->subDays($day)->toDateString());
                    }
                })
                ->limit(200)
                ->get();

            foreach ($profileUsers as $user) {
                Helper::dispatchMailingJob([
                    'username' => $user->name,
                    'useremail' => $user->email,
                    'url' => $frontend . '/profile',
                ], 'CompleteProfileAndVerifyCompany');
                $sent++;
            }

            $companies = Company::query()
                ->where('pending_verification', 1)
                ->whereIn('verification_status', [1, 2])
                ->whereNotNull('admin_id')
                ->limit(200)
                ->get();

            foreach ($companies as $company) {
                $admin = User::find($company->admin_id);
                if (!$admin?->email) {
                    continue;
                }
                Helper::dispatchMailingJob([
                    'username' => $admin->name,
                    'useremail' => $admin->email,
                    'url' => $frontend . '/profile/company-admin-portal',
                ], 'CompanyVerificationReminder');
                $sent++;
            }

            $this->info("Queued {$sent} reminder emails.");
            Log::info("emails:send-reminders queued {$sent} emails at " . now());
            return self::SUCCESS;
        } catch (Throwable $th) {
            Log::error('emails:send-reminders failed: ' . $th->getMessage());
            $this->error($th->getMessage());
            return self::FAILURE;
        }
    }
}
