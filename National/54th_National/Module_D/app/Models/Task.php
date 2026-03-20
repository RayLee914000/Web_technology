<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $hidden = ["task_type_id","user_id","worker_id"];

    public function type(){
        return $this -> belongsTo(\App\Models\Task_type::class,"task_type_id");
    }

    public function user(){
        return $this -> belongsTo(\App\Models\User::class,"user_id");
    }

    public function worker(){
        return $this -> belongsTo(\App\Models\worker::class,"worker_id");
    }
}
