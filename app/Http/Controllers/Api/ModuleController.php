<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\JsonResponse;

/** Read-only lists for the four hospital modules. The app searches on the loaded list. */
class ModuleController extends Controller
{
    public function patients(): JsonResponse
    {
        return $this->wrap(Patient::orderByDesc('last_visit')->get());
    }

    public function doctors(): JsonResponse
    {
        return $this->wrap(Doctor::orderBy('name')->get());
    }

    public function invoices(): JsonResponse
    {
        return $this->wrap(Invoice::with('patient')->orderByDesc('invoice_date')->orderByDesc('id')->get());
    }

    public function prescriptions(): JsonResponse
    {
        return $this->wrap(Prescription::with(['patient', 'doctor'])->orderByDesc('prescribed_at')->orderByDesc('id')->get());
    }

    private function wrap($items): JsonResponse
    {
        return response()->json(['data' => $items->map->toApi()->values()]);
    }
}
