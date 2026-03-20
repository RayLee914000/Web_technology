<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Product;
use function Laravel\Prompts\alert;

class AdminController extends Controller
{
    //
    public function getProduct(){
//        dd(Company::all() -> toArray());
//        dd(Product::all());
//        return Product::find(1);
    }

    public function getCompany(){
        $company = [];
//        foreach(Company::all() -> toArray() as $item){
//            $item["owner"] = Product::find($item["owner"]);
//            $item["contact"] = Product::find($item["contact"]);
//            $company[] = $item;
//        }
        return $company;
    }

    public function login(Request $request){
        if($request -> password == "admin"){
            session(["login" => true]);
            return back();
        }else{
            session(["error" => true]);
            return back();
        }
    }

    public function main(Request $request){
        $action = $request -> action;
        if($action){
            return $this -> login($request);
        }
        abort(404);
    }
}
