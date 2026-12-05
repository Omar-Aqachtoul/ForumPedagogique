<?php

namespace App\Models;

use App\Enums\ThreadStatus;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Attributes\SearchUsingFullText;
use Laravel\Scout\Builder as ScoutBuilder;
use Laravel\Scout\Searchable;

class Thread extends Model
{
    use Searchable;

    protected $fillable = ['module_id', 'user_id', 'title', 'body'];

    protected $attributes = [
        'status' => 'visible',
    ];

    protected function casts(): array
    {
        return ['status' => ThreadStatus::class];
    }

    /**
     * Colonnes dans lesquelles on cherche, avec l'index FULLTEXT de MySQL.
     */
    #[SearchUsingFullText(['title', 'body'])]
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
        ];
    }

    /**
     * Recherche dans les sujets, selon ce que l'utilisateur a le droit de voir :
     * un sujet masqué n'apparaît que pour un enseignant ou un administrateur.
     */
    public static function searchFor(string $term, User $user): ScoutBuilder
    {
        $search = static::search($term);

        if (! $user->isModerator()) {
            $search->whereIn('status', [
                ThreadStatus::Visible->value,
                ThreadStatus::Locked->value,
            ]);
        }

        return $search;
    }

    public function isVisible(): bool
    {
        return $this->status === ThreadStatus::Visible;
    }

    public function isHidden(): bool
    {
        return $this->status === ThreadStatus::Hidden;
    }

    public function isLocked(): bool
    {
        return $this->status === ThreadStatus::Locked;
    }

    /**
     * Change l'état du sujet si le passage est permis.
     * Le droit de le faire (Policy "moderate") est vérifié par l'appelant.
     */
    public function changeStatus(ThreadStatus $to): void
    {
        if (! $this->status->canBecome($to)) {
            throw new DomainException(
                "Passage impossible de {$this->status->value} à {$to->value}."
            );
        }

        $this->forceFill(['status' => $to])->save();
    }

    public function hide(): void
    {
        $this->changeStatus(ThreadStatus::Hidden);
    }

    public function reveal(): void
    {
        $this->changeStatus(ThreadStatus::Visible);
    }

    public function lock(): void
    {
        $this->changeStatus(ThreadStatus::Locked);
    }

    public function unlock(): void
    {
        $this->changeStatus(ThreadStatus::Visible);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'tag_thread');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'thread_follows')->withTimestamps();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
