<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'support_transaction_id',
        'campaign_id',
'donor_name',
        'emoji',
        'title',
        'message',
        'visibility',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Ledger (single source of truth)
     */
    public function supportTransaction()
    {
        return $this->belongsTo(SupportTransaction::class);
    }

    /**
     * Optional campaign association
     */
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
