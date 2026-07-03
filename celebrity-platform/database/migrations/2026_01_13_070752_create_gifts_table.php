<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gifts', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Ledger Reference (MANDATORY)
            |--------------------------------------------------------------------------
            */
            $table->foreignId('support_transaction_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Optional Campaign Association
            |--------------------------------------------------------------------------
            */
            $table->foreignId('campaign_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Gift Content (EXTENSIBLE)
            |--------------------------------------------------------------------------
            */
            $table->string('emoji', 10)->nullable();      // 🎁 ❤️ 🔥
            $table->string('title')->nullable();          // Optional short label
            $table->text('message')->nullable();          // Optional message

            /*
            |--------------------------------------------------------------------------
            | Visibility Control
            |--------------------------------------------------------------------------
            | public  → visible on public pages
            | private → admin-only / supporter-only
            |--------------------------------------------------------------------------
            */
            $table->enum('visibility', ['public', 'private'])
                ->default('public');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Safety Indexes
            |--------------------------------------------------------------------------
            */
            $table->unique('support_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
