<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = ['thread_id', 'user_id', 'reason'];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function isResolved(): bool
    {
        return $this->resolved_at !== null;
    }

    public function resolve(User $moderator): void
    {
        $this->forceFill([
            'resolved_at' => now(),
            'resolved_by' => $moderator->id,
        ])->save();
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(Thread::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
