<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //
    public function user(Request $request){
        $data = [];
        foreach(User::all() -> toArray() as $u){
            $data[] = $u;
        }
        return view("user", ["data" => $data]);
    }
    public function set_user(Request $request){

        $data = [
            "id" => 0,
            "name" => "",
            "email" => "",
            "pass" => ""
        ];
        if(isset($_GET['id'])){
            $data = User::find($_GET['id']);
        }
        return view("set_user", ["data" => $data]);
    }

    public function set(Request $request){
        $data = $request -> post();
        if($data["id"] == 0){
            if(User::where("email", $data["email"]) -> get())
                return back();

            User::query() -> create([
                "name" => $data["name"],
                "email" => $data["email"],
                "pass" => $data["pass"],
            ]);
        }else{
            $u = User::find($data["id"]);
            $u -> name = $data["name"];
            $u -> save();
        }
        return redirect("/user");
    }
}
