<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsersController;
use App\Http\Controllers\AlbumsController;
use App\Http\Controllers\PhotosController;
use App\Http\Controllers\LikesController;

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

Route::middleware('web')->group(function(){

    Route::middleware('guest')->group(function(){
        Route::get('/', [UsersController::class,'showLogin']);
        Route::get('/register', [UsersController::class,'showRegister']);
        Route::post('/register', [UsersController::class,'register']);
        Route::post('/', [UsersController::class,'login']);
    });

    Route::middleware("auth")->group(function(){
        Route::get('/gallery', [AlbumsController::class,'showGallery']);
        Route::get('/albums', [AlbumsController::class,'showUserAlbums']);
        Route::post('/albums', [AlbumsController::class,'addAlbum']);
        Route::get('/album/{id}', [AlbumsController::class,'showManageAlbum']);
        Route::patch('/album', [AlbumsController::class,'updateAlbum']);
        Route::delete('/album', [AlbumsController::class,'deleteAlbum']);
        Route::get('/photos', [PhotosController::class,'getAlbumPhotos']);
        Route::post('/photos', [PhotosController::class,'addPhoto']);
        Route::delete('/photos', [PhotosController::class,'deletePhoto']);
        Route::get('/slide/{id}', [AlbumsController::class,'showAlbumSlide']);
        Route::get('/likes', [LikesController::class,'getPhotoLikes']);
        Route::post('/likes', [LikesController::class,'addLike']);
        Route::delete('/likes', [LikesController::class,'deleteLike']);
        Route::get('/logout', [UsersController::class,'logout']);
        
    });

    Route::middleware('role:1')->group(function(){
        Route::get('/users', [UsersController::class,'showUsers']);
        Route::delete('/users', [UsersController::class,'deleteUser']);
        Route::get('/useralbums/{id}', [UsersController::class,'showChangeAlbumStatus']);
        Route::patch('/useralbums', [AlbumsController::class,'updateAlbumStatus']);
    });

});


