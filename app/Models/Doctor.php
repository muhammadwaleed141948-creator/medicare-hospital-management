<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $guarded = [];
    protected $casts = ['available' => 'boolean'];

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'specialty' => $this->specialty,
            'experience' => (int) $this->experience,
            'fee' => (int) $this->fee,
            'phone' => $this->phone,
            'available' => (bool) $this->available,
        ];
    }
}
