<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GymOwnerController;
use App\Models\Invitation;
use App\Models\User;
use Carbon\Carbon;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('gym-owner-accept-invitation/{token}', function ($token) {
    $invitation = Invitation::where('token', $token)->first();

    if (!$invitation || Carbon::parse($invitation->expires_at)->isPast()) {
        return response()->json(['message' => 'Invitation expired or invalid.'], 400);
    }

    return view('admin.gym_owners.accept_invitation', ['token' => $token]);
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth', 'verified','role:admin')->group(function() {
    // Route to list all gym owners
    Route::get('admin/gym-owners', [GymOwnerController::class, 'index'])->name('admin.gym_owners.index');

    // Route to create gym owner
    Route::get('admin/gym-owners/create', [GymOwnerController::class, 'create'])->name('admin.gym_owners.create');
    
    // Route to store gym owner
    Route::post('admin/gym-owners-invitation', [GymOwnerController::class, 'inviteGymOwner'])->name('admin.gym_owners.invitation');
    Route::post('admin/gym-owners-ajax', [GymOwnerController::class, 'ajax'])->name('admin.gym_owners.ajax');
   
});
require __DIR__.'/auth.php';
