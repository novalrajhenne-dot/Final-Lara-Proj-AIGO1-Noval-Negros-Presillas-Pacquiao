<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationEvent extends Model
{
    public const STATUSES = ['Upcoming', 'Ongoing', 'Completed', 'Cancelled'];

    protected $fillable = ['name', 'description', 'location', 'event_date', 'start_time', 'end_time', 'status'];

    protected $casts = ['event_date' => 'date'];

    // One event has many registrations (Member 3's model)
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
