<?php

namespace App\Http\Controllers;

use App\Models\User;
//use App\Models\user_quota_transactions;
use App\Models\user_quota_transactions as quota;
use http\Env\Response;
use Illuminate\Http\Request;
use DateTime;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    //
    public function timeset($time){
        $date = new DateTime($time);
        return $date->format("Y-m-d\TH:i:s");
    }

    public function login(Request $request){
        $v = Validator::make($request->all(),[
            "email" => "required|email",
            "password" => "required|string"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::where("email", $request -> email) -> first();
        if(!$user) return $this -> error("MSG_INVALID_LOGIN");
        if (Hash::check($request->password, $user->password_hash)) {
            $user -> access_token = hash("sha256", $user -> email);
            $user -> save();
            return $this -> success([
               "id" => $user -> id,
                "email" => $user -> email,
                "nickname" => $user -> nickname,
                "profile_image" => url($user -> profile_image),
                "type" => $user -> type,
                "access_token" => $user -> access_token,
                "created_at" => $this -> timeset($user -> created_at)
            ]);
        } else {
            return $this->error("MSG_INVALID_LOGIN");
        }
    }
    function logout(Request $request){
        $v = Validator::make($request->all(),[
            "email" => "required|email",
            "password" => "required|string"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::where("email", $request -> email) -> first();
        if(!$user) return $this -> error("MSG_INVALID_LOGIN");
        if (Hash::check($request->password, $user->password_hash)) {
            if($user -> id != $request -> user -> id){
                return $this -> error("MSG_INVALID_ACCESS_TOKEN");
            }else{
                $user -> access_token = null;
                $user -> save();
                return $this -> success([]);
            }
        } else {
            return $this->error("MSG_INVALID_LOGIN");
        }
    }
    function register(Request $request){
        $v = Validator::make($request -> all(),[
            "email" => "required|email",
            "password" => "required|string",
            "nickname" => "required|string",
            "profile_image" => "required|mimes:jpg,png"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
            "mimes" => "MSG_IMAGE_CAN_NOT_PROCESS",
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::where("email", $request -> email) -> first();
        if($user != null) return $this -> error("MSG_USER_EXISTS");
        $data = $v -> safe() -> all();
        $data['profile_image'] = $request -> file("profile_image") -> store("public/image");
        $data['password_hash'] = password_hash($request -> input("password"), PASSWORD_BCRYPT);
        $data['type'] = "USER";
        unset($data['password']);
        $user = User::create($data);
        return $this -> success([
            "id" => $user -> id,
            "email" => $user -> email,
            "nickname" => $user -> nickname,
            "profile_image" => url($user -> profile_image),
            "type" => $user -> type,
            "created_at" => $user -> created_at,
        ]);
    }
    public function new_quota(Request $request, $id){
        $v = Validator::make($request -> all(),[
            "value" => "required|numeric"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "number" => "MSG_WRONG_DATA_TYPE",
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::find($id);
        if($user == null) return $this -> error("MSG_USER_NOT_EXISTS");
        $quota = new quota();
        $quota -> user_id = $id;
        $quota -> value = $request -> value;
        $quota -> reason = "RECHARGE";
        $quota -> save();
        return $this -> success("");
    }

    public function userList(){
        $users = User::all();
        return $this -> success([
            "total_count" => count($users),
            "users" => $users
        ]);
    }

    public function editUser(Request $request, $id){
        $v = Validator::make($request -> all(),[
            "email" => "required|email",
            "password" => "required|string",
            "nickname" => "required|string",
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
        ]);
        if($v -> errors() -> first() != null) return $this->error($v -> errors() -> first());
        $user = User::find($id);
        if($user == null) return $this -> error("MSG_USER_NOT_EXISTS");
        $user -> email = $request -> email;
        $user -> password_hash = password_hash($request -> password, PASSWORD_BCRYPT);
        $user -> nickname = $request -> nickname;
        $user -> save();
        return $this -> success($user);
    }

    public function leftquota(Request $request){
        $quotas = quota::where("user_id", $request -> id) -> get() -> toArray();
        $count = 0;
        foreach($quotas as $q){
            $count += $q -> value;
        }
        return $this -> success($count);
    }
}
