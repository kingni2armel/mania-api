<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Profil\ListeProfilController;
use App\Http\Controllers\Profil\AddProfilController;

 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/liste-profil',[ListeProfilController::class,'listeProfil']);
Route::post('/add-profil',[AddProfilController::class,'AddProfil']);
