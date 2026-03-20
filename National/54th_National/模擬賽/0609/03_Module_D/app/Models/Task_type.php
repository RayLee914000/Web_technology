<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task_type extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $hidden = ["deleted_at"];

    public function inputs(){
        return $this -> hasMany(Task_type_input::class,"task_type_id");
    }
}
