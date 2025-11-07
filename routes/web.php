<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Rota alternativa para acessar a tela inicial via `/inicio`
Route::get('/inicio', function () {
    return redirect()->route('inicio');
});

Route::get('/cadastro', [App\Http\Controllers\CadastroController::class, 'index'])->name('cadastro');
Route::post('/cadastro', [App\Http\Controllers\CadastroController::class, 'store'])->name('cadastro.store');

// Rotas em português para os CRUDs exigidos
Route::resource('apicultores', App\Http\Controllers\ApicultorController::class);
Route::get('apicultores/relatorio/pdf', [App\Http\Controllers\ApicultorController::class, 'relatorioPdf'])->name('apicultores.relatorio');

Route::resource('colmeias', App\Http\Controllers\ColmeiaController::class);
Route::resource('produtos', App\Http\Controllers\ProdutoController::class);

