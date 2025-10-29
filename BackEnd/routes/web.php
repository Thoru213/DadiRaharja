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

// Serve cakupan pages (without .html extension - CLEAN URLs)
Route::get('/cakupan/{page}', function ($page) {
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

// Serve cakupan pages (with .html extension - backward compatibility)
Route::get('/cakupan/{page}.html', function ($page) {
    return redirect('/cakupan/' . $page, 301);
});

// Serve other HTML pages (contact, gallery, etc. - without .html extension)
Route::get('/{page}', function ($page) {
    // Skip if it's an admin route or asset
    if (in_array($page, ['admin', 'assets', 'cakupan'])) {
        abort(404);
    }
    
    $path = base_path('../FrontEnd/' . $page . '.html');
    if (file_exists($path)) {
        return response()->file($path);
    }
    abort(404);
});

// Serve other HTML pages (with .html extension - backward compatibility)
Route::get('/{page}.html', function ($page) {
    return redirect('/' . $page, 301);
});

require __DIR__.'/admin.php';
