<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchOrder extends Model
{
    protected $fillable = [
    'support_transaction_id',
    'merch_item_id',
    'user_id',
    'buyer_name',
    'quantity',
    'delivery_meta',
];

    protected $casts = [
        'delivery_meta' => 'array',
    ];

    public function supportTransaction()
    {
        return $this->belongsTo(SupportTransaction::class);
    }

    public function merchItem()
    {
        return $this->belongsTo(MerchItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
