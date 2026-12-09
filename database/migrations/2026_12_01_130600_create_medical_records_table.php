<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('diagnosis_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('examined_at');

            // Subjective
            $table->text('subjective');

            // Objective (tanda vital + pemeriksaan fisik)
            $table->string('blood_pressure', 10)->nullable();
            $table->unsignedSmallInteger('pulse')->nullable();
            $table->unsignedSmallInteger('respiratory_rate')->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->text('objective')->nullable();

            // Assessment & Plan
            $table->text('assessment')->nullable();
            $table->text('plan');

            $table->timestamps();

            $table->index('examined_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
