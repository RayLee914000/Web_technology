<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServerController extends Controller
{
    //

    public function getFile($path){
        $file = File::get($path);
        $out = [
            "name" => File::name($path),
            "url" => explode("content-pages\\", url($path))[1]
        ];
        return $out;
    }

    public function main(Request $request){
        $search = public_path("content-pages") . "\\" . $request -> search;
        $out = ["file" => [], "folder" => []];
        if(File::isDirectory($search)){
            foreach (File::directories($search) as $dir){
                if(!str_contains($dir, "images")) {
                    $out["folder"][] = ["name" => File::name($dir), "url" => explode("content-pages\\", $dir)[1]];
                }
            }
            foreach(File::files($search) as $f){
                $out["file"][] = $this -> getFile($f);
            }
            return view("folder", ["data" => $out]);
        }
        foreach([".html", ".txt"] as $item){
            if(File::exists($search . $item))
                return view("file", ["data" => $this -> getFile($search . $item)]);
        }
        abort(401);
    }
}
