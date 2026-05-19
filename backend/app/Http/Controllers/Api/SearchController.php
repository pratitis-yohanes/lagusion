<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        $keyword = $request->get('q');

        $songs = Song::with('category')
            ->search($keyword)
            ->limit(50)
            ->get();

        return response()->json([
            'data' => SongResource::collection($songs),
            'meta' => [
                'query' => $keyword,
                'total' => $songs->count(),
            ],
        ]);
    }
}
