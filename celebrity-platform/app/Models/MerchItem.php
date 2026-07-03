<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class MerchItem extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'price',
        'currency',
        'type',
        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Aliases (UI uses "title", DB uses "name")
    |--------------------------------------------------------------------------
    */

    public function getTitleAttribute(): string
    {
        return $this->name;
    }

    public function setTitleAttribute(string $value): void
    {
        $this->attributes['name'] = $value;
    }

    /*
    |--------------------------------------------------------------------------
    | Image Accessors (SAFE)
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return Storage::url($this->image_path);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function orders(): HasMany
    {
        return $this->hasMany(MerchOrder::class);
    }
}
