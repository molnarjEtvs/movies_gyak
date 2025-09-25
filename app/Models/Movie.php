<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    public $table = "movies";
    public $primaryKey = "movie_id";
    public $timestamps = false;
    public $guarded = [];
}
