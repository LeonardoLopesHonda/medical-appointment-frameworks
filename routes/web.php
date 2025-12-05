<?php

use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

Route::get('/paciente', [PacienteController::class , 'index'])->name('home.paciente');
Route::get('/create/paciente', [PacienteController::class , 'create'])->name('create.paciente');
Route::post('/store/paciente', [PacienteController::class , 'store'])->name('store.paciente');
Route::delete('/delete/paciente/{paciente}', [PacienteController::class , 'destroy'])->name('delete.paciente');
Route::get('/edit/paciente/{paciente}', [PacienteController::class , 'edit'])->name('edit.paciente');
Route::patch('/update/paciente/{paciente}', [PacienteController::class , 'update'])->name('update.paciente');
