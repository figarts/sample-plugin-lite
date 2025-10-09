<?php

use Figarts\Skeleton\Facades\Route;
use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Web Routes
 * 
 * Here you can register web routes for your application.
 * These routes are loaded by the RouteServiceProvider.
 */

// Example: Simple route
Route::get('/', function (Request $request) {
    return new Response('Welcome to Figarts Skeleton!');
});

// Example: Route with parameters
Route::get('/user/{id}', function (Request $request) {
    $id = $request->input('id');
    return new Response("User ID: {$id}");
});

// Example: API route
Route::get('/api/status', function (Request $request) {
    return Response::json([
        'status' => 'success',
        'message' => 'API is working',
        'timestamp' => time()
    ]);
});

// Example: Route group with middleware
Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::get('/dashboard', function (Request $request) {
        return new Response('Admin Dashboard');
    });
    
    Route::get('/users', function (Request $request) {
        return new Response('User Management');
    });
});
