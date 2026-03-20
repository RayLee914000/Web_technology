<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\worker;
use App\Models\Task_type;
use App\Models\worker_task_type;
use App\Models\Task;

class WorkerController extends Controller
{
    //
    public function newWorker(Request $request){
        $v = Validator::make($request -> all(),[
           "name" => "required|string",
           "tasktypelist" => "required|string"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $worker = Worker::where("name", $request -> name) -> first();
        if($worker != null) return $this -> error("MSG_WORKER_NAME_EXISTS");
        $types = explode(",", $request -> tasktypelist);
        $types_id = [];
        foreach($types as $t){
            $v = Task_type::where("name", $t) -> first();
            if($v == null) return $this -> error("MSG_TASKTYPE_NOT_EXISTS");
            $types_id[] = $v -> id;
        }
        $worker = new Worker();
        $worker -> name = $request -> name;
        $worker -> asscess_token = password_hash($request -> name, PASSWORD_BCRYPT);
        $worker -> save();
        foreach($types_id as $idx){
           $w = new worker_task_type;
           $w -> worker_id = $worker -> id;
           $w -> task_type_id = $idx;
           $w -> save();
        }
        $worker = worker::where("id", $worker -> id) -> with("type","type.inputs") -> first();
        $state = (Task::where("worker_id" , $worker -> id) -> where("result" , null) -> get() == null);
        return $this -> success([
            "id" => $worker -> id,
            "name" => $worker -> name,
            "types" => $worker -> type,
            "id_idled" => $state,
            "created_at" => $worker -> created_at,
        ]);
    }

    public function editWorker(Request $request, $id){
        $v = Validator::make($request -> all(),[
            "name" => "required|string",
            "tasktypelist" => "required|string"
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $worker = Worker::where("name", $request -> name) -> first();
        if($worker == null || $worker -> id == $id){
            $types = explode(",", $request -> tasktypelist);
            $types_id = [];
            foreach($types as $t){
                $v = Task_type::where("name", $t) -> first();
                if($v == null) return $this -> error("MSG_TASKTYPE_NOT_EXISTS");
                $types_id[] = $v -> id;
            }
            $worker = Worker::find($id);
            if($worker == null) return $this -> error("MSG_WORKER_NAME_EXISTS");
            $worker -> name = $request -> name;
            $worker -> asscess_token = password_hash($worker -> name, PASSWORD_BCRYPT);
            $worker -> save();
            $types = worker_task_type::where("worker_id", $worker -> id) -> delete();
            foreach($types_id as $idx){
                $w = new worker_task_type;
                $w -> worker_id = $worker -> id;
                $w -> task_type_id = $idx;
                $w -> save();
            }
            $worker = worker::where("id", $worker -> id) -> with("type","type.inputs") -> first();
            $state = (Task::where("worker_id" , $worker -> id) -> where("result" , null) -> get() == null);
            return $this -> success([
                "id" => $worker -> id,
                "name" => $worker -> name,
                "types" => $worker -> type,
                "id_idled" => $state,
                "created_at" => $worker -> created_at,
            ]);
        }else{
            return $this -> error("MSG_WORKER_NAME_EXISTS");
        }
    }

    public function deleteWorker($id){
        $worker = worker::find($id);
        if($worker == null) return $this -> error("MSG_WORKER_NOT_EXISTS");
        $types = worker_task_type::where("worker_id", $worker -> id) -> delete();
        $worker -> delete();
        return $this -> success("");
    }
}
