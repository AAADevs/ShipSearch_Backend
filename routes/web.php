<?php

use App\Events\CargoAddedEvent;
use App\Events\RejectCompanyRequestEvent;
use App\Helpers\Helper;
use App\Helpers\WebSocketClient;
use App\Http\Controllers\CargoSearchEntriesController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CompanyAdminController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CustomValidationController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\EarlyAccessController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FavouriteEntryController;
use App\Http\Controllers\MailingListController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SalesPurchaseController;
use App\Http\Controllers\SalesPurchaseSearchEntriesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\v1\AnalyticsController;
use App\Http\Controllers\v1\CargoController;
use App\Http\Controllers\v1\MatchController;
use App\Http\Controllers\v1\ToolsController;
use App\Http\Controllers\v1\VesselCharterController;
use App\Http\Controllers\VesselCharterSearchEntriesController;
use App\Http\Controllers\VesselsController;
use App\Http\Middleware\CompanyAdminMiddleware;
use App\Http\Middleware\GuestSessionMiddleware;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\StripeMiddleware;
use App\Http\Middleware\UserActivityMiddleware;
use App\Http\Resources\UserResource;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\CargoSearchEntries;
use App\Models\Company;
use App\Models\ProductHasRole;
use App\Models\Role;
use App\Models\SalesPurchaseSearchEntries;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\Subscription;
use App\Models\User;
use App\Models\VesselCharterSearchEntries;
use Carbon\Carbon;
use Ichtrojan\Otp\Otp;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;

Route::get('/', function () {
    return Helper::apiResponse(true, 'Up & running... :)', null, 200);
});

Route::get('/refresh_role', function () {
    $user = auth()->user();
    if (empty($user)) return 'You must log in.';
    if ($user->roles()->count()) return 'You already have a role.';

    $user_subscription = $user->subscriptions()->first();
    if (empty($user_subscription)) return 'You do not have a subscription.';

    $user_subscription_product_id = $user_subscription->items()->first()->stripe_product;
    if (empty($user_subscription_product_id)) return 'Unable to detect product.';

    $product = Subscription::where('stripe_id', $user_subscription_product_id)->first();
    if (empty($product)) return 'Product not found.';
    $product_name = $product->name;

    $sub_to_roles = [
        'Silver' => 'beginner_role',
        'Gold' => 'intermediate_role',
        'Captain' => 'advance_role',
    ];
    if (!array_key_exists($product_name, $sub_to_roles)) return 'Invalid product.';

    $role = Role::where('name', $sub_to_roles[$product_name])->first();
    if (empty($role)) return 'Role not found.';

    $user->roles()->sync($role);
    return 'Role attached!';
});

// webhooks
Route::middleware(['web'])
    ->group(function () {
        // Events - Webhook
        Route::group(['prefix' => 'events/webhook'], function () {
            Route::post('images', [EventController::class, 'webhookImageHandler'])
                ->withoutMiddleware([VerifyCsrfToken::class]);
            Route::delete('images', [EventController::class, 'webhookDeleteImage'])
                ->withoutMiddleware([VerifyCsrfToken::class]);
        });
        // Users - Webhook
        Route::group(['prefix' => 'users/webhook'], function () {
            Route::post('emails-by-sub', [UserController::class, 'getUserEmailsBasedOnSubscriptions'])
                ->withoutMiddleware([VerifyCsrfToken::class]);
            Route::post('emails-by-country', [UserController::class, 'getUsersByCountries'])
                ->withoutMiddleware([VerifyCsrfToken::class]);
            Route::post('emails-by-business', [UserController::class, 'getUsersByBusinessTypes'])
                ->withoutMiddleware([VerifyCsrfToken::class]);
        });
    });

