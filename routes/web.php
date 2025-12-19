<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Laravel Multi-Tenant SaaS Starter',
        'version' => '1.0.0',
        'status' => 'running',
        'docs' => 'See README.md for API documentation',
    ]);
});
