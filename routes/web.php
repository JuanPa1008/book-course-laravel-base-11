<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/test', function(){
  // return "Welcome";
//});


Route::get('/test', function(){
    return view("test");
 });

// Route::get('/crud', function(){
//    return view("crud/index");
// });

Route::get('/crud', function(){

    $age  = 22;
    $data = ['name' => 'Juan','age' => '22'];

    return view('crud/index',$data);
});