<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\comment;
use Illuminate\Support\Facades\Validator;
use App\Models\Image;

class CommentController extends Controller
{
    //
    public function post_comment(Request $request, $image_id){
        $v = Validator::make($request -> all(),[
           "content" => "required|string",
           "replay" => "numeric"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE",
            "numeric" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v->errors()->first()!=null) return $this -> error($v->errors()->first());
        $data = $v -> safe() -> all();
        if(!isset($data['replay']))$data['replay'] = null;
        $image = Image::where("id",$image_id) -> first();
        if(!$image) return $this -> error("MSG_POST_NOT_EXISTS");
        $data['comment_id'] = $data['replay'];
        unset($data['replay']);
        $data['user_id'] = $request -> user -> id;
        $data['image_id'] = $image_id;
        $comment = Comment::create($data);
        $img = $comment -> image() -> first();
        return $this->success([
            "id" => $comment -> id,
            "content" => $comment -> content,
            "image" => [
                "id" => $img['id'],
                "url" => url($img['url']),
                "title" => $img['title'],
                "created_at" => str_replace(".000000Z","",$img['created_at'])
            ],
            "replay_comment" => [],
            "created_at" => str_replace(".000000Z","",$comment -> created_at)
        ]);
    }
}
