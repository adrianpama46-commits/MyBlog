<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ComputeController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TrashController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sample', [HomeController::class, 'index']);

Route::get('/user/{id}', function ($id) {
    return "<a href ='".route('userEdit', $id)."'>User Page<a/>";
});

Route::get('/user/modify/{id}', function ($id) {
    return 'Edit User: '.$id;
})->name('userEdit');

Route::group(['prefix' => 'user'], function () {
    Route::get('/{id}', function ($id) {
        return "<a href ='".route('userEdit', $id)."'>User Page<a/>";
    });

    Route::get('/modify/{id}', [EditController::class, 'index'])->name('userEdit');
});

Route::fallback(function () {
    return "<img src='".asset('images/404cat.jpg')."'>";
});


Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/create', [CreateController::class, 'index']);

Route::get('/pricing', [PricingController::class, 'index']);

Route::get('/calculate', [ComputeController::class, 'index']);

Route::post('/calculate-submit', [ComputeController::class, 'compute'])->name('calculate.submit');

Route::post('/users/add', [\App\Http\Controllers\UserController::class, 'addUser'])->name('add');

Route::get('/users/all', [\App\Http\Controllers\UserController::class, 'getAllUsers'])->name('user.list');

Route::get('/users/signup', [UserController::class, 'index']);

Route::get('/users', [UserController::class, 'showUsers'])->name('users.index');
Route::post('/users', [UserController::class, 'saveUser'])->name('users.store');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

Route::resource('blogs', BlogController::class);
Route::post('/blogs/{blog}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');

Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
Route::patch('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('trash.users.restore');
Route::patch('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])->name('trash.blogs.restore');
Route::delete('/trash/users/{id}/force-delete', [TrashController::class, 'forceDeleteUser'])->name('trash.users.force-delete');
Route::delete('/trash/blogs/{id}/force-delete', [TrashController::class, 'forceDeleteBlog'])->name('trash.blogs.force-delete');