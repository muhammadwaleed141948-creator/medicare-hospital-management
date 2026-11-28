<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

/** In-app notification (named Alert to avoid clashing with Laravel's own notifications table). */
class Alert extends Model
{
    protected $guarded = [];
    protected $casts = ['read' => 'boolean'];

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'time' => Fmt::short($this->created_at),
            'read' => (bool) $this->read,
        ];
    }
}
