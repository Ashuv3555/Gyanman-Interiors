<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page_id', 'section_key', 'section_type', 'title', 'subtitle',
        'badge_text', 'is_visible', 'sort_order', 'payload_json',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'payload' => 'array',
    ];

    protected $attributes = ['payload_json' => '{}'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function getPayloadAttribute(): array
    {
        $decoded = json_decode($this->attributes['payload_json'] ?? '{}', true);
        return is_array($decoded) ? $decoded : [];
    }

    public function setPayloadAttribute(array $value): void
    {
        $this->attributes['payload_json'] = json_encode($value);
    }
}
