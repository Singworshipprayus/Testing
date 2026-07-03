<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'support_transaction_id',
        'user_id',
        'subscriber_name',
        'campaign_id',
        'amount',
        'currency',
        'interval',
        'status',
        'starts_at',
        'ends_at',
        'last_charged_at',
        'next_charge_at',
    ];

    protected $casts = [
        'starts_at'       => 'datetime',
        'ends_at'         => 'datetime',
        'last_charged_at' => 'datetime',
        'next_charge_at'  => 'datetime',
    ];

    public function supportTransaction()
    {
        return $this->belongsTo(SupportTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
