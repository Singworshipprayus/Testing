<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Campaign extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'goal_amount',
        'currency',
        'is_active',
        'created_by_admin_id',

        // PHASE 1 additions
        'hero_media_type',
        'hero_image_path',
        'hero_video_url',
        'hero_tagline',
        'problem_body',
        'celebrity_message',
        'celebrity_video_url',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'goal_amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function gifts()
    {
        return $this->hasMany(Gift::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function impacts()
    {
        return $this->hasMany(CampaignImpact::class)->orderBy('sort_order');
    }

    public function updates()
    {
        return $this->hasMany(CampaignUpdate::class)
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc');
    }

    public function media()
    {
        return $this->hasMany(CampaignMedia::class)->orderBy('sort_order');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_admin_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
