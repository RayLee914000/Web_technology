<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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
        if($token == null) return response([
            "success" => false,
            "message" => "MSG_INVALID_ACCESS_TOKEN"
        ]);
        $user = User::where("access_token", $token) -> first();
        if($user != null){
            if($user->type == "ADMIN"){
                $request -> user = $user;
                return $next($request);
            }else{
                return response([
                    "success" => false,
                    "message" => "MSG_PERMISSION_DENY"
                ]);
            }
        }
        return response([
            "success" => false,
            "message" => "MSG_INVALID_ACCESS_TOKEN"
        ]);
    }
}
