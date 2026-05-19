<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'number' => 'required|integer|unique:songs,number',
            'title' => 'required|string|max:255',
            'lyrics' => 'required|string',
            'author' => 'nullable|string|max:255',
            'bible_reference' => 'nullable|string|max:255',
            'key_signature' => 'nullable|string|max:10',
            'verse_count' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
        ]);

        $song = Song::create($validated);
        $song->load('category');

        return response()->json([
            'message' => 'Lagu berhasil ditambahkan',
            'data' => new SongResource($song),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $song = Song::findOrFail($id);

        $validated = $request->validate([
            'number' => 'sometimes|integer|unique:songs,number,' . $id,
            'title' => 'sometimes|string|max:255',
            'lyrics' => 'sometimes|string',
            'author' => 'nullable|string|max:255',
            'bible_reference' => 'nullable|string|max:255',
            'key_signature' => 'nullable|string|max:10',
            'verse_count' => 'sometimes|integer|min:1',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        $song->update($validated);
        $song->load('category');

        return response()->json([
            'message' => 'Lagu berhasil diperbarui',
            'data' => new SongResource($song),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $song = Song::findOrFail($id);
        $song->delete();

        return response()->json([
            'message' => 'Lagu berhasil dihapus',
        ]);
    }

    public function uploadAudio(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,ogg,wav|max:20480',
        ]);

        $song = Song::findOrFail($id);

        $filename = 'ls_' . $song->number . '.' . $request->file('audio')->getClientOriginalExtension();
        $request->file('audio')->storeAs('audio', $filename, 'public');

        $song->update(['audio_url' => $filename]);

        return response()->json([
            'message' => 'Audio berhasil diupload',
            'audio_url' => url('storage/audio/' . $filename),
        ]);
    }
}
