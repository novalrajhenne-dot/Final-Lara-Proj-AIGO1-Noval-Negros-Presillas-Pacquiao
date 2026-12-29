<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_event_id')
                ->constrained('organization_events')
                ->restrictOnDelete();

            $table->string('student_name');
            $table->string('student_id', 50);
            $table->string('email');
            $table->date('registration_date');

            $table->string('attendance_status')->default('Registered');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(['organization_event_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
