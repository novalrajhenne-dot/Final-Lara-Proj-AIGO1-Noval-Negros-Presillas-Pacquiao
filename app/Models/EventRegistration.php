<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    protected $fillable = [
        'organization_event_id',
        'student_name',
        'student_id',
        'email',
        'registration_date',
        'attendance_status',
        'remarks',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    // Each registration belongs to one organization event.
    public function organizationEvent(): BelongsTo
    {
        return $this->belongsTo(OrganizationEvent::class);
    }
}
