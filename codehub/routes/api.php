<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\SnippetController;
use App\Http\Controllers\StarController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/stats', [StatsController::class, 'index']);
Route::get('/activity', [ActivityLogController::class, 'index']);

Route::get('/users/search', [UserController::class, 'search']);
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/followers', [FollowController::class, 'followers']);
Route::get('/users/{user}/following', [FollowController::class, 'following']);

Route::get('/repositories/search', [RepositoryController::class, 'search']);
Route::get('/repositories/trending', [RepositoryController::class, 'trending']);
Route::get('/repositories', [RepositoryController::class, 'index']);
Route::get('/repositories/mine/list', [RepositoryController::class, 'mine'])->middleware('auth:sanctum');
Route::get('/repositories/{repository}', [RepositoryController::class, 'show']);
Route::get('/repositories/{repository}/stars', [StarController::class, 'repositoryStars']);

Route::get('/issues', [IssueController::class, 'index']);
Route::get('/issues/{issue}', [IssueController::class, 'show']);
Route::get('/snippets', [SnippetController::class, 'index']);
Route::get('/snippets/{snippet}', [SnippetController::class, 'show']);
Route::get('/comments', [CommentController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::put('/users/{user}', [UserController::class, 'update']);

    Route::post('/repositories', [RepositoryController::class, 'store']);
    Route::put('/repositories/{repository}', [RepositoryController::class, 'update']);
    Route::delete('/repositories/{repository}', [RepositoryController::class, 'destroy']);

    Route::post('/issues', [IssueController::class, 'store']);
    Route::put('/issues/{issue}', [IssueController::class, 'update']);
    Route::patch('/issues/{issue}/close', [IssueController::class, 'close']);
    Route::patch('/issues/{issue}/reopen', [IssueController::class, 'reopen']);
    Route::delete('/issues/{issue}', [IssueController::class, 'destroy']);

    Route::post('/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    Route::post('/snippets', [SnippetController::class, 'store']);
    Route::put('/snippets/{snippet}', [SnippetController::class, 'update']);
    Route::delete('/snippets/{snippet}', [SnippetController::class, 'destroy']);

    Route::post('/repositories/{repository}/star', [StarController::class, 'star']);
    Route::delete('/repositories/{repository}/star', [StarController::class, 'unstar']);

    Route::post('/users/{user}/follow', [FollowController::class, 'follow']);
    Route::delete('/users/{user}/follow', [FollowController::class, 'unfollow']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications', [NotificationController::class, 'clear']);
});
