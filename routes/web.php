<?php

use App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Models\Notification;
use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return (session('api_token') && session('api_user'))
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('api.auth')->group(function () {
    Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('dashboard');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket_code}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket_code}/progress', [TicketController::class, 'updateProgress'])->name('tickets.progress');
    Route::post('/tickets/{ticket_code}/comment', [TicketController::class, 'addComment'])->name('tickets.comment');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/open/{code?}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/chatbot', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chatbot', [ChatController::class, 'send'])->name('chat.send');
    Route::delete('/chatbot', [ChatController::class, 'clear'])->name('chat.clear');
});

Route::post('/teknisi/availability', function (Request $request) {
    $user = Auth::user();
    if (! $user || $user->role !== 'technician') {
        abort(403);
    }

    $tech = Technician::where('user_id', $user->id)->firstOrFail();
    $tech->update(['is_active' => ! $tech->is_active]);

    if ($request->expectsJson()) {
        return response()->json(['is_active' => $tech->is_active]);
    }

    return back();
})->middleware('auth')->name('teknisi.availability.toggle');

Route::get('/teknisi/notifications/{notification}/open', function (Notification $notification) {
    $user = Auth::user();
    if (! $user || $user->role !== 'technician') {
        abort(403);
    }

    if ($notification->user_id !== $user->id) {
        abort(403);
    }

    $notification->update(['is_read' => true]);

    if ($notification->ticket_id && Ticket::where('id', $notification->ticket_id)->where('technician_id', $user->id)->exists()) {
        return redirect()->to(AssignedTicketResource::getUrl('view', ['record' => $notification->ticket_id], panel: 'teknisi'));
    }

    return redirect()->to(AssignedTicketResource::getUrl('index', panel: 'teknisi'));
})->middleware('auth')->name('teknisi.notifications.open');
