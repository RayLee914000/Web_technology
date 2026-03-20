<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class people extends Model
{
    use HasFactory;

    protected $table = "peoples";
    protected $guarded = [];
    const UPDATED_AT = Null;
    const CREATED_AT = Null;
}
