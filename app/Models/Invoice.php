<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];
    protected $casts = ['invoice_date' => 'date'];

    public function patient() { return $this->belongsTo(Patient::class); }

    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'patient' => $this->patient?->name ?? '',
            'amount' => (int) $this->amount,
            'status' => $this->status,
            'date' => Fmt::date($this->invoice_date),
            'description' => $this->description ?? '',
        ];
    }
}
