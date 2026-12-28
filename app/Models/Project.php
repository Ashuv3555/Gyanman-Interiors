<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'city', 'area_sqft', 'style_tag',
        'completion_time', 'brief', 'materials_json', 'cover_image_id',
        'gallery_json', 'before_image_id', 'after_image_id', 'whatsapp_template',
        'is_featured', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'materials' => 'array',
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    protected $attributes = [
        'materials_json' => '[]',
        'gallery_json' => '[]',
    ];

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function coverImage()
    {
        return $this->belongsTo(MediaAsset::class, 'cover_image_id');
    }

    public function getCoverUrl(): string
    {
        if ($this->coverImage) {
            return $this->coverImage->url();
        }
        return $this->defaultImage();
    }

    public function getGalleryUrls(): array
    {
        if (!empty($this->gallery)) {
            return $this->gallery;
        }
        return [$this->defaultImage()];
    }

    private function defaultImage(): string
    {
        $category = $this->category?->slug ?? 'residential';
        $map = [
            'residential' => 'photo-1600210492486-942843b778dc',
            'kitchens' => 'photo-1556912143-4be9e0a1c0b6',
            'living-rooms' => 'photo-1600585154340-be6161a56a0c',
            'bedrooms' => 'photo-1512918787808-63b2f91a9f35',
            'commercial' => 'photo-1497366216548-37526070297c',
            'turnkey' => 'photo-1600585154340-be6161a56a0c',
        ];
        $id = $map[$category] ?? 'photo-1600210492486-942843b778dc';
        return "https://images.unsplash.com/{$id}?w=800&q=80&auto=format&fit=crop";
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
