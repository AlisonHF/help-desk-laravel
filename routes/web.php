<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->middleware('guest');

/** Auth */
Route::middleware(Authenticate::class)->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/ticket', [TicketController::class, 'list'])->name('ticket.list');
    Route::get('ticket/view/{ticket}', [TicketController::class, 'view'])
        ->middleware('can:view,ticket')
        ->name('ticket.view');
    Route::get('/ticket/new', [TicketController::class, 'new'])->name('ticket.new');
    Route::post('/ticket/store', [TicketController::class, 'store'])->name('ticket.store');
    Route::get('/ticket/edit/{ticket}', [TicketController::class, 'edit'])
        ->middleware('can:update,ticket')
        ->name('ticket.edit');
    Route::patch('/ticket/update/{ticket}', [TicketController::class, 'update'])
        ->middleware('can:update,ticket')
        ->name('ticket.update');
    Route::delete('/ticket/delete/{ticket}', [TicketController::class, 'delete'])
        ->middleware('can:delete,ticket')
        ->name('ticket.delete');
    Route::post('ticket/resolveCall/{ticket}', [TicketController::class, 'resolveCall'])
        ->middleware('can:resolveCall,ticket')
        ->name('ticket.resolve');

    Route::post('chat/store/{ticket}', [ChatController::class, 'store'])
        ->middleware('can:userCanReply,ticket')
        ->name('chat.store');

    Route::patch('notification/read/{id}', [NotificationController::class, 'read'])->name('notification.read');
    Route::patch('notification/{notification}', [NotificationController::class, 'open'])->name('notification.open');
    Route::get('notification/readAll', [NotificationController::class, 'readAll'])->name('notification.readall');
    Route::get('notification/', [NotificationController::class, 'list'])->name('notification.list');

    Route::middleware('can:access-admin')->group(function () {
        Route::get('user/', [UserController::class, 'list'])->name('user.list');
        Route::get('user/view/{user}', [UserController::class, 'view'])->name('user.view');
        Route::get('user/new', [UserController::class, 'new'])->name('user.new');
        Route::post('user/store', [UserController::class, 'store'])->name('user.store');
        Route::get('user/edit/{user}', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('user/update/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('user/delete/{user}', [UserController::class, 'delete'])
            ->middleware('can:delete,user')
            ->name('user.delete');

        Route::get('category/', [CategoryController::class, 'list'])->name('category.list');
        Route::get('category/view/{category}', [CategoryController::class, 'view'])->name('category.view');
        Route::get('category/new', [CategoryController::class, 'new'])->name('category.new');
        Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('category/edit/{category}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::patch('category/update/{category}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('category/delete/{category}', [CategoryController::class, 'delete'])->name('category.delete');
    });
});

// Evita erros ao acessar a pagina sem token
Route::get('/reset-password', fn() => abort(404));