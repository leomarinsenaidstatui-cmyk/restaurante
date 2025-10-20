<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/formulario', [ReservaController::class, 'formulario']);

Route::get('/deleta_formulario/{id}', [ReservaController::class, 'formulario_deletar']);

Route::get('/paris6',[ReservaController::class,'salva_formulario'])->name('salva_formulario');

Route::get('/reservas',[ReservaController::class,'ver_noticias'])->name('ver_noticias');

Route::post('/salva_formulario',[ReservaController::class,'salva_formulario'])->name('salva_formulario');


Route::get('/edita_formulario/{id}', [ReservaController::class, 'formulario_alterar']);

Route::get('/formulario_deletar/{id}', [ReservaController::class, 'deletar_formulario']);

Route::get('/formulario_visualizar/{id}', [ReservaController::class, 'visualiza_formulario']);

Route::get('/formulario_alterar/{id}', [ReservaController::class, 'formulario_alterar']); 

Route::get('/salva_formulario',[ReservaController::class,'salva_formulario'])->name('salva_formulario');

Route::post('/muda_formulario',[ReservaController::class,'muda_formulario'])->name('formulario_alterar');

Route::post('/apaga_formulario',[ReservaController::class,'deleta'])->name('apaga_formulario');

Route::get('/cardapio', function () {
    return view('cardapio');
})->name('cardapio');

Route::get('/paris6', function () {
    return view('paris6');
 })->name('paris6');


Route::get('/tabelanoticias', function () {
    return view('tabelanoticias');

})->name('tabelanoticias');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
