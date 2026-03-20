<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = str_replace("Bearer ", "",$request -> header("X-Authorization"));
        if($token==null) return response() -> json([
            "success" => false,
            "message" => "MSG_INVALID_ACCESS_TOKEN",
            "data" => []
        ], 401);
        $user = User::where("access_token", $token) -> first();
        if($user != null && $user -> type == "ADMIN"){
            $request -> user = $user;
            return $next($request);
        }else{
            return response() -> json([
                "success" => false,
                "message" => "MSG_INVALID_ACCESS_TOKEN",
                "data" => []
            ],401);
        }
    }
}
