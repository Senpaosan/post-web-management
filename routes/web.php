<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home']);
});

Route::get('/about', function(){
    return view('about', ['name' => 'Sanditiya', 'title' => 'About']);
});

Route::get('/posts', function(){
    return view('posts', ['name' => 'Sanditiya', 'title' => 'Blog', 'posts' => Post::all()]);
});

Route::get('/authors/{user:username}', function(User $user){
    return view('posts', ['title' => count($user->posts) . ' Articles by ' . $user->name, 'posts' => $user->posts]);
});

Route::get('/posts/{post}', function(Post $post){
 
    // $post = Post::find($id);

    return view('post', ['name' => 'Sanditiya', 'title' => 'Single post', 'post' => $post]);
});

Route::get('/contact', function(){
    return view('contact', ['name' => 'Sanditiya', 'title' => 'Contact Us']);
});