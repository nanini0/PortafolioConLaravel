<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;

//rutas Home\Portada\\
Route::get('/',[HomeController::class,'index']);

//rutas publico 
//rutas para ver los proyectos
//simpre colocarle el name para poder apuntar a la ruta desde el navegador del navbar
Route::get('/proyectos',[ProjectController::class,'index'])->name('project.index');
Route::get('/proyectos/{id}',[ProjectController::class,'show'])->name('project.show');
//rutas contacto
Route::get('/contacto',[ContactController::class,'showForm'])->name('contact.show');
Route::post('/contacto',[ContactController::class,'sendForm'])->name('contact.send');




//futuras rutas admin para el manejo de admin de los proyectos  rutas solo admin auth