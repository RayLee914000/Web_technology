<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServerController extends Controller
{
    //

    public function getFile($path){
        $out = [
            "name" => str_replace("-" ," ", substr(File::name($path), 11, -1)),
            "date" => substr(File::name($path), 0,10),
            "url" => $_SERVER["REQUEST_URI"] .(strpos($_SERVER["REQUEST_URI"],"heritages")? "/": "heritages/" ). File::name($path),
            "draft" => false
        ];
        $file = explode("---", File::get($path));
        $head = trim($file[1]);
        $body = trim($file[2]);
        foreach(explode("\n", $head) as $item){
            $item = explode(": ", $item,2);
            $out[$item[0]] = $item[1];
            if($item[0] == "tags"){
                $item[1] = str_replace(", " , "," , $item[1]);
                $out["tags"] = explode(",", $item[1]);
            }
            if($item[0] == "draft"){
                $out["draft"] = $item[1] == true;
            }
            if($item[0] == "cover"){
                $out["cover"] = url("/public/content-pages/images") . "/" .$item[1];
            }
        }
        if($out['name'] == "n"){
            dd($out);
        }
        if(!isset($out["cover"])){
            foreach([".jpg", ".jpeg", ".png"] as $item){
                if(File::exists($item)){}
            }
        }

        return $out;
    }

    public function getFolder($path){
        $out = ["folder" => [], "file" => []];
        foreach(File::directories($path) as $item){
            if(File::name($item) != "images"){
                $out["folder"][] = ["name" => File::name($item), "path" => $_SERVER["REQUEST_URI"] .  ((strpos($_SERVER["REQUEST_URI"],"heritages"))?"/":"heritages/") . File::name($item)];
            }
        }
        foreach(File::files($path) as $item){
            $out["file"][] = $this -> getFile($item);
        }
        uksort($out["folder"], function($a, $b){
            return strcmp($a, $b);
        });
        uksort($out["file"], function($a, $b){
            return strcmp($b, $a);
        });
        return $out;
    }

    public function main(Request $request){
        $path = public_path("content-pages/" . $request->path);
        if(File::isDirectory($path)){

            return view("folder", ["data" => $this -> getFolder($path)]);
        }
        foreach ([".html", ".txt"] as $item){
            if(File::exists($path . $item)){
                return view("file", ["data" => $this -> getFile($path . $item)]);
            }
        }
        abort(404);
    }
}
