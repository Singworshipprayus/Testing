<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignImpact extends Model
{
    protected $fillable = [
        'campaign_id',
        'amount',
        'currency',
        'label',
        'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
