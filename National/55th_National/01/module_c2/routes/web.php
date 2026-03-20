<?php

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

use App\Http\Controllers\ServerController;


//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/' , [ServerController::class, 'main']);
Route::get('/heritages/{path}' , [ServerController::class, 'main']) -> where("path", ".*");
Route::get('/tags/{tag}', [ServerController::class, 'tag']);
Route::get('/search/', [ServerController::class, 'search']);
