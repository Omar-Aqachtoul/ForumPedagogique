<?php

namespace App\Policies;

use App\Models\Thread;
use App\Models\User;

class ThreadPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Thread $thread): bool
    {
        // Un sujet masqué n'est vu que par les modérateurs.
        return $thread->isHidden() ? $user->isModerator() : true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function reply(User $user, Thread $thread): bool
    {
        return $thread->isVisible();
    }

    public function follow(User $user, Thread $thread): bool
    {
        return $this->view($user, $thread);
    }

    public function report(User $user, Thread $thread): bool
    {
        return $this->view($user, $thread) && $thread->user_id !== $user->id;
    }

    public function markBestReply(User $user, Thread $thread): bool
    {
        if ($user->isModerator()) {
            return $this->view($user, $thread);
        }

        return $thread->isVisible() && $thread->user_id === $user->id;
    }

    public function moderate(User $user, Thread $thread): bool
    {
        return $user->isModerator();
    }

    public function viewReports(User $user): bool
    {
        return $user->isModerator();
    }
}
