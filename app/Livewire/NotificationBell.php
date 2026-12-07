<?php

namespace App\Livewire;

use App\Models\Thread;
use Livewire\Component;

class NotificationBell extends Component
{
    public function openNotification(string $id)
    {
        $notification = auth()->user()->unreadNotifications()->find($id);

        if ($notification === null) {
            return null;
        }

        $notification->markAsRead();

        return $this->redirectRoute(
            'forum.threads.show',
            ['thread' => $notification->data['thread_id']],
            navigate: true
        );
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $user = auth()->user();

        $unread = $user->unreadNotifications()->latest()->limit(100)->get();

        // Une seule requête pour tous les sujets concernés
        $threads = Thread::whereIn('id', $unread->pluck('data.thread_id')->unique())
            ->get()
            ->keyBy('id');

        // On ne montre que les notifications dont le sujet est encore visible pour l'utilisateur
        $visible = $unread->filter(function ($notification) use ($threads, $user) {
            $thread = $threads->get($notification->data['thread_id']);

            return $thread !== null && $user->can('view', $thread);
        });

        return view('livewire.notification-bell', [
            'count' => $visible->count(),
            'notifications' => $visible->take(10),
        ]);
    }
}
