<?php

use App\Http\Controllers\Api\DeployController;
use Illuminate\Support\Facades\Route;

// Called by the deploy workflow on GitHub when a version tag is pushed
Route::post('/deploy', [DeployController::class, 'deploy'])->middleware('throttle:5,1')->name('deploy');
