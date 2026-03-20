<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\People;

class CompanyController extends Controller
{
    //
    public function company(Request $re){
        $data = [];
        foreach(Company::all() -> toArray() as $company){
            $company["owner"] = People::find($company["owner"]);
            $company["contact"] = People::find($company["contact"]);
            $data[] = $company;
        }
        return view("company", ["data" => $data]);
    }

    public function set_company(){
        $data = [
            "id" => 0,
            "name" => "",
            "address" => "",
            "phone" => "",
            "email" => "",
            "owner" => [
                "id" => 0,
                "name" => "",
                "phone" => "",
                "email" => ""
            ],
            "contact" => [
                "id" => 0,
                "name" => "",
                "phone" => "",
                "email" => ""
            ],
            "stop" => 0
        ];
        if(isset($_GET['id'])){
            $data = Company::find($_GET['id']);
            $data["owner"] = People::find($data["owner"]);
            $data["contact"] = People::find($data["contact"]);
        }
        return view("set_company", ["data" => $data]);
    }

    public function set(Request $request){
        $data = $request -> post();
        if($data["id"] == 0){
            $a = People::query() -> create([
                "name" => $data["owner_name"],
                "phone" => $data["owner_phone"],
                "email" => $data["owner_email"]
            ]);
            $data["owner"] = $a -> id;
            $a = People::query() -> create([
                "name" => $data["contact_name"],
                "phone" => $data["contact_phone"],
                "email" => $data["contact_email"]
            ]);
            $data["contact"] = $a -> id;
            Company::query() -> create([
                "name" => $data["name"],
                "address" => $data["address"],
                "phone" => $data["phone"],
                "email" => $data["email"],
                "owner" => $data["owner"],
                "contact" => $data["contact"],
            ]);
        }else{
            $a = People::query() -> find($data["owner_id"]);
            $a -> name = $data["owner_name"];
            $a -> phone = $data["owner_phone"];
            $a -> email = $data["owner_email"];
            $a -> save();
            $a = People::query() -> find($data["contact_id"]);
            $a -> name = $data["contact_name"];
            $a -> phone = $data["contact_phone"];
            $a -> email = $data["contact_email"];
            $a -> save();
            $a = Company::query() -> find($data["id"]);
            $a -> name = $data["name"];
            $a -> address = $data["address"];
            $a -> phone = $data["phone"];
            $a -> email = $data["email"];
            $a -> save();
        }
        return redirect("/company");
    }

    public function ChangeMode(){
        $id = $_GET['id'];
        $stop = $_GET['state'];
        $c = Company::find($id);
        $c -> stop = ($stop == 0)? 1: 0;
        $c -> save();
    }
}
