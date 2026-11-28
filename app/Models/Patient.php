<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $guarded = [];
    protected $casts = ['last_visit' => 'date'];

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'age' => (int) $this->age,
            'gender' => $this->gender,
            'phone' => $this->phone,
            'condition' => $this->condition,
            'last_visit' => Fmt::date($this->last_visit),
            'blood_group' => $this->blood_group,
            'ward' => $this->ward,
        ];
    }
}
