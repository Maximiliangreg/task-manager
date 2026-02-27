<?php

use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', TaskController::class);
Route::apiResource('tasks.items', ItemController::class)->shallow();
