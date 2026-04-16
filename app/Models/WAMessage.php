<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WAMessage extends Model
{
    protected $fillable = [
        'title',
        'message', 
        'timestamp',
        'source'
    ];
}