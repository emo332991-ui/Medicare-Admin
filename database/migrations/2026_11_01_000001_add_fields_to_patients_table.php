<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            if (! Schema::hasColumn('patients', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (! Schema::hasColumn('patients', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('patients', 'medical_history')) {
                $table->text('medical_history')->nullable()->after('address');
            }
            if (! Schema::hasColumn('patients', 'last_visit_at')) {
                $table->date('last_visit_at')->nullable()->after('medical_history');
            }
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'medical_history', 'last_visit_at']);
        });
    }
};
