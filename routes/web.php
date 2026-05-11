<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrivateMessageController;
use App\Http\Controllers\OnlineTrackingController;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Private Messages routes (protected by auth)
Route::middleware('auth')->group(function () {
    Route::get('/private-chat', [PrivateMessageController::class, 'index'])->name('private-chat');
    Route::get('/private-messages/{user}', [PrivateMessageController::class, 'getMessages']);
    Route::post('/send-private-message', [PrivateMessageController::class, 'sendMessage']);
});

// ===========================================
// ONLINE USERS TRACKING ENDPOINTS
// ===========================================

Route::post('/online-heartbeat', [OnlineTrackingController::class, 'heartbeat'])->middleware('auth');

/*Route::post('/online-heartbeat', function () {
    //return 'working';

    return response()->json([
        'success' => true,
        'users' => "hello"
    ]);
});*/

/*return response()->json([
    'success' => true,
    'users' => "hello"
]);*/

Route::post('/online-left', [OnlineTrackingController::class, 'left'])->middleware('auth');

// DEBUG ROUTE - PUT THIS BEFORE Broadcast::routes()
Route::post('/debug-auth', function(Illuminate\Http\Request $request) {
    Log::info('🔍 DEBUG AUTH HIT', [
        'all_data' => $request->all(),
        'channel_name' => $request->channel_name,
        'socket_id' => $request->socket_id,
        'headers' => $request->headers->all(),
        'session' => session()->all(),
        'auth_check' => auth()->check(),
        'user' => auth()->user() ? auth()->user()->email : null
    ]);
    
    return response()->json([
        'received' => $request->all(),
        'message' => 'Debug endpoint hit'
    ]);
})->middleware(['web', 'auth']);

// FIXED: Add middleware to broadcast routes
// Broadcast routes - OUTSIDE any group, with web middleware
//Broadcast::routes(['middleware' => ['web']]);
// ONLY ONE BROADCAST ROUTES LINE - with 'web' AND 'auth' middleware
Broadcast::routes(['middleware' => ['web', 'auth']]);

Route::get('/test-auth', function() {
    return [
        'authenticated' => auth()->check(),
        'user' => auth()->user(),
        'session_id' => session()->getId(),
        'cookies' => request()->cookies->all(),
    ];
})->middleware(['web', 'auth']);

Route::middleware('auth')->group(function () {
    // Add this line - it enables the broadcasting auth endpoint
    //Broadcast::routes();
    // FIXED: Add middleware to broadcast routes
    //Broadcast::routes(['middleware' => ['web', 'auth']]);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/send-message', [ChatController::class, 'sendMessage']);
    Route::get('/rooms/{room}/messages', [ChatController::class, 'getMessages']);
    Route::post('/switch-room/{room}', [ChatController::class, 'switchRoom']);

    
});

require __DIR__.'/auth.php';
