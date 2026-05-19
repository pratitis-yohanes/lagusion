<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_songs' => Song::count(),
                'total_categories' => Category::count(),
                'total_users' => User::count(),
                'latest_song' => Song::orderBy('number', 'desc')->first()?->number,
            ],
        ]);
    }
}
