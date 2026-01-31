<?php

use App\Http\Controllers\Admin\CloudinaryImageController;
use App\Http\Controllers\OneToOneRelationController;
use App\Http\Controllers\PostCommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('admin.dashboard');
});

Route::resource('one-to-one', OneToOneRelationController::class);
// one to many relationship
Route::resource('post-comment', PostCommentController::class);

// Route::resource('images', ImageController::class);

Route::get('upload', [CloudinaryImageController::class, 'index'])->name('upload.index');
Route::get('upload/create', [CloudinaryImageController::class, 'showForm'])->name('upload.create');
Route::post('upload', [CloudinaryImageController::class, 'upload'])->name('upload.store');
