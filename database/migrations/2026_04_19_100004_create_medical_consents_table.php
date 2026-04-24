<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('has_medical_conditions')->default(false);
            $table->text('medical_conditions_details')->nullable();
            $table->boolean('has_allergies')->default(false);
            $table->text('allergies_details')->nullable();
            $table->boolean('has_injuries')->default(false);
            $table->text('injuries_details')->nullable();
            $table->boolean('taking_medications')->default(false);
            $table->text('medications_details')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->boolean('consent_given')->default(false);
            $table->date('consent_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('member_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_consents');
    }
};
