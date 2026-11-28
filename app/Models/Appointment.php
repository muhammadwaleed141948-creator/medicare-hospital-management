<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $guarded = [];
    protected $casts = ['scheduled_at' => 'datetime'];

    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function patient() { return $this->belongsTo(Patient::class); }

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'doctor' => $this->doctor?->name ?? '',
            'specialty' => $this->doctor?->specialty ?? '',
            'time' => Fmt::when($this->scheduled_at),
            'patient' => $this->patient?->name ?? '',
            'room' => $this->room ?? '',
            'notes' => $this->notes ?? '',
        ];
    }
}
