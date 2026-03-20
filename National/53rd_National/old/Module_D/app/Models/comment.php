<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Image as img;

class comment extends Model
{
    use HasFactory;
    protected $guarded = [];

    const UPDATED_AT = null;

    function image(){
        return $this -> belongsTo(img::class,"image_id");
    }
}
