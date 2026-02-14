<?php

// Facades
use Illuminate\Support\Facades\{Auth,Route};

// Shared Restful Controllers
use App\Http\Controllers\All\{
    ProfileController,
    TmpImageUploadController
};

// Admin Restful Controllers
use App\Http\Controllers\Admin\{
    DashboardController,
    ActivityLogController,
    BarberController,
    BookingController as AdminBookingController,
    CategoryController,
    CustomerController,
    PaymentMethodController,
    ScheduleController,
    ServiceController,
    SettingsController,
    SalesController,
    UserController
};

// Auth Restful Controller
use App\Http\Controllers\Auth\{
    AuthController
};

// Customer Restful Controllers

use App\Http\Controllers\Customer\ {
    BookingController,
    DashboardController as CustomerDashboardController,
    ServiceController as CustomerServiceController
};
use App\Http\Controllers\Guest\PageController;
use App\Http\Controllers\Main\PagesController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// Guest
Route::group(['as' => 'guest.'],function() {
    Route::get('/', [PageController::class, 'home'])->name('main.home');
    Route::get('/about-us', [PageController::class, 'about'])->name('main.about');
    Route::get('/frequently-asked-questions', [PageController::class, 'faqs'])->name('main.faqs');
});


// Admin 
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'],function() {
    Route::get('dashboard', DashboardController::class)->name('dashboard.index');
    Route::resource('users', UserController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('barbers', BarberController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('schedules', ScheduleController::class);
    Route::resource('bookings', AdminBookingController::class);

    Route::resource('payment_methods', PaymentMethodController::class);
    //Route::get('role', RoleController::class)->name('role.index');
    Route::get('activity_logs', ActivityLogController::class)->name('activity_logs.index');
    Route::get('sales_report', SalesController::class)->name('sales_report.index');
    Route::resource('settings', SettingsController::class);

});


// Customer
Route::group(['middleware' => ['auth', 'customer'], 'prefix' => 'customer', 'as' => 'customer.'],function() {
    Route::get('dashboard', UserDashboardController::class)->name('dashboard.index');

    Route::get('services', CustomerServiceController::class)->name('services.index');

    Route::resource('services.bookings', BookingController::class)->only('create', 'store');
    Route::resource('bookings', BookingController::class)->only('index', 'show');

    Route::get('payment-intents', [BookingController::class, 'payments'])->name('payment_intents.index');
    Route::get('payment-cancelled', [BookingController::class, 'cancelled'])->name('payment_intents.cancel');
});


// Auth
Route::group(['middleware' => ['auth']],function() {
    Route::delete('tmp_upload/revert', [TmpImageUploadController::class, 'revert']);     // TMP FILE UPLOAD
    Route::resource('tmp_upload', TmpImageUploadController::class);
    Route::resource('profile', ProfileController::class)->parameter('profile', 'user');;
});


// Custom Authentication
Route::group(['as' => 'auth.'], function () {

    // Auth Routes
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'attemptLogin')->name('attempt_login');
        Route::get('/register', 'register')->name('register');
        Route::post('/register', 'attemptRegister')->name('attempt_register');
        Route::post('/logout', 'logout')->name('logout');

        // email verification

        Route::get('/email/verify/{token}', 'emailVerification')->name('email_verification');
    });
});


Auth::routes(['login' => false, 'register' => false, 'logout' => false]);