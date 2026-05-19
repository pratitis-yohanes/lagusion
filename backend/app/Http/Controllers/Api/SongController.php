<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $query = Song::with('category');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $sort = $request->get('sort', 'number');
        $direction = $request->get('direction', 'asc');
        $query->orderBy($sort, $direction);

        $perPage = min($request->get('per_page', 20), 100);
        $songs = $query->paginate($perPage);

        return SongResource::collection($songs);
    }

    public function show(int $number)
    {
        $song = Song::with('category')->where('number', $number)->firstOrFail();
        return new SongResource($song);
    }

    public function random(): JsonResponse
    {
        $song = Song::with('category')->inRandomOrder()->first();

        if (!$song) {
            return response()->json(['message' => 'Belum ada lagu'], 404);
        }

        return response()->json([
            'data' => new SongResource($song),
        ]);
    }
}
