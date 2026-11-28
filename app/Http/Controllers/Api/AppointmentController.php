<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function show(Appointment $appointment): JsonResponse
    {
        $appointment->load(['doctor', 'patient']);

        return response()->json([
            'appointment' => $appointment->toApi()
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where('available', true),
            ],
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0|max:120',
            'gender' => 'nullable|string|max:30',
            'phone' => 'required|string|max:30',
            'condition' => 'nullable|string|max:255',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $appointment = DB::transaction(function () use ($data) {
            $patient = Patient::create([
                'name' => $data['name'],
                'age' => $data['age'],
                'gender' => $data['gender'] ?? null,
                'phone' => $data['phone'],
                'condition' => $data['condition'] ?? null,
            ]);

            return Appointment::create([
                'doctor_id' => $data['doctor_id'],
                'patient_id' => $patient->id,
                'scheduled_at' => $data['scheduled_at'],
                'notes' => $data['notes'] ?? null,
                'status' => 'scheduled',
            ]);
        });

        $appointment->load(['doctor', 'patient']);

        return response()->json([
            'message' => 'Appointment booked successfully',
            'appointment' => $appointment->toApi(),
        ], 201);
    }
}
