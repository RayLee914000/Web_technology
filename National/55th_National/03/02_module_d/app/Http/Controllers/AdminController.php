<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\company;
use App\Models\product;
use App\Models\people;


class AdminController extends Controller
{
    //
    public function login(Request $request){
        if($request -> password == "admin")
            session(["login" => true]);
        else
            session(["error" => true]);
        return back();
    }

    public function company(Request $request){
        $data = [];
        $all_company = company:: all() -> toArray();
        foreach ($all_company as $item) {
            $item["owner"] = people::find($item["owner"]) -> toArray();
            $item["contact"] = people::find($item["contact"]) -> toArray();
            $data[] = $item;
        }
        return view("/company", ["data" => $data]);
    }

    public function product(Request $request){
        $all_product = product::all() -> toArray();
        $data = [];
        foreach($all_product as $p){
            $p["company"] = company::find($p["company"]) -> toarray();
            $data[] = $p;
        }
        return view("/product", ["data" => $data]);

    }

    public function create_company(Request $request){
        $post = $request -> post();
        $owner = people::query() -> create([
            "name" => $post["owner_name"],
            "mobile" => $post["owner_phone"],
            "email" => $post["owner_email"],
        ]);
        $contact = people::query() -> create([
            "name" => $post["contact_name"],
            "mobile" => $post["contact_phone"],
            "email" => $post["contact_email"],
        ]);
        company::query() -> create([
            "name" => $post["name"],
            "address" => $post["address"],
            "telephone" => $post["telephone"],
            "email" => $post["email"],
            "owner" => $owner -> id,
            "contact" => $contact -> id,
        ]);
        return redirect("company");
    }

    public function update_company(Request $request){
        $input = $request -> only(["stop"]);
        $id = $request -> input("id");
        $company = company::find($id);
        $company -> update($input);
    }

    public function update_company_page(Request $request){
        $company = company::find($_GET['id']) -> toArray();
        $company["owner"] = people::find($company["owner"]) -> toArray();
        $company["contact"] = people::find($company["contact"]) -> toArray();
        return view("update_company", ["data" => $company]);
    }
}
