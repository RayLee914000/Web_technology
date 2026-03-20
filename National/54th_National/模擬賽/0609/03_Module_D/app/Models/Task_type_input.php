<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class task_type_input extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $hidden = ["id","task_type_id"];
}
