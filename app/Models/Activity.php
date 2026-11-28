<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $guarded = [];

    public function toApi(): array
    {
        return [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'time' => Fmt::short($this->created_at),
            'type' => $this->type, // patient | report | payment
        ];
    }
}
