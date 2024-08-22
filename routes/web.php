<?php

use App\Events\CargoAddedEvent;
use App\Helpers\Helper;
use App\Http\Controllers\CargoSearchEntriesController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CustomValidationController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\EarlyAccessController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SalesPurchaseController;
use App\Http\Controllers\SalesPurchaseSearchEntriesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\v1\CargoController;
use App\Http\Controllers\v1\VesselCharterController;
use App\Http\Controllers\VesselCharterSearchEntriesController;
use App\Http\Controllers\VesselsController;
use App\Http\Middleware\StripeMiddleware;
use App\Http\Middleware\UserActivityMiddleware;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Ichtrojan\Otp\Otp;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    // return ['Laravel' => app()->version()];
    return Helper::apiResponse(true, 'Up & running... :)', null, 200);
});

Route::group(['prefix' => 'v1'], function () {
    // verify email mobile OTP
    Route::post('/verify-email', [UserController::class, 'verifyEmailOtp']);

    /**
     * 
     * 
     * 
     * Authenticated user routes
     * 
     * 
     * 
     */

    Route::group(['middleware' => ['auth:sanctum', UserActivityMiddleware::class , StripeMiddleware::class]], function () {
        // business syncer
        Route::get('/__sync_user_businesses', function () {
            Helper::syncUserBusinessTypes();
        });
        // business syncer
        Route::get('/__sync_user_role', function () {
            try {
                if(auth()->user()->roles()->count() == 0) {
                    $role = Role::where('name' , 'user_basic')->first();
                    if(empty($role))  return 'Role not found. Please run these seeders: RoleSeeder , PermissionSeeder , PermissionRoleSeeder';
                    auth()->user()->roles()->attach($role);
                    return 'Test role assigned without subscription dependency. Check user API for permission property';
                }
                return 'You already have a role. Create a new user for reassigning';
            } catch (Throwable $th) {
                return $th->getMessage();
            }
        });
        // user
        Route::group(['prefix' => 'user'], function () {
            Route::get('/', [UserController::class, 'index']);
            Route::post('/', [UserController::class, 'update']);
        });
        // Cargo
        Route::group(['prefix' => 'cargo'], function () {
            Route::get('/', [CargoController::class, 'index']);
            Route::post('store', [CargoController::class, 'store']);
            Route::post('update', [CargoController::class, 'update']);
            Route::post('delete', [CargoController::class, 'destroy']);
        });
        Route::group(['prefix' => 'company'], function () {
            Route::post('verify', [CompanyController::class, 'request_verification']);
        });
        // Vessel & Charter
        Route::group(['prefix' => 'vesselcharter'], function () {
            Route::get('/', [VesselCharterController::class, 'index']);
            Route::post('store', [VesselCharterController::class, 'store']);
            Route::post('update', [VesselCharterController::class, 'update']);
            Route::post('delete', [VesselCharterController::class, 'destroy']);
            Route::post('delete/image', [VesselCharterController::class, 'delete_image']);
        });
        // Sales & Purchase
        Route::group(['prefix' => 'salespurchase'], function () {
            Route::get('/', [SalesPurchaseController::class, 'index']);
            Route::post('store', [SalesPurchaseController::class, 'store']);
            Route::post('update', [SalesPurchaseController::class, 'update']);
            Route::post('delete', [SalesPurchaseController::class, 'destroy']);
            Route::post('delete/image', [SalesPurchaseController::class, 'delete_image']);
        });
        // Search
        Route::group(['prefix' => 'search'], function () {
            // User
            Route::group(['prefix' => 'user'], function () {
                Route::post('/', [UserController::class, 'search']);
            });
            // User
            Route::group(['prefix' => 'chat'], function () {
                Route::post('/', [ChatController::class, 'search']);
                Route::post('item', [ChatController::class, 'getItemDetails']);
            });
        });
        Route::group(['prefix' => 'vessels'], function () {
            Route::get('/', [VesselsController::class, 'index']);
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
        Route::get('/', [RegionController::class, 'index']);
    });
    // Country
    Route::group(['prefix' => 'countries'], function () {
        Route::get('/', [CountryController::class, 'index']);
    });
    // Port
    Route::group(['prefix' => 'ports'], function () {
        Route::get('/', [PortController::class, 'index']);
    });
    // Search
    Route::group(['prefix' => 'search'], function () {
        // Cargo 
        Route::group(['prefix' => 'cargo'], function () {
            Route::post('/', [CargoSearchEntriesController::class, 'store']);
            Route::post('/searches', [CargoSearchEntriesController::class, 'index']);
            Route::post('/searches/results', [CargoSearchEntriesController::class, 'results']);
            Route::post('/searches/delete', [CargoSearchEntriesController::class, 'destroy']);
            Route::post('/searches/update', [CargoSearchEntriesController::class, 'update']);
            Route::post('/searches/message', [CargoSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum');
            Route::post('/searches/export', [CargoSearchEntriesController::class, 'export'])->middleware('auth:sanctum');
        });
        // Vessel Charter 
        Route::group(['prefix' => 'vesselcharter'], function () {
            Route::post('/', [VesselCharterSearchEntriesController::class, 'store']);
            Route::post('/searches', [VesselCharterSearchEntriesController::class, 'index']);
            Route::post('/searches/results', [VesselCharterSearchEntriesController::class, 'results']);
            Route::post('/searches/delete', [VesselCharterSearchEntriesController::class, 'destroy']);
            Route::post('/searches/update', [VesselCharterSearchEntriesController::class, 'update']);
            Route::post('/searches/message', [VesselCharterSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum');
            Route::post('/searches/export', [VesselCharterSearchEntriesController::class, 'export'])->middleware('auth:sanctum');
        });
        // Sales Purchase 
        Route::group(['prefix' => 'salespurchase'], function () {
            Route::post('/', [SalesPurchaseSearchEntriesController::class, 'store']);
            Route::post('/searches', [SalesPurchaseSearchEntriesController::class, 'index']);
            Route::post('/searches/results', [SalesPurchaseSearchEntriesController::class, 'results']);
            Route::post('/searches/delete', [SalesPurchaseSearchEntriesController::class, 'destroy']);
            Route::post('/searches/update', [SalesPurchaseSearchEntriesController::class, 'update']);
            Route::post('/searches/message', [SalesPurchaseSearchEntriesController::class, 'sendMessage'])->middleware('auth:sanctum');
            Route::post('/searches/export', [SalesPurchaseSearchEntriesController::class, 'export'])->middleware('auth:sanctum');
        });
        // Companies
        Route::group(['prefix' => 'companies'], function () {
            Route::post('/', [CompanyController::class, 'index']);
        });
    });
    Route::group(['prefix' => 'early', 'middleware' => 'throttle:5,1'], function () {
        Route::post('/access', [EarlyAccessController::class, 'store']);
    });
    // Directory
    Route::group(['prefix' => 'directory'], function () {
        Route::post('/', [DirectoryController::class, 'index']);
    });
    // Updates
    Route::group(['prefix' => 'updates'], function () {
        Route::get('/cargo', [CargoController::class, 'updates']);
        Route::get('/vesselCharter', [VesselCharterController::class, 'updates']);
        Route::get('/salesPurchase', [SalesPurchaseController::class, 'updates']);
    });
    // validation
    Route::group(['prefix' => 'validate'], function () {
        Route::post('/password-reset-token', [CustomValidationController::class, 'passwordResetTokenValidation'])->middleware('throttle:3,1');
        Route::post('/new-email', [CustomValidationController::class, 'check_email_for_registeration']);
    });
    Route::group(['prefix' => 'contactus', 'middleware' => ['throttle:3,1']], function () {
        Route::post('/message', [ContactUsController::class, 'store']);
    });
    Route::group(['prefix' => 'events'], function () {
        Route::post('/', [EventController::class, 'index']);
        Route::post('/store', [EventController::class, 'store']);
        Route::post('/update', [EventController::class, 'update']);
        Route::post('/delete', [EventController::class, 'destroy']);
        Route::get('/upcoming', [EventController::class, 'upcoming']);
        Route::get('/past', [EventController::class, 'past']);
    });
});

require __DIR__ . '/auth.php';
