<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = "abouts";
    protected $fillable = [
        'description',
        'skill1',
        'skill2',
        'skill3',
        'skill4',
        'image',
    ];

}
