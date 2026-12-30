<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PenerbitController;

Route::apiResource('penerbit', PenerbitController::class)->names([
    'index' => 'api.penerbit.index',
    'store' => 'api.penerbit.store',
    'show' => 'api.penerbit.show',
    'update' => 'api.penerbit.update',
    'destroy' => 'api.penerbit.destroy',
]);