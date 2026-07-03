<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merch_orders', function (Blueprint $table) {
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
            | Catalog Item
            |--------------------------------------------------------------------------
            */
            $table->foreignId('merch_item_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Purchaser
            |--------------------------------------------------------------------------
            */
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Order Data
            |--------------------------------------------------------------------------
            */
            $table->unsignedInteger('quantity')->default(1);

            // Shipping or delivery metadata (address, email, download info, etc.)
            $table->json('delivery_meta')->nullable();

            $table->timestamps();

            $table->unique('support_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merch_orders');
    }
};
