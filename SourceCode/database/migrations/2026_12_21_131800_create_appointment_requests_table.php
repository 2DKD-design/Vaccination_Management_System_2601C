<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hospital_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vaccine_id')->constrained();
            $table->foreignId('child_id')->nullable()->constrained()->nullOnDelete();
            $table->string('child_name')->nullable();
            $table->date('child_date_of_birth')->nullable();
            $table->string('child_gender')->nullable();
            $table->string('child_blood_group')->nullable();
            $table->decimal('child_birth_weight', 4, 1)->nullable();
            $table->string('child_place_of_birth')->nullable();
            $table->text('child_medical_notes')->nullable();
            $table->date('preferred_date');
            $table->string('preferred_time');
            $table->string('guardian_relation')->nullable();
            $table->string('contact_method')->nullable();
            $table->string('language')->nullable();
            $table->text('accessibility_needs')->nullable();
            $table->date('last_dose_date')->nullable();
            $table->string('status')->default('pending');
            $table->text('decision_note')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
    }
};
