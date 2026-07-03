<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Clean existing bad values
        DB::table('campaigns')->where('hero_image_path', '0')->update(['hero_image_path' => null]);
        DB::table('campaigns')->where('hero_video_url', '0')->update(['hero_video_url' => null]);

        // Ensure proper NULL defaults (MariaDB/MySQL)
        DB::statement("ALTER TABLE `campaigns` MODIFY `hero_image_path` VARCHAR(255) NULL DEFAULT NULL");
        DB::statement("ALTER TABLE `campaigns` MODIFY `hero_video_url` VARCHAR(2048) NULL DEFAULT NULL");
        DB::statement("ALTER TABLE `campaigns` MODIFY `celebrity_video_url` VARCHAR(2048) NULL DEFAULT NULL");
    }

    public function down(): void
    {
        // Keep nullable (safe rollback). No-op.
    }
};
