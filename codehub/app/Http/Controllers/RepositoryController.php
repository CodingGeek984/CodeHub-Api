<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use Illuminate\Http\Request;

class RepositoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'repositories' => Repository::with('user:id,username,email')->latest()->paginate(20),
        ]);
    }

    public function show(Repository $repository)
    {
        return response()->json([
            'repository' => $repository->load([
                'user:id,username,email',
                'snippets',
                'issues.comments',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'visibility' => ['nullable', 'in:public,private'],
        ]);

        $repository = $request->user()->repositories()->create([
            ...$data,
            'description' => $data['description'] ?? null,
            'visibility' => $data['visibility'] ?? 'public',
            'stars_count' => 0,
            'issues_count' => 0,
        ]);

        return response()->json([
            'message' => 'Repository created',
            'repository' => $repository,
        ], 201);
    }

    public function update(Request $request, Repository $repository)
    {
        $this->authorizeOwner($request, $repository);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'visibility' => ['sometimes', 'required', 'in:public,private'],
        ]);

        $repository->update($data);

        return response()->json([
            'message' => 'Repository updated',
            'repository' => $repository->fresh(),
        ]);
    }

    public function destroy(Request $request, Repository $repository)
    {
        $this->authorizeOwner($request, $repository);
        $repository->delete();

        return response()->json(['message' => 'Repository deleted']);
    }

    public function search(Request $request)
    {
        $query = $request->validate([
            'q' => ['required', 'string', 'max:100'],
        ])['q'];

        $repositories = Repository::with('user:id,username,email')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->latest()
            ->get();

        return response()->json(['repositories' => $repositories]);
    }

    public function trending()
    {
        $repositories = Repository::with('user:id,username,email')
            ->orderByDesc('stars_count')
            ->latest()
            ->take(10)
            ->get();

        return response()->json(['repositories' => $repositories]);
    }

    public function mine(Request $request)
    {
        return response()->json([
            'repositories' => $request->user()->repositories()->latest()->get(),
        ]);
    }

    private function authorizeOwner(Request $request, Repository $repository): void
    {
        abort_if($repository->user_id !== $request->user()->id, 403, 'This repository belongs to another user.');
    }
}
