<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Post;

class ImageController extends Controller
{
    public function show($filename)
    {
        // Pastikan file ada di Google Drive
        if (!Storage::disk('google')->exists($filename)) {
            abort(404);
        }

        // Ambil file dari Google Drive
        $file = Storage::disk('google')->get($filename);
        $type = Storage::disk('google')->mimeType($filename);

        // Kirim file sebagai respons
        return response($file, 200)->header('Content-Type', $type);
    }
}