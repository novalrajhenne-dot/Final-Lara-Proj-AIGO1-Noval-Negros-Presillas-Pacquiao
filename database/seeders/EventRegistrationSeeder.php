<?php

namespace Database\Seeders;

use App\Models\EventRegistration;
use App\Models\OrganizationEvent;
use Illuminate\Database\Seeder;

class EventRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $events = OrganizationEvent::orderBy('id')->get();

        if ($events->isEmpty()) {
            return;
        }

        $students = [
            ['Alex Santos', '2026-0001', 'alex.santos@example.com'],
            ['Maria Reyes', '2026-0002', 'maria.reyes@example.com'],
            ['John Cruz', '2026-0003', 'john.cruz@example.com'],
            ['Angela Garcia', '2026-0004', 'angela.garcia@example.com'],
            ['Mark Dela Cruz', '2026-0005', 'mark.delacruz@example.com'],
            ['Sofia Mendoza', '2026-0006', 'sofia.mendoza@example.com'],
            ['Daniel Flores', '2026-0007', 'daniel.flores@example.com'],
            ['Isabella Ramos', '2026-0008', 'isabella.ramos@example.com'],
            ['Joshua Torres', '2026-0009', 'joshua.torres@example.com'],
            ['Nicole Fernandez', '2026-0010', 'nicole.fernandez@example.com'],
        ];

        foreach ($students as $index => $student) {
            $event = $events[$index % $events->count()];

            EventRegistration::firstOrCreate(
                [
                    'organization_event_id' => $event->id,
                    'student_id' => $student[1],
                ],
                [
                    'student_name' => $student[0],
                    'email' => $student[2],
                    'registration_date' => now()->toDateString(),
                    'attendance_status' => 'Registered',
                    'remarks' => 'Sample registration record.',
                ]
            );
        }
    }
}