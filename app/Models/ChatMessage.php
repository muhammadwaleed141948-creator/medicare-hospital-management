<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }

    public function toApi(int $meId): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'time' => Fmt::short($this->created_at),
            'mine' => $this->user_id === $meId,
        ];
    }
}
