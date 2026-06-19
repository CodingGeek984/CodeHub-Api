<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Repository;
use App\Models\Snippet;
use App\Models\Star;
use App\Models\User;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'stats' => [
                'users' => User::count(),
                'repositories' => Repository::count(),
                'snippets' => Snippet::count(),
                'issues' => Issue::count(),
                'comments' => Comment::count(),
                'stars' => Star::count(),
            ],
        ]);
    }
}
