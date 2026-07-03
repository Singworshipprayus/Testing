<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_outbox', function (Blueprint $table) {
            $table->id();

            // Recipient
            $table->string('to_email');
            $table->string('to_name')->nullable();

            // Email content snapshot
            $table->string('subject');
            $table->longText('body_html')->nullable();
            $table->longText('body_text')->nullable();

            // Category control
            $table->enum('category', [
                'critical',
                'system',
                'admin',
            ])->default('system');

            // Sending state
            $table->enum('status', [
                'pending',
                'sent',
                'failed',
            ])->default('pending');

            // Failure handling
            $table->text('failure_reason')->nullable();

            // Audit
            $table->foreignId('created_by_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            // Safety indexes
            $table->index(['status', 'category']);
            $table->index('created_at');
            $table->index('to_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_outbox');
    }
};
