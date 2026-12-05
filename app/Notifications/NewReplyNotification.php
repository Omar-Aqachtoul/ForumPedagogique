<?php

namespace App\Notifications;

use App\Models\Reply;
use Illuminate\Notifications\Notification;

class NewReplyNotification extends Notification
{
    public function __construct(public Reply $reply)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'thread_id' => $this->reply->thread_id,
            'thread_title' => $this->reply->thread->title,
            'reply_id' => $this->reply->id,
            'replier_name' => $this->reply->author->name,
        ];
    }
}
