<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
use App\Models\Project; 
use App\Models\Message;

// ==========================================
// PUBLIC ROUTES (Accessible to everyone)
// ==========================================

// Homepage Route
Route::get('/', function () {
    // Fetch all projects from the MySQL database
    $projects = Project::all();

    // Pass those projects to the 'welcome.blade.php' view
    return view('welcome', compact('projects'));
});

// Public Chat Widget Routes
Route::post('/contact/send', [MessageController::class, 'store'])->name('contact.send');
Route::get('/contact/check/{id}', [MessageController::class, 'checkReply']);


// ==========================================
// AUTHENTICATED ROUTES (Requires Login)
// ==========================================

// Dashboard Route
Route::get('/dashboard', function () {
    // 1. Count projects
    $totalProjects = Project::count();
    
    // NEW: Fetch all projects so they can be edited in the new dashboard tab
    $projects = Project::all();
    
    // 2. Fetch ALL messages, sort oldest to newest, and group them by Email
    $allMessages = Message::orderBy('created_at', 'asc')->get();
    
    // Group into threads, and sort the threads so the one with the newest message is at the top
    $conversations = $allMessages->groupBy('email')->sortByDesc(function ($thread) {
        return $thread->last()->created_at;
    });
    
    // 3. Count unread messages for the badge
    $unreadCount = Message::where('is_read', false)->count();

    // Pass ALL variables to the dashboard view (Added 'projects')
    return view('dashboard', compact('totalProjects', 'projects', 'conversations', 'unreadCount'));
})->middleware(['auth', 'verified'])->name('dashboard');


// Protected Admin Actions
Route::middleware('auth')->group(function () {
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Project Management
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    
    // NEW: Save edits from the inline Dashboard tab
    Route::post('/projects/{id}/update', [ProjectController::class, 'updateInline'])->name('projects.updateInline');

    // Admin Chat Reply (Now safely inside the auth group)
    Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
});

require __DIR__.'/auth.php';