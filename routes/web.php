<?php

use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/service-requests');

// One line creates the CRUD routes (index, create, store, edit, update, destroy).
// We don't need a separate "show" page.
Route::resource('service-requests', ServiceRequestController::class)->except(['show']);
