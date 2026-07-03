<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            // Ledger reference (MANDATORY)
            $table->foreignId('support_transaction_id')
                ->constrained()
                ->cascadeOnDelete();

            // Subscriber (nullable for guest → future upgrade)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Optional campaign association
            $table->foreignId('campaign_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Billing snapshot (DO NOT recalc from ledger)
            $table->decimal('amount', 15, 2);
            $table->string('currency', 10);

            // monthly | yearly
            $table->enum('interval', ['monthly', 'yearly']);

            /*
            |--------------------------------------------------------------------------
            | Recurrence State (NOT payment state)
            |--------------------------------------------------------------------------
            | active     → recurring
            | paused     → temporarily stopped
            | cancelled  → permanently stopped
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'active',
                'paused',
                'cancelled',
            ])->default('active');

            // Recurrence lifecycle
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            // Billing engine hooks
            $table->timestamp('last_charged_at')->nullable();
            $table->timestamp('next_charge_at')->nullable();

            $table->timestamps();

            // Safety
            $table->unique('support_transaction_id');
            $table->index(['status', 'interval']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
