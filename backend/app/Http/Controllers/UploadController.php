<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        /** @var UploadedFile $image */
        $image = $validated['image'];
        $path = $image->store('images', 'public');

        if ($path === false) {
            return response()->json(['message' => 'Image upload failed.'], 500);
        }

        return response()->json([
            'url' => asset('storage/' . $path),
        ], 201);
    }
}