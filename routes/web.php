<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIAssistantController;
use App\Http\Controllers\ProfileController;
Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('ai.chat');
});

Route::middleware('auth')->group(function () {
    Route::get('/ai/chat', [AIAssistantController::class, 'index'])->name('ai.chat');
    Route::post('/ai/conversation/new', [AIAssistantController::class, 'newConversation'])->name('ai.new');
    Route::post('/ai/message', [AIAssistantController::class, 'sendMessage'])->name('ai.message');
    Route::get('/ai/messages/{id}', [AIAssistantController::class, 'getMessages'])->name('ai.messages');
    Route::post('/ai/stream', [AIAssistantController::class, 'streamMessage'])->name('ai.stream');
});

/*
|--------------------------------------------------------------------------
| Dashboard Route
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes (Added by Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';