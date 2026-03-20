<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    //
    public function login(Request $request){
        $v = Validator::make($request->all(),[
           "email" => "required|email",
           "password" => "required|string"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
        ]);
        if($v->errors()->first()!="")return $this->error($v->errors()->first());
        $check = [
            "email" => $request -> input("email"),
            "password" => $request -> input("password")
        ];
        if(Auth::attempt($check)){
            $user = User::where("email",$request -> input('email')) -> first();
            $user -> access_token = hash("sha256",$user->email);
            $user -> save();
            return $this -> success([
                "id" => $user -> id,
                "email" => $user -> email,
                "nickname" => $user -> nickname,
                "profile_image" => url($user -> profile_image),
                "type" => $user -> type,
                "access_token" => $user -> access_token
            ]);
        }else{
            return $this -> error("MSG_INVALID_LOGIN");
        }
    }
    public function register(Request $request){
        $v = Validator::make($request -> all(),[
           "email" => "required|email",
           "nickname" => "required|string",
           "password" => "required|string|min:4",
            "profile_image" => "required|mimes:jpg,png"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE",
            "email" => "MSG_WRONG_DATA_TYPE",
            "mimes" => "MSG_WRONG_DATA_TYPE",
            "min" => "MSG_PASSWORD_NOT_SECURE",
        ]);
        if($v->errors()->first()!="")return $this->error($v->errors()->first());
        $user = User::where("email",$request -> input("email")) -> first();
        if($user!=null) return $this -> error("MSG_USER_EXISTS");
        $data = $v -> safe() -> all();
        $data['profile_image'] = $request -> file("profile_image") -> store("public/image");
        $data['password'] = password_hash($request -> input("password"),PASSWORD_BCRYPT);
        $data['type'] = "USER";
        $user = User::create($data);
        return $this -> success([
            "id" => $user -> id,
            "email" => $user -> email,
            "nickname" => $user -> nickname,
            "profile_image" => url($user -> profile_image),
            "type" => $user -> type,
            "access_token" => $user -> access_token
        ]);
    }
    public function logout(Request $request){
        $token = str_replace("Bearer ","",$request -> header("Authorization"));
        $user = User::where("access_token",$token) -> first();
        $user -> access_token = Null;
        $user -> save();
        return response([
            "success" => true
        ],200);
    }
    public function image($user_id){
        $user = User::where("id",$user_id) -> first();
        if($user==null) return $this -> error("MSG_USER_NOT_EXISTS");
        $image = $user -> image() -> get();
        $data = [];
        foreach($image as $i){
            $data[] = [
                "id" => $i["id"],
                "url" => url($i['url']),
                "title" => $i['title'],
                "created_at" => str_replace(".000000Z","",$i['created_at']),
            ];
        }
        return $this -> success($data);
    }
}
