<?php

namespace Database\Seeders;

use App\Models\OrganizationEvent;
use Illuminate\Database\Seeder;

class OrganizationEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['Student Organization Orientation', 'AVR', '2026-08-14', 'Completed'],
            ['General Assembly', 'University Gymnasium', '2026-09-04', 'Completed'],
            ['Student Leadership Seminar', 'Conference Hall', '2026-10-09', 'Completed'],
            ['Campus Clean-Up Drive', 'Main Quadrangle', '2026-11-07', 'Completed'],
            ['Academic Skills Workshop', 'Library Function Room', '2026-12-11', 'Cancelled'],
            ['IT Week Opening Program', 'University Gymnasium', '2027-01-18', 'Upcoming'],
            ['Programming Workshop', 'Computer Laboratory 2', '2027-01-20', 'Upcoming'],
            ['Technology Career Talk', 'AVR', '2027-01-22', 'Upcoming'],
            ['Community Outreach Activity', 'Barangay Covered Court', '2027-02-13', 'Upcoming'],
            ['Year-End Organization Gathering', 'Student Center', '2027-05-14', 'Upcoming'],
        ];

        foreach ($events as [$name, $location, $date, $status]) {
            // Running this twice will not create duplicates
            OrganizationEvent::firstOrCreate(['name' => $name], [
                'description' => "{$name} organized for members of the student organization.",
                'location' => $location,
                'event_date' => $date,
                'start_time' => '09:00',
                'end_time' => '12:00',
                'status' => $status,
            ]);
        }
    }
}
