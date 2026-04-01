<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewPackageControllers\GetRepoController;
use App\Http\Controllers\NewPackageControllers\GetDiffController;

Route::get('/', [GetRepoController::class, 'repoindex'])->name('home');
Route::post('/submit-repo', [GetRepoController::class, 'index'])->name('repo.submit');

Route::get('/diff', [GetDiffController::class, 'BaseHeadDiff'])->name('diff');
