<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResearchTeamController;
use App\Http\Controllers\ResearchProjectController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ProceedingController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\BookChapterController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;

// Auth Routes
Route::post('/login', [AuthController::class, 'login'])->name('login'); // Perbaikan posisi
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Users Routes
Route::get('users', [UserController::class, 'index']);
Route::post('users', [UserController::class, 'store']);
Route::get('users/{id}', [UserController::class, 'show']);
Route::put('users/{id}', [UserController::class, 'update']);
Route::delete('users/{id}', [UserController::class, 'destroy']);

// Research Teams Routes
Route::get('research-teams', [ResearchTeamController::class, 'index']);
Route::post('research-teams', [ResearchTeamController::class, 'store']);
Route::get('research-teams/{id}', [ResearchTeamController::class, 'show']);
Route::put('research-teams/{id}', [ResearchTeamController::class, 'update']);
Route::delete('research-teams/{id}', [ResearchTeamController::class, 'destroy']);

// Research Projects Routes
Route::get('research-projects', [ResearchProjectController::class, 'index']);
Route::post('research-projects', [ResearchProjectController::class, 'store']);
Route::get('/research-projects/search', [ResearchProjectController::class, 'search']);
Route::get('research-projects/{id}', [ResearchProjectController::class, 'show']);
Route::get('/research-projects/{id}', [ResearchProjectController::class, 'show']);
Route::put('research-projects/{id}', [ResearchProjectController::class, 'update']);
Route::delete('research-projects/{id}', [ResearchProjectController::class, 'destroy']);


// Publications Routes
Route::get('publications', [PublicationController::class, 'index']);
Route::post('publications', [PublicationController::class, 'store']);
Route::get('publications/{id}', [PublicationController::class, 'show']);
Route::put('publications/{id}', [PublicationController::class, 'update']);
Route::delete('publications/{id}', [PublicationController::class, 'destroy']);

// Proceedings Routes
Route::get('proceedings', [ProceedingController::class, 'index']);
Route::post('proceedings', [ProceedingController::class, 'store']);
Route::get('proceedings/{id}', [ProceedingController::class, 'show']);
Route::put('proceedings/{id}', [ProceedingController::class, 'update']);
Route::delete('proceedings/{id}', [ProceedingController::class, 'destroy']);

// Journals Routes
Route::get('journals', [JournalController::class, 'index']);
Route::post('journals', [JournalController::class, 'store']);
Route::get('journals/{id}', [JournalController::class, 'show']);
Route::put('journals/{id}', [JournalController::class, 'update']);
Route::delete('journals/{id}', [JournalController::class, 'destroy']);

// Book Chapters Routes
Route::get('book-chapters', [BookChapterController::class, 'index']);
Route::post('book-chapters', [BookChapterController::class, 'store']);
Route::get('book-chapters/{id}', [BookChapterController::class, 'show']);
Route::put('book-chapters/{id}', [BookChapterController::class, 'update']);
Route::delete('book-chapters/{id}', [BookChapterController::class, 'destroy']);

// Approvals Routes
Route::get('approvals', [ApprovalController::class, 'index']);
Route::post('approvals', [ApprovalController::class, 'store']);
Route::get('approvals/{id}', [ApprovalController::class, 'show']);
Route::put('approvals/{id}', [ApprovalController::class, 'update']);
Route::delete('approvals/{id}', [ApprovalController::class, 'destroy']);

// Routes yang membutuhkan autentikasi
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [UserController::class, 'profile']);
});
