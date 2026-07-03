<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'support_transaction_id',

        'campaign_id',
        'user_id',

        'payment_method_id',
        'payment_detail_id',

        'donor_name',
        'donor_email',

        'amount',
        'currency',
        'reference',

        'status',
        'show_on_feed',

        'verified_by_admin_id',
        'verified_at',
    ];

    protected $casts = [
        'verified_at'   => 'datetime',
        'show_on_feed'  => 'boolean',
    ];

    public function supportTransaction()
    {
        return $this->belongsTo(SupportTransaction::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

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
}
