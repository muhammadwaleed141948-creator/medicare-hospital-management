<?php

namespace Database\Seeders;
use Database\Seeders\DoctorsSeeder;
use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorsSeeder extends Seeder
{
    public function run($this->call([
                            DoctorsSeeder::class,
                        ]);): void
    {
        $doctors = [
            [
                'name' => 'Dr. Sarah Ahmed',
                'specialty' => 'Gynecologist',
                'experience' => 6,
                'fee' => 1800,
                'phone' => '03001111111',
            ],
            [
                'name' => 'Dr. Usman Ali',
                'specialty' => 'Neurologist',
                'experience' => 10,
                'fee' => 2500,
                'phone' => '03002222222',
            ],
            [
                'name' => 'Dr. Hamza Malik',
                'specialty' => 'Dermatologist',
                'experience' => 5,
                'fee' => 1500,
                'phone' => '03003333333',
            ],
            [
                'name' => 'Dr. Ayesha Noor',
                'specialty' => 'Eye Specialist',
                'experience' => 7,
                'fee' => 2000,
                'phone' => '03004444444',
            ],
            [
                'name' => 'Dr. Bilal Hussain',
                'specialty' => 'Orthopedic',
                'experience' => 9,
                'fee' => 2200,
                'phone' => '03005555555',
            ],
            [
                'name' => 'Dr. Fatima Khan',
                'specialty' => 'General Physician',
                'experience' => 4,
                'fee' => 1200,
                'phone' => '03006666666',
            ],
            [
                'name' => 'Dr. Zain Abbas',
                'specialty' => 'ENT Specialist',
                'experience' => 8,
                'fee' => 1800,
                'phone' => '03007777777',
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::firstOrCreate(
                ['name' => $doctor['name']],
                array_merge($doctor, ['available' => true])
            );
        }
    }
}
