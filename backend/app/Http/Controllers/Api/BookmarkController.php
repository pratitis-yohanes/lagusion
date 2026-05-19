<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookmarkResource;
use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(Request $request)
    {
        $bookmarks = $request->user()
            ->bookmarks()
            ->with('song.category')
            ->orderBy('created_at', 'desc')
            ->get();

        return BookmarkResource::collection($bookmarks);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'song_id' => 'required|exists:songs,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $bookmark = $request->user()->bookmarks()->updateOrCreate(
            ['song_id' => $validated['song_id']],
            ['notes' => $validated['notes'] ?? null]
        );

        $bookmark->load('song.category');

        return response()->json([
            'message' => 'Bookmark disimpan',
            'data' => new BookmarkResource($bookmark),
        ], 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $bookmark = $request->user()->bookmarks()->findOrFail($id);
        $bookmark->delete();

        return response()->json([
            'message' => 'Bookmark dihapus',
        ]);
    }
}
