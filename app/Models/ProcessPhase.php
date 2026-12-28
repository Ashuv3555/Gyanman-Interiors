<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcessPhase extends Model
{
    protected $fillable = [
        'step_number', 'title', 'description', 'duration_text',
        'icon_key', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
