<?php

namespace App\Http\Controllers;

use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Image;
use App\Models\Image_view;

class ImageController extends Controller
{
    //
    public function search(Request $request){
        $v = Validator::make($request -> all(),[
            "order_by" => Rule::in("created_at","updated_at"),
            "order_type" => Rule::in("asc","desc"),
            "keyword" => "string",
            "page_size" => "min:1|max:100"
        ]);
        if($v->errors()->first()!=null) return $this -> error("MSG_WRONG_DATA_TYPE");
        $order_by = ($request -> order_by)??"created_at";
        $order_type = ($request -> order_type)??"desc";
        $keyword = ($request -> keyword)??"";
        $page = ($request -> page)??1;
        $page_size = ($request -> page_size)??10;
        $image = Image::orderBy($order_by,$order_type);
        if($keyword!==""){
            $image = $image -> where("title", "like", "%".$keyword."%") -> orWhere("description", "like", "%".$keyword."%");
        }
        $image = $image -> get() -> toArray();
        $image = array_splice($image,($page-1)*$page_size,$page_size);
        $data = [];
        foreach($image as $i){
            $data[] = [
                "id" => $i["id"],
                "url" => url($i['url']),
                "title" => $i['title'],
                "created_at" => str_replace(".000000Z","",$i['created_at'])
            ];
        }
        return $this -> success($data);
    }
    public function popular(Request $request){
        $page = ($request -> page)??1;
        $page_size = ($request -> page_size)??10;
        if($page_size<1||$page_size>100) return $this -> error("MSG_WRONG_DATA_TYPE");
        $images = Image::all();
        $image = [];
        foreach($images as $i){
            $image[] = [$i,$i->view()->get()];
        }
        usort($image,function($a,$b){
            if($a[1]>$b[1]) return -1;
            elseif($a[1]<$b[1]) return 1;
            else return 0;
        });
        $image = array_splice($image,($page-1)*$page_size,$page_size);
        foreach($image as $i){
            $data[] = [
                "id" => $i[0]["id"],
                "url" => url($i[0]['url']),
                "title" => $i[0]['title'],
                "created_at" => str_replace(".000000Z","",$i[0]['created_at'])
            ];
        }
        return $this -> success($data);
    }
    public function upload(Request $request){
        $v = Validator::make($request -> all(),[
           "title" => "required|string",
           "description" => "required|string",
           "image" => "required|mimes:jpg,png"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE",
            "mimes" => "MSG_INVALID_FILE_FORMAT"
        ]);
        if($v->errors()->first()!=null) return $this -> error("MSG_WRONG_DATA_TYPE");
        $data = $v -> safe() -> all();
        $data['url'] = $request -> file("image") -> store("/image");
        $size = getimagesize($request -> file("image"));
        $data['width'] = $size[0];
        $data['height'] = $size[1];
        $data['mimetype'] = $size['mime'];
        unset($data['image']);
        $data['user_id'] = $request -> user -> id;
        $image = Image::create($data);
        $num = count($image -> view() -> get() -> toArray());
        return $this -> success([
            "id" => $image -> id,
            "url" => url($image -> url),
            "author" => $image -> author()->get(),
            "title" => $image -> title,
            "description" => $image -> description,
            "width" => $image -> width,
            "height" => $image -> height,
            "mimetype" => $image -> mimetype,
            "view_count" => $num,
            "updated_at" => str_replace(".000000Z","",$image -> updated_at),
            "created_at" => str_replace(".000000Z","",$image -> created_at),
        ]);
    }
    public function put_image(Request $request, $image_id){
        $image = Image::where("id",$image_id) -> first();
        if(!$image) return $this -> error("MSG_POST_NOT_EXISTS");
        $v = Validator::make($request -> all(),[
            "title" => "string",
            "description" => "string"
        ]);
        $data = $v -> safe() -> all();
        $user = $request -> user;
        if($image->user_id!==$user->id) return $this -> error("MSG_PERMISSION_DENY");
        $image -> title = $data['title'];
        $image -> description = $data['description'];
        $image -> save();
        $num = count($image -> view() -> get() -> toArray());
        return $this -> success([
            "id" => $image -> id,
            "url" => url($image -> url),
            "author" => $image -> author()->get(),
            "title" => $image -> title,
            "description" => $image -> description,
            "width" => $image -> width,
            "height" => $image -> height,
            "mimetype" => $image -> mimetype,
            "view_count" => $num,
            "updated_at" => str_replace(".000000Z","",$image -> updated_at),
            "created_at" => str_replace(".000000Z","",$image -> created_at),
        ]);
    }
    public function get_image(Request $request, $image_id){
        $image = Image::where("id",$image_id) -> first();
        if(!$image) return $this -> error("MSG_POST_NOT_EXISTS");
        $view = [
            'user_id' => $request -> user -> id,
            'image_id' => $image_id
        ];
        Image_view::create($view);
        $num = count($image -> view() -> get() -> toArray());
        return $this -> success([
            "id" => $image -> id,
            "url" => url($image -> url),
            "author" => $image -> author()->get(),
            "title" => $image -> title,
            "description" => $image -> description,
            "width" => $image -> width,
            "height" => $image -> height,
            "mimetype" => $image -> mimetype,
            "view_count" => $num,
            "updated_at" => str_replace(".000000Z","",$image -> updated_at),
            "created_at" => str_replace(".000000Z","",$image -> created_at),
        ]);
    }
    public function del_image(Request $request,$image_id){
        $image = Image::where("id",$image_id) -> first();
        if(!$image) return $this -> error("MSG_POST_NOT_EXISTS");
//        dd($response -> user);
        if($image->user_id!==$request -> user -> id) return $this -> error("MSG_PERMISSION_DENY");
        $image -> delete();
        return response() -> json([
            "success" => true
        ],200);
    }

}
