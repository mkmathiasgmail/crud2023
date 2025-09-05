<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class Post extends Model
{
    protected $fillable = [
        'title',
        'body',
    ];


}