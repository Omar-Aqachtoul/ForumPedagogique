<?php

namespace App\Policies;

use App\Models\Reply;
use App\Models\User;

class ReplyPolicy
{
    public function vote(User $user, Reply $reply): bool
    {
        return $reply->user_id !== $user->id
            && $reply->thread->isVisible();
    }
}