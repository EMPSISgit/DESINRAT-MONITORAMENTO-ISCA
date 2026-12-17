<?php

Route::group(['middleware' => ['auth']], function (){
    Route::prefix('dashboard')->group(function() {
        Route::get('/', [Modules\Dashboard\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    });
});
