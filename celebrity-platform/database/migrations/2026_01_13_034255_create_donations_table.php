<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            // 🔗 Ledger reference (MANDATORY)
            $table->foreignId('support_transaction_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('campaign_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Redundant but intentional (fast reporting & integrity)
            $table->foreignId('payment_method_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('payment_detail_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('donor_name');
            $table->string('donor_email')->nullable();

            $table->decimal('amount', 15, 2);
            $table->string('currency', 10);

            $table->string('reference')->nullable();

            $table->enum('status', [
                'pending',
                'verified',
                'rejected',
            ])->default('pending');

            $table->foreignId('verified_by_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
