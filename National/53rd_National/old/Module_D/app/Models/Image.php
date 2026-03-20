<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Image_view as view;
use App\Models\User as user;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function view(){
        return $this->hasMany(view::class,"image_id");
    }
    public function author(){
        return $this -> belongsTo(user::class,"user_id");
    }
}
