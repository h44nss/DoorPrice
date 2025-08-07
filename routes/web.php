<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\DrawController;
use App\Http\Controllers\PublicDrawController;
use App\Http\Controllers\Api\DrawApiController;
use App\Models\Event;
use App\Models\Draw;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ✅ HANYA SATU RESOURCE EVENTS
    Route::resource('events', EventController::class)->parameters([
        'events' => 'event'
    ]);

    // Participants & Draws terkait Event
    Route::prefix('events/{event:slug}')->group(function () {
        // Participants
        Route::get('participants', [ParticipantController::class, 'index'])->name('participants.index');
        Route::get('participants/create', [ParticipantController::class, 'create'])->name('participants.create');
        Route::post('participants', [ParticipantController::class, 'store'])->name('participants.store');
        Route::post('participants/import', [ParticipantController::class, 'import'])->name('participants.import');
        Route::get('participants/export', [ParticipantController::class, 'export'])->name('participants.export');
        Route::delete('participants/{participant:slug}', [ParticipantController::class, 'destroy'])->name('participants.destroy');
        
        // Draws
        Route::get('draws', [DrawController::class, 'index'])->name('draws.index');
        Route::get('draws/create', [DrawController::class, 'create'])->name('draws.create');
        Route::post('draws', [DrawController::class, 'store'])->name('draws.store');
        Route::get('draws/{draw:slug}', [DrawController::class, 'show'])->name('draws.show');
        Route::post('draws/{draw:slug}/execute', [DrawController::class, 'execute'])->name('draws.execute');
        Route::get('draw/{draw:slug}/status', [DrawApiController::class, 'status']);
    });
});

// Public routes
Route::get('/event/{event:slug}', [PublicDrawController::class, 'event'])->name('public.event');
Route::get('/event/{event:slug}/draw/{draw:slug}', [PublicDrawController::class, 'show'])->name('public.draw');

// API endpoint untuk real-time updates
Route::get('/api/draw/{draw:slug}/status', function (Draw $draw) {
    return response()->json([
        'status' => $draw->status,
        'winners_count' => $draw->winners()->count(),
        'winners' => $draw->winners()->with('participant')->get()
    ]);
})->name('api.draw.status');

Route::get('/draws/{draw:slug}/winners', [DrawController::class, 'winners'])->name('api.draw.winners');

require __DIR__ . '/auth.php';
