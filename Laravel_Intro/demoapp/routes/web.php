<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/status', function(){
    return 'Laravel Lab 2 Started';
});

Route::get('/hello', function(){
    return '<h1>Welcome to Laravel</h1>';
});

Route::get('/post/{id}', function($id){
    return "Post ID is: ". $id;
});

Route::get('/', function(){
    return view('home');
});

Route::get('/appname', function(){
    return config('app.name');
});

Route::get('/profile/{username?}', function($username = 'Guest'){
    return "Welcome ". $username;
});

Route::get('/dashboard', function(){
    return view('admin.dashboard');
});

Route::get('/json', function(){
    return response()->json([
        'status' => 'success',
        'message' => [
            'Laravel',
            'PHP',
            'Web Development'
        ]
    ]);
});

Route::view('/welcome', 'welcome');

Route::redirect('/old-contact', '/contact', 301);

Route::get('/college', function(){
    return config('lab_settings.college');
});

Route::prefix('v1')->group(function(){
    Route::get('/home', function(){
        return "Home Page";
    });
    
    Route::get('/about', function(){
        return "About Page";
    });

    Route::get('/contact', function(){
        return "Contact Page";
    });
});


Route::get('/environment', function(){
    if (app()->environment('local')) {
        return "Local Environment";
    }

    return "production Envirnoment";
});


Route::get('/student', function(){
    return "Student Page";
})->name('student');


Route::get('/database', function() {
    return env('DB_DATABASE');
});