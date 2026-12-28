<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'entity_type', 'entity_id', 'changes_json'];

    protected $casts = ['changes' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getChangesAttribute(): array
    {
        $decoded = json_decode($this->attributes['changes_json'] ?? '{}', true);
        return is_array($decoded) ? $decoded : [];
    }

    public function setChangesAttribute(array $value): void
    {
        $this->attributes['changes_json'] = json_encode($value);
    }
}
