<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Support\AdminResources;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('contact', ContactController::class)->middleware('throttle:contact')->name('contact.store');

/*
| Admin panel. No registration route: the single admin is seeded from .env.
| The URL segment comes from ADMIN_PATH so it is not guessable in production.
*/
Route::prefix(config('site.admin_path'))->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'show'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->middleware('throttle:20,1')->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::resource('clients', Admin\ClientController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::resource('faqs', Admin\FaqController::class)->except('show');
        Route::put('technologies/section', Admin\TechSectionController::class)->name('technologies.section');
        Route::resource('technologies', Admin\TechnologyController::class)->except('show');
        Route::resource('tech-phases', Admin\TechPhaseController::class)->except('show');

        $types = array_keys(AdminResources::TYPES);
        Route::patch('{type}/{id}/toggle', Admin\ToggleActiveController::class)
            ->whereIn('type', $types)->whereNumber('id')->name('toggle');
        Route::patch('{type}/{id}/move/{direction}', Admin\SortOrderController::class)
            ->whereIn('type', $types)->whereNumber('id')->whereIn('direction', ['up', 'down'])->name('move');
    });
});
