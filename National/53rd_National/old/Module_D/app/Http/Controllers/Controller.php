<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function success($data){
        return response([
            "success" => true,
            "data" => $data
        ],200);
    }
    public function error($message){
        $msg = [
            "MSG_INVALID_LOGIN" => "403",
            "MSG_USER_EXISTS" => "409",
            "MSG_PASSWORD_NOT_SECURE" => "409",
            "MSG_PERMISSION_DENY" => "403",
            "MSG_MISSING_FIELD" => "400",
            "MSG_WRONG_DATA_TYP" => "400",
            "MSG_POST_NOT_EXISTS" => "404",
            "MSG_COMMENT_NOT_EXISTS" => "404",
            "MSG_USER_NOT_EXISTS" => "404",
            "MSG_INVALID_FILE_FORMAT" => "400",
        ];
        return response([
            "success" => false,
            "message" => $message
        ],$msg[$message]);
    }
}
