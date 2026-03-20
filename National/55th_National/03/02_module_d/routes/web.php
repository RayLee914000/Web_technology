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
use App\Http\Controllers\AdminController;
use App\Http\Middleware\check;

Route::get('/', function () {
    return view('welcome');
});
Route::view("/login", "login");
Route::post("/login", [AdminController::class, "login"]);

Route::middleware(check::class) -> group(function(){
    Route::get("/logout", function(){
        session(["login" => false]);
        return redirect("/");
    });
    Route::get("/company", [AdminController::class, "company"]);
    Route::get("/product", [AdminController::class, "product"]);
    Route::view("/create_company", "set_company");
    Route::post("/create_company", [AdminController::class, "create_company"]);

    Route::post("/update_company", [AdminController::class, "update_company"]);
    Route::get("/update_company", [AdminController::class, "update_company_page"]);
});
