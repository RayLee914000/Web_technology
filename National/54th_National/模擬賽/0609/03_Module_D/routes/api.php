<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\UserMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return "asdfas";
//});

Route::prefix("/user") -> group(function (){
    Route::post("/login", [UserController::class, "login"]);
    Route::post("/logout", [UserController::class, "logout"]) -> middleware(UserMiddleware::class);
    Route::post("/register", [UserController::class, "register"]);
    Route::get("/leftquota", [UserController::class, "leftquota"]) -> middleware(UserMiddleware::class);
});

Route::prefix("/user") -> middleware(AdminMiddleware::class) -> group(function(){
   Route::post("/quota/{user_id}", [UserController::class, "new_quota"]);
});

Route::prefix("/task") -> middleware(AdminMiddleware::class) -> group(function(){
   Route::get("/type", [TaskController::class, "get_type"]);
   Route::post("/type", [TaskController::class, "new_type"]);
   Route::get("/", [TaskController::class, "get_task"]);

   Route::delete("/type/{type_id}", [TaskController::class, "del_type"]);
});