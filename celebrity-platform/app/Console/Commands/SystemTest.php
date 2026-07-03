<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\{
    Campaign,
    Donation,
    Gift,
    Subscription,
    MerchItem,
    MerchOrder,
    SupportTransaction,
    PaymentMethod
};

class SystemTest extends Command
{
    protected $signature = 'system:test';
    protected $description = 'Full end-to-end system validation (support ecosystem)';

    public function handle(): int
    {
        $this->info('🔍 SYSTEM INTEGRITY TEST STARTED');
        $this->line(str_repeat('-', 60));

        $this->testDatabase();
        $this->testModels();
        $this->testSupportFlows();
        $this->testRelationships();
        $this->testFeedLogic();

        $this->line(str_repeat('-', 60));
        $this->info('✅ SYSTEM TEST COMPLETED — NO CRITICAL FAILURES');
        return self::SUCCESS;
    }

    protected function testDatabase()
    {
        $this->info('🗄️  Checking database tables...');

        $tables = [
            'campaigns',
            'donations',
            'gifts',
            'subscriptions',
            'merch_items',
            'merch_orders',
            'support_transactions',
            'payment_methods',
        ];

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("❌ Missing table: {$table}");
                exit(1);
            }
            $this->line("✔ {$table}");
        }
    }

    protected function testModels()
    {
        $this->info('📦 Validating models...');

        $models = [
            Campaign::class,
            Donation::class,
            Gift::class,
            Subscription::class,
            MerchItem::class,
            MerchOrder::class,
            SupportTransaction::class,
            PaymentMethod::class,
        ];

        foreach ($models as $model) {
            if (!class_exists($model)) {
                $this->error("❌ Model missing: {$model}");
                exit(1);
            }
            $this->line("✔ {$model}");
        }
    }

    protected function testSupportFlows()
{
    $this->info('🔁 Testing support transaction flows...');

    /*
    |--------------------------------------------------------------------------
    | Create Admin (System Context)
    |--------------------------------------------------------------------------
    */
    $admin = User::firstOrCreate(
        ['email' => 'system-admin@test.local'],
        [
            'name' => 'System Admin',
            'password' => bcrypt('password'),
        ]
    );

    // Force admin role (safe if already exists)
    if (method_exists($admin, 'assignRole')) {
        $admin->assignRole('admin');
    }

    $this->line("✔ Admin context ready (#{$admin->id})");

    /*
    |--------------------------------------------------------------------------
    | Create Campaign (ADMIN-OWNED)
    |--------------------------------------------------------------------------
    */
    $campaign = Campaign::create([
        'title' => 'System Test Campaign',
        'slug' => 'system-test-campaign',
        'summary' => 'Internal test campaign',
        'goal_amount' => 1000,
        'currency' => 'USD',
        'is_active' => true,
        'created_by_admin_id' => $admin->id,
    ]);

    $this->line("✔ Campaign created (#{$campaign->id})");

    /*
    |--------------------------------------------------------------------------
    | Create Support Transaction (LEDGER)
    |--------------------------------------------------------------------------
    */
    $tx = SupportTransaction::create([
        'support_type' => 'donation',
        'amount' => 100,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    $this->line("✔ SupportTransaction created (#{$tx->id})");

    /*
    |--------------------------------------------------------------------------
    | Create Donation (CAMPAIGN-BOUND)
    |--------------------------------------------------------------------------
    */
    Donation::create([
        'support_transaction_id' => $tx->id,
        'campaign_id' => $campaign->id,
        'donor_name' => 'System Test Donor',
        'amount' => 100,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    $this->line('✔ Donation record linked to campaign');

    /*
    |--------------------------------------------------------------------------
    | Simulate Verification
    |--------------------------------------------------------------------------
    */
    $tx->update(['status' => 'verified']);

    $this->line('✔ Verification simulation complete');
}

    protected function testFeedLogic()
    {
        $this->info('📰 Testing public feed logic...');

        $count = SupportTransaction::where('status', 'verified')->count();

        if ($count === 0) {
            $this->warn('⚠ No verified transactions yet (expected on fresh system)');
        } else {
            $this->line("✔ {$count} verified transactions visible to feed");
        }
    }
}
