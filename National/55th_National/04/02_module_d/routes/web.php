<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

Route::view('/', "welcome");
Route::view("/login", "login");
Route::get("/logout", function(){
   session(["login" => false]);
   return redirect("/login");
});

Route::post("/login", function (Request $request){
    if($request -> verify == "admin")
        session(["login" => true]);
    else
        session(["error" => true]);
    return back();
});

Route::middleware(\App\Http\Middleware\check::class) -> group(function(){
    Route::get("/company", [\App\Http\Controllers\CompanyController::class, "company"]);
    Route::get("/set_company", [\App\Http\Controllers\CompanyController::class, "set_company"]);
    Route::post("set_company", [\App\Http\Controllers\CompanyController::class, "set"]);
    Route::get("ChangeMode", [\App\Http\Controllers\CompanyController::class, "ChangeMode"]);

    Route::get("/product", [\App\Http\Controllers\ProductController::class, "product"]);

    Route::get("/user", [\App\Http\Controllers\UserController::class, "User"]);
    Route::get("/set_user", [\App\Http\Controllers\UserController::class, "set_user"]);
    Route::post("/set_user", [\App\Http\Controllers\UserController::class, "set"]);
});

