<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkerController;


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
//    return $request->user();
//});

Route::prefix("user") -> group(function(){
    Route::post("/login",[UserController::class, "login"]);
    Route::post("/logout",[UserController::class, "logout"]) -> middleware(UserMiddleware::class);
    Route::post("/register",[UserController::class, "register"]);
    Route::get("/leftquota",[UserController::class, "leftquota"]) -> middleware(UserMiddleware::class);
});
Route::prefix("/task") -> group(function(){
    Route::get("/",[TaskController::class, "search_task"]) -> middleware(UserMiddleware::class);
});

Route::prefix("/user") -> middleware(AdminMiddleware::class) -> group(function(){
    Route::post("/quota/{user_id}",[UserController::class, "new_quota"]);
    Route::get("/",[UserController::class, "userList"]);
    Route::put("/{user_id}",[UserController::class, "editUser"]);
    Route::post("/",[UserController::class, ""]);
});
Route::prefix("/task") -> middleware(AdminMiddleware::class) -> group(function(){
    Route::get("/type",[TaskController::class, "all_type"]);
    Route::post("/type",[TaskController::class, "new_type"]);
//    Route::post("/",[TaskController::class, "new_task"]);
    Route::get("/{task_id}",[TaskController::class, "search"]);
    Route::delete("type/{type_id}", [TaskController::class,"del_type"]);
    Route::delete("cancel/{task_id}", [TaskController::class, "del_task"]);
});

Route::prefix("/worker") -> middleware(AdminMiddleware::class) -> group(function(){
    Route::post("/", [WorkerController::class, "newWorker"]);
    Route::put("/{worker_id}", [WorkerController::class, "editWorker"]);
    Route::delete("/{worker_id}", [WorkerController::class, "deleteWorker"]);
});
