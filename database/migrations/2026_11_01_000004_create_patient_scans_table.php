<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('researcher_id')->nullable()->constrained('researchers')->nullOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->enum('file_type', ['xray', 'lab', 'scan', 'report', 'other'])->default('other');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_scans');
    }
};
