<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Auth::routes();

//Route::get('/home', 'HomeController@index')->name('home');

Route::group(['middleware' => 'auth'], function(){

    Route::get('/', ['as' => 'mainmenu', 'uses' => 'MainController@mainmenu']);

    //Route::get('/module/{module}/submodule/{submodule}/posts', ['as' => 'posts', 'uses' => 'PostController@getPosts']);
    Route::get('/module/{module}/posts', ['as' => 'posts', 'uses' => 'PostController@getPosts']);
    Route::get('/module/{module}/submodule/{submodule}/post/{post}', ['as' => 'content', 'uses' => 'PostController@getPostContent']);

    Route::group(['prefix' => 'dashboard'], function () {

        Route::get('/mainmenu', 'MainController@mainMenuDashboard');
        Route::get('/userprofile', 'MainController@profileDashboard');

        Route::get('/list_post', 'PostController@listPosts');
        Route::get('/new_post', 'PostController@newPost');
        Route::post('/save_post', 'PostController@saveNewPost');
        
        Route::get('/get_submodules/{id_module}', 'PostController@get_submodules');

        //Route::get('/get_component_name/{id_module}', 'PostController@get_name_of_component');

        Route::get('/showPost/{id_module}', 'PostController@showPost');
            

    });

});

