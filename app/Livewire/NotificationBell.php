<?php

namespace App\Livewire;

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

        return view('livewire.notification-bell', [
            'count' => $user->unreadNotifications()->count(),
            'notifications' => $user->unreadNotifications()->latest()->limit(10)->get(),
        ]);
    }
}
