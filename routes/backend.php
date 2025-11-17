<?php

use Illuminate\Support\Facades\Route;
use WncmsApi\Http\Controllers\Backend\ApiTokenController;
use WncmsApi\Http\Controllers\Backend\ApiLogController;

Route::prefix('panel')->middleware(['auth','is_installed','has_website'])->group(function(){
    Route::prefix('api-tokens')->group(function(){
        Route::get('/', [ApiTokenController::class, 'index'])->middleware('can:api_token_index')->name('api_tokens.index');
        Route::get('/test', [ApiTokenController::class, 'test'])->middleware('can:api_token_index')->name('api_tokens.test');
        Route::get('/create', [ApiTokenController::class, 'create'])->middleware('can:api_token_create')->name('api_tokens.create');
        Route::post('/store', [ApiTokenController::class, 'store'])->middleware('can:api_token_create')->name('api_tokens.store');
        Route::get('/{id}/edit', [ApiTokenController::class, 'edit'])->middleware('can:api_token_edit')->name('api_tokens.edit');
        Route::patch('/{id}', [ApiTokenController::class, 'update'])->middleware('can:api_token_edit')->name('api_tokens.update');
        Route::delete('/{id}', [ApiTokenController::class, 'destroy'])->middleware('can:api_token_delete')->name('api_tokens.destroy');
    });

    Route::get('api-logs', [ApiLogController::class, 'index'])->middleware('can:api_token_index')->name('api_logs.index');
});
