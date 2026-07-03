<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_method_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('label'); // BTC Wallet, ETH (ERC20), Bank Account
            $table->string('value'); // wallet address / account number
            $table->string('extra')->nullable(); // network, bank name, etc.

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};
