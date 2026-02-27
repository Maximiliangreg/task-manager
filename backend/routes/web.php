<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskViewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [TaskViewController::class, 'index'])->name('tasks.index');
