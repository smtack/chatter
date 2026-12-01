<?php

use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Route::get('lang/{lang}', LocaleController::class)->name('lang');

Route::middleware('auth')->group(function() {
    // Pages
    Route::get('/home', HomeController::class)->name('home');
    Route::get('/explore', ExploreController::class)->name('explore');
    Route::get('/likes', [LikeController::class, 'index'])->name('likes');
    Route::get('/friends', [FriendshipController::class, 'index'])->name('friends');
    Route::get('/profile/{user:username}', ProfileController::class)->name('profile');
    Route::get('/search', SearchController::class)->name('search');

    // Posts
    Route::post('/posts/{profile}', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [PostController::class, 'show']);
    Route::get('/posts/{post}/edit', [PostController::class, 'edit']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::delete('/posts/{post}/image', [PostController::class, 'destroyImage'])->name('posts.destroy-image');

    // Replies
    Route::post('/replies/{post}', [ReplyController::class, 'store']);
    Route::get('/replies/{reply}/edit', [ReplyController::class, 'edit']);
    Route::put('/replies/{reply}', [ReplyController::class, 'update']);
    Route::delete('/replies/{reply}', [ReplyController::class, 'destroy']);

    // Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('post.like');

    // Friends
    Route::post('/friends/{user}/add', [FriendshipController::class, 'addFriend'])->name('friends.add');
    Route::patch('/friends/{user}/accept', [FriendshipController::class, 'acceptFriendRequest'])->name('friends.accept');
    Route::delete('/friends/{user}/remove', [FriendshipController::class, 'removeFriend'])->name('friends.remove');
});

require __DIR__ . '/auth.php';
