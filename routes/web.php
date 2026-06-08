<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// Auth
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\IssueController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;

// Tenant
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantRoomController;
use App\Http\Controllers\Tenant\ProfileController;
use App\Http\Controllers\Tenant\PasswordController;
use App\Http\Controllers\Tenant\TenantContractController;
use App\Http\Controllers\Tenant\TenantBillController;
use App\Http\Controllers\Tenant\TenantPaymentController;
use App\Http\Controllers\Tenant\TenantIssueController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| FORGOT / RESET PASSWORD
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])
        ->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'update'])
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        Route::resource('users', UserController::class)
            ->only(['index', 'store', 'destroy']);

        /*
        |--------------------------------------------------------------------------
        | Buildings
        |--------------------------------------------------------------------------
        */
        Route::resource('buildings', BuildingController::class)
            ->only(['index', 'store', 'destroy']);

        /*
        |--------------------------------------------------------------------------
        | Rooms
        |--------------------------------------------------------------------------
        */
        Route::resource('rooms', RoomController::class)
            ->except(['create', 'show']);

        /*
        |--------------------------------------------------------------------------
        | Tenants
        |--------------------------------------------------------------------------
        */
        Route::resource('tenants', TenantController::class)
            ->except(['create', 'show']);

        /*
        |--------------------------------------------------------------------------
        | Contracts
        |--------------------------------------------------------------------------
        */
        Route::resource('contracts', ContractController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::get('contracts/{contract}/view', [ContractController::class, 'view'])
            ->name('contracts.view');

        /*
        |--------------------------------------------------------------------------
        | Bills / Invoices
        |--------------------------------------------------------------------------
        */
        Route::resource('bills', BillController::class)
            ->parameters(['bills' => 'invoice'])
            ->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::get('bills/{invoice}/view', [BillController::class, 'view'])
            ->name('bills.view');

        Route::get('bills/{invoice}/download', [BillController::class, 'download'])
            ->name('bills.download');

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */
        Route::get('payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('payments/{payment}/view', [PaymentController::class, 'viewFile'])
            ->name('payments.view');

        Route::get('payments/{payment}/download', [PaymentController::class, 'downloadFile'])
            ->name('payments.download');

        Route::post('payments/{payment}/approve', [PaymentController::class, 'approve'])
            ->name('payments.approve');

        Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])
            ->name('payments.reject');

        /*
        |--------------------------------------------------------------------------
        | Issues
        |--------------------------------------------------------------------------
        */
        Route::resource('issues', IssueController::class)
            ->only(['index']);

        Route::post('issues/{issue}/fixing', [IssueController::class, 'markFixing'])
            ->name('issues.fixing');

        Route::post('issues/{issue}/resolved', [IssueController::class, 'markResolved'])
            ->name('issues.resolved');

        /*
        |--------------------------------------------------------------------------
        | Admin Password
        |--------------------------------------------------------------------------
        */
        Route::get('/password', [AdminPasswordController::class, 'index'])
            ->name('password.index');

        Route::post('/password', [AdminPasswordController::class, 'update'])
            ->name('password.update');
    });

/*
|--------------------------------------------------------------------------
| TENANT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Rooms
        |--------------------------------------------------------------------------
        */
        Route::get('/rooms', [TenantRoomController::class, 'index'])
            ->name('rooms.index');

        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::post('/profile/update', [ProfileController::class, 'update'])
            ->name('profile.update');

        /*
        |--------------------------------------------------------------------------
        | Contracts
        |--------------------------------------------------------------------------
        */
        Route::get('/contracts', [TenantContractController::class, 'index'])
            ->name('contracts.index');

        Route::get('/contracts/{contract}/view', [TenantContractController::class, 'view'])
            ->name('contracts.view');

        Route::post('/contracts/{contract}/renew', [TenantContractController::class, 'renew'])
            ->name('contracts.renew');

        /*
        |--------------------------------------------------------------------------
        | Bills / Invoices
        |--------------------------------------------------------------------------
        */
        Route::get('/bills', [TenantBillController::class, 'index'])
            ->name('bills.index');

        Route::get('/invoices', [TenantBillController::class, 'index'])
            ->name('invoices.index');

        Route::get('/bills/{invoice}/view', [TenantBillController::class, 'view'])
            ->name('bills.view');

        Route::get('/invoices/{invoice}/view', [TenantBillController::class, 'view'])
            ->name('invoices.view');

        Route::get('/bills/{invoice}/download', [TenantBillController::class, 'download'])
            ->name('bills.download');

        Route::get('/invoices/{invoice}/download', [TenantBillController::class, 'download'])
            ->name('invoices.download');

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */
        Route::post('/bills/{invoice}/payment', [TenantPaymentController::class, 'store'])
            ->name('bills.payment.store');

        Route::post('/invoices/{invoice}/payment', [TenantPaymentController::class, 'store'])
            ->name('invoices.payment.store');

        /*
        |--------------------------------------------------------------------------
        | Issues / Incidents
        |--------------------------------------------------------------------------
        */
        Route::get('/issues', [TenantIssueController::class, 'index'])
            ->name('issues.index');

        Route::get('/incidents', [TenantIssueController::class, 'index'])
            ->name('incidents.index');

        Route::post('/issues', [TenantIssueController::class, 'store'])
            ->name('issues.store');

        Route::post('/incidents', [TenantIssueController::class, 'store'])
            ->name('incidents.store');

        /*
        |--------------------------------------------------------------------------
        | Tenant Password
        |--------------------------------------------------------------------------
        */
        Route::get('/password', [PasswordController::class, 'index'])
            ->name('password.index');

        Route::post('/password', [PasswordController::class, 'update'])
            ->name('password.update');

        /*
        |--------------------------------------------------------------------------
        | Alias route cũ
        |--------------------------------------------------------------------------
        | Một số file view cũ đang gọi route tenant.password.update.index.
        | Giữ route này để tránh lỗi Route not defined.
        |--------------------------------------------------------------------------
        */
        Route::post('/password/update', [PasswordController::class, 'update'])
            ->name('password.update.index');
    });