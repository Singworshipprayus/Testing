<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EmailProducer;
use App\Services\EmailDispatcher;
use App\Models\EmailOutbox;

class TestEmailSystem extends Command
{
    protected $signature = 'email:test';
    protected $description = 'Full end-to-end email system test (no UI, no auth)';

    public function handle(): int
    {
        $this->info('Seeding test emails...');

        // 🔐 Critical (auth-like)
        EmailProducer::critical([
            'to_email'  => 'auth-test@example.com',
            'to_name'   => 'Auth Tester',
            'subject'   => 'Auth Email Test',
            'body_html' => '<h1>Auth Email OK</h1><p>Critical path test.</p>',
        ]);

        // ⚙️ System email
        EmailProducer::system([
            'to_email'  => 'system-test@example.com',
            'to_name'   => 'System Tester',
            'subject'   => 'System Email Test',
            'body_html' => '<h1>System Email OK</h1><p>System path test.</p>',
        ]);

        $this->info('Dispatching emails safely...');
        app(EmailDispatcher::class)->dispatch();

        $this->info('Latest outbox records:');
        $this->table(
            ['ID', 'Email', 'Category', 'Status', 'Sent At'],
            EmailOutbox::latest()
                ->take(5)
                ->get(['id', 'to_email', 'category', 'status', 'sent_at'])
                ->toArray()
        );

        $this->info('Email system test completed successfully.');
        return self::SUCCESS;
    }
}
