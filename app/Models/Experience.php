<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = "experiences";
    protected $fillable = ["date", "company", "location", "title", "description"];
    
}
