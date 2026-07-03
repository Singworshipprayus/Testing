<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merch_items', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->text('description')->nullable();

            // Price reference (actual paid amount still lives in ledger)
            $table->decimal('price', 15, 2)->nullable();
            $table->string('currency', 10)->nullable();

            // Physical or digital
            $table->enum('type', ['physical', 'digital'])
                ->default('physical');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merch_items');
    }
};
