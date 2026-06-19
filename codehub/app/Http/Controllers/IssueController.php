<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Repository;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index()
    {
        return response()->json([
            'issues' => Issue::with(['repository:id,name', 'user:id,username,email'])->latest()->paginate(20),
        ]);
    }

    public function show(Issue $issue)
    {
        return response()->json([
            'issue' => $issue->load(['repository:id,name', 'user:id,username,email', 'comments.user:id,username,email']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'repository_id' => ['required', 'exists:repositories,id'],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $issue = $request->user()->issues()->create([
            ...$data,
            'description' => $data['description'] ?? null,
            'status' => 'open',
        ]);

        Repository::whereKey($data['repository_id'])->increment('issues_count');

        return response()->json([
            'message' => 'Issue created',
            'issue' => $issue,
        ], 201);
    }

    public function update(Request $request, Issue $issue)
    {
        $this->authorizeIssueUser($request, $issue);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', 'in:open,closed'],
        ]);

        $issue->update($data);

        return response()->json([
            'message' => 'Issue updated',
            'issue' => $issue->fresh(),
        ]);
    }

    public function close(Request $request, Issue $issue)
    {
        $this->authorizeIssueUser($request, $issue);
        $issue->update(['status' => 'closed']);

        return response()->json(['message' => 'Issue closed', 'issue' => $issue->fresh()]);
    }

    public function reopen(Request $request, Issue $issue)
    {
        $this->authorizeIssueUser($request, $issue);
        $issue->update(['status' => 'open']);

        return response()->json(['message' => 'Issue reopened', 'issue' => $issue->fresh()]);
    }

    public function destroy(Request $request, Issue $issue)
    {
        $this->authorizeIssueUser($request, $issue);
        $repositoryId = $issue->repository_id;
        $issue->delete();

        Repository::whereKey($repositoryId)->where('issues_count', '>', 0)->decrement('issues_count');

        return response()->json(['message' => 'Issue deleted']);
    }

    private function authorizeIssueUser(Request $request, Issue $issue): void
    {
        abort_if($issue->user_id !== $request->user()->id, 403, 'This issue belongs to another user.');
    }
}
