<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeatureTestController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Mail\TestMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    // 'role:admin',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('guests', GuestController::class);
    Route::resource('events', EventController::class);
    Route::resource('cards', CardController::class);
    Route::resource('contacts', ContactController::class);
    Route::post('save', [ContactController::class, 'save'])->name('save');
    Route::get('export-guests', [ContactController::class, 'export'])->name('export.guests');
    Route::post('invitation', [InvitationController::class, 'invitation'])->name('send.invitation');
    Route::get('invited', [InvitationController::class, 'invited'])->name('invited');
    Route::get('filter-keyword', [FilterController::class, 'filter'])->name('filter.keyword');
    Route::post('mail', [FeatureTestController::class, 'mail'])->name('mail');

    // Haldi

});

Route::get('card-lagun', [InvitationController::class, 'lagun'])
    ->name('card.lagun');
Route::get('card-mandap', [InvitationController::class, 'mandap'])
    ->name('card.mandap');
Route::get('card-haldi', [InvitationController::class, 'haldi'])
    ->name('card.haldi');
Route::get('card-barat', [InvitationController::class, 'barat'])
    ->name('card.barat');
Route::get('card-reception', [InvitationController::class, 'reception'])
    ->name('card.reception');
