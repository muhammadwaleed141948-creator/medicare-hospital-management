<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $upcoming = Appointment::with(['doctor', 'patient'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();

        $perDay = Appointment::whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->pluck('scheduled_at')
            ->countBy(fn ($d) => $d->dayOfWeekIso);

        $weekly = [];
        for ($day = 1; $day <= 7; $day++) {
            $weekly[] = (int) ($perDay[$day] ?? 0); // Mon..Sun
        }

        return response()->json([
            'stats' => [
                'patients' => Patient::count(),
                'appointments' => Appointment::whereDate('scheduled_at', today())->count(),
                'doctors' => Doctor::count(),
                'beds' => Bed::where('is_occupied', false)->count(),
            ],
            'upcoming' => $upcoming?->toApi(),
            'activities' => Activity::latest()->take(5)->get()->map->toApi()->values(),
            'weekly' => $weekly,
        ]);
    }
}
