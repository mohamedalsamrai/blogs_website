<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Redirect;
use App\Http\Middleware\BlogMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([Redirect::class])->group(function () {
    Route::get('/', function () {
        return redirect()->route('blogs.index');
    })->name('index');
    Route::get('/home', function () {
        return redirect()->route('blogs.index');
    })->name('home');
    Route::get('/sign-in', function () {
        return view('sign_in');
    })->name('sign-in');
    
    Route::get('/sign-up', function () {
        return view('sign_up');
    })->name('sign-up');
});
Route::post('/sign-up', [AuthController::class, 'signUp'])->name('register');
Route::post('/sign-in', [AuthController::class, 'signIn'])->name('login');
Route::get('/sign-out', [AuthController::class, 'signOut'])->name('sign-out');
Route::resource('blogs', BlogsController::class)->middleware(BlogMiddleware::class);
Route::get('/profile', [UserController::class, 'index'])->name('profile');
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('users.follow');
Route::put('/user/update-image', [UserController::class, 'updateImage'])->name('user.update-image');
Route::post('/blogs/{blog}/like', [LikeController::class, 'like'])->name('blogs.like');
Route::post('/blogs/{blog}/dislike', [LikeController::class, 'dislike'])->name('blogs.dislike');
Route::post('/blogs/{blog}/comments', [CommentController::class, 'store'])->name('blogs.comments.store');
Route::post('/comments/{comment}/reply', [CommentController::class, 'reply'])->name('comments.reply');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');