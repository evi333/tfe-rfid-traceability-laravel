<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReadingsController;
use App\Http\Controllers\AntennaController;
use App\Http\Controllers\AntennaCommunicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\MoreTagsController;
use App\Http\Controllers\RebookController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\ReadingController;

Route::get('/api/readings/latest', [ReadingController::class, 'latest'])->name('readings.latest');

// Routes for views

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/overview', [PageController::class, 'overview'])->name('overview');
Route::get('/moretags', [PageController::class, 'moreTags'])->name('moretags');

// Route::post('/submit', [ReadingsController::class, 'store'])->name('submit');

// Route::post('/readings/store', [ReadingsController::class, 'store'])->name('readings.store');

// Route::post('/dispatch-job', [JobController::class, 'dispatchJob'])->name('dispatch.job');

// Route::post('/receive-data', 'DataController@receiveData');

// Route::get('/hehe', [TableController::class, 'getReadings']);

Route::get('/more-tags', [MoreTagsController::class, 'index']);

Route::post('/check-tag-status', [RebookController::class, 'checkAndUpdateTagStatus'])->name('check-tag-status');


// Test routes
Route::get('/debug', [DebugController::class, 'index']);
Route::post('/debug/test-db', [DebugController::class, 'testDb'])->name('debug.testDb');
Route::post('/debug/test-antenna', [DebugController::class, 'testAntenna'])->name('debug.testAntenna');