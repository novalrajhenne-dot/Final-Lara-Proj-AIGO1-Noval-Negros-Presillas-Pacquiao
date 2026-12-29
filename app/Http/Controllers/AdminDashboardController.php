<?php
namespace App\Http\Controllers;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalEvents' => 12,
            'totalRegistrations' => 250,
            'presentAttendees' => 180,
            'upcomingEvents' => 4,
        ];

        return view('admin.dashboard', compact('stats'));
    }
}