<?php

namespace App\Livewire;

use App\Enums\ThreadStatus;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\Vote;
use App\Notifications\NewReplyNotification;
use App\Support\PostThrottle;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class ThreadShow extends Component
{
    // Verrouillé : le navigateur ne peut pas modifier le sujet (titre, auteur, état...).
    #[Locked]
    public Thread $thread;

    public string $body = '';

    public string $reason = '';

    public string $notice = '';

    public function mount(Thread $thread): void
    {
        $this->thread = $thread;

        Gate::authorize('view', $this->thread);
    }

    // Revérifie le droit de voir le sujet à chaque action.
    public function hydrate(): void
    {
        Gate::authorize('view', $this->thread);
    }

    public function addReply(): void
    {
        Gate::authorize('reply', $this->thread);

        $this->validate([
            'body' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        if (($wait = PostThrottle::hit(auth()->id())) !== null) {
            $this->addError('body', "Trop de messages en peu de temps. Réessayez dans {$wait} secondes.");

            return;
        }

        $reply = $this->thread->replies()->create([
            'user_id' => auth()->id(),
            'body' => $this->body,
        ]);

        // Notifier ceux qui suivent le sujet (sauf celui qui répond)
        $recipients = $this->thread->followers()
            ->where('users.id', '!=', auth()->id())
            ->get();

        Notification::send($recipients, new NewReplyNotification($reply));

        $this->reset('body');
    }

    public function vote(int $replyId, int $value): void
    {
        abort_unless(in_array($value, [1, -1], true), 422);

        $reply = $this->thread->replies()->findOrFail($replyId);
        $reply->setRelation('thread', $this->thread);

        Gate::authorize('vote', $reply);

        $existing = Vote::where('user_id', auth()->id())
            ->where('reply_id', $reply->id)
            ->first();

        if ($existing === null) {
            Vote::create([
                'user_id' => auth()->id(),
                'reply_id' => $reply->id,
                'value' => $value,
            ]);
        } elseif ($existing->value === $value) {
            $existing->delete();              // même vote : on l'annule
        } else {
            $existing->update(['value' => $value]);   // autre vote : on le change
        }
    }

    public function markBest(int $replyId): void
    {
        Gate::authorize('markBestReply', $this->thread);

        $reply = $this->thread->replies()->findOrFail($replyId);

        DB::transaction(function () use ($reply) {
            $wasBest = $reply->is_best;

            // 1) retirer l'ancienne meilleure réponse
            Reply::where('thread_id', $this->thread->id)
                ->where('is_best', true)
                ->update(['is_best' => false]);

            // 2) marquer la nouvelle (sauf si on voulait juste retirer)
            if (! $wasBest) {
                $reply->forceFill(['is_best' => true])->save();
            }
        });
    }

    public function toggleFollow(): void
    {
        Gate::authorize('follow', $this->thread);

        $this->thread->followers()->toggle(auth()->id());
    }

    public function report(): void
    {
        Gate::authorize('report', $this->thread);

        $this->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $this->thread->reports()->firstOrCreate(
            ['user_id' => auth()->id()],
            ['reason' => $this->reason],
        );

        $this->reset('reason');
        $this->notice = 'Merci, votre signalement a été envoyé aux modérateurs.';
    }

    public function changeStatus(string $to): void
    {
        Gate::authorize('moderate', $this->thread);

        $status = ThreadStatus::tryFrom($to);
        abort_if($status === null, 422);

        try {
            $this->thread->changeStatus($status);
        } catch (DomainException $e) {
            $this->addError('status', $e->getMessage());
        }
    }

    public function render()
    {
        $this->thread->load(['module', 'author', 'tags']);

        $replies = $this->thread->replies()
            ->with('author')
            ->withSum('votes as score', 'value')
            ->orderByDesc('is_best')
            ->orderByDesc('score')
            ->orderBy('created_at')
            ->get();

        // Évite une requête de plus par réponse dans les Policies
        $replies->each(fn ($reply) => $reply->setRelation('thread', $this->thread));

        return view('livewire.thread-show', [
            'replies' => $replies,
            'myVotes' => Vote::where('user_id', auth()->id())
                ->whereIn('reply_id', $replies->pluck('id'))
                ->pluck('value', 'reply_id'),
            'isFollowing' => $this->thread->followers()->where('users.id', auth()->id())->exists(),
            'hasReported' => $this->thread->reports()->where('user_id', auth()->id())->exists(),
        ]);
    }
}
