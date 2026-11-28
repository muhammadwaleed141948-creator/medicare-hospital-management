<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Alert;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\ChatMessage;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;

class MediCareSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Users (login: ahmed@medicare.com / password) ----
        $ahmed = User::create(['name' => 'Dr. Ahmed', 'email' => 'ahmed@medicare.com', 'phone' => '+92 300 1234567', 'role' => 'doctor', 'password' => 'password']);
        $reception = User::create(['name' => 'Reception', 'email' => 'reception@medicare.com', 'phone' => '+92 61 1234567', 'role' => 'staff', 'password' => 'password']);

        // ---- Patients ----
        $patients = collect([
            ['Sara Khan', 34, 'Female', '0300-1112233', 'Hypertension', 0, 'B+', 'OPD'],
            ['Bilal Ahmad', 52, 'Male', '0301-2223344', 'Diabetes Type 2', 1, 'O+', 'Ward 3'],
            ['Ayesha Noor', 28, 'Female', '0302-3334455', 'Pregnancy checkup', 2, 'A+', 'Maternity'],
            ['Hamza Ali', 41, 'Male', '0303-4445566', 'Fractured arm', 3, 'AB+', 'Ortho'],
            ['Fatima Zahra', 63, 'Female', '0304-5556677', 'Heart failure', 4, 'O-', 'CCU'],
            ['Usman Tariq', 19, 'Male', '0305-6667788', 'Asthma', 5, 'A-', 'OPD'],
            ['Maryam Iqbal', 45, 'Female', '0306-7778899', 'Migraine', 6, 'B-', 'OPD'],
        ])->map(fn ($p) => Patient::create([
            'name' => $p[0], 'age' => $p[1], 'gender' => $p[2], 'phone' => $p[3], 'condition' => $p[4],
            'last_visit' => now()->subDays($p[5])->toDateString(), 'blood_group' => $p[6], 'ward' => $p[7],
        ]));

        // ---- Doctors ----
        $doctors = collect([
            ['Dr. Ali Raza', 'Cardiologist', 12, 3000, true],
            ['Dr. Hina Malik', 'Gynecologist', 9, 2500, true],
            ['Dr. Kamran Shah', 'Orthopedic Surgeon', 15, 3500, false],
            ['Dr. Zainab Qureshi', 'Pediatrician', 7, 2000, true],
            ['Dr. Imran Butt', 'Neurologist', 11, 3200, false],
            ['Dr. Sana Javed', 'Dermatologist', 6, 2200, true],
        ])->map(fn ($d, $i) => Doctor::create([
            'name' => $d[0], 'specialty' => $d[1], 'experience' => $d[2], 'fee' => $d[3],
            'phone' => '0311-100000' . ($i + 1), 'available' => $d[4],
        ]));

        // ---- Appointments: next one in 2 hours + a full week of history/schedule ----
        Appointment::create([
            'doctor_id' => $doctors[0]->id, 'patient_id' => $patients[0]->id,
            'scheduled_at' => now()->addHours(2)->startOfMinute(),
            'room' => 'Room 204', 'notes' => 'Follow-up ECG review and medication check.',
        ]);

        $rows = [];
        $perDay = [32, 41, 38, 45, 42, 30, 22]; // Mon..Sun
        $monday = now()->startOfWeek();
        foreach ($perDay as $i => $count) {
            for ($n = 0; $n < $count; $n++) {
                $rows[] = [
                    'doctor_id' => $doctors->random()->id,
                    'patient_id' => $patients->random()->id,
                    'scheduled_at' => $monday->copy()->addDays($i)->setTime(rand(9, 17), [0, 15, 30, 45][rand(0, 3)]),
                    'room' => 'Room ' . rand(101, 310),
                    'notes' => null,
                    'status' => 'scheduled',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            Appointment::insert($chunk);
        }

        // ---- Invoices ----
        foreach ([
            ['INV-1001', 0, 5000, 'paid', 0, 'Consultation + ECG'],
            ['INV-1002', 1, 12500, 'pending', 1, 'Lab tests + Ward charges'],
            ['INV-1003', 2, 8000, 'paid', 2, 'Ultrasound + checkup'],
            ['INV-1004', 3, 45000, 'overdue', 10, 'X-ray + cast + surgery fee'],
            ['INV-1005', 4, 30000, 'pending', 4, 'CCU admission (2 days)'],
        ] as $i) {
            Invoice::create([
                'number' => $i[0], 'patient_id' => $patients[$i[1]]->id, 'amount' => $i[2],
                'status' => $i[3], 'invoice_date' => now()->subDays($i[4])->toDateString(), 'description' => $i[5],
            ]);
        }

        // ---- Prescriptions ----
        foreach ([
            [0, 0, 0, ['Amlodipine 5mg - once daily', 'Aspirin 75mg - after lunch'], 'Reduce salt. Review in 2 weeks.'],
            [1, 4, 1, ['Metformin 500mg - twice daily', 'Glimepiride 2mg - before breakfast'], 'Fasting sugar test next week.'],
            [5, 3, 5, ['Salbutamol inhaler - as needed', 'Montelukast 10mg - at night'], 'Avoid dust and cold air.'],
            [6, 4, 6, ['Sumatriptan 50mg - at onset'], 'Keep a headache diary.'],
        ] as $p) {
            Prescription::create([
                'patient_id' => $patients[$p[0]]->id, 'doctor_id' => $doctors[$p[1]]->id,
                'prescribed_at' => now()->subDays($p[2])->toDateString(), 'medicines' => $p[3], 'notes' => $p[4],
            ]);
        }

        // ---- Beds: 60 total, 28 free ----
        for ($b = 1; $b <= 60; $b++) {
            Bed::create(['ward' => 'Ward ' . (($b % 6) + 1), 'is_occupied' => $b > 28]);
        }

        // ---- Activities ----
        foreach ([
            ['patient', 'New patient registered', 'Sara Khan', 45],
            ['report', 'Report uploaded', 'Lab Report', 70],
            ['payment', 'Payment received', 'Rs. 5,000', 90],
        ] as $a) {
            $act = Activity::create(['type' => $a[0], 'title' => $a[1], 'subtitle' => $a[2]]);
            $act->forceFill(['created_at' => now()->subMinutes($a[3])])->save();
        }

        // ---- Notifications for Dr. Ahmed ----
        foreach ([
            ['New appointment', 'Sara Khan booked 11:30 AM.', false, 0],
            ['Lab report ready', 'CBC report uploaded.', false, 0],
            ['Payment received', 'Rs. 5,000 received.', false, 0],
            ['Bed update', '28 beds available.', true, 1],
        ] as $n) {
            $al = Alert::create(['user_id' => $ahmed->id, 'title' => $n[0], 'body' => $n[1], 'read' => $n[2]]);
            $al->forceFill(['created_at' => now()->subDays($n[3])->subMinutes(rand(5, 60))])->save();
        }

        // ---- Chat ----
        ChatMessage::create(['user_id' => $reception->id, 'text' => 'Good morning Dr. Ahmed. Lab report is ready.']);
        ChatMessage::create(['user_id' => $ahmed->id, 'text' => 'Thanks, please share it with Cardiology.']);
    }
}
