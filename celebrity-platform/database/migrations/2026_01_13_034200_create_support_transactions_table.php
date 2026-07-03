<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->enum('support_type', [
                'donation',
                'gift',
                'merch',
                'subscription',
            ]);

            $table->decimal('amount', 15, 2)->default(0);
            $table->string('currency', 10)->nullable();

            $table->foreignId('payment_method_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('payment_detail_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('reference')->nullable();

            /*
             | Ledger status ONLY (payment / moderation)
             */
            $table->enum('status', [
                'pending',
                'verified',
                'rejected',
                'refunded',
            ])->default('pending');

            $table->foreignId('verified_by_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'support_type', 'created_at']);
            $table->index('user_id');
            $table->index('payment_method_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_transactions');
    }
};
