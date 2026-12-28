<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'client_name', 'location', 'rating', 'quote', 'project_label',
        'avatar_image_id', 'is_featured', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function avatar()
    {
        return $this->belongsTo(MediaAsset::class, 'avatar_image_id');
    }

    public function getAvatarUrl(): string
    {
        if ($this->avatar) {
            return $this->avatar->url();
        }
        // Default avatar fallback
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->client_name) . '&background=1D4ED8&color=fff&size=100';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
