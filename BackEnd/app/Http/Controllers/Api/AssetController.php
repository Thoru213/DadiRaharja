<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class AssetController extends Controller
{
    private $frontendPath = 'D:/HERDIN/CODE/LARAPEL/DadiRaharja/FrontEnd';

    public function serveImage($filename)
    {
        $path = $this->frontendPath . '/assets/images/' . basename($filename);
        
        if (!File::exists($path)) {
            return response()->json(['error' => 'Image not found', 'path' => $path], 404);
        }

        $type = File::mimeType($path);

        return response()->make(file_get_contents($path), 200, [
            'Content-Type' => $type,
            'Content-Length' => filesize($path),
            'Cache-Control' => 'public, max-age=3600'
        ]);
    }

    public function serveCss($filename)
    {
        $path = $this->frontendPath . '/assets/css/' . basename($filename);
        
        if (!File::exists($path)) {
            return response()->json(['error' => 'CSS file not found'], 404);
        }

        return response()->file($path, ['Content-Type' => 'text/css']);
    }

    public function serveJs($filename)
    {
        $path = $this->frontendPath . '/assets/js/' . basename($filename);
        
        if (!File::exists($path)) {
            return response()->json(['error' => 'JS file not found'], 404);
        }

        return response()->file($path, ['Content-Type' => 'application/javascript']);
    }
}
