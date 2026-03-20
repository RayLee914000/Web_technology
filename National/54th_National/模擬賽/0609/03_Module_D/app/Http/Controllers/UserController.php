<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\User_quota_transaction;
use DateTime;
class UserController extends Controller
{
    //
    public function timeset($time){
        $t = new DateTime($time);
        return $t -> format("Y-m-d") . "T" . $t -> format("H:s:i");
    }

    public function test(){
        return response() -> json([
            "ss" => "test"
        ],200);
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

    public function logout(Request  $request){
        $request -> user -> access_token = null;
        $request -> user -> save();
        return $this -> success("");
    }

    public function register(Request $request){
        $v = Validator::make($request -> all(),[
            "email" => "required|email",
            "password" => "required|string",
            "nickname" => "required|string",
            "profile_image" => "required|mimes:jpg,png",
        ],[
            "required" => "MSG_MISSING_FIELD",
            "email" => "MSG_WRONG_DATA_TYPE",
            "string" => "MSG_WRONG_DATA_TYPE",
            "mimes" => "MSG_IMAGE_CAN_NOT_PROCESS"
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::where("email", $request -> email) -> first();
        if($user !== null) return $this -> error("MSG_USER_EXISTS");
        $user = new User;
        $user -> email = $request -> email;
        $user -> password_hash = password_hash($request -> password, PASSWORD_BCRYPT);
        $user -> nickname = $request -> nickname;
        $user -> profile_image = $request -> file("profile_image") -> store("public/image");;
        $user -> type = "USER";
        $user -> save();

        return $this -> success([
            "id" => $user -> id,
            "email" => $user -> email,
            "nickname" => $user -> nickname,
            "profile_image" => url($user -> profile_image),
            "type" => $user -> type,
            "created_at" => $this -> timeset($user -> created_at),
        ]);
    }
    public function new_quota(Request $request,$user_id){
        $v = Validator::make($request -> all(),[
            "value" => "required|numeric"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "numeric" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $user = User::find($user_id);
        if($user == null) return $this -> error("MSG_USER_NOT_EXISTS");
        $quota = new User_quota_transaction();
        $quota -> user_id = $user -> id;
        $quota -> value = $request -> value;
        $quota -> reason = "RECHARGE";
        $quota -> save();
        return $this -> success("");
    }

    public function leftquota(Request  $request){
        $user = $request -> user;
        $quota = user_quota_transaction::where("user_id", $user->id) -> get() -> toArray();
        $v = 0;
        foreach($quota as $q) $v += $q['value'];
        return $this -> success($v);
    }
}
