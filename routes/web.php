<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\chefController;
use App\Http\Controllers\enseignantController;
use App\Http\Controllers\etudiantController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NomDuController;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DocumentController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login',[HomeController::class,'loginform'])->name('login');
Route::post('/login', [HomeController::class, 'authentification'])->name('autlogin');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');
Route::get('/etudiant/dashboard', [etudiantController::class, 'index'])->name('etudiant');
Route::get('/enseignant/dashboard', [enseignantController::class, 'index'])->name('enseignant.dashboard');
Route::get('/admin/dashboard', [adminController::class, 'index'])->name('admin.dashboard');
Route::get('/chef/dashboard', [chefController::class, 'index'])->name('chef.dashboard');
Route::post('/demande', [DemandeController::class, 'store'])->name('demande.store');
Route::get('/mes-demandes', [DemandeController::class, 'mesDemandes']);
Route::put('/demande/{id}', [DemandeController::class, 'update'])->name('demande.update');


Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::post('/demande/store', [DemandeController::class, 'store'])->name('demande.store');
    Route::get('/pdf/{id}', [DemandeController::class, 'generatePDF'])
    ->name('demande.pdf');
    Route::get('/generate-pdf/{id}', [AdminController::class,'generatePdf']);
Route::post('/demande/sign/{id}', [DemandeController::class, 'sign']);
