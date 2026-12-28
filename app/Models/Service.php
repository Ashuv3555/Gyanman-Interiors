<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'short_description', 'full_description',
        'variants_json', 'deliverables_json', 'timeline_text', 'starting_price_text',
        'image_id', 'gallery_json', 'whatsapp_template', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'variants' => 'array',
        'deliverables' => 'array',
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'variants_json' => '[]',
        'deliverables_json' => '[]',
        'gallery_json' => '[]',
    ];

    public function image()
    {
        return $this->belongsTo(MediaAsset::class, 'image_id');
    }

    public function getImageUrl(): string
    {
        if ($this->image) {
            return $this->image->url();
        }
        // Fallback to a default Unsplash image based on category
        return $this->defaultImage();
    }

    private function defaultImage(): string
    {
        $map = [
            'Residential' => 'photo-1600210492486-942843b778dc',
            'Kitchens' => 'photo-1556912143-4be9e0a1c0b6',
            'Furniture' => 'photo-1586023492125-27b2c045efd7',
            'Commercial' => 'photo-1497366216548-37526070297c',
            'Renovation' => 'photo-1600585154340-be6161a56a0c',
            'Consulting' => 'photo-1512918787808-63b2f91a9f35',
        ];
        $id = $map[$this->category] ?? 'photo-1600210492486-942843b778dc';
        return "https://images.unsplash.com/{$id}?w=800&q=80&auto=format&fit=crop";
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
