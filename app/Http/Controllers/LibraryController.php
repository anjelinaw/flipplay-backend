<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index()
    {
        $user = auth('api')->user();
        $library = $user->media()->latest('media_user.created_at')->get();

        return response()->json([
            'data' => $library
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $user = auth('api')->user();
        $user->media()->syncWithoutDetaching([$validated['media_id']]);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke library',
            'data'    => Media::find($validated['media_id'])
        ], 201);
    }

    public function destroy(string $mediaId)
    {
        $user = auth('api')->user();
        $user->media()->detach($mediaId);

        return response()->json([
            'message' => 'Media berhasil dihapus dari library'
        ]);
    }
}