<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServerController extends Controller
{
    //

    public function getFile($path){
//        dd($path);
//        dd(explode("heritages/", $_SERVER["REQUEST_URI"])[1] . "/" . File::name($path));
        $out = [
            "name" => ucwords(str_replace("-" ," ", substr(File::name($path), 11, -1))),
            "date" => substr(File::name($path), 0,10),
            "url" => (explode("heritages/", $_SERVER["REQUEST_URI"])[1]??""). "/" . File::name($path),
            "draft" => false
        ];

        $file = explode("---", File::get($path));
        $head = trim($file[1]);
        $body = trim($file[2]);
        foreach(explode("\n", $head) as $item){
            $item = explode(": ", $item, 2);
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
        if(!isset($out["cover"])){
            foreach([".jpg", ".jpeg", ".png"] as $item){
                $p = public_path("content-pages/images/" . File::name($path) . $item );
                if(File::exists($p)){
                    $out["cover"] = url("public/content-pages/images/" . File::name($path) . $item );
                }
            }
        }
        if(str_contains($body, "<h1>") || str_contains($body, "<p>")) {
            if(preg_match("/<h1>(.+)<\h1>/", $body, $item)) $out["h1"] = $item[1];
            $out['body'] = [trim($body)];
        }else{
            $out["body"] = [];
            foreach(explode("\n", $body) as $item){
                if(str_contains($item, ".jpg")){
                    $out["body"][] = '<img src="' . url("/public/content-pages/images") . "/" .$item . '" alt="picture" />';
                }else{
                    $out["body"][] = "<p>" . $item . "</p>";
                }
            }
        }
        if(!isset($out["title"])){
            if(str_contains($body, "<h1>")){
                preg_match("/<h1>(.+)<\/h1>/", $body, $item);
                $out["title"] = $item[1];
            }else{
                $out["title"] = $out["name"];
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
        usort($out["folder"], function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        usort($out["file"], function ($a, $b) {
            return strcmp($b['name'], $a['name']);
        });
        return $out;
    }

    public function main(Request $request){
        $path = public_path("content-pages/" . $request -> path);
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

    public function tag(Request $request){
        $tag = $request -> tag;
        $out = [];
        foreach(File::allFiles(public_path("content-pages")) as $item){
            if(!str_contains($item -> getPath(), "images")){
                $file = $this -> getFile($item);
                if(isset($file["tags"]) && in_array($tag, $file["tags"])){
//                    $f = $this -> getFile($item);
//                    $f["url"] = str_replace("tags/$tag", "", $f["url"]);
                    $out["file"][] = $file;
                }
            }
        }
        usort($out["file"], function ($a, $b) {
            return strcmp($b['name'], $a['name']);
        });
        return view("folder", ["data" => $out]);
    }
    public function search(Request $request){
        $search = explode("/", $_GET['search']);
        $out = [];
        foreach(File::allFiles(public_path("content-pages/")) as $item){
            if(!str_contains($item -> getPath(), "images")){
                $file = $this -> getFile($item);
                foreach($search as $searchItem){
                    if(strpos($file["title"], $searchItem) !== false) $out["file"][] = $file;
                    else{
                        foreach($file["body"] as $body){
                            if(strpos($body, $searchItem) !== false) {
                                $out["file"][] = $file;
                                break;
                            }
                        }
                    }
                }
            }
        }
//        dd($out);
        return view("folder",["data" => $out]);
    }
}
