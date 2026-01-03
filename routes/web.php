<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeatureTestController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\WeddingController;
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
    Route::get('filter-keyword', [FilterController::class, 'filter'])->name('filter.keyword');
    Route::resource('weddings', WeddingController::class);
    Route::get('invited-guests', [WeddingController::class, 'invited'])
        ->name('invited.guests');
    Route::post('invitation', [WeddingController::class, 'invitation'])->name('send.invitation');
});
Route::get('wedding-invitation', [WeddingController::class, 'guestCreate'])
    ->name('invitation.form');
Route::post('submit-invitation', [WeddingController::class, 'guestStore'])
    ->name('invitation.submit');
Route::get('ashish-priya-wedding', [WeddingController::class, 'view'])
    ->name('view.webpage');
