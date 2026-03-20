<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task_type extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public $timestamps = false;

    protected $delete = ["deleted_at"];

    protected $hidden = ["deleted_at", "task_type_input", "pivot"];

    public function inputs(){
        return $this -> hasMany(Task_type_input::class,"id");
    }
}
