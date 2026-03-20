<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function success ($data){
        return response([
            "success" => true,
            "data" => $data
        ],200);
    }

    public function error ($msg){
        $message = [
            "MSG_INVALID_LOGIN" => 403,
            "MSG_USER_EXISTS" => 409,
            "MSG_INVALID_ACCESS_TOKEN" => 401,
            "MSG_PERMISSION_DENY" => 403,
            "MSG_MISSING_FIELD" => 400,
            "MSG_WRONG_DATA_TYPE" => 400,
            "MSG_IMAGE_CAN_NOT_PROCESS" => 400,
            "MSG_TASK_NOT_EXISTS" => 404,
            "MSG_TASK_TYPE_NAME_EXISTS" => 409,
            "MSG_USER_QUOTA_IS_EMPTY" => 409,
            "MSG_USER_NOT_EXISTS" => 404,
            "MSG_NO_TASK_PENDING" => 404,
            "MSG_TASKTYPE_NOT_EXISTS" => 404,
            "MSG_WORKER_NOT_EXISTS" => 404,
            "MSG_TASKTYPE_TYPE_ERROR" => 400,
            "MSG_TASKTYPE_NAME_EXISTS" => 409,
            "MSG_WORKER_NAME_EXISTS" => 409,
            "MSG_TASK_IS_END" => 400,
        ];
        return response([
            "success" => false,
            "message" => $msg,
            "data" => []
        ],$message[$msg]);
    }
}
