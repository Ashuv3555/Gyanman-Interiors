<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title', 'meta_title', 'meta_description',
        'og_image', 'is_published', 'sort_order',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function sections()
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function visibleSections()
    {
        return $this->sections()->where('is_visible', true);
    }

    public function section(string $key): ?PageSection
    {
        return $this->sections->firstWhere('section_key', $key);
    }
}
