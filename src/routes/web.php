<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;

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
    return view('welcome');
});


Route::get('/about', function () {
    return view('welcome');
});

Route::get('/admin/posts/example',array('as'=>'admin.home',function(){
    $url = route('admin.home');
    return "this url is ".$url;
}));

Route::get('/post/{id}',[PostsController::class,'index']);

Route::resource('posts',PostsController::class);

Route::get('/contact', [PostsController::class,'contact']);

Route::get('/post', [PostsController::class,'post']);

Route::get('/postcustomize/{id}/{name}/{lastna}', [PostsController::class,'show_post']);
