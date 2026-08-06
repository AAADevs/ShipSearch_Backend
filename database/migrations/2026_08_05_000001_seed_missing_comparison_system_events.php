<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $modifier = DB::table('system_events')->value('modified_by')
            ?? '9db918a8-4a84-4ec0-8e55-844cb78fad6a';

        $events = [
            ['Initial Registration Invitation', 'InitialRegistrationInvitation', '[USERNAME],[USEREMAIL],[URL]', '35'],
            ['Exported Search Results CSV Received', 'ExportedSearchResultsCsvReceived', '[USERNAME],[USEREMAIL],[URL]', '36'],
            ['Complete Profile And Verify Company', 'CompleteProfileAndVerifyCompany', '[USERNAME],[USEREMAIL],[URL]', '37'],
            ['Plan Upgrade Request Received', 'PlanUpgradeRequestReceived', '[USERNAME],[USEREMAIL],[PLANNAME]', '38'],
            ['Plan Downgrade Request Received', 'PlanDowngradeRequestReceived', '[USERNAME],[USEREMAIL],[PLANNAME]', '39'],
            ['Plan Upgraded Successfully', 'PlanUpgradedSuccessfully', '[USERNAME],[USEREMAIL],[PLANNAME],[URL]', '40'],
            ['Plan Downgraded Successfully', 'PlanDowngradedSuccessfully', '[USERNAME],[USEREMAIL],[PLANNAME],[URL]', '41'],
            ['Software Updates', 'SoftwareUpdates', '[USERNAME],[USEREMAIL],[URL]', '42'],
            ['User Registration Verification Through Company Email', 'UserRegistrationVerificationThroughCompanyEmail', '[USERNAME],[USEREMAIL],[URL]', '43'],
            ['Membership Renewal Reminder', 'MembershipRenewalReminder', '[USERNAME],[USEREMAIL],[PLANNAME],[URL]', '44'],
            ['Membership Initial Email With Contract', 'MembershipInitialEmailWithContract', '[USERNAME],[USEREMAIL],[PLANNAME],[URL]', '45'],
            ['Monthly Membership Payment Due', 'MonthlyMembershipPaymentDue', '[USERNAME],[USEREMAIL],[PLANNAME],[URL]', '46'],
            ['Monthly Membership Payment Received', 'MonthlyMembershipPaymentReceived', '[USERNAME],[USEREMAIL],[PLANNAME]', '47'],
            ['Company Verification Reminder', 'CompanyVerificationReminder', '[USERNAME],[USEREMAIL],[URL]', '48'],
        ];

        foreach ($events as [$name, $tag, $provides, $emailIds]) {
            $payload = [
                'name' => $name,
                'tag' => $tag,
                'description' => 'Seeded from Shipsearch Emails Comparison.pdf missing list.',
                'provides' => $provides,
                'email_ids' => $emailIds,
                'type' => 'WEB',
                'status' => 1,
                'updated_at' => $now,
            ];

            $existing = DB::table('system_events')->where('tag', $tag)->first();
            if ($existing) {
                DB::table('system_events')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('system_events')->insert(array_merge($payload, [
                    'modified_by' => $modifier,
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        DB::table('system_events')->whereIn('tag', [
            'InitialRegistrationInvitation',
            'ExportedSearchResultsCsvReceived',
            'CompleteProfileAndVerifyCompany',
            'PlanUpgradeRequestReceived',
            'PlanDowngradeRequestReceived',
            'PlanUpgradedSuccessfully',
            'PlanDowngradedSuccessfully',
            'SoftwareUpdates',
            'UserRegistrationVerificationThroughCompanyEmail',
            'MembershipRenewalReminder',
            'MembershipInitialEmailWithContract',
            'MonthlyMembershipPaymentDue',
            'MonthlyMembershipPaymentReceived',
            'CompanyVerificationReminder',
        ])->delete();
    }
};
