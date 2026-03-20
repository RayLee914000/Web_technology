<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class worker extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected  $hidden = ["asscess_token", "deleted_at"];

    public $timestamps = false;

    public function type(){
        return $this -> belongsToMany(\App\Models\Task_type::class, "worker_task_types", "worker_id","task_type_id");
    }
}
