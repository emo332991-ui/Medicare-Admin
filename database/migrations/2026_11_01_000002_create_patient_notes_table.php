<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('researcher_id')->nullable()->constrained('researchers')->nullOnDelete();
            $table->text('note');
            $table->enum('note_type', ['observation', 'diagnosis', 'treatment', 'follow_up'])->default('observation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_notes');
    }
};
