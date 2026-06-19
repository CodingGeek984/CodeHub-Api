<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use App\Models\Snippet;
use Illuminate\Http\Request;

class SnippetController extends Controller
{
    public function index()
    {
        return response()->json([
            'snippets' => Snippet::with('repository:id,name')->latest()->paginate(20),
        ]);
    }

    public function show(Snippet $snippet)
    {
        return response()->json([
            'snippet' => $snippet->load('repository.user:id,username,email'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'repository_id' => ['required', 'exists:repositories,id'],
            'title' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'min:3'],
            'language' => ['required', 'string', 'max:30'],
        ]);

        $repository = Repository::findOrFail($data['repository_id']);
        abort_if($repository->user_id !== $request->user()->id, 403, 'This repository belongs to another user.');

        $snippet = Snippet::create($data);

        return response()->json([
            'message' => 'Snippet created',
            'snippet' => $snippet,
        ], 201);
    }

    public function update(Request $request, Snippet $snippet)
    {
        $this->authorizeSnippetOwner($request, $snippet);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'code' => ['sometimes', 'required', 'string', 'min:3'],
            'language' => ['sometimes', 'required', 'string', 'max:30'],
        ]);

        $snippet->update($data);

        return response()->json([
            'message' => 'Snippet updated',
            'snippet' => $snippet->fresh(),
        ]);
    }

    public function destroy(Request $request, Snippet $snippet)
    {
        $this->authorizeSnippetOwner($request, $snippet);
        $snippet->delete();

        return response()->json(['message' => 'Snippet deleted']);
    }

    private function authorizeSnippetOwner(Request $request, Snippet $snippet): void
    {
        abort_if($snippet->repository->user_id !== $request->user()->id, 403, 'This snippet belongs to another user.');
    }
}
