<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_patients', function (Blueprint $table) {
            $table->index('patient_id');
            $table->index('study_id');
            $table->foreign('patient_id')->references('id')->on('patients')->cascadeOnDelete();
            $table->foreign('study_id')->references('id')->on('studies')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('study_patients', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['study_id']);
            $table->dropIndex(['patient_id']);
            $table->dropIndex(['study_id']);
        });
    }
};
