<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        if ($request->hasFile('upload')) {
            // ✅ validate file type and size
            $request->validate([
                'upload' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            // ✅ store file in storage/app/public/posts
            $path = $request->file('upload')->store('posts', 'public');

            // ✅ get public URL
            $url = Storage::url($path);

            return response()->json(['url' => $url]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
