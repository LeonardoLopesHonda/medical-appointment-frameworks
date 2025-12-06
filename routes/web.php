<?php

use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\Report;
use Illuminate\Support\Facades\Route;

Route::get("/", [Report::class, "generateReport"])->name('home.reports');

Route::get('/paciente', [PacienteController::class , 'index'])->name('home.paciente');
Route::get('/create/paciente', [PacienteController::class , 'create'])->name('create.paciente');
Route::post('/store/paciente', [PacienteController::class , 'store'])->name('store.paciente');
Route::get('/delete/paciente/{paciente}', [PacienteController::class , 'destroy'])->name('delete.paciente');
Route::get('/edit/paciente/{paciente}', [PacienteController::class , 'edit'])->name('edit.paciente');
Route::patch('/update/paciente/{paciente}', [PacienteController::class , 'update'])->name('update.paciente');

Route::get('/medico', [MedicoController::class , 'index'])->name('home.medico');
Route::get('/create/medico', [MedicoController::class , 'create'])->name('create.medico');
Route::post('/store/medico', [MedicoController::class , 'store'])->name('store.medico');
Route::get('/delete/medico/{medico}', [MedicoController::class , 'destroy'])->name('delete.medico');
Route::get('/edit/medico/{medico}', [MedicoController::class , 'edit'])->name('edit.medico');
Route::patch('/update/medico/{medico}', [MedicoController::class , 'update'])->name('update.medico');

Route::get('/consulta', [ConsultaController::class , 'index'])->name('home.consulta');
Route::get('/create/consulta', [ConsultaController::class , 'create'])->name('create.consulta');
Route::post('/store/consulta', [ConsultaController::class , 'store'])->name('store.consulta');
Route::get('/delete/consulta/{consulta}', [ConsultaController::class , 'destroy'])->name('delete.consulta');
Route::get('/edit/consulta/{consulta}', [ConsultaController::class , 'edit'])->name('edit.consulta');
Route::patch('/update/consulta/{consulta}', [ConsultaController::class , 'update'])->name('update.consulta');