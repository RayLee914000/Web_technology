<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServerController extends Controller
{
    //
    public function getFile($path, $state = true){
        $out = [
            "name" => ucwords(str_replace("-", " ", substr(File::name($path), 11))),
            "date" => substr(File::name($path), 0 , 10),
            "draft" => false,
        ];
        if($state)
            $out["url"] = explode("content-pages", $path -> getPath())[1] . "/" . File::name($path);
        $file = explode("---", File::get($path));
        $head = trim($file[1]);
        $body = trim($file[2]);
        foreach (explode("\n", $head) as $item){
            $item = explode(":", $item, 2);
            $item[1] = trim($item[1]);
            $out[$item[0]] = $item[1];
            if($item[0] == "tags")
                $out[$item[0]] = explode(",", str_replace(", ", ",", $item[1]));
            if($item[0] == "draft")
                $out[$item[0]] = $item[1] == true;
            if($item[0] == "cover")
                $out[$item[0]] = url("/public/content-pages/images") . "/" . $item[1];
        }
        if(!isset($out["cover"])){
            foreach([".png", ".jpg", ".jpeg"] as $item){
                if(File::exists(public_path("content-pages/images") . "/" . File::name($path) . $item))
                    $out["cover"] = url("/public/content-pages/images") . "/" . File::name($path) . $item;
            }
        }
        if(str_contains($body, "<h1>") || str_contains($body, "<h1>")){
            if(preg_match("/<h1>(.+)<\/h1>/", $body, $item))$out["h1"] = $item[1];
            $out["body"] = [trim($body)];
        }else{
            foreach(explode("\n", $body) as $item){
                if(str_contains($item, ".jpg")){
                    $out["body"][] = "<img src='" . url("/public/content-pages/images") . "/". $item . "' alt='圖片'>";
                }else{
                    $out["body"][] = "<p>" . $item . "</p>";
                }
            }
        }
        if(!isset($out["title"])){
            $out["title"] = (isset($out["h1"]))? $out["h1"]: $out["name"];
        }
        return $out;
    }
    public function getFolder($path){
        $out = ["folder" => [], "file" => []];
        foreach(File::directories($path) as $item){
            if(!str_contains("images", File::name($item)))
                $out["folder"][] = ["name" => File::name($item),
                    "url" => $_SERVER["REQUEST_URI"] .  ((strpos($_SERVER["REQUEST_URI"],"heritages"))?"/":"heritages/") . File::name($item)
                ];
        }
        foreach(File::files($path) as $item){
            $out["file"][] = $this -> getFile($item);
        }
        usort($out["folder"], function($a, $b){
            return strcmp($a["name"], $b["name"]);
        });
        usort($out["file"], function($a, $b){
            return strcmp($b["name"], $a["name"]);
        });
//        dd($out);
        return $out;
    }

    public function main(Request $request){
        $path = public_path("content-pages") . "/" . $request -> path;
        if(File::isDirectory($path)){
            return view("folder", ["data" => $this -> getFolder($path)]);
        }else{
            foreach([".html", ".txt"] as $item){
                if(File::exists($path . $item))
                    return view("file", ["data" => $this -> getFile($path . $item, false)]);
            }
        }
        abort(404);
    }

    public function tags(Request $request){
        $out = [];
        $tag = $request -> tag;
        foreach(File::allFiles(public_path("content-pages")) as $item){
            if(!str_contains($item -> getPath(), "images")){
                $file = $this -> getFile($item);
                if(isset($file["tags"]) && in_array($tag, $file["tags"])) $out["file"][] = $file;
            }
        }
        usort($out["file"], function($a, $b){
            return strcmp($b["name"], $a["name"]);
        });
        return view("folder", ["data" => $out]);
    }
//0 => "Lyon's Secrets on Foot"
//1 => "The Cathedral Of"
    public function search(){
        $search = explode("/", $_GET['search']);
        $out = ["file" => []];
        foreach($search as $s){
            $state = false;
            foreach(File::allFiles(public_path("content-pages")) as $item){
                if(!str_contains($item -> getPath(), "images")){
                    $file = $this -> getFile($item);
                    if(str_contains($file["title"], $s) && !$state){
                        $out["file"][] = $file;
                        $state = true;
                    }else{
                        foreach($file["body"] as $b){
                            if(str_contains($b, $s) && !$state){
                                $out["file"][] = $file;
                                $state = true;
                            }
                        }
                    }
                }
            }
        }


        usort($out["file"], function($a, $b){
            return strcmp($b["name"], $a["name"]);
        });
        return view("folder", ["data" => $out]);
    }
}
