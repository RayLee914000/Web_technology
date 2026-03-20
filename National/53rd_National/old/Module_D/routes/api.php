<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\CommentController;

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
Route::prefix("/auth") -> group(function(){
    Route::post("/login",[UserController::class,"login"]);
    Route::post("/register",[UserController::class,"register"]);
    Route::post("/logout",[UserController::class,"logout"]) -> middleware(App\Http\Middleware\AuthUserMiddleware::class);
});
Route::prefix("/images") -> group(function(){
    Route::get("search",[ImageController::class,"search"]);
    Route::get("popular",[ImageController::class,"popular"]);

});
Route::prefix("/images") -> middleware(App\Http\Middleware\AuthUserMiddleware::class) -> group(function(){
    Route::post("/upload",[ImageController::class,"upload"]);
    Route::put("/{image_id}",[ImageController::class,"put_image"]);
    Route::delete("/{image_id}",[ImageController::class,"del_image"]);
    Route::get("/{image_id}",[ImageController::class,"get_image"]);
    Route::post("/{image_id}/comments",[CommentController::class,"post_comment"]);
});
Route::delete("/comments/{comment_id}",[CommentController::class,"del_comment"]);
Route::get("/users/{user_id}/images",[UserController::class,"image"]);
