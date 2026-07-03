<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class SupportTransaction extends Model
{
    public const TYPE_DONATION     = 'donation';
    public const TYPE_GIFT         = 'gift';
    public const TYPE_MERCH        = 'merch';
    public const TYPE_SUBSCRIPTION = 'subscription';

    public const STATUS_PENDING  = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'user_id',
        'support_type',
        'amount',
        'currency',
        'payment_method_id',
        'payment_detail_id',
        'reference',
        'status',
        'verified_by_admin_id',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /* Relationships */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function paymentDetail()
    {
        return $this->belongsTo(PaymentDetail::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_admin_id');
    }

    public function donation()
    {
        return $this->hasOne(Donation::class);
    }

    public function gift()
    {
        return $this->hasOne(Gift::class);
    }

    public function merchOrder()
    {
        return $this->hasOne(MerchOrder::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function child()
    {
        return match ($this->support_type) {
            self::TYPE_DONATION     => $this->donation,
            self::TYPE_GIFT         => $this->gift,
            self::TYPE_MERCH        => $this->merchOrder,
            self::TYPE_SUBSCRIPTION => $this->subscription,
            default => null,
        };
    }

    protected static function booted()
    {
        static::saving(function (self $tx) {
            if (! in_array($tx->support_type, [
                self::TYPE_DONATION,
                self::TYPE_GIFT,
                self::TYPE_MERCH,
                self::TYPE_SUBSCRIPTION,
            ], true)) {
                throw new LogicException('Invalid support_type.');
            }
        });
    }

public function scopeVerified($query)
{
    return $query->where('status', 'verified');
}

public function scopeForCampaign($query, int $campaignId)
{
    return $query->where(function ($q) use ($campaignId) {

        $q->where(function ($q) use ($campaignId) {
            $q->where('support_type', self::TYPE_DONATION)
              ->whereHas('donation', fn ($d) =>
                  $d->where('campaign_id', $campaignId)
              );
        })

        ->orWhere(function ($q) use ($campaignId) {
            $q->where('support_type', self::TYPE_GIFT)
              ->whereHas('gift', fn ($g) =>
                  $g->where('campaign_id', $campaignId)
              );
        })

        ->orWhere(function ($q) use ($campaignId) {
            $q->where('support_type', self::TYPE_SUBSCRIPTION)
              ->whereHas('subscription', fn ($s) =>
                  $s->where('campaign_id', $campaignId)
              );
        });
    });
}
}

