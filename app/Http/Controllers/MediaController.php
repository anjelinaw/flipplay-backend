<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->string('genre') . '%');
        }
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where('title', 'like', '%' . $q . '%');
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function show(string $id)
    {
        $media = Media::findOrFail($id);
        return response()->json(['data' => $media]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255|unique:media,title',
            'type'        => 'required|in:Anime,Drama,Manga,Light Novel',
            'genre'       => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'rating'      => 'nullable|numeric|min:0|max:10',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,epub|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('media', 'public');
        }
        unset($validated['file']);

        $media = Media::create($validated);

        return response()->json([
            'message' => 'Media berhasil ditambahkan',
            'data'    => $media,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $media = Media::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255|unique:media,title,' . $media->id,
            'type'        => 'sometimes|in:Anime,Drama,Manga,Light Novel',
            'genre'       => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'rating'      => 'nullable|numeric|min:0|max:10',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,epub|max:10240',
        ]);

        if ($request->hasFile('file')) {
            if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
                Storage::disk('public')->delete($media->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('media', 'public');
        }
        unset($validated['file']);

        $media->update($validated);

        return response()->json([
            'message' => 'Media berhasil diperbarui',
            'data'    => $media,
        ]);
    }

    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);

        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus',
        ]);
    }
}