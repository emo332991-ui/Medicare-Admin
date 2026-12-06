<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('researchers', function (Blueprint $table) {
            if (!Schema::hasColumn('researchers', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('researchers', 'address')) {
                $table->string('address', 255)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('researchers', 'profile_picture')) {
                $table->string('profile_picture')->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('researchers', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'profile_picture']);
        });
    }
};
