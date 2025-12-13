<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisaApplicationController;
use App\Http\Controllers\TestimonyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FlightBookingController;
use Illuminate\Support\Facades\Artisan;


Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:cache');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return "Cache cleared!";
});



Route::get('/', [IndexController::class,"index"]);
Route::get('/about', [IndexController::class,"about"]);
Route::get('/destinations', [IndexController::class,"ourDestinations"]);
// Route::get('/visa', [IndexController::class,"visas"]);
Route::get('/contact-us', [IndexController::class,"contactUs"]);


Route::get("/login", [AuthController::class,"login"]);
Route::post("/login", [AuthController::class,"authLogin"]);

Route::get("/logout", [AuthController::class,"logout"]);

Route::get("/destinations", [IndexController::class,"Destinations"]);
Route::get("/single-destination/{slug}", [IndexController::class,"singleDestination"])->name('single-destination');


Route::get('/visa-application', [VisaApplicationController::class, 'create'])->name('visa.application');
Route::post('/visa-application', [VisaApplicationController::class, 'store'])->name('visa.store');
Route::get('/visa-application/success/{applicationNumber}', [VisaApplicationController::class, 'success'])->name('visa.success');


// Existing routes
Route::post('/search-flights', [FlightBookingController::class, 'searchFlights'])->name('search.flights');
Route::get('/airports', [FlightBookingController::class, 'getAirports'])->name('airports.search');

// New flight destinations route
Route::post('/search-flight-destinations', [FlightBookingController::class, 'searchFlightDestinations'])->name('search.flight.destinations');


Route::group(['middleware' => 'useradmin'], function() {

    // Dashboard Route
    Route::get("panel/dashboard", [DashboardController::class,"dashboard"]);

    Route::get("panel/contacts", [DashboardController::class,"getContacts"]);
    Route::get("panel/contact/single/{id}", [DashboardController::class,"singleContact"]);
    Route::get("panel/contact/delete/{id}", [DashboardController::class,"deleteContact"]);

    // Roles Routes
    Route::get("panel/role", [RoleController::class,"getRoles"]);
    Route::get("panel/role/add", [RoleController::class,"addRole"]);
    Route::post("panel/role/add", [RoleController::class,"createRole"]);
    Route::get("panel/role/edit/{id}", [RoleController::class,"editRole"]);
    Route::post("panel/role/edit/{id}", [RoleController::class,"updateRole"]);
    Route::get("panel/role/delete/{id}", [RoleController::class,"deleteRole"]);
    
    // Users Routes
    Route::get("panel/user", [UserController::class,"getUsers"]);
    Route::get("panel/user/add", [UserController::class,"addUser"]);
    Route::post("panel/user/add", [UserController::class,"createUser"]);
    Route::get("panel/user/edit/{id}", [UserController::class,"editUser"]);
    Route::post("panel/user/edit/{id}", [UserController::class,"updateUser"]);
    Route::get("panel/user/delete/{id}", [UserController::class,"deleteUser"]);

    Route::get("panel/setting", [SettingsController::class, "getSettings"])->name('setting');
    Route::post("panel/setting", [SettingsController::class, "addSettings"])->name('setting.store');
    Route::put("panel/setting/{id}", [SettingsController::class, "updateSettings"])->name('setting.update');
    
    // Social Media Routes
    Route::get("panel/social", [SettingsController::class, "getSocialMediaLinks"]);
    Route::post("panel/social", [SettingsController::class, "addSocialMedia"]);
    Route::get("panel/social/edit/{id}", [SettingsController::class, "editSocialMedia"]);
    Route::post("panel/social/update/{id}", [SettingsController::class, "updateSocialMedia"]);
    Route::get("panel/social/delete/{id}", [SettingsController::class, "deleteSocialMedia"]);



    // About Us Routes
    Route::get("panel/about-us", [AboutUsController::class,"getAboutUs"])->name('aboutus');
    Route::post("panel/about-us", [AboutUsController::class,"addAboutUs"])->name('aboutus.store');
    Route::put("panel/about-us/{id}", [AboutUsController::class,"updateAboutUs"])->name('aboutus.update');

     // Services Routes
     Route::get("panel/destinations", [DestinationController::class,"getDestinations"]);
     Route::get("panel/destination/add", [DestinationController::class,"addDestination"]);
     Route::post("panel/destination/add", [DestinationController::class,"createDestination"]);
     Route::get("panel/destination/edit/{id}", [DestinationController::class,"editDestination"]);
     Route::post("panel/destination/edit/{id}", [DestinationController::class,"updateDestination"]);
     Route::get("panel/destination/delete/{id}", [DestinationController::class,"deleteDestination"]);
     
     // Testimony Routes
     Route::get("panel/testimonies", [TestimonyController::class,"getTestimonies"]);
     Route::get("panel/testimony/add", [TestimonyController::class,"addTestimony"]);
     Route::post("panel/testimony/add", [TestimonyController::class,"createTestimony"]);
     Route::get("panel/testimony/edit/{id}", [TestimonyController::class,"editTestimony"]);
     Route::post("panel/testimony/edit/{id}", [TestimonyController::class,"updateTestimony"]);
     Route::get("panel/testimony/delete/{id}", [TestimonyController::class,"deleteTestimony"]);

     Route::get("panel/visa-applications", [VisaApplicationController::class, "index"]);
     Route::get("panel/visas/visa-applications/{id}", [VisaApplicationController::class, "show"]);

     
});

