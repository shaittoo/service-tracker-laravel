<?php

use App\Http\Controllers\Api\ServiceRequestController;
use Illuminate\Support\Facades\Route;

// Everything in this file is prefixed with /api automatically.
Route::get('/service-requests', [ServiceRequestController::class, 'index']);
Route::patch('/service-requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus']);
