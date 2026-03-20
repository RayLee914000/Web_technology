<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company extends Model
{
    use HasFactory;
    protected $table = "companies";
    protected $guarded = [];
    const UPDATED_AT = Null;
    const CREATED_AT = Null;
}
