<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if ($this->command->confirm('Do you want to seed permissions?')) {
            $permission_names = [
                'view_home',
                'view_cargo',
                'view_cargo_map',
                'view_cargo_search_history',
                'view_cargo_search_selected_search',
                'view_cargo_search_results',
                'view_cargo_search_results_details',
                'view_cargo_latest_cargos',
                'view_self_cargo',
                'create_cargo',
                'update_cargo',
                'delete_cargo',
                'create_cargo_search',
                'update_cargo_search',
                'delete_cargo_search',
                'view_vessel_for_charter',
                'view_vessel_for_charter_map',
                'view_vessel_for_charter_search_history',
                'view_vessel_for_charter_search_selected_search',
                'view_vessel_for_charter_search_results',
                'view_vessel_for_charter_search_results_details',
                'view_vessel_for_charter_latest_cargos',
                'view_self_vessel_for_charter',
                'create_vessel_for_charter',
                'update_vessel_for_charter',
                'delete_vessel_for_charter',
                'create_vessel_for_charter_search',
                'update_vessel_for_charter_search',
                'delete_vessel_for_charter_search',
                'view_vessel_for_sale',
                'view_vessel_for_sale_map',
                'view_vessel_for_sale_search_history',
                'view_vessel_for_sale_search_selected_search',
                'view_vessel_for_sale_search_results',
                'view_vessel_for_sale_search_results_details',
                'view_vessel_for_sale_latest_cargos',
                'view_self_vessel_for_sale',
                'create_vessel_for_sale',
                'update_vessel_for_sale',
                'delete_vessel_for_sale',
                'create_vessel_for_sale_search',
                'update_vessel_for_sale_search',
                'delete_vessel_for_sale_search',
                'view_messenger',
                'search_chat',
                'send_message',
                'receive_message',
                'delete_message',
                'view_directory',
                'view_directory_details',
                'search_directory',
                'view_tools',
                'view_tools_weather',
                'view_events',
                'view_events_details',
                'view_profile',
                'update_profile',
                'view_company',
                'update_company',
                'view_subscription',
                'update_subscription',
                'cancel_subscription',
                'view_billing',
                'view_payment_methods',
                'update_payment_methods',
                'view_advertise_with_us',
                'view_job_portal',
                'view_contact_us',
                'view_privacy_policy',
                'view_terms_and_conditions',
                'test_sync_current_role',
                'request_company_verification',
                'search_user',
                'view_vessel_types',
                'view_regions',
                'view_countries',
                'view_ports',
                'request_early_access',
                'validate_password_reset_token',
                'validate_new_email',
                'send_contactus_message',
                'create_events',
                'update_events',
                'delete_events',
                'create_company',
                'update_documents',
                'search_company',
                'attach_company',
                'approve_join_request',
                'reject_join_request',
                'cancel_join_request',
                'view_all_requests',
                'verify_otp',
                'update_profile_image',
                'update_password',
                'create_company_ratings',
                'update_company_ratings',
                'delete_company_ratings',
                'view_company_members',
                'view_company_cargos',
                'view_company_charters',
                'view_company_sales',
                'view_company_ratings',
                'view_notifications',
                'read_notifications',
                'delete_notifications',
                'view_company_portal',
                'email_cargo_searches',
                'download_cargo_searches',
                'email_vessel_for_charter_searches',
                'download_vessel_for_charter_searches',
                'email_vessel_for_sale_searches',
                'download_vessel_for_sale_searches',
                'update_company_profile_image',
                'view_tools_ais',
                'view_rss',
                'view_mailing_list',
                'create_mailing_list',
                'update_mailing_list',
                'delete_mailing_list',
                'view_favorite_entries',
                'add_favorite_entries',
                'update_favorite_entries',
                'delete_favorite_entries',
                'share_mailing_list',
            ];

            $timestamp = now();
            $insertedCount = 0;

            foreach ($permission_names as $name) {
                // Check if permission already exists
                $exists = DB::table('permissions')->where('name', $name)->exists();

                if (!$exists) {
                    DB::table('permissions')->insert([
                        'id' => Str::uuid(),
                        'name' => $name,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);
                    $insertedCount++;
                    $this->command->info("Permission '{$name}' inserted.");
                } else {
                    $this->command->warn("Permission '{$name}' already exists. Skipping.");
                }
            }

            if ($insertedCount > 0) {
                $this->command->info("Seeding completed. {$insertedCount} new permissions added.");
            } else {
                $this->command->warn("No new permissions added. All permissions already exist.");
            }
        }
    }
}
