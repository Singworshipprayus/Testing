<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('hero_media_type')->nullable(); // image | video
            $table->string('hero_image_path')->nullable();
            $table->string('hero_video_url')->nullable();

            $table->string('hero_tagline')->nullable();

            $table->longText('problem_body')->nullable();

            $table->longText('celebrity_message')->nullable();
            $table->string('celebrity_video_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn([
                'hero_media_type',
                'hero_image_path',
                'hero_video_url',
                'hero_tagline',
                'problem_body',
                'celebrity_message',
                'celebrity_video_url',
            ]);
        });
    }
};
