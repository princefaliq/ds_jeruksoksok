<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CKEditorUploadController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $path = $request->file('upload')->store('pages/images', 'public');

            return response()->json([
                'url' => Storage::disk('public')->url($path),
            ]);
        }

        return response()->json(['error' => ['message' => 'No file uploaded.']], 400);
    }
}
