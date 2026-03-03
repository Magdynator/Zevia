<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Vendor Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\vendor\Auth\AuthController as VendorAuthController;
use App\Http\Controllers\vendor\DashboardController;
use App\Http\Controllers\vendor\BookingController;
use App\Http\Controllers\vendor\PaymentController;
use App\Http\Controllers\vendor\ReviewsController;
use App\Http\Controllers\vendor\service\ServiceController;
use App\Http\Controllers\vendor\VendorWithdrawController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\admin\auth\AdminAuthController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\AdminUserController;
use App\Http\Controllers\admin\VendorController;
use App\Http\Controllers\admin\AdminPaymentController;
use App\Http\Controllers\admin\AdminVendorWithdrawController;

/*
|--------------------------------------------------------------------------
| Vendor Auth (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('firebase.guest')->group(function () {

    Route::get('/login', [VendorAuthController::class, 'show'])
        ->name('login');

    Route::post('/login', [VendorAuthController::class, 'login']);

    Route::get('/register', [VendorAuthController::class, 'showForm'])
        ->name('register');

    Route::post('/register', [VendorAuthController::class, 'register'])
        ->name('vendor.register');
});

/*
|--------------------------------------------------------------------------
| Vendor Dashboard (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('firebase.auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings');

    Route::post('/vendor/bookings/{id}/approval', [BookingController::class, 'updateApproval'])
        ->name('vendor.bookings.updateApproval');

    // Services
    Route::get('/vendor/services', [ServiceController::class, 'index'])
        ->name('services');

    Route::post('/vendor/services', [ServiceController::class, 'store'])
        ->name('services.store');

    Route::get('/services/create', fn () => view('vendor.services.create'))
        ->name('services.create');

    Route::post('/services/create', [ServiceController::class, 'store'])
        ->name('services.create.post');

    // Other pages
    Route::get('/portfolio', fn () => view('vendor.portfolio'))
        ->name('portfolio');

    Route::get('/reviews', [ReviewsController::class, 'index'])
        ->name('reviews');

    Route::get('/financials', [PaymentController::class, 'index'])
        ->name('financials');

    Route::get('/activity/all', fn () => view('vendor.dashboard'))
        ->name('activity.all');

    Route::get('/vendor/withdraw', [VendorWithdrawController::class, 'index'])
        ->name('vendor.withdraw.index');

    Route::post('/vendor/withdraw', [VendorWithdrawController::class, 'store'])
        ->name('vendor.withdraw.store');


    // Logout
    Route::post('/logout', [VendorAuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard (Authenticated)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin.auth')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Vendors
        Route::get('/vendors', [VendorController::class, 'index'])
            ->name('vendors.index');

        Route::get('/vendor/{id}', [VendorController::class, 'show'])
            ->name('vendor.show');

        Route::get('/vendors/{vendorId}/edit-status', [VendorController::class, 'editStatus'])
            ->name('vendor.editStatus');

        Route::post('/vendors/{vendorId}/approve', [AdminDashboardController::class, 'approve'])
            ->name('vendor.approve');

        Route::post('/vendors/{vendorId}/reject', [AdminDashboardController::class, 'reject'])
            ->name('vendor.reject');

        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/approve/{id}', [AdminPaymentController::class, 'showApproveForm'])
            ->name('payments.showApproveForm');

        Route::post('/payments/approve/{id}', [AdminPaymentController::class, 'approve'])
            ->name('payments.approve');

        Route::post('/payments/reject/{id}', [AdminPaymentController::class, 'reject'])
            ->name('payments.reject');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');
        Route::get('/users/{id}', [AdminUserController::class, 'show'])
            ->name('users.show');

        Route::get('/vendor-withdraw', [AdminVendorWithdrawController::class, 'index'])
            ->name('vendor-withdraw.index');

        Route::post('/vendor-withdraw/{id}/approve', [AdminVendorWithdrawController::class, 'approve'])
            ->name('vendor-withdraw.approve');

        Route::post('/vendor-withdraw/{id}/reject', [AdminVendorWithdrawController::class, 'reject'])
            ->name('vendor-withdraw.reject');

        // Super Admin only
        Route::middleware('admin.role:super_admin')->group(function () {
            // super admin routes here
        });

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });
});
