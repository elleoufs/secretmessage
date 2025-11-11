<?php

use App\Http\Controllers\GiftController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GiftController::class, 'index'])->name('home');
Route::get('/letter/{id}', [GiftController::class, 'show'])->name('letter.show');
Route::post('/letter/{id}/unlock', [GiftController::class, 'unlock'])->name('letter.unlock');
Route::get('/fix-password', function() {
    $letter = \App\Models\SecretLetter::skip(1)->first(); // Second letter
    if ($letter) {
        $letter->password = 'oyen';
        $letter->is_unlocked = false;
        $letter->save();
        return "✅ Password permanently set to 'oyen' for '{$letter->title}'";
    }
    return "❌ Could not find letter";
});