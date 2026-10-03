<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('researchers')) {
            Schema::create('researchers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role')->default('researcher');
                $table->string('remember_token', 100)->nullable();
                $table->string('otp', 6)->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        } else {
            // Table already exists — add missing columns
            Schema::table('researchers', function (Blueprint $table) {
                if (!Schema::hasColumn('researchers', 'remember_token')) {
                    $table->string('remember_token', 100)->nullable();
                }
                if (!Schema::hasColumn('researchers', 'otp')) {
                    $table->string('otp', 6)->nullable();
                }
                if (!Schema::hasColumn('researchers', 'otp_expires_at')) {
                    $table->timestamp('otp_expires_at')->nullable();
                }
                if (!Schema::hasColumn('researchers', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('researchers');
    }
};
