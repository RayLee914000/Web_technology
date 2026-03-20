<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserMiddleware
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
        $user = User::all() -> where("access_token", $token) -> first();
        if($user != null){
            $request -> user = $user;
            return $next($request);
        }
        return response([
           "success" => false,
           "message" => "MSG_INVALID_ACCESS_TOKEN"
        ]);
    }
}
