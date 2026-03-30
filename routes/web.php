<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewPackageControllers\GetRepoController;

Route::get('/', [GetRepoController::class, 'repoindex'])->name('home');
Route::post('/submit-repo', [GetRepoController::class, 'index'])->name('repo.submit');