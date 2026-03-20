<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Middleware\check;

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

//Route::get('/', function () {
//    return view('welcome');
//});
Route::view("/", "welcome");
Route::view("/login", "login");
Route::post("/login", function(Request $request){
    if($request -> verify == "admin")
        session(["login" => true]);
    else
        session(["error" => true]);
    return back();
});
Route::middleware(check::class) -> group(function(){
   Route::get("company", []);
});
