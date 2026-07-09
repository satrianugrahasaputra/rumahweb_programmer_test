<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Welcome to User Management REST API',
        'version' => '1.0.0',
    ]);
});
