<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $guarded = [];
    protected $casts = ['prescribed_at' => 'date', 'medicines' => 'array'];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'patient' => $this->patient?->name ?? '',
            'doctor' => $this->doctor?->name ?? '',
            'date' => Fmt::date($this->prescribed_at),
            'medicines' => $this->medicines ?? [],
            'notes' => $this->notes ?? '',
        ];
    }
}
