<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailOutbox extends Model
{
    protected $table = 'email_outbox';

    protected $fillable = [
        'to_email',
        'to_name',
        'subject',
        'body_html',
        'body_text',
        'category',
        'status',
        'failure_reason',
        'created_by_admin_id',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
