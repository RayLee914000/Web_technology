<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    //
    public function product(Request $request){
        $data = [];
        foreach(Product::all() -> toArray() as $p){
            $data[] = $p;
        }
        return view("product", ["data" => $data]);
    }
}
