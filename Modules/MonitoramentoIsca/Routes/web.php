<?php

Route::group(['middleware' => ['auth']], function (){
    Route::prefix('monitoramento-isca')->group(function() {
        Route::get('/', [Modules\MonitoramentoIsca\Http\Controllers\MonitoramentoIscaController::class, 'index'])->name('monitoramento.isca');
    });
});
