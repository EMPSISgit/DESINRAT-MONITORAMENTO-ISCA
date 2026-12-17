<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();

/* Matheus 01/07/2026 17:46:51 - ROTA PARA FUNÇÃO QUE MONTA COMUNICAÇÃO COM BACKEND */
Route::post('/backend/comunicacao',  [App\Http\Controllers\PadraoController::class, 'comunicacaoBackend'])->name('comunicacao.backend');

Route::group(['middleware' => ['auth']],       function (){
    Route::post('/geral/cookie', [App\Http\Controllers\PadraoController::class, 'definirCookies'])->name('criar.cookie');//CRIA OS COOKIES INICIAIS

    Route::get('/', function (){ return redirect()->route('monitoramento.isca'); });
    Route::get('/home', function (){ return redirect()->route('monitoramento.isca'); })->name('home');
});
