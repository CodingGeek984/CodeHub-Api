<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use App\Models\Star;
use Illuminate\Http\Request;

class StarController extends Controller
{
    public function star(Request $request, Repository $repository)
    {
        $star = Star::firstOrCreate([
            'user_id' => $request->user()->id,
            'repository_id' => $repository->id,
        ]);

        if (!$star->wasRecentlyCreated) {
            return response()->json(['message' => 'Already starred'], 409);
        }

        $repository->increment('stars_count');

        return response()->json(['message' => 'Repository starred'], 201);
    }

    public function unstar(Request $request, Repository $repository)
    {
        $deleted = Star::where('user_id', $request->user()->id)
            ->where('repository_id', $repository->id)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Star not found'], 404);
        }

        if ($repository->stars_count > 0) {
            $repository->decrement('stars_count');
        }

        return response()->json(['message' => 'Repository unstarred']);
    }

    public function repositoryStars(Repository $repository)
    {
        return response()->json([
            'stars' => $repository->stars()->with('user:id,username,email')->latest()->get(),
        ]);
    }
}
