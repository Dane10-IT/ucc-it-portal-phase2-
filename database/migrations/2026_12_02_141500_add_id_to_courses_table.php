<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only add if it doesn't exist yet
        if (!Schema::hasColumn('courses', 'id')) {
            DB::statement('ALTER TABLE `courses` ADD `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('courses', 'id')) {
            DB::statement('ALTER TABLE `courses` DROP COLUMN `id`');
        }
    }
};