<?php

namespace App\Http\Controllers;

use App\Models\Task_input;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Task;
use App\Models\Task_type;
use App\Models\Task_type_input;

class TaskController extends Controller
{
    //
    public function get_type(Request $request){
        $v = Validator::make($request -> all(),[
            "order_by" => Rule::in("created_at"),
            "order_type" => Rule::in("asc", "desc"),
        ]);
        if($v -> errors() -> first() != null) return $this -> error("MSG_WRONG_DATA_TYPE");
        $order_by = ($request -> order_by)??"created_at";
        $order_type = ($request -> order_type)??"asc";
        $page = ($request -> page)??1;
        $page_size = ($request -> page_size)??10;
        $task = Task_type::orderby($order_by, $order_type) -> with("inputs") -> get() -> toArray();
        $total = count($task);
        $tasks = array_splice($task, ($page - 1) * $page_size, $page_size);
        return $this -> success([
            "total_count" => $total,
            "post" => $tasks
        ]);
    }

    public function new_type(Request $request){
        $v = Validator::make($request -> all(),[
            "name" => "required|string",
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v -> errors() -> first()) return $this -> error($v -> errors() -> first());
        $tasks = Task_type::where("name", $request -> name) -> first();
        if($tasks != null) return $this -> error("MSG_TASKTYPE_NAME_EXISTS");
        foreach ($request -> inputs  as $i){
            $v = Validator::make($i,[
                "name" => "required|string",
                "type" => "required|string"
            ],[
                "required" => "MSG_MISSING_FIELD",
                "string" => "MSG_WRONG_DATA_TYPE",
            ]);
            if($v -> errors() -> first()) return $this -> error($v -> errors() -> first());
            $input = task_type_input::where("name", $i['name']) -> first();
            if($input != null) return $this -> error("MSG_TASKTYPE_INPUT_NAME_EXISTS");
        }
        $type = new Task_type;
        $type -> name = $request -> name;
        $type -> save();
        foreach($request -> inputs  as $i) {
            $input = new Task_type_input;
            $input -> task_type_id = $type -> id;
            $input -> name = $i['name'];
            $input -> type = $i['type'];
            $input -> save();
        }
        $task = Task_type:: with("inputs") -> find($type -> id);
        return $this -> success([
           $task
        ]);
    }
    public function get_task(Request  $request){
        $v = Validator::make($request -> all(),[
            "order_by" => Rule::in("created_at", "updated_at"),
            "order_type" => Rule::in("asc", "desc"),
        ]);
        if($v -> errors() -> first() != null) return $this -> error("MSG_WRONG_DATA_TYPE");
        $order_by = ($request -> order_by)??"created_at";
        $order_type = ($request -> order_type)??"asc";
        $page = ($request -> page)??1;
        $page_size = ($request -> page_size)??10;
        if(isset($request -> status)){
            $status = explode(",", $request -> status);
            $tasks = Task::orderby($order_by, $order_type) -> whereIn("status", $status) -> get() -> toArray();
        }else{
            $tasks = Task::orderby($order_by, $order_type) -> get() -> toArray();
        }
        $total = count($tasks);
        $task = array_splice($tasks, ($page - 1) * $page_size, $page_size);
        return $this -> success([
            "total_count" => $total,
            "posts" => $task
        ]);
    }
    public function del_type($id){
        $task = Task_type::find($id);
        if($task == null) return $this -> error("MSG_TASKTYPE_NOT_EXISTS");
        $task -> delete();
        return $this -> success("");
    }
}
