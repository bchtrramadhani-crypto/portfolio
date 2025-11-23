<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home']);
});
Route::get('/home', function () {
    return view('home', ['title' => 'Home']);
});
Route::get('/koleksi', function () {
    return view('koleksi', ['title' => 'Galeri']);
});
Route::get('/about', function () {
    return view('about', ['title' => 'about']);
});
Route::get('/kontak', function () {
    return view('kontak', ['title' => 'kontak']);
});
Route::get('/blog', function () {
    return view('blog', ['title' => 'blog']);
});
Route::get('/komentar', function () {
    return view('komentar', ['title' => 'komentar']);
});