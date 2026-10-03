<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure column type matches researchers.id (int signed)
        DB::statement('ALTER TABLE `studies` MODIFY `created_by_id` INT NULL');

        DB::statement('ALTER TABLE `studies` ADD CONSTRAINT `studies_created_by_id_foreign` FOREIGN KEY (`created_by_id`) REFERENCES `researchers` (`id`) ON DELETE SET NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `studies` DROP FOREIGN KEY `studies_created_by_id_foreign`');
        DB::statement('ALTER TABLE `studies` DROP COLUMN `created_by_id`');
    }
};
