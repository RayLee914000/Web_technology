<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class People extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = "people";
    const UPDATED_AT = NULL;
    const CREATED_AT = NULL;
}
