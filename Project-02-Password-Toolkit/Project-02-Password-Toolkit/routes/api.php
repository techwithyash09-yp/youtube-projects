<?php

use App\Http\Controllers\Lab\PasswordLabController;
use Illuminate\Support\Facades\Route;

// Scene 3: the "hash machine"
Route::post('hash', [PasswordLabController::class, 'hash']);
Route::post('reset', [PasswordLabController::class, 'reset']);

/*
| Three servers, same features. Only HOW the password is stored changes:
|   plain  -> saved as typed (the wrong way)
|   sha    -> SHA-256 hash, no salt
|   salted -> bcrypt (Laravel's Hash), salt added automatically
*/
Route::prefix('{mode}')->group(function () {
    Route::post('register', [PasswordLabController::class, 'register']);
    Route::post('login', [PasswordLabController::class, 'login']);
    Route::get('leak', [PasswordLabController::class, 'leak']);       // "the database leaked"
    Route::post('attack', [PasswordLabController::class, 'attack']);  // the hacker's guessing
});
