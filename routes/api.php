<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\ProductImportController;


Route::prefix('uploads')->group(function () {
    Route::post('chunk', [UploadController::class, 'chunk']);
    Route::post('{upload}/complete', [UploadController::class, 'complete']);
});


Route::post('products/import', [ProductImportController::class, 'import']);

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});