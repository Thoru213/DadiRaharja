<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AssetController;

// Serve main HTML file
Route::get('/', function () {
    return response()->file(base_path('../FrontEnd/index.html'));
});

// API routes for assets
Route::get('assets/css/{file}', [AssetController::class, 'serveCss']);
Route::get('assets/js/{file}', [AssetController::class, 'serveJs']);
Route::get('assets/images/{file}', [AssetController::class, 'serveImage']);

// Serve other HTML pages (contact, gallery, etc.)
Route::get('/{page}.html', function ($page) {
    $path = base_path('../FrontEnd/' . $page . '.html');
    if (file_exists($path)) {
        return response()->file($path);
    }
    abort(404);
});

// Serve cakupan pages
Route::get('/cakupan/{page}.html', function ($page) {
    $phpPath = base_path('../FrontEnd/cakupan/' . $page . '.php');
    $htmlPath = base_path('../FrontEnd/cakupan/' . $page . '.html');
    
    if (file_exists($phpPath)) {
        ob_start();
        include $phpPath;
        return ob_get_clean();
    } elseif (file_exists($htmlPath)) {
        return response()->file($htmlPath);
    }
    abort(404);
});

require __DIR__.'/admin.php';
