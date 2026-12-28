<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    protected $fillable = [
        'location', 'label', 'url_or_route', 'open_new_tab', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'open_new_tab' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeLocation($query, string $location)
    {
        return $query->where('location', $location);
    }

    public function target(): string
    {
        return $this->open_new_tab ? '_blank' : '_self';
    }

    public function rel(): string
    {
        return $this->open_new_tab ? 'noopener noreferrer' : '';
    }
}
