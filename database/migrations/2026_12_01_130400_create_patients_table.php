<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('medical_record_number', 20)->unique();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('bpjs_number', 13)->nullable();
            $table->string('name', 150)->index();
            $table->char('gender', 1);
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date');
            $table->string('blood_type', 2)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
