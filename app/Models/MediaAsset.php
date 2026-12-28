<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = [
        'disk', 'path', 'alt_text', 'width', 'height',
        'mime_type', 'file_size', 'group_tag',
    ];

    protected $casts = ['file_size' => 'integer'];

    public function url(): string
    {
        return asset('storage/' . $this->path);
    }
}
