<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    protected $guarded = [];
    protected $casts = ['is_occupied' => 'boolean'];
}
