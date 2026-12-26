<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'service' => 'laporfasilitas-backend',
        'status' => 'ok',
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth-register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth-login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::match(['put', 'post'], '/profile', [AuthController::class, 'updateProfile'])->middleware('throttle:api-writes');
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/locations', [MasterDataController::class, 'locations']);
    Route::get('/categories', [MasterDataController::class, 'categories']);

    Route::get('/dashboard/summary', [TicketController::class, 'summary']);
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::post('/tickets', [TicketController::class, 'store'])->middleware('throttle:api-writes');
    Route::get('/tickets/{ticket_code}', [TicketController::class, 'show']);
    Route::post('/tickets/{ticket_code}/progress', [TicketController::class, 'updateProgress'])->middleware('throttle:api-writes');
    Route::post('/tickets/{ticket_code}/comment', [TicketController::class, 'addComment'])->middleware('throttle:api-writes');

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead'])->whereNumber('id');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

    Route::get('/chat', [ChatController::class, 'index']);
    Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:ai-chat');
    Route::delete('/chat', [ChatController::class, 'clear']);
});
