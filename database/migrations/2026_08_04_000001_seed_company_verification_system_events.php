<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Register company verification system_events so admin can dispatch mailer jobs.
     */
    public function up(): void
    {
        $now = now();
        $modifier = DB::table('system_events')->value('modified_by')
            ?? '9db918a8-4a84-4ec0-8e55-844cb78fad6a';

        $events = [
            [
                'name' => 'Company Verified',
                'tag' => 'CompanyVerified',
                'description' => 'Triggered when admin approves a company verification request.',
                'provides' => '[USERNAME],[USEREMAIL],[URL]',
                'email_ids' => '31',
                'type' => 'WEB',
                'status' => 1,
            ],
            [
                'name' => 'Company Registration Declined',
                'tag' => 'CompanyRegistrationDeclined',
                'description' => 'Triggered when admin declines a company verification request.',
                'provides' => '[USERNAME],[USEREMAIL],[URL]',
                'email_ids' => '32',
                'type' => 'WEB',
                'status' => 1,
            ],
            [
                'name' => 'Company Documents Required',
                'tag' => 'CompanyDocumentsRequired',
                'description' => 'Triggered when admin requests additional company documents.',
                'provides' => '[USERNAME],[USEREMAIL],[URL]',
                'email_ids' => '33',
                'type' => 'WEB',
                'status' => 1,
            ],
        ];

        foreach ($events as $event) {
            $existing = DB::table('system_events')->where('tag', $event['tag'])->first();
            if ($existing) {
                DB::table('system_events')->where('id', $existing->id)->update([
                    'name' => $event['name'],
                    'description' => $event['description'],
                    'provides' => $event['provides'],
                    'email_ids' => $event['email_ids'],
                    'type' => $event['type'],
                    'status' => $event['status'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('system_events')->insert(array_merge($event, [
                    'modified_by' => $modifier,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        DB::table('system_events')->whereIn('tag', [
            'CompanyVerified',
            'CompanyRegistrationDeclined',
            'CompanyDocumentsRequired',
        ])->delete();
    }
};
