<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentLog extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?User $user, string $action, ?string $target = null, ?string $summary = null, ?int $version = null): void
    {
        static::create([
            'user_id' => $user?->id,
            'action' => $action,
            'target' => $target,
            'summary' => $summary ? mb_substr($summary, 0, 500) : null,
            'version' => $version,
        ]);
    }
}
