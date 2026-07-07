<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerComment extends Model
{
    protected $fillable = [
        'blog_id',
        'name',
        'email',
        'comment',
        'parent_id',
        'status',
    ];
}