Route::group(['prefix' => 'v1', 'middleware' => ['web', PermissionMiddleware::class, GuestSessionMiddleware::class]], function () {
    // verify email mobile OTP
    Route::post('/verify-email', [UserController::class, 'verifyEmailOtp'])->name('name.PERMISSION.verify_otp');

    /**
     * 
     * 
     * 
     * Authenticated user routes
     * 
     * 
     * 
     */

    Route::group(['middleware' => ['auth:sanctum', UserActivityMiddleware::class, StripeMiddleware::class]], function () {

        // user
        Route::group(['prefix' => 'user'], function () {
            Route::get('/', [UserController::class, 'index'])->name('name.PERMISSION.view_profile');
            Route::post('/', [UserController::class, 'update'])->name('name.PERMISSION.update_profile');
            Route::post('/update-contact', [UserController::class, 'update_contact_details'])->name('name.PERMISSION.update_profile.r2');
            Route::post('/update-profile-image', [UserController::class, 'updateCurrentProfileImage'])->name('name.PERMISSION.update_profile_image');
            Route::post('/update-credentials', [UserController::class, 'updateCredentials'])->name('name.PERMISSION.update_password');
        });

        // Email Verified Group
        Route::middleware(['verified'])->group(function () {
            // Company
            Route::group(['prefix' => 'company'], function () {
                Route::get('/', [CompanyController::class, 'index'])->name('name.PERMISSION.view_company');
                Route::match(['GET', 'POST'], 'search', [CompanyController::class, 'search'])->name('name.PERMISSION.search_company');
                // Route::post('verify', [CompanyController::class, 'request_verification'])->name('name.PERMISSION.request_company_verification');
                Route::post('store', [CompanyController::class, 'store'])->name('name.PERMISSION.create_company');
                Route::post('cancel-create-request', [CompanyController::class, 'cancelCreateRequest'])->name('name.PERMISSION.create_company.r2');
                Route::post('attach', [CompanyController::class, 'attach'])->name('name.PERMISSION.attach_company');
                Route::post('update-documents', [CompanyController::class, 'updateDocs'])->name('name.PERMISSION.update_documents');
                Route::get('requests', [CompanyController::class, 'get_all_requests'])->name('name.PERMISSION.view_all_requests');
                Route::post('approve-new-request', [CompanyController::class, 'approve_join_request'])->name('name.PERMISSION.approve_join_request');
                Route::post('reject-new-request', [CompanyController::class, 'reject_join_request'])->name('name.PERMISSION.reject_join_request');
                Route::post('cancel-new-request', [CompanyController::class, 'cancel_join_request'])->name('name.PERMISSION.cancel_join_request');
                Route::post('give-ratings', [CompanyController::class, 'create_company_ratings'])->name('name.PERMISSION.create_company_ratings');
                Route::post('update-ratings', [CompanyController::class, 'update_company_ratings'])->name('name.PERMISSION.update_company_ratings');
                Route::post('delete-ratings', [CompanyController::class, 'delete_company_ratings'])->name('name.PERMISSION.delete_company_ratings');
            });
            // Cargo
            Route::group(['prefix' => 'cargo'], function () {
                Route::get('/', [CargoController::class, 'index'])->name('name.PERMISSION.view_self_cargo');
                Route::post('store', [CargoController::class, 'store'])->name('name.PERMISSION.create_cargo');
                Route::post('update', [CargoController::class, 'update'])->name('name.PERMISSION.update_cargo');
                Route::post('delete', [CargoController::class, 'destroy'])->name('name.PERMISSION.delete_cargo');
            });
            // Matching
            Route::group(['prefix' => 'match'], function () {
                Route::post('cargo/vessels', [MatchController::class, 'vesselsForCargo'])->name('name.PERMISSION.view_cargo');
                Route::post('vessel/cargos', [MatchController::class, 'cargosForVessel'])->name('name.PERMISSION.view_vessel_for_charter');
            });
            // Maritime calculator tools (offline math — VoyageEstimates.xls aligned)
            Route::group(['prefix' => 'tools'], function () {
                Route::post('calc/voyage-duration', [ToolsController::class, 'voyageDuration'])->name('name.PERMISSION.view_tools_ais');
                Route::post('calc/bunker', [ToolsController::class, 'bunker'])->name('name.PERMISSION.view_tools_ais.r2');
                Route::post('calc/freight', [ToolsController::class, 'freight'])->name('name.PERMISSION.view_tools_ais.r3');
                Route::post('calc/commission', [ToolsController::class, 'commission'])->name('name.PERMISSION.view_tools_ais.r4');
                Route::post('calc/hire', [ToolsController::class, 'hire'])->name('name.PERMISSION.view_tools_ais.r5');
                Route::post('calc/profit', [ToolsController::class, 'profit'])->name('name.PERMISSION.view_tools_ais.r6');
                Route::post('calc/co2', [ToolsController::class, 'co2'])->name('name.PERMISSION.view_tools_ais.r7');
                Route::post('calc/tce', [ToolsController::class, 'tce'])->name('name.PERMISSION.view_tools_ais.r8');
                Route::post('calc/units', [ToolsController::class, 'units'])->name('name.PERMISSION.view_tools_ais.r9');
                Route::post('voyage-estimate', [ToolsController::class, 'voyageEstimate'])->name('name.PERMISSION.view_tools_ais.r10');
                Route::get('voyage-estimate/demo', [ToolsController::class, 'voyageEstimateDemo'])->name('name.PERMISSION.view_tools_ais.r11');
                Route::post('scenario', [ToolsController::class, 'scenario'])->name('name.PERMISSION.view_tools_ais.r12');
                Route::post('laytime', [ToolsController::class, 'laytime'])->name('name.PERMISSION.view_tools_ais.r13');
                Route::get('laytime/demo', [ToolsController::class, 'laytimeDemo'])->name('name.PERMISSION.view_tools_ais.r14');
                Route::post('demurrage', [ToolsController::class, 'demurrage'])->name('name.PERMISSION.view_tools_ais.r15');
            });
            // Vessel & Charter
            Route::group(['prefix' => 'vesselcharter'], function () {
                Route::get('/', [VesselCharterController::class, 'index'])->name('name.PERMISSION.view_self_vessel_for_charter');
                Route::post('store', [VesselCharterController::class, 'store'])->name('name.PERMISSION.create_vessel_for_charter');
                Route::post('update', [VesselCharterController::class, 'update'])->name('name.PERMISSION.update_vessel_for_charter');
                Route::post('delete', [VesselCharterController::class, 'destroy'])->name('name.PERMISSION.delete_vessel_for_charter');
                Route::post('delete/image', [VesselCharterController::class, 'delete_image'])->name('name.PERMISSION.delete_vessel_for_charter.r2');
            });
            // Sales & Purchase
            Route::group(['prefix' => 'salespurchase'], function () {
                Route::get('/', [SalesPurchaseController::class, 'index'])->name('name.PERMISSION.view_self_vessel_for_sale');
                Route::post('store', [SalesPurchaseController::class, 'store'])->name('name.PERMISSION.create_vessel_for_sale');
                Route::post('update', [SalesPurchaseController::class, 'update'])->name('name.PERMISSION.update_vessel_for_sale');
                Route::post('delete', [SalesPurchaseController::class, 'destroy'])->name('name.PERMISSION.delete_vessel_for_sale');
                Route::post('delete/image', [SalesPurchaseController::class, 'delete_image'])->name('name.PERMISSION.delete_vessel_for_sale.r2');
            });
            // Auto Fill
            Route::group(['prefix' => 'favourite'], function () {
                Route::post('/', [FavouriteEntryController::class, 'index'])->name('name.PERMISSION.view_favorite_entries');
                Route::post('/store', [FavouriteEntryController::class, 'store'])->name('name.PERMISSION.add_favorite_entries');
                Route::post('/update', [FavouriteEntryController::class, 'update'])->name('name.PERMISSION.update_favorite_entries');
                Route::post('/delete', [FavouriteEntryController::class, 'destroy'])->name('name.PERMISSION.delete_favorite_entries');
            });
            // Search
            Route::group(['prefix' => 'search'], function () {
                // User
                Route::group(['prefix' => 'user'], function () {
                    Route::post('/', [UserController::class, 'search'])->name('name.PERMISSION.search_user');
                });
                // chat
                Route::group(['prefix' => 'chat'], function () {
                    Route::post('/', [ChatController::class, 'search'])->name('name.PERMISSION.search_chat');
                    Route::post('item', [ChatController::class, 'getItemDetails'])->name('name.PERMISSION.search_chat.r2');
                });
            });
            // messenger
            Route::group(['prefix' => 'messenger'], function () {
                Route::post('chats', [ChatController::class, 'chats'])->name('name.PERMISSION.search_chat.r3');
                Route::post('chats/{UUID}', [ChatController::class, 'getChat'])->name('name.PERMISSION.search_chat.r4');
                Route::post('tabs/{UUID}', [ChatController::class, 'getTab'])->name('name.PERMISSION.search_chat.r5');
                Route::post('item/chat', [ChatController::class, 'getOrCreateChatByItem'])->name('name.PERMISSION.search_chat.r6');
            });
            // Vessel Types
            Route::group(['prefix' => 'vessels'], function () {
                Route::get('/', [VesselsController::class, 'index'])->name('name.PERMISSION.view_vessel_types');
            });
            // Company Admin
            Route::group(['prefix' => 'admin', 'middleware' => [CompanyAdminMiddleware::class]], function () {
                Route::get('/', [CompanyAdminController::class, 'index'])->name('name.PERMISSION.view_company_portal');
                Route::get('/members', [CompanyAdminController::class, 'members'])->name('name.PERMISSION.view_company_members');
                Route::get('/cargos', [CompanyAdminController::class, 'cargos'])->name('name.PERMISSION.view_company_cargos');
                Route::get('/charters', [CompanyAdminController::class, 'charters'])->name('name.PERMISSION.view_company_charters');
                Route::get('/sales', [CompanyAdminController::class, 'sales'])->name('name.PERMISSION.view_company_sales');
                Route::get('/ratings', [CompanyAdminController::class, 'ratings'])->name('name.PERMISSION.view_company_ratings');
                Route::post('/update-company-profile-image', [CompanyAdminController::class, 'updateCompanyProfileImage'])->name('name.PERMISSION.update_company_profile_image');
            });
            // Notification
            Route::group(['prefix' => 'notifications'], function () {
                Route::get('/', [NotificationsController::class, 'index'])->name('name.PERMISSION.view_notifications');
                Route::post('/read', [NotificationsController::class, 'update'])->name('name.PERMISSION.read_notifications');
                Route::post('/read-all', [NotificationsController::class, 'update_all'])->name('name.PERMISSION.read_notifications.r2');
                Route::post('/delete', [NotificationsController::class, 'destroy'])->name('name.PERMISSION.delete_notifications');
                Route::post('/fcm-token', [NotificationsController::class, 'registerFcmToken'])->name('name.PERMISSION.ignore');
                Route::delete('/fcm-token', [NotificationsController::class, 'unregisterFcmToken'])->name('name.PERMISSION.ignore.r2');
            });
            // Mailing list
            Route::group(['prefix' => 'mailing'], function () {
                Route::post('/', [MailingListController::class, 'index'])->name('name.PERMISSION.view_mailing_list');
                Route::post('/store', [MailingListController::class, 'store'])->name('name.PERMISSION.create_mailing_list');
                Route::post('/update', [MailingListController::class, 'update'])->name('name.PERMISSION.update_mailing_list');
                Route::post('/delete', [MailingListController::class, 'destroy'])->name('name.PERMISSION.delete_mailing_list');
                Route::post('/share', [MailingListController::class, 'share'])->middleware('throttle:10,1')->name('name.PERMISSION.share_mailing_list');
            });
            // Events
            Route::group(['prefix' => 'events'], function () {
                Route::post('/store', [EventController::class, 'store'])->name('name.PERMISSION.create_events');
                Route::post('/update', [EventController::class, 'update'])->name('name.PERMISSION.update_events');
                Route::post('/delete', [EventController::class, 'destroy'])->name('name.PERMISSION.delete_events');
                Route::get('/upcoming', [EventController::class, 'upcoming'])->name('name.PERMISSION.view_events_details');
                Route::get('/past', [EventController::class, 'past'])->name('name.PERMISSION.view_events_details.r2');
                Route::post('/delete-image', [EventController::class, 'delete_image'])->name('name.PERMISSION.update_events.r2');
            });
            // Exports
            Route::group(['prefix' => 'export'], function () {
                Route::post('/cargo', [CargoController::class, 'export'])->name('name.PERMISSION.export_cargo');
                Route::post('/charter', [VesselCharterController::class, 'export'])->name('name.PERMISSION.export_charter');
                Route::post('/vessel-for-sale', [SalesPurchaseController::class, 'export'])->name('name.PERMISSION.export_vessel_for_sale');
            });
        });
    });

    /**
     * 
     * 
     * 
     * Guest user routes
     * 
     * 
     * 
     */

    // Region
    Route::group(['prefix' => 'regions'], function () {
        Route::get('/', [RegionController::class, 'index'])->name('name.PERMISSION.view_regions');
    });
    // Country
    Route::group(['prefix' => 'countries'], function () {
        Route::get('/', [CountryController::class, 'index'])->name('name.PERMISSION.view_countries');
    });
    // Port
    Route::group(['prefix' => 'ports'], function () {
        Route::get('/', [PortController::class, 'index'])->name('name.PERMISSION.view_ports');
    });
    // Search
    Route::group(['prefix' => 'search'], function () {
        // Cargo 
        Route::group(['prefix' => 'cargo'], function () {
            Route::post('/', [CargoSearchEntriesController::class, 'store'])->name('name.PERMISSION.create_cargo_search');
            Route::post('/searches', [CargoSearchEntriesController::class, 'index'])->name('name.PERMISSION.view_cargo_search_history');
            Route::post('/searches/results', [CargoSearchEntriesController::class, 'results'])->name('name.PERMISSION.view_cargo_search_results');
            Route::post('/searches/delete', [CargoSearchEntriesController::class, 'destroy'])->name('name.PERMISSION.delete_cargo_search');
            Route::post('/searches/update', [CargoSearchEntriesController::class, 'update'])->name('name.PERMISSION.update_cargo_search');
            Route::post('/searches/message', [CargoSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum')->name('name.PERMISSION.send_message');
            Route::post('/searches/export', [CargoSearchEntriesController::class, 'export'])->middleware('auth:sanctum')->name('name.PERMISSION.view_cargo_search_results.r2');
        });
        // Vessel Charter 
        Route::group(['prefix' => 'vesselcharter'], function () {
            Route::post('/', [VesselCharterSearchEntriesController::class, 'store'])->name('name.PERMISSION.create_vessel_for_charter_search');
            Route::post('/searches', [VesselCharterSearchEntriesController::class, 'index'])->name('name.PERMISSION.view_vessel_for_charter_search_history');
            Route::post('/searches/results', [VesselCharterSearchEntriesController::class, 'results'])->name('name.PERMISSION.view_vessel_for_charter_search_results');
            Route::post('/searches/delete', [VesselCharterSearchEntriesController::class, 'destroy'])->name('name.PERMISSION.delete_vessel_for_charter_search');
            Route::post('/searches/update', [VesselCharterSearchEntriesController::class, 'update'])->name('name.PERMISSION.update_vessel_for_charter_search');
            Route::post('/searches/message', [VesselCharterSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum')->name('name.PERMISSION.send_message.r2');
            Route::post('/searches/export', [VesselCharterSearchEntriesController::class, 'export'])->middleware('auth:sanctum')->name('name.PERMISSION.view_vessel_for_charter_search_results.r2');
        });
        // Sales Purchase 
        Route::group(['prefix' => 'salespurchase'], function () {
            Route::post('/', [SalesPurchaseSearchEntriesController::class, 'store'])->name('name.PERMISSION.create_vessel_for_sale_search');
            Route::post('/searches', [SalesPurchaseSearchEntriesController::class, 'index'])->name('name.PERMISSION.view_vessel_for_sale_search_history');
            Route::post('/searches/results', [SalesPurchaseSearchEntriesController::class, 'results'])->name('name.PERMISSION.view_vessel_for_sale_search_results');
            Route::post('/searches/delete', [SalesPurchaseSearchEntriesController::class, 'destroy'])->name('name.PERMISSION.delete_vessel_for_sale_search');
            Route::post('/searches/update', [SalesPurchaseSearchEntriesController::class, 'update'])->name('name.PERMISSION.update_vessel_for_sale_search');
            Route::post('/searches/message', [SalesPurchaseSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum')->name('name.PERMISSION.send_message.r3');
            Route::post('/searches/export', [SalesPurchaseSearchEntriesController::class, 'export'])->middleware('auth:sanctum')->name('name.PERMISSION.view_vessel_for_sale_search_results.r2');
        });
    });
    Route::group(['prefix' => 'early', 'middleware' => 'throttle:5,1'], function () {
        Route::post('/access', [EarlyAccessController::class, 'store'])->name('name.PERMISSION.request_early_access');
    });
    // Directory
    Route::group(['prefix' => 'directory'], function () {
        Route::match(['GET', 'POST'], '/', [DirectoryController::class, 'index'])->name('name.PERMISSION.search_directory');
        Route::match(['GET', 'POST'], '/export', [DirectoryController::class, 'export'])->name('name.PERMISSION.search_directory.r2');
    });
    // Updates
    Route::group(['prefix' => 'updates'], function () {
        Route::get('/cargo', [CargoController::class, 'updates'])->name('name.PERMISSION.view_cargo_latest_cargos');
        Route::get('/vesselCharter', [VesselCharterController::class, 'updates'])->name('name.PERMISSION.view_vessel_for_charter_latest_cargos');
        Route::get('/salesPurchase', [SalesPurchaseController::class, 'updates'])->name('name.PERMISSION.view_vessel_for_sale_latest_cargos');
        Route::group(['prefix' => 'paginate'], function () {
            Route::post('/cargo', [CargoController::class, 'paginated_updates'])->name('name.PERMISSION.view_cargo_latest_cargos.r2');
            Route::post('/vesselCharter', [VesselCharterController::class, 'paginated_updates'])->name('name.PERMISSION.view_vessel_for_charter_latest_cargos.r2');
            Route::post('/salesPurchase', [SalesPurchaseController::class, 'paginated_updates'])->name('name.PERMISSION.view_vessel_for_sale_latest_cargos.r2');
        });
    });
    // Details (guest + authenticated) — accepts UUID or business id (CID-/VID-/SID-)
    Route::group(['prefix' => 'details'], function () {
        Route::get('/cargo/{id}', [CargoController::class, 'show'])->name('name.PERMISSION.view_cargo_latest_cargos.r3');
        Route::get('/vessel/{id}', [VesselCharterController::class, 'show'])->name('name.PERMISSION.view_vessel_for_charter_latest_cargos.r3');
        Route::get('/sales/{id}', [SalesPurchaseController::class, 'show'])->name('name.PERMISSION.view_vessel_for_sale_latest_cargos.r3');
    });
    // Analytics (guest + authenticated) — guests get platform only; auth users get all scopes
    Route::group(['prefix' => 'analytics'], function () {
        Route::get('/dashboard', [AnalyticsController::class, 'dashboard'])->name('name.PERMISSION.view_home');
    });
    // validation
    Route::group(['prefix' => 'validate'], function () {
        Route::post('/password-reset-token', [CustomValidationController::class, 'passwordResetTokenValidation'])->middleware('throttle:3,1')->name('name.PERMISSION.validate_password_reset_token');
        Route::post('/new-email', [CustomValidationController::class, 'check_email_for_registeration'])->name('name.PERMISSION.validate_new_email');
    });
    Route::group(['prefix' => 'contactus', 'middleware' => ['throttle:3,1']], function () {
        Route::post('/message', [ContactUsController::class, 'store'])->name('name.PERMISSION.send_contactus_message');
    });
    Route::group(['prefix' => 'events'], function () {
        Route::post('/', [EventController::class, 'index'])->name('name.PERMISSION.view_events_details.r3');
        Route::post('/paginate', [EventController::class, 'paginate'])->name('name.PERMISSION.view_events_details.r4');
    });
});

require __DIR__ . '/auth.php';
