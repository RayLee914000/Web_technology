<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\FlareClient\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Task;
use App\Models\Task_type;
use App\Models\Task_type_input;

class TaskController extends Controller
{
    //
    public function all_type(Request $request){
        $v = Validator::make($request -> all(),[
            "order_by" => Rule::in("create_at"),
            "order_type" => Rule::in("asc", "desc"),
        ]);
        if($v -> errors() -> first() != null) return $this -> error("MSG_WRONG_DATA_TYPE");
        $order_by = ($request -> order_by)??"created_at";
        $order_type = ($request -> order_type)??"asc";
        $page = ($request -> page)??1;
        $page_size = ($request -> page_size)??10;
        $task = Task_type::orderby($order_by, $order_type) -> with('inputs') -> get() -> toArray();
        $tasks = array_splice($task, ($page - 1) * $page_size, $page_size);
        return $this -> success([
            "total_count" => count($task),
            "post" => $tasks
        ]);
    }
    public function new_type(Request $request){
        $v = Validator::make($request->all(), [
            "name" => "required|string",
            "inputs" => "required|array",
            "inputs.name" => "required|string",
            "inputs.type" => ["required",Rule::in("string", "number", "boolean")]
        ],[
            "required" => "MSG_MISSING_FIELD",
            "string" => "MSG_WRONG_DATA_TYPE",
            "inputs.type.in" => "MSG_WRONG_DATA_TYPE"
        ]);
        if($v -> errors() -> first() != null) return $this -> error($v -> errors() -> first());
        $type = Task_type::where("name", $request -> name);
        if($type!=null) return $this -> error("MSG_TASKTYPE_INPUT_NAME_EXISTS");
        $type = new Task_type();
        $type -> name = $request -> name;
        $type -> save();
        $input = new Task_type_input();
        $input -> task_type_id = $type -> id;
        $input -> name = $request -> inputs["name"];
        $input -> type = $request -> inputs["type"];
        $input -> save();
        return $this -> success([
           "id" => $type -> id,
           "name" => $type -> name,
           "inputs" => [
               "name" => $input -> name,
               "type" => $input -> type,
           ],
            "created_at" => $type -> created_at
        ]);
    }

    public function search_task(Request $request){
        $v = Validator::make($request -> all(),[
            "order_by" => Rule::in("created_at", "updated_at"),
            "order_type" => Rule::in("asc", "desc"),
        ]);
        if($v -> errors() -> first() != null) return $this -> errors("MSG_WRONG_DATA_TYPE");
        $order_by = ($request -> order_by)?? "created_at";
        $order_type = ($request -> order_type)?? "desc";
        $page = ($request -> page)?? 1;
        $page_size = ($request -> page_size)?? 10;
        $all = Task:: orderby($order_by, $order_type);
        if(isset($request -> status)) {
            $status = explode(",", $request->status);
            $all = $all -> whereIn("status", $status);
        }

        $all = $all -> get()->toArray();
        $all = array_map(function($a){
            unset($a['result']);
            return $a;
        }, $all);
        $total = count($all);
        $tasks = array_splice($all, ($page-1) * $page_size, $page_size);
        return $this -> success([
            "total_count" => $total,
            "posts" => $tasks
        ]);
    }
    public function search(Request $request, $task_id){
        $task = Task::where("id", $request -> task_id) -> with("type", "type.inputs", "user", "worker", "worker.type","worker.type.inputs") -> first();
        if($task == null) return $this -> error("MSG_TASK_NOT_EXISTS");
        $state = (Task::where("worker_id" , $task -> worker -> id) -> where("result" , null) -> get() == null);
        return $this -> success([
            "id" => $task -> id,
            "type" => $task -> type,
            "user" => [
                "id" => $task -> user -> id,
                "email" => $task -> user -> email,
                "nickname" => $task -> user -> nickname,
                "profile_image" => url($task -> user -> profile_image),
                "type" => $task -> user -> type,
                "created_at" => $task -> user -> created_at,
            ],
            "worker" => [
                "id" => $task -> worker -> id,
                "name" => $task -> worker -> name,
                "types" => $task -> worker -> type,
                "id_idled" => $state,
                "created_at" => $task -> worker -> created_at,
            ],
            "status" => $task -> status,
            "result" => url($task -> result),
            "updated_at" => $task -> updated_at,
            "created_at" => $task -> created_at,
        ]);
    }
    public function del_type($id){
        $type = Task_type::find($id);
        if($type == null) return $this -> error("MSG_TASKTYPE_NOT_EXISTS");
        $type -> delete();
        return $this -> success("");
    }

    public function del_task($id){
        $task = Task::find($id);
        if($task == null) return $this -> error("MSG_TASK_NOT_EXISTS");
        if($task -> result != null) return $this -> error("MSG_TASK_IS_END");
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $task -> delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        return $this -> success("");
    }

}
