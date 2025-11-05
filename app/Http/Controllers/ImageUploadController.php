<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|max:2048', // Validate file as an image, max size 2MB
        ]);

        // Store file in the 'public/uploads' directory
        $path = $request->file('upload')->store('uploads', 'public');

        // Return the URL of the uploaded file
        return response()->json([
            'url' => Storage::url($path),
        ]);
    }
}
